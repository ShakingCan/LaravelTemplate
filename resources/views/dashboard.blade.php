

@extends('layouts.org')
@section('title', 'Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <span class="term-pill">OVERVIEW</span>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Welcome back, {{ auth()->user()->name }}.</p>
        </div>
        <div class="header-actions">
            <a class="btn" href="{{ route('announcements.index') }}">Manage Announcements</a>
            <a class="btn" href="{{ route('documents.index') }}">Manage Documents</a>
            @if (Route::has('activity-logs.index'))
                <a class="btn" href="{{ route('activity-logs.index') }}">Full Activity Log</a>
            @endif
        </div>
    </div>

    @include('partials.stats', ['stats' => [
        'Total Members' => $totalMembers,
        'Officers & Leads' => $totalOfficers,
        'Documents' => $totalDocuments,
        'Live Announcements' => $liveAnnouncements,
    ]])

    <div class="two-col">
        <section class="table-card">
            <div class="card-head">
                <h2 class="card-title">Latest Announcements</h2>
                <a class="btn btn-sm" href="{{ route('announcements.index') }}">View All</a>
            </div>
            <table><tbody>
                @forelse ($announcements as $a)
                    <tr><td>
                        <strong>{{ $a->title }}</strong> @if ($a->is_pinned)<span class="term-pill">PINNED</span>@endif
                        <div class="muted">{{ \Illuminate\Support\Str::limit($a->body, 120) }}</div>
                    </td></tr>
                @empty
                    <tr><td class="empty-state">No live announcements.</td></tr>
                @endforelse
            </tbody></table>
        </section>

        <section class="table-card">
            <div class="card-head">
                <h2 class="card-title">Recent Documents</h2>
                <a class="btn btn-sm" href="{{ route('documents.index') }}">View All</a>
            </div>
            <table><tbody>
                @forelse ($documents as $d)
                    <tr>
                        <td><strong>{{ $d->title }}</strong><div class="muted">{{ $d->category }} · {{ $d->created_at->diffForHumans() }}</div></td>
                        <td><a class="btn" href="{{ route('documents.download', $d) }}">Download</a></td>
                    </tr>
                @empty
                    <tr><td class="empty-state">No documents yet.</td></tr>
                @endforelse
            </tbody></table>
        </section>
    </div>

    <section class="table-card">
        <div class="card-head">
            <h2 class="card-title">Recent Activity</h2>
            @if (Route::has('activity-logs.index'))
                <a class="btn btn-sm" href="{{ route('activity-logs.index') }}">View Archive</a>
            @endif
        </div>
        <table>
            <thead><tr><th>Module</th><th>Activity</th><th>By</th><th>When</th></tr></thead>
            <tbody>
                @forelse ($activities as $log)
                    <tr>
                        <td>{{ $log->module }}</td>
                        <td>{{ $log->description }}</td>
                        <td>{{ $log->user->name ?? 'System' }}</td>
                        <td>{{ $log->created_at->diffForHumans() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-state">No activity yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection