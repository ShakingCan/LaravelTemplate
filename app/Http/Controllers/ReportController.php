<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\MemberProfile;
use App\Models\Report;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return $this->page($request);
    }

    //old show method
    //public function show(Request $request, Report $report)
   // {
   //     return $this->page($request, $report);
 //   }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Report::TYPES))],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', Rule::when($request->filled('date_from'), 'after_or_equal:date_from')],
        ]);

        $snapshot = $this->build($data['type'], $data['date_from'] ?? null, $data['date_to'] ?? null);

        $report = Report::create($data + [
            'generated_by' => $request->user()->id,
            'row_count' => count($snapshot['rows']),
            'data' => $snapshot,
        ]);
        ActivityLog::record('Reports', "Generated \"{$report->title}\"");

        return redirect()->route('reports.show', $report)->with('success', 'Report generated.');
    }

    public function export(Report $report)
    {
        // Stops spreadsheet apps from running cell text as a formula.
        $safe = fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v;

        return response()->streamDownload(function () use ($report, $safe) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $report->data['columns']);
            foreach ($report->data['rows'] as $row) {
                fputcsv($out, array_map($safe, $row));
            }
            fclose($out);
        }, "report-{$report->id}-{$report->type}.csv", ['Content-Type' => 'text/csv']);
    }

    public function destroy(Report $report)
    {
        $report->delete();
        ActivityLog::record('Reports', "Deleted \"{$report->title}\"");

        return redirect()->route('reports.index')->with('success', 'Report deleted.');
    }

    private function page(Request $request, ?Report $selected = null)
    {
        $filters = $request->validate(['type' => ['nullable', Rule::in(array_keys(Report::TYPES))]]);

        return view('reports', [
            'reports' => Report::with('generator')
                ->when($filters['type'] ?? null, fn ($q, $t) => $q->where('type', $t))
                ->latest()->orderByDesc('id')
                ->paginate(Setting::perPage())->withQueryString(),
            'selected' => $selected,
            'filters' => $filters,
            'stats' => [
                'Saved Reports' => Report::count(),
                'This Month' => Report::where('created_at', '>=', now()->startOfMonth())->count(),
                'Member Records' => MemberProfile::count(),
                'Documents' => Document::count(),
            ],
        ]);
    }

    /** Returns ['columns' => [...], 'rows' => [[...]]] */
    private function build(string $type, ?string $from, ?string $to): array
    {
        $query = match ($type) {
            'members' => MemberProfile::with('user')->orderBy('course_year')->orderBy('section'),
            'documents' => Document::with('uploader')->orderBy('category')->orderBy('title'),
            'announcements' => Announcement::with('author')->latest(),
        };

        $query->when($from, fn ($q) => $q->whereDate('created_at', '>=', $from))
              ->when($to, fn ($q) => $q->whereDate('created_at', '<=', $to));

        [$columns, $map] = match ($type) {
            'members' => [
                ['Name', 'Email', 'Student ID', 'Program/Year', 'Section', 'Role'],
                fn ($p) => [$p->user->name ?? '', $p->user->email ?? '', $p->student_number,
                    $p->course_year, $p->section, $p->roles ?? 'Member'],
            ],
            'documents' => [
                ['Title', 'Category', 'Visibility', 'Uploaded By', 'Date'],
                fn ($d) => [$d->title, $d->category, $d->visibility, $d->uploader->name ?? '',
                    $d->created_at->toDateString()],
            ],
            'announcements' => [
                ['Title', 'Audience', 'Status', 'Author', 'Created'],
                fn ($a) => [$a->title, $a->audience, $a->status, $a->author->name ?? '',
                    $a->created_at->toDateString()],
            ],
        };

        return ['columns' => $columns, 'rows' => $query->get()->map($map)->all()];
    }

        public function create()
        {
            return view('reports.create');
        }

        public function show(Report $report)
        {
            return view('reports.show', compact('report'));
        }



}

