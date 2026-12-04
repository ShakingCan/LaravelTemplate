<?php

namespace App\Http\Controllers\Adviser;

use App\Http\Controllers\Controller;
use App\Models\AcademicTerm;
use App\Models\ActivityLog;
use App\Models\FinancialEntry;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** FR-032 / FR-033 / FR-034: the adviser's view of the ledger and final validation step. */
class FinancialReviewController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'term' => ['nullable', 'integer', 'exists:academic_terms,id'],
            'status' => ['nullable', Rule::in(array_keys(FinancialEntry::STATUS_LABELS))],
            'type' => ['nullable', Rule::in(['inflow', 'outflow'])],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        // No ?term= at all -> the active term. "All terms" sends an empty ?term= -> no term filter.
        $termId = $request->has('term') ? ($filters['term'] ?? null) : AcademicTerm::currentId();

        $scoped = FinancialEntry::query()
            ->when($termId, fn ($q, $t) => $q->where('academic_term_id', $t));

        // Order: term scope -> status -> type -> date range -> search -> newest first -> paginate
        $entries = (clone $scoped)->with(['recorder', 'term'])
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['type'] ?? null, fn ($q, $t) => $q->where('type', $t))
            ->when($filters['from'] ?? null, fn ($q, $d) => $q->whereDate('entry_date', '>=', $d))
            ->when($filters['to'] ?? null, fn ($q, $d) => $q->whereDate('entry_date', '<=', $d))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('description', 'like', "%{$s}%")
                ->orWhereHas('recorder', fn ($r) => $r->where('name', 'like', "%{$s}%"))))
            ->orderByDesc('entry_date')->orderByDesc('id')
            ->paginate(Setting::perPage())->withQueryString();

        // Money totals count validated entries only.
        $totals = (clone $scoped)->where('status', FinancialEntry::VALIDATED)
            ->selectRaw('type, SUM(amount) as total')->groupBy('type')->pluck('total', 'type');
        $inflow = (float) ($totals['inflow'] ?? 0);
        $outflow = (float) ($totals['outflow'] ?? 0);

        return view('adviser.finance', [
            'entries' => $entries,
            'terms' => AcademicTerm::orderByDesc('starts_on')->get(),
            'termId' => $termId,
            'filters' => $filters,
            'stats' => [
                'Validated Balance' => number_format($inflow - $outflow, 2),
                'Validated Inflow' => number_format($inflow, 2),
                'Validated Outflow' => number_format($outflow, 2),
                'Awaiting My Review' => FinancialEntry::awaitingAdviser()->count(),
            ],
        ]);
    }

    public function approve(Request $request, FinancialEntry $entry)
    {
        // Conditional update: only an entry the president already validated, and only once.
        $changed = FinancialEntry::whereKey($entry->id)->awaitingAdviser()->update([
            'status' => FinancialEntry::VALIDATED,
            'adviser_validated_by' => $request->user()->id,
            'adviser_validated_at' => now(),
        ]);

        if (! $changed) {
            return back()->withErrors(['entry' => 'This entry is not waiting for adviser review.']);
        }

        ActivityLog::record('Finance', "Validated {$entry->type} entry \"{$entry->description}\" ({$entry->amount})");

        return back()->with('success', 'Entry validated.');
    }

    public function reject(Request $request, FinancialEntry $entry)
    {
        $data = $request->validate(['rejection_reason' => ['required', 'string', 'max:500']]);

        $changed = FinancialEntry::whereKey($entry->id)->awaitingAdviser()->update([
            'status' => FinancialEntry::REJECTED,
            'rejected_by' => $request->user()->id,
            'rejected_at' => now(),
            'rejection_reason' => $data['rejection_reason'],
        ]);

        if (! $changed) {
            return back()->withErrors(['entry' => 'This entry is not waiting for adviser review.']);
        }

        ActivityLog::record('Finance', "Rejected {$entry->type} entry \"{$entry->description}\"");

        return back()->with('success', 'Entry rejected.');
    }
}
