@extends('layouts.org')
@section('title', 'Import Preview')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/adviser.css') }}">

    <div class="page-header">
        <div>
            <span class="term-pill">PREVIEW — NOTHING SAVED YET</span>
            <h1 class="page-title">Review Import</h1>
            <p class="page-subtitle">Check the result below. Rows with problems are skipped; the rest are applied when you confirm.</p>
        </div>
    </div>

    @include('partials.stats', ['stats' => [
        'New Students' => $counts['create'],
        'Updates' => $counts['update'],
        'Rows With Problems' => $counts['error'],
        'Total Rows' => array_sum($counts),
    ]])

    <div class="actions" style="margin-bottom:20px;">
        @if ($counts['create'] + $counts['update'] > 0)
            <form action="{{ route('adviser.students.import.commit') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <button type="submit" class="btn btn-primary">Import {{ $counts['create'] + $counts['update'] }} valid row(s)</button>
            </form>
        @endif
        <a class="btn" href="{{ route('adviser.students.index') }}">Cancel</a>
    </div>

    <section class="table-card">
        <table>
            <thead><tr><th>Row</th><th>Result</th><th>Name</th><th>Email</th><th>Student ID</th><th>Program</th><th>Status</th><th>Problems</th></tr></thead>
            <tbody>
                @foreach ($rows as $line => $row)
                    <tr>
                        <td>{{ $line }}</td>
                        <td>
                            @if ($row['action'] === 'create')<span class="badge badge-success">New</span>
                            @elseif ($row['action'] === 'update')<span class="badge badge-info">Update</span>
                            @else<span class="badge badge-danger">Skipped</span>@endif
                        </td>
                        <td>{{ $row['data']['name'] }}</td>
                        <td>{{ $row['data']['email'] }}</td>
                        <td>{{ $row['data']['student_number'] }}</td>
                        <td>{{ $row['data']['course_year'] }} {{ $row['data']['section'] }}</td>
                        <td>{{ $row['data']['student_status'] }}</td>
                        <td>@foreach ($row['errors'] as $error)<div class="out">{{ $error }}</div>@endforeach</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>
@endsection
