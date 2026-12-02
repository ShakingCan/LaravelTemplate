<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Services\OfficerRoleSync;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** FR-015 / FR-016: academic years, terms and their date ranges. */
class AcademicTermController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['year' => ['nullable', 'string', 'max:9']]);
        $current = AcademicTerm::current();

        // Order: filter -> newest first -> group by academic year in the view
        $terms = AcademicTerm::query()
            ->withCount(['officerAssignments', 'financialEntries'])
            ->when($filters['year'] ?? null, fn ($q, $y) => $q->where('academic_year', $y))
            ->orderByDesc('starts_on')->orderByDesc('id')
            ->get();

        return view('adviser.terms', [
            'groups' => $terms->groupBy('academic_year'),
            'years' => AcademicTerm::query()->distinct()->orderByDesc('academic_year')->pluck('academic_year'),
            'filters' => $filters,
            'stats' => [
                'Academic Years' => AcademicTerm::query()->distinct()->count('academic_year'),
                'Terms' => AcademicTerm::count(),
                'Active Term' => $current?->name ?? 'None',
                'Days Left' => $current ? max(0, (int) now()->startOfDay()->diffInDays($current->ends_on, false)) : '—',
            ],
        ]);
    }

    public function store(Request $request)
    {
        $term = AcademicTerm::create($this->validated($request));
        ActivityLog::record('Terms', "Added {$term->label}");

        return back()->with('success', 'Term added.');
    }

    public function update(Request $request, AcademicTerm $term)
    {
        $term->update($this->validated($request, $term));
        ActivityLog::record('Terms', "Updated {$term->label}");

        return back()->with('success', 'Term updated.');
    }

    /** Makes one term the active one, and mirrors it into the sidebar's "Active Term". */
    public function activate(AcademicTerm $term)
    {
        DB::transaction(function () use ($term) {
            AcademicTerm::query()->where('is_active', true)->update(['is_active' => false]);
            $term->update(['is_active' => true]);
            Setting::putMany('org', ['active_term' => $term->label]);
        });

        // Officer roles follow the newly active term's assignments.
        OfficerRoleSync::syncAll();
        ActivityLog::record('Terms', "Activated {$term->label}");

        return back()->with('success', "{$term->label} is now the active term.");
    }

    public function destroy(AcademicTerm $term)
    {
        if ($term->is_active) {
            return back()->withErrors(['term' => 'Activate another term before deleting this one.']);
        }
        if ($term->officerAssignments()->exists() || $term->financialEntries()->exists()) {
            return back()->withErrors(['term' => 'This term has officer or financial records and cannot be deleted.']);
        }

        $term->delete();
        ActivityLog::record('Terms', "Deleted {$term->label}");

        return back()->with('success', 'Term deleted.');
    }

    private function validated(Request $request, ?AcademicTerm $term = null): array
    {
        $data = $request->validate([
            'academic_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'name' => ['required', 'string', 'max:60',
                Rule::unique('academic_terms', 'name')
                    ->where('academic_year', $request->input('academic_year'))->ignore($term?->id)],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['required', 'date', 'after:starts_on'],
        ]);

        [$from, $to] = array_map('intval', explode('-', $data['academic_year']));
        if ($to !== $from + 1) {
            throw ValidationException::withMessages(['academic_year' => 'The second year must follow the first, e.g. 2026-2027.']);
        }

        $overlaps = AcademicTerm::query()
            ->when($term, fn ($q) => $q->whereKeyNot($term->id))
            ->whereDate('starts_on', '<=', $data['ends_on'])
            ->whereDate('ends_on', '>=', $data['starts_on'])
            ->exists();
        if ($overlaps) {
            throw ValidationException::withMessages(['starts_on' => 'These dates overlap another term.']);
        }

        return $data;
    }
}
