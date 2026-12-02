@extends('layouts.org')
@section('title', 'Officer Positions')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">ADVISER</span>
            <h1 class="page-title">Officer Positions</h1>
            <p class="page-subtitle">The positions your bylaws define: duties, eligibility and how many seats each has.</p>
        </div>
    </div>

    @include('partials.stats')

    <details class="panel">
        <summary class="btn btn-primary">+ Add Position</summary>
        <form class="form-box" action="{{ route('adviser.positions.store') }}" method="POST">
            @csrf
            @include('adviser._position-fields', ['position' => null])
            <button type="submit" class="btn btn-primary">Save Position</button>
        </form>
    </details>

    <section class="filter-card">
        <form class="filter-row" action="{{ route('adviser.positions.index') }}" method="GET">
            <input type="text" name="search" class="filter-search" placeholder="Search title, duties or eligibility..." value="{{ $filters['search'] ?? '' }}">
            <select name="status" class="filter-select" aria-label="Status">
                <option value="">Status: All</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Active</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Inactive</option>
            </select>
            <button type="submit" class="btn">Search</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead><tr><th>Order</th><th>Position</th><th>Seats</th><th>Grants role</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($positions as $position)
                    <tr>
                        <td>{{ $position->sort_order }}</td>
                        <td>
                            <span class="pos">{{ $position->title }}</span>
                            @if ($position->responsibilities)<div class="muted"><strong>Duties:</strong> {{ \Illuminate\Support\Str::limit($position->responsibilities, 140) }}</div>@endif
                            @if ($position->eligibility)<div class="muted"><strong>Eligibility:</strong> {{ \Illuminate\Support\Str::limit($position->eligibility, 140) }}</div>@endif
                        </td>
                        <td>{{ $position->max_holders }}</td>
                        <td>{{ $position->system_role }}</td>
                        <td><span class="badge {{ $position->is_active ? 'badge-success' : '' }}">{{ $position->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td>
                            <div class="actions">
                                <details>
                                    <summary class="btn">Edit</summary>
                                    <form class="form-box" action="{{ route('adviser.positions.update', $position) }}" method="POST">
                                        @csrf @method('PUT')
                                        @include('adviser._position-fields')
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </form>
                                </details>
                                <form action="{{ route('adviser.positions.destroy', $position) }}" method="POST" onsubmit="return confirm('Delete this position?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">No positions found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $positions])
    </section>
@endsection
