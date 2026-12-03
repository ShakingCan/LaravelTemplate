@extends('layouts.org')
@section('title', 'Reports')

@section('content')
    <div class="page-header" style="display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div>
            <span class="term-pill">ANALYTICS &amp; EXPORTS</span>
            <h1 class="page-title">Reports</h1>
            <p class="page-subtitle">Generate a snapshot of your records and export it as CSV.</p>
        </div>

        <div>
            <a class="btn btn-primary" href="{{ route('reports.create') }}">+ Generate Report</a>
        </div>
    </div>

    @include('partials.stats')

    <section class="filter-card">
        <form class="filter-row" action="{{ route('reports.index') }}" method="GET">
            <select name="type" class="filter-select" aria-label="Report type">
                <option value="">Type: All</option>
                @foreach (\App\Models\Report::TYPES as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['type'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead><tr><th>Report</th><th>Type</th><th>Rows</th><th>Generated</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td><strong>{{ $report->title }}</strong>
                            <div class="muted">{{ $report->date_from?->format('M d, Y') ?? 'Start' }} to {{ $report->date_to?->format('M d, Y') ?? 'date generated' }}</div></td>
                        <td>{{ \App\Models\Report::TYPES[$report->type] ?? $report->type }}</td>
                        <td>{{ $report->row_count }}</td>
                        <td>{{ $report->created_at->format('M d, Y') }}<div class="muted">{{ $report->generator->name ?? 'Unknown' }}</div></td>
                        <td>
                            <div class="actions">
                                <a class="btn" href="{{ route('reports.show', $report) }}">View</a>
                                <a class="btn" href="{{ route('reports.export', $report) }}">Export CSV</a>
                                <form action="{{ route('reports.destroy', $report) }}" method="POST" onsubmit="return confirm('Delete this report?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">No reports generated yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $reports])
    </section>
@endsection