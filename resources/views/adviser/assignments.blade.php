@extends('layouts.org')
@section('title', 'Officer Assignments')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">{{ $selectedTerm ? strtoupper($selectedTerm->label) : 'NO TERM' }}</span>
            <h1 class="page-title">Officer Assignments</h1>
            <p class="page-subtitle">Assign students to positions per term. Past terms stay on record as the officer archive.</p>
        </div>
    </div>

    @include('partials.stats')

    @if (! $selectedTerm)
        <section class="table-card"><div class="empty-state">Create an academic term first.
            <a href="{{ route('adviser.terms.index') }}">Go to Academic Terms</a></div></section>
    @else
        <details class="panel">
            <summary class="btn btn-primary">+ Assign Officer</summary>
            <form class="form-box" action="{{ route('adviser.assignments.store') }}" method="POST">
                @csrf
                <label class="field">Student
                    <select name="user_id" required>
                        <option value="">Choose a student…</option>
                        @foreach ($candidates as $c)
                            <option value="{{ $c->user_id }}" @selected((int) old('user_id') === $c->user_id)>{{ $c->name }}{{ $c->student_number ? ' — ' . $c->student_number : '' }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Position
                    <select name="officer_position_id" required>
                        @foreach ($positions->where('is_active', true) as $p)
                            <option value="{{ $p->id }}">{{ $p->title }} ({{ $filled[$p->id] ?? 0 }}/{{ $p->max_holders }})</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Term
                    <select name="academic_term_id" required>
                        @foreach ($terms as $t)
                            <option value="{{ $t->id }}" @selected($t->id === $selectedTerm->id)>{{ $t->label }}{{ $t->is_active ? ' (active)' : '' }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Notes (optional)
                    <input type="text" name="notes" maxlength="255">
                </label>
                <button type="submit" class="btn btn-primary">Assign</button>
            </form>
        </details>

        <section class="filter-card">
            <form class="filter-row" action="{{ route('adviser.assignments.index') }}" method="GET">
                <input type="text" name="search" class="filter-search" placeholder="Search officer or position..." value="{{ $filters['search'] ?? '' }}">
                <select name="term" class="filter-select" aria-label="Term">
                    @foreach ($terms as $t)
                        <option value="{{ $t->id }}" @selected($t->id === $selectedTerm->id)>{{ $t->label }}{{ $t->is_active ? ' (active)' : '' }}</option>
                    @endforeach
                </select>
                <select name="position" class="filter-select" aria-label="Position">
                    <option value="">Position: All</option>
                    @foreach ($positions as $p)
                        <option value="{{ $p->id }}" @selected((int) ($filters['position'] ?? 0) === $p->id)>{{ $p->title }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn">Search</button>
            </form>
        </section>

        <section class="table-card">
            <table>
                <thead><tr><th>Position</th><th>Officer</th><th>Program</th><th>Assigned</th><th>Actions</th></tr></thead>
                <tbody>
                    @forelse ($assignments as $a)
                        <tr>
                            <td><span class="pos">{{ $a->position->title }}</span></td>
                            <td>{{ $a->user->name }}<div class="muted">{{ $a->user->email }}</div></td>
                            <td>{{ $a->user->memberProfile?->course_year ?? '—' }} {{ $a->user->memberProfile?->section ? '- ' . $a->user->memberProfile->section : '' }}</td>
                            <td>{{ $a->created_at->format('M d, Y') }}<div class="muted">by {{ $a->assigner->name ?? 'Unknown' }}{{ $a->notes ? ' · ' . $a->notes : '' }}</div></td>
                            <td>
                                <form action="{{ route('adviser.assignments.destroy', $a) }}" method="POST" onsubmit="return confirm('Remove this assignment?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">No assignments for this term yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @include('partials.pagination', ['items' => $assignments])
        </section>

        @if ($vacancies->isNotEmpty())
            <section class="table-card">
                <h2 class="card-title">Vacant Positions — {{ $selectedTerm->label }}</h2>
                @foreach ($vacancies as $v)
                    <div class="row-link"><span><strong>{{ $v->title }}</strong></span><span class="muted">{{ $filled[$v->id] ?? 0 }} of {{ $v->max_holders }} filled</span></div>
                @endforeach
            </section>
        @endif
    @endif
@endsection
