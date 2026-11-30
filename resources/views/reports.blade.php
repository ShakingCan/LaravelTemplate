@extends('layouts.org')
@section('title', 'Reports')

@section('content')
    <div class="page-header">
        <div>
            <span class="term-pill">ANALYTICS &amp; EXPORTS</span>
            <h1 class="page-title">Reports</h1>
            <p class="page-subtitle">Generate a snapshot of your records and export it as CSV.</p>
        </div>
    </div>

    @include('partials.stats')

    <details class="panel">
        <summary class="btn btn-primary">+ Generate Report</summary>
        <form class="form-box" action="{{ route('reports.store') }}" method="POST">
            @csrf
            <label class="field">Title <input type="text" name="title" value="{{ old('title') }}" required></label>
            <label class="field">Type
                <select name="type">
                    @foreach (\App\Models\Report::TYPES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Records created from <input type="date" name="date_from"></label>
            <label class="field">Records created until <input type="date" name="date_to"></label>
            <button type="submit" class="btn btn-primary">Generate</button>
        </form>
    </details>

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

    @if ($selected)
        <section class="table-card">
            <h2 class="card-title">Preview: {{ $selected->title }}</h2>
            <table>
                <thead><tr>@foreach ($selected->data['columns'] as $column)<th>{{ $column }}</th>@endforeach</tr></thead>
                <tbody>
                    @forelse ($selected->data['rows'] as $row)
                        <tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>
                    @empty
                        <tr><td colspan="{{ count($selected->data['columns']) }}" class="empty-state">No records matched.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endif
@endsection
