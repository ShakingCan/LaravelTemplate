@extends('layouts.org')
@section('title', 'Finance Review')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">ADVISER</span>
            <h1 class="page-title">Finance Review</h1>
            <p class="page-subtitle">All inflows and outflows. Entries the president has validated wait here for your final validation. Totals count validated entries only.</p>
        </div>
    </div>

    @include('partials.stats')

    <section class="filter-card">
        <form class="filter-row" action="{{ route('adviser.finance.index') }}" method="GET">
            <input type="text" name="search" class="filter-search" placeholder="Search description or recorder..." value="{{ $filters['search'] ?? '' }}">
            <select name="term" class="filter-select" aria-label="Term">
                <option value="" @selected(! $termId)>All terms</option>
                @foreach ($terms as $t)
                    <option value="{{ $t->id }}" @selected($termId === $t->id)>{{ $t->label }}{{ $t->is_active ? ' (active)' : '' }}</option>
                @endforeach
            </select>
            <select name="status" class="filter-select" aria-label="Status">
                <option value="">Status: All</option>
                @foreach (\App\Models\FinancialEntry::STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="type" class="filter-select" aria-label="Type">
                <option value="">Type: All</option>
                <option value="inflow" @selected(($filters['type'] ?? '') === 'inflow')>Inflow</option>
                <option value="outflow" @selected(($filters['type'] ?? '') === 'outflow')>Outflow</option>
            </select>
            <input type="date" name="from" class="filter-select" aria-label="From date" value="{{ $filters['from'] ?? '' }}">
            <input type="date" name="to" class="filter-select" aria-label="To date" value="{{ $filters['to'] ?? '' }}">
            <button type="submit" class="btn">Filter</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead><tr><th>Date</th><th>Description</th><th>Type</th><th class="num">Amount</th><th>Recorded by</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($entries as $entry)
                    <tr>
                        <td class="nowrap">{{ $entry->entry_date->format('M d, Y') }}</td>
                        <td>{{ $entry->description }}@if ($entry->status === 'rejected' && $entry->rejection_reason)<div class="muted out">Rejected: {{ $entry->rejection_reason }}</div>@endif</td>
                        <td class="{{ $entry->type === 'inflow' ? 'in' : 'out' }}">{{ ucfirst($entry->type) }}</td>
                        <td class="num">{{ number_format($entry->amount, 2) }}</td>
                        <td>{{ $entry->recorder->name ?? '—' }}</td>
                        <td>
                            @php($tone = ['validated' => 'badge-success', 'president_validated' => 'badge-warning', 'rejected' => 'badge-danger'][$entry->status] ?? '')
                            <span class="badge {{ $tone }}">{{ \App\Models\FinancialEntry::STATUS_LABELS[$entry->status] ?? $entry->status }}</span>
                        </td>
                        <td>
                            @if ($entry->status === 'president_validated')
                                <div class="actions">
                                    <form action="{{ route('adviser.finance.approve', $entry) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-primary">Validate</button>
                                    </form>
                                    <form class="reason" action="{{ route('adviser.finance.reject', $entry) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="text" name="rejection_reason" placeholder="Reason for rejecting" maxlength="500" required>
                                        <button type="submit" class="btn btn-danger">Reject</button>
                                    </form>
                                </div>
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-state">No entries match these filters.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $entries])
    </section>
@endsection
