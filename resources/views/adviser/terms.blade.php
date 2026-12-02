@extends('layouts.org')
@section('title', 'Academic Terms')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">ADVISER</span>
            <h1 class="page-title">Academic Terms</h1>
            <p class="page-subtitle">Define academic years, terms and their date ranges. The active term scopes officers and finances.</p>
        </div>
    </div>

    @include('partials.stats')

    <details class="panel">
        <summary class="btn btn-primary">+ Add Term</summary>
        <form class="form-box" action="{{ route('adviser.terms.store') }}" method="POST">
            @csrf
            @include('adviser._term-fields', ['term' => null])
            <button type="submit" class="btn btn-primary">Save Term</button>
        </form>
    </details>

    <section class="filter-card">
        <form class="filter-row" action="{{ route('adviser.terms.index') }}" method="GET">
            <select name="year" class="filter-select" aria-label="Academic year">
                <option value="">Academic year: All</option>
                @foreach ($years as $year)
                    <option value="{{ $year }}" @selected(($filters['year'] ?? '') === $year)>{{ $year }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>
    </section>

    @forelse ($groups as $year => $terms)
        <h2 class="group-title">A.Y. {{ $year }}</h2>
        <section class="table-card">
            <table>
                <thead><tr><th>Term</th><th>Dates</th><th>Status</th><th>Records</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($terms as $term)
                        <tr>
                            <td><strong>{{ $term->name }}</strong></td>
                            <td class="nowrap">{{ $term->starts_on->format('M d, Y') }} – {{ $term->ends_on->format('M d, Y') }}</td>
                            <td>
                                @if ($term->is_active)<span class="badge badge-success">Active</span>
                                @elseif ($term->ends_on->isPast())<span class="badge">Ended</span>
                                @else<span class="badge badge-info">Upcoming</span>@endif
                            </td>
                            <td class="muted">{{ $term->officer_assignments_count }} officer(s) · {{ $term->financial_entries_count }} finance entr{{ $term->financial_entries_count === 1 ? 'y' : 'ies' }}</td>
                            <td>
                                <div class="actions">
                                    @unless ($term->is_active)
                                        <form action="{{ route('adviser.terms.activate', $term) }}" method="POST" onsubmit="return confirm('Make this the active term? Officer roles will follow its assignments.')">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="btn">Make Active</button>
                                        </form>
                                    @endunless
                                    <details>
                                        <summary class="btn">Edit</summary>
                                        <form class="form-box" action="{{ route('adviser.terms.update', $term) }}" method="POST">
                                            @csrf @method('PUT')
                                            @include('adviser._term-fields')
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </form>
                                    </details>
                                    <form action="{{ route('adviser.terms.destroy', $term) }}" method="POST" onsubmit="return confirm('Delete this term?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    @empty
        <section class="table-card"><div class="empty-state">No terms yet. Add your first academic term above.</div></section>
    @endforelse
@endsection
