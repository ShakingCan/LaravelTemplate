@extends('layouts.org')
@section('title', 'Announcements')

@section('content')
    <style>
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .filter-card {
            padding: 16px 20px;
        }
        .filter-bar-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }
        .filter-search-input {
            flex: 1;
            padding: 9px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 13px;
            background: #ffffff;
            color: #111827;
        }
        .filter-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .filter-pill {
            padding: 5px 13px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
        }
        .filter-pill:hover {
            background: #f9fafb;
        }
        .filter-pill.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }
        .featured-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 20px 24px;
            display: grid;
            grid-template-columns: 1.7fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .featured-meta-box {
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 16px 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .ann-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }
        .ann-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 18px 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }
        .ann-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            background: #eff6ff;
            color: #2563eb;
            margin-bottom: 10px;
        }
        .ann-badge.pinned {
            background: #fef3c7;
            color: #b45309;
        }
        .ann-badge.draft {
            background: #f3f4f6;
            color: #4b5563;
        }
        .ann-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin: 0 0 6px;
        }
        .ann-excerpt {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.5;
            margin: 0 0 12px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .ann-details {
            font-size: 12px;
            color: #374151;
            line-height: 1.65;
        }
        .ann-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding-top: 12px;
            border-top: 1px solid #f3f4f6;
            flex-wrap: wrap;
        }
        .ann-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
        .ann-actions > form {
            margin: 0;
        }
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        .announcements-pagination {
            margin-top: 20px;
        }
        @media (max-width: 1100px) {
            .ann-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .featured-card {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 700px) {
            .ann-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    @php
        $currentStatus = $filters['status'] ?? null;
        $currentSearch = $filters['search'] ?? null;
    @endphp

    <div class="page-header">
        <div>
            <span class="term-pill">BULLETIN BOARD</span>
            <h1 class="page-title">Announcements</h1>
            <p class="page-subtitle">Browse, create, and manage organization announcements.</p>
        </div>

        @can('manage-org')
            <div>
                <a href="{{ route('announcements.create') }}" class="btn btn-primary">+ New Announcement</a>
            </div>
        @endcan
    </div>

    @include('partials.stats')

    <section class="table-card">
        <div class="filter-card">
            <form action="{{ route('announcements.index') }}" method="GET">
                @if ($currentStatus)
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                @endif

                <div class="filter-bar-row">
                    <input
                        type="text"
                        name="search"
                        class="filter-search-input"
                        placeholder="Search announcements..."
                        value="{{ $currentSearch }}"
                    >
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>

                <div class="filter-pills">
                    <a href="{{ route('announcements.index', array_filter(['search' => $currentSearch])) }}"
                       @class(['filter-pill', 'active' => empty($currentStatus)])>
                        All Announcements
                    </a>
                    <a href="{{ route('announcements.index', array_filter(['status' => 'published', 'search' => $currentSearch])) }}"
                       @class(['filter-pill', 'active' => $currentStatus === 'published'])>
                        Published
                    </a>
                    @can('manage-org')
                        <a href="{{ route('announcements.index', array_filter(['status' => 'pinned', 'search' => $currentSearch])) }}"
                           @class(['filter-pill', 'active' => $currentStatus === 'pinned'])>
                            Pinned
                        </a>
                        <a href="{{ route('announcements.index', array_filter(['status' => 'draft', 'search' => $currentSearch])) }}"
                           @class(['filter-pill', 'active' => $currentStatus === 'draft'])>
                            Draft
                        </a>
                    @endcan
                </div>
            </form>
        </div>
    </section>

    @if (!empty($featuredAnnouncement))
        <div class="featured-card">
            <div style="display: flex; flex-direction: column; justify-content: space-between; gap: 14px;">
                <div>
                    <span @class(['ann-badge', 'pinned' => $featuredAnnouncement->is_pinned])>
                        {{ $featuredAnnouncement->is_pinned ? 'PINNED NOTICE' : 'LATEST NOTICE' }} &bull; {{ strtoupper($featuredAnnouncement->status) }}
                    </span>
                    <h2 style="font-size: 20px; font-weight: 700; margin: 0 0 8px; color: #111827;">
                        {{ $featuredAnnouncement->title }}
                    </h2>
                    <div style="font-size: 13px; color: #4b5563; line-height: 1.55; margin: 0 0 14px;">
                        {!! nl2br(e($featuredAnnouncement->body)) !!}
                    </div>
                    <div class="ann-details">
                        <div><strong>Audience:</strong> {{ $featuredAnnouncement->audience === 'all' ? 'All members' : 'Officers' }}</div>
                        <div><strong>Schedule:</strong> {{ $featuredAnnouncement->publish_at?->format('M d, Y h:i A') ?? '—' }}</div>
                        @if ($featuredAnnouncement->expires_at)
                            <div class="muted">Until {{ $featuredAnnouncement->expires_at->format('M d, Y h:i A') }}</div>
                        @endif
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
                    <span class="muted" style="font-size: 12px;">ANN-{{ str_pad($featuredAnnouncement->id, 4, '0', STR_PAD_LEFT) }}</span>
                    @can('manage-org')
                        <a href="{{ route('announcements.edit', $featuredAnnouncement) }}" class="btn btn-sm">Edit Notice</a>
                    @endcan
                </div>
            </div>

            <div class="featured-meta-box">
                <div>
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.04em; color: #6b7280; text-transform: uppercase;">
                        Notice Reference
                    </div>
                    <div style="font-size: 15px; font-weight: 700; color: #111827; margin-top: 2px;">
                        ANN-{{ str_pad($featuredAnnouncement->id, 4, '0', STR_PAD_LEFT) }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 13px; font-weight: 700; color: #111827;">
                        {{ $featuredAnnouncement->author->name ?? 'Committee Head' }}
                    </div>
                    <div class="muted" style="font-size: 12px;">
                        {{ $featuredAnnouncement->audience === 'all' ? 'All members' : 'Officers' }}
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="ann-grid">
        @forelse ($announcements as $announcement)
            <div class="ann-card">
                <div>
                    <span @class([
                        'ann-badge',
                        'pinned' => $announcement->is_pinned,
                        'draft' => $announcement->status === 'draft',
                    ])>
                        {{ ucfirst($announcement->status) }} &bull; {{ $announcement->is_pinned ? 'Pinned' : ($announcement->audience === 'all' ? 'All members' : 'Officers') }}
                    </span>

                    <h3 class="ann-title">{{ $announcement->title }}</h3>
                    <div class="ann-excerpt">{!! nl2br(e($announcement->body)) !!}</div>

                    <div class="ann-details">
                        <div><strong>Audience:</strong> {{ $announcement->audience === 'all' ? 'All members' : 'Officers' }}</div>
                        <div><strong>Schedule:</strong> {{ $announcement->publish_at?->format('M d, Y h:i A') ?? '—' }}</div>
                        @if ($announcement->expires_at)
                            <div class="muted">Until {{ $announcement->expires_at->format('M d, Y h:i A') }}</div>
                        @endif
                    </div>
                </div>

                <div class="ann-footer">
                    <span class="muted" style="font-size: 12px;">
                        {{ $announcement->publish_at?->diffForHumans() ?? $announcement->created_at?->diffForHumans() }}
                    </span>

                    @can('manage-org')
                        <div class="ann-actions">
                            <form action="{{ route('announcements.pin', $announcement) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm">{{ $announcement->is_pinned ? 'Unpin' : 'Pin' }}</button>
                            </form>

                            <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-sm">Edit</a>

                            <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Delete this announcement?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        @empty
            <div class="table-card" style="grid-column: 1 / -1; padding: 32px; text-align: center;">
                <p class="empty-state" style="margin: 0;">No announcements found.</p>
            </div>
        @endforelse
    </div>

    <div class="announcements-pagination">
        @include('partials.pagination', ['items' => $announcements])
    </div>
@endsection