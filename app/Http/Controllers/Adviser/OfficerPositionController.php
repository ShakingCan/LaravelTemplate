<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\OfficerPosition;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** FR-014: position catalog with duties and eligibility taken from the bylaws. */
class OfficerPositionController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        // Order: filter -> search -> sort (org chart order) -> paginate
        $positions = OfficerPosition::query()->withCount('assignments')
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('is_active', $s === 'active'))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$s}%")
                ->orWhere('responsibilities', 'like', "%{$s}%")
                ->orWhere('eligibility', 'like', "%{$s}%")))
            ->orderBy('sort_order')->orderBy('title')
            ->paginate(Setting::perPage())->withQueryString();

        return view('adviser.positions', [
            'positions' => $positions,
            'filters' => $filters,
            'stats' => [
                'Positions' => OfficerPosition::count(),
                'Active' => OfficerPosition::where('is_active', true)->count(),
                'Total Seats' => (int) OfficerPosition::where('is_active', true)->sum('max_holders'),
                'Without Duties Listed' => OfficerPosition::where(fn ($q) => $q->whereNull('responsibilities')->orWhere('responsibilities', ''))->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $position = OfficerPosition::create($this->validated($request));
        ActivityLog::record('Officers', "Added position \"{$position->title}\"");

        return back()->with('success', 'Position added.');
    }

    public function update(Request $request, OfficerPosition $position)
    {
        $position->update($this->validated($request, $position));
        ActivityLog::record('Officers', "Updated position \"{$position->title}\"");

        return back()->with('success', 'Position updated.');
    }

    public function destroy(OfficerPosition $position)
    {
        if ($position->assignments()->exists()) {
            return back()->withErrors(['position' => 'This position has assignment history. Mark it inactive instead of deleting it.']);
        }

        $position->delete();
        ActivityLog::record('Officers', "Deleted position \"{$position->title}\"");

        return back()->with('success', 'Position deleted.');
    }

    private function validated(Request $request, ?OfficerPosition $position = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100', Rule::unique('officer_positions', 'title')->ignore($position?->id)],
            'sort_order' => ['required', 'integer', 'min:1', 'max:999'],
            'system_role' => ['required', Rule::in(OfficerPosition::SYSTEM_ROLES)],
            'max_holders' => ['required', 'integer', 'min:1', 'max:50'],
            'responsibilities' => ['nullable', 'string', 'max:3000'],
            'eligibility' => ['nullable', 'string', 'max:3000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
