@extends('layouts.org')
@section('title', 'Announcements')

@section('content')
    <div class="page-header">
        <div>
            <span class="term-pill">BULLETIN BOARD</span>
            <h1 class="page-title">Announcements</h1>
            <p class="page-subtitle">News and notices for the organization.</p>
        </div>
    </div>

    @include('partials.stats')

    @can('manage-org')
        <details class="panel">
            <summary class="btn btn-primary">+ New Announcement</summary>
            <form class="form-box" action="{{ route('announcements.store') }}" method="POST">
                @csrf
                @include('partials.announcement-fields', ['announcement' => null])
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </details>
    @endcan

    <section class="filter-card">
        <form class="filter-row" action="{{ route('announcements.index') }}" method="GET">
            <input type="text" name="search" class="filter-search" placeholder="Search announcements..." value="{{ $filters['search'] ?? '' }}">
            @can('manage-org')
                <select name="status" class="filter-select" aria-label="Status">
                    <option value="">Status: All</option>
                    <option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option>
                    <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
                </select>
            @endcan
            <button type="submit" class="btn">Search</button>
        </form>
    </section>

    <section class="table-card">
        <table>
            <thead><tr><th>Announcement</th><th>Audience</th><th>Status</th><th>Schedule</th>@can('manage-org')<th>Actions</th>@endcan</tr></thead>
            <tbody>
                @forelse ($announcements as $announcement)
                    <tr>
                        <td>
                            <strong>{{ $announcement->title }}</strong> @if ($announcement->is_pinned)<span class="term-pill">PINNED</span>@endif
                            <div class="muted">{!! nl2br(e($announcement->body)) !!}</div>
                        </td>
                        <td>{{ $announcement->audience === 'all' ? 'All members' : 'Officers' }}</td>
                        <td>{{ ucfirst($announcement->status) }}</td>
                        <td>
                            {{ $announcement->publish_at?->format('M d, Y h:i A') ?? '—' }}
                            @if ($announcement->expires_at)<div class="muted">Until {{ $announcement->expires_at->format('M d, Y h:i A') }}</div>@endif
                        </td>
                        @can('manage-org')
                            <td>
                                <div class="actions">
                                    <form action="{{ route('announcements.pin', $announcement) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn">{{ $announcement->is_pinned ? 'Unpin' : 'Pin' }}</button>
                                    </form>
                                    <details>
                                        <summary class="btn">Edit</summary>
                                        <form class="form-box" action="{{ route('announcements.update', $announcement) }}" method="POST">
                                            @csrf @method('PUT')
                                            @include('partials.announcement-fields')
                                            <button type="submit" class="btn btn-primary">Update</button>
                                        </form>
                                    </details>
                                    <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Delete this announcement?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-state">No announcements found.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('partials.pagination', ['items' => $announcements])
    </section>
@endsection
