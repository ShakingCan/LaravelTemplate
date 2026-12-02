<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\ActivityLog;
use App\Models\MemberProfile;
use App\Models\OfficerAssignment;
use App\Models\OfficerPosition;
use App\Models\Setting;
use App\Services\OfficerRoleSync;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** FR-009 / FR-012: assign officers per academic term and keep the history. */
class OfficerAssignmentController extends Controller
{
    /** Students with these statuses cannot hold office. */
    private const INELIGIBLE_STATUSES = ['Dropped', 'Alumni'];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'term' => ['nullable', 'integer', 'exists:academic_terms,id'],
            'position' => ['nullable', 'integer', 'exists:officer_positions,id'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $terms = AcademicTerm::orderByDesc('starts_on')->get();
        $selectedTerm = $terms->firstWhere('id', $filters['term'] ?? null)
            ?? $terms->firstWhere('is_active', true) ?? $terms->first();

        // Order: term scope -> position filter -> search -> sort by position rank -> paginate
        $assignments = OfficerAssignment::query()
            ->with(['user.memberProfile', 'position', 'term', 'assigner'])
            ->join('officer_positions', 'officer_positions.id', '=', 'officer_assignments.officer_position_id')
            ->join('users', 'users.id', '=', 'officer_assignments.user_id')
            ->select('officer_assignments.*')
            ->when($selectedTerm, fn ($q) => $q->where('officer_assignments.academic_term_id', $selectedTerm->id))
            ->when($filters['position'] ?? null, fn ($q, $p) => $q->where('officer_assignments.officer_position_id', $p))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('users.name', 'like', "%{$s}%")
                ->orWhere('officer_positions.title', 'like', "%{$s}%")))
            ->orderBy('officer_positions.sort_order')->orderBy('officer_positions.title')->orderBy('users.name')
            ->paginate(Setting::perPage())->withQueryString();

        $positions = OfficerPosition::orderBy('sort_order')->orderBy('title')->get();
        $filled = $selectedTerm
            ? OfficerAssignment::where('academic_term_id', $selectedTerm->id)
                ->selectRaw('officer_position_id, COUNT(*) as total')->groupBy('officer_position_id')
                ->pluck('total', 'officer_position_id')
            : collect();
        $vacancies = $positions->where('is_active', true)
            ->filter(fn ($p) => ($filled[$p->id] ?? 0) < $p->max_holders);

        return view('adviser.assignments', [
            'assignments' => $assignments,
            'terms' => $terms,
            'selectedTerm' => $selectedTerm,
            'positions' => $positions,
            'vacancies' => $vacancies,
            'filled' => $filled,
            'candidates' => $this->candidates(),
            'filters' => $filters,
            'stats' => [
                'Assignments' => $selectedTerm ? OfficerAssignment::where('academic_term_id', $selectedTerm->id)->count() : 0,
                'Officers' => $selectedTerm ? OfficerAssignment::where('academic_term_id', $selectedTerm->id)->distinct()->count('user_id') : 0,
                'Vacant Positions' => $vacancies->count(),
                'Terms On Record' => OfficerAssignment::query()->distinct()->count('academic_term_id'),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'officer_position_id' => ['required', 'integer', Rule::exists('officer_positions', 'id')->where('is_active', true)],
            'academic_term_id' => ['required', 'integer', 'exists:academic_terms,id'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $profile = MemberProfile::where('user_id', $data['user_id'])->first();
        $position = OfficerPosition::findOrFail($data['officer_position_id']);
        $term = AcademicTerm::findOrFail($data['academic_term_id']);

        if (! $profile || strtolower((string) $profile->roles) === 'adviser') {
            throw ValidationException::withMessages(['user_id' => 'Choose a student with a member profile.']);
        }
        if (in_array($profile->student_status, self::INELIGIBLE_STATUSES, true)) {
            throw ValidationException::withMessages(['user_id' => "{$profile->student_status} students cannot be assigned as officers."]);
        }
        if (OfficerAssignment::where($this->key($data))->exists()) {
            throw ValidationException::withMessages(['user_id' => 'This student already holds that position in the term.']);
        }
        $held = OfficerAssignment::where('officer_position_id', $position->id)->where('academic_term_id', $term->id)->count();
        if ($held >= $position->max_holders) {
            throw ValidationException::withMessages(['officer_position_id' => "{$position->title} is full for this term ({$position->max_holders})."]);
        }

        OfficerAssignment::create($data + ['assigned_by' => $request->user()->id]);
        if ($term->is_active) {
            OfficerRoleSync::syncUser($profile->user_id);
        }
        ActivityLog::record('Officers', "Assigned {$profile->user?->name} as {$position->title} ({$term->label})");

        return redirect()->route('adviser.assignments.index', ['term' => $term->id])->with('success', 'Officer assigned.');
    }

    public function destroy(OfficerAssignment $assignment)
    {
        $assignment->load(['user', 'position', 'term']);
        $assignment->delete();

        if ($assignment->term->is_active) {
            OfficerRoleSync::syncUser($assignment->user_id);
        }
        ActivityLog::record('Officers', "Removed {$assignment->user?->name} from {$assignment->position->title} ({$assignment->term->label})");

        return back()->with('success', 'Assignment removed.');
    }

    private function key(array $data): array
    {
        return [
            'user_id' => $data['user_id'],
            'officer_position_id' => $data['officer_position_id'],
            'academic_term_id' => $data['academic_term_id'],
        ];
    }

    /** Eligible students for the assign form, alphabetical. */
    private function candidates()
    {
        return MemberProfile::query()
            ->join('users', 'users.id', '=', 'member_profiles.user_id')
            ->where(fn ($q) => $q->whereNull('member_profiles.roles')->orWhere('member_profiles.roles', '!=', 'Adviser'))
            ->where(fn ($q) => $q->whereNull('member_profiles.student_status')
                ->orWhereNotIn('member_profiles.student_status', self::INELIGIBLE_STATUSES))
            ->orderBy('users.name')
            ->get(['users.id as user_id', 'users.name', 'member_profiles.student_number']);
    }
}
