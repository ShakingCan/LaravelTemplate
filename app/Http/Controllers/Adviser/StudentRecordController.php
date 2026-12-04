<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\MemberProfile;
use App\Models\Setting;
use App\Services\StudentCsvImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/** FR-005 (edit any student record) and FR-006 (batch import/update). */
class StudentRecordController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(StudentCsvImport::STATUSES)],
            'program' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(['name', 'student_number', 'status', 'newest'])],
        ]);

        $base = $this->students();

        // Order: scope (no advisers) -> status -> program -> grouped search -> sort -> paginate
        $query = (clone $base)->with('user')
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('member_profiles.student_status', $s))
            ->when($filters['program'] ?? null, fn ($q, $p) => $q->where('member_profiles.course_year', $p))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('users.name', 'like', "%{$s}%")
                ->orWhere('users.email', 'like', "%{$s}%")
                ->orWhere('member_profiles.student_number', 'like', "%{$s}%")
                ->orWhere('member_profiles.course_year', 'like', "%{$s}%")
                ->orWhere('member_profiles.section', 'like', "%{$s}%")));

        match ($filters['sort'] ?? 'name') {
            'student_number' => $query->orderBy('member_profiles.student_number'),
            'status' => $query->orderBy('member_profiles.student_status')->orderBy('users.name'),
            'newest' => $query->orderByDesc('member_profiles.created_at')->orderByDesc('member_profiles.id'),
            default => $query->orderBy('users.name')->orderBy('member_profiles.id'),
        };


        //old method
        /*$counts = (clone $base)->selectRaw('member_profiles.student_status as status, COUNT(*) as total')
            ->groupBy('member_profiles.student_status')->pluck('total', 'status');

        return view('adviser.students', [
            'students' => $query->paginate(Setting::perPage())->withQueryString(),
            'programs' => (clone $base)->whereNotNull('member_profiles.course_year')->where('member_profiles.course_year', '!=', '')
                ->distinct()->orderBy('member_profiles.course_year')->pluck('member_profiles.course_year'),
            'statuses' => StudentCsvImport::STATUSES,
            'filters' => $filters,
            'stats' => [
                'Total Students' => $counts->sum(),
                'Active (Regular + Irregular)' => ($counts['Regular'] ?? 0) + ($counts['Irregular'] ?? 0),
                'Dropped' => $counts['Dropped'] ?? 0,
                'Alumni' => $counts['Alumni'] ?? 0,
            ],
        ]);*/
             $countQuery = (clone $base)->toBase();
        $countQuery->columns = [];

        $counts = $countQuery
         ->selectRaw('member_profiles.student_status as status, COUNT(*) as total')
         ->groupBy('member_profiles.student_status')
         ->pluck('total', 'status');

        return view('adviser.students', [
            'students' => $query->paginate(Setting::perPage())->withQueryString(),
            'programs' => (clone $base)
                ->toBase()
                ->whereNotNull('member_profiles.course_year')
                ->where('member_profiles.course_year', '!=', '')
                ->distinct()
                ->orderBy('member_profiles.course_year')
                ->pluck('member_profiles.course_year'),
            'statuses' => StudentCsvImport::STATUSES,
            'filters' => $filters,
            'stats' => [
                'Total Students' => $counts->sum(),
                'Active (Regular + Irregular)' => ($counts['Regular'] ?? 0) + ($counts['Irregular'] ?? 0),
                'Dropped' => $counts['Dropped'] ?? 0,
                'Alumni' => $counts['Alumni'] ?? 0,
            ],
        ]);



    }

    public function update(Request $request, MemberProfile $profile)
    {
        abort_if(strtolower((string) $profile->roles) === 'adviser', 404);
        $profile->load('user');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('users', 'name')->ignore($profile->user_id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($profile->user_id)],
            'student_number' => ['required', 'string', 'max:50', Rule::unique('member_profiles', 'student_number')->ignore($profile->id)],
            'course_year' => ['required', 'string', 'max:100'],
            'section' => ['nullable', 'string', 'max:50'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'birthdate' => ['nullable', 'date', 'before:today'],
            'student_status' => ['required', Rule::in(StudentCsvImport::STATUSES)],
        ]);

        DB::transaction(function () use ($profile, $data) {
            $emailChanged = $profile->user->email !== $data['email'];
            $profile->user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);
            if ($emailChanged) {
                $profile->user->forceFill(['email_verified_at' => null])->save(); // must re-verify a new address
            }
            $profile->update(collect($data)->except(['name', 'email'])->all());
        });

        ActivityLog::record('Members', "Adviser updated student record ({$profile->student_number})");

        return back()->with('success', 'Student record updated.');
    }

    /** Step 1: parse and validate, write nothing. */
    public function importPreview(Request $request, StudentCsvImport $import)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);

        $analysis = $import->analyze($request->file('file')->getRealPath());

        $token = bin2hex(random_bytes(16));
        Storage::disk('local')->putFileAs('imports', $request->file('file'), "{$request->user()->id}-{$token}.csv");

        return view('adviser.students-import', $analysis + ['token' => $token]);
    }

    /** Step 2: re-validate the stored file and apply it. */
    public function importCommit(Request $request, StudentCsvImport $import)
    {
        $data = $request->validate(['token' => ['required', 'regex:/^[a-f0-9]{32}$/']]);
        $path = "imports/{$request->user()->id}-{$data['token']}.csv";

        abort_unless(Storage::disk('local')->exists($path), 404);

        $counts = $import->commit(Storage::disk('local')->path($path));
        Storage::disk('local')->delete($path);

        ActivityLog::record('Members', "Imported student records: {$counts['create']} created, {$counts['update']} updated, {$counts['error']} skipped");

        return redirect()->route('adviser.students.index')
            ->with('success', "Import complete: {$counts['create']} created, {$counts['update']} updated, {$counts['error']} skipped.");
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, StudentCsvImport::COLUMNS);
            fputcsv($out, ['Juan Dela Cruz', 'juan@example.com', '2026-00001', 'BSIT 2', 'A', '09123456789', '2005-03-14', 'Regular']);
            fclose($out);
        }, 'student-import-template.csv', ['Content-Type' => 'text/csv']);
    }

    /** Every profile except advisers, joined to users so we can search and sort by name. */
    private function students()
    {
        return MemberProfile::query()
            ->join('users', 'users.id', '=', 'member_profiles.user_id')
            ->select('member_profiles.*')
            ->where(fn ($q) => $q->whereNull('member_profiles.roles')->orWhere('member_profiles.roles', '!=', 'Adviser'));
    }
}
