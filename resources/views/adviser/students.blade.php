@extends('layouts.org')
@section('title', 'Student Records')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">ADVISER</span>
            <h1 class="page-title">Student Records</h1>
            <p class="page-subtitle">Edit any student's record, or batch import and update records from a CSV file.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('adviser.students.template') }}" class="btn">Download CSV Template</a>
        </div>
    </div>

    @include('partials.stats')

    <details class="panel">
        <summary class="btn btn-primary">Import / Update from CSV</summary>
        <form class="form-box" action="{{ route('adviser.students.import.preview') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <p class="muted">Required columns: name, email, student_number. Optional: course_year, section, contact_number, birthdate (YYYY-MM-DD), student_status. Rows are matched by student number. Blank cells never erase existing data. You will see a preview before anything is saved.</p>
            <label class="field">CSV file (max 2 MB, 2000 rows)
                <input type="file" name="file" accept=".csv,text/csv,text/plain" required>
            </label>
            <button type="submit" class="btn btn-primary">Preview Import</button>
        </form>
    </details>

    <section class="filter-card">
        <form class="filter-row" action="{{ route('adviser.students.index') }}" method="GET">
            <input type="text" name="search" class="filter-search" placeholder="Search name, email, student ID, program or section..." value="{{ $filters['search'] ?? '' }}">
            <select name="status" class="filter-select" aria-label="Status">
                <option value="">Status: All</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s }}" @selected(($filters['status'] ?? '') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <select name="program" class="filter-select" aria-label="Program">
                <option value="">Program: All</option>
                @foreach ($programs as $p)
                    <option value="{{ $p }}" @selected(($filters['program'] ?? '') === $p)>{{ $p }}</option>
                @endforeach
            </select>
            <select name="sort" class="filter-select" aria-label="Sort">
                @foreach (['name' => 'Name A–Z', 'student_number' => 'Student ID', 'status' => 'Status', 'newest' => 'Newest'] as $key => $label)
                    <option value="{{ $key }}" @selected(($filters['sort'] ?? 'name') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn">Search</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead><tr><th>Student</th><th>Student ID</th><th>Program &amp; Section</th><th>Position</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @forelse ($students as $student)
                    <tr>
                        <td>{{ $student->user->name ?? 'Unknown' }}<div class="muted">{{ $student->user->email ?? '' }}</div></td>
                        <td>{{ $student->student_number ?? '—' }}</td>
                        <td>{{ $student->course_year ?? '—' }}{{ $student->section ? ' - ' . $student->section : '' }}</td>
                        <td>{{ $student->roles ?? 'Student' }}</td>
                        <td>
                            @php($tone = ['Regular' => 'badge-success', 'Irregular' => 'badge-warning', 'Dropped' => 'badge-danger', 'Alumni' => 'badge-info'][$student->student_status] ?? '')
                            <span class="badge {{ $tone }}">{{ $student->student_status ?? 'Not set' }}</span>
                        </td>
                        <td>
                            <div class="actions">
                                <a class="btn" href="{{ route('members.show', $student->id) }}">View</a>
                                <details>
                                    <summary class="btn">Edit</summary>
                                    <form class="form-box" action="{{ route('adviser.students.update', $student) }}" method="POST">
                                        @csrf @method('PUT')
                                        @include('adviser._student-fields')
                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </form>
                                </details>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-state">No student records found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $students])
    </section>
@endsection
