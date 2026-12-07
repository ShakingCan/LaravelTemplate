@extends('layouts.student')
@section('title', 'Announcements')

@push('styles')
<style>
    .student-ann-header {
        margin-bottom: 24px;
    }

    .filter-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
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

    .filter-search-input:focus {
        outline: none;
        border-color: #2563eb;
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
        padding: 22px 24px;
        display: grid;
        grid-template-columns: minmax(0, 1.7fr) minmax(220px, 1fr);
        gap: 20px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .featured-meta-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 16px 18px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 14px;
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
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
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

    .ann-title {
        font-size: 16px;
        font-weight: 700;
        color: #111827;
        margin: 0 0 6px;
    }

    .ann-excerpt {
        font-size: 13px;
        color: #4b5563;
        line-height: 1.55;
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
        font-size: 12px;
        color: #6b7280;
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
@endpush

@section('content')
    @php
        $currentStatus = $filters['status'] ?? request('status');
        $currentSearch = $filters['search'] ?? request('search');
        $routeName = \Illuminate\Support\Facades\Route::has('student.announcements.index')
            ? 'student.announcements.index'
            : 'student.announcements';
    @endphp

    <div class="page-header student-ann-header">
        <div>
            <span class="term-pill">STUDENT BULLETIN</span>
            <h1 class="page-title">Announcements</h1>
            <p class="page-subtitle">Official notices, reminders, and updates for students.</p>
        </div>
    </div>

    @if (!empty($stats))
        @include('partials.stats')
    @endif

    <section class="filter-card" aria-label="Filter announcements">
        <form action="{{ route($routeName) }}" method="GET">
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
                <a href="{{ route($routeName, array_filter(['search' => $currentSearch])) }}"
                   @class(['filter-pill', 'active' => empty($currentStatus)])>
                    All Notices
                </a>
                <a href="{{ route($routeName, array_filter(['status' => 'published', 'search' => $currentSearch])) }}"
                   @class(['filter-pill', 'active' => $currentStatus === 'published'])>
                    Published
                </a>
                <a href="{{ route($routeName, array_filter(['status' => 'pinned', 'search' => $currentSearch])) }}"
                   @class(['filter-pill', 'active' => $currentStatus === 'pinned'])>
                    Pinned
                </a>
            </div>
        </form>
    </section>

    @if (!empty($featuredAnnouncement))
        <section class="featured-card" aria-label="Featured announcement">
            <div style="display: flex; flex-direction: column; justify-content: space-between; gap: 14px;">
                <div>
                    <span @class(['ann-badge', 'pinned' => !empty($featuredAnnouncement->is_pinned)])>
                        {{ !empty($featuredAnnouncement->is_pinned) ? 'PINNED NOTICE' : 'LATEST NOTICE' }}
                        @if (!empty($featuredAnnouncement->status))
                            &bull; {{ strtoupper($featuredAnnouncement->status) }}
                        @endif
                    </span>
                    <h2 style="font-size: 20px; font-weight: 700; margin: 0 0 8px; color: #111827;">
                        {{ $featuredAnnouncement->title }}
                    </h2>
                    <div style="font-size: 13px; color: #4b5563; line-height: 1.55; margin: 0 0 14px;">
                        {!! nl2br(e($featuredAnnouncement->body)) !!}
                    </div>
                    <div class="ann-details">
                        <div><strong>Audience:</strong> {{ ($featuredAnnouncement->audience ?? 'all') === 'all' ? 'All members' : ucfirst($featuredAnnouncement->audience) }}</div>
                        <div><strong>Published:</strong> {{ optional($featuredAnnouncement->publish_at)->format('M d, Y h:i A') ?? '—' }}</div>
                        @if (!empty($featuredAnnouncement->expires_at))
                            <div style="color: #6b7280;">Until {{ optional($featuredAnnouncement->expires_at)->format('M d, Y h:i A') }}</div>
                        @endif
                    </div>
                </div>

                <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 12px; color: #6b7280;">
                    <span>ANN-{{ str_pad($featuredAnnouncement->id, 4, '0', STR_PAD_LEFT) }}</span>
                    <span>View Only</span>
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
                    <div style="font-size: 12px; color: #6b7280;">
                        {{ ($featuredAnnouncement->audience ?? 'all') === 'all' ? 'All members' : ucfirst($featuredAnnouncement->audience) }}
                    </div>
                </div>
            </div>
        </section>
    @endif

    <section class="ann-grid" aria-label="Announcements list">
        @forelse ($announcements as $announcement)
            <article class="ann-card">
                <div>
                    <span @class([
                        'ann-badge',
                        'pinned' => !empty($announcement->is_pinned),
                    ])>
                        {{ ucfirst($announcement->status ?? 'Published') }} &bull; {{ !empty($announcement->is_pinned) ? 'Pinned' : (($announcement->audience ?? 'all') === 'all' ? 'All members' : ucfirst($announcement->audience)) }}
                    </span>

                    <h3 class="ann-title">{{ $announcement->title }}</h3>
                    <div class="ann-excerpt">{!! nl2br(e($announcement->body)) !!}</div>

                    <div class="ann-details">
                        <div><strong>Audience:</strong> {{ ($announcement->audience ?? 'all') === 'all' ? 'All members' : ucfirst($announcement->audience) }}</div>
                        <div><strong>Schedule:</strong> {{ optional($announcement->publish_at)->format('M d, Y h:i A') ?? '—' }}</div>
                        @if (!empty($announcement->expires_at))
                            <div style="color: #6b7280;">Until {{ optional($announcement->expires_at)->format('M d, Y h:i A') }}</div>
                        @endif
                    </div>
                </div>

                <div class="ann-footer">
                    <span>
                        {{ optional($announcement->publish_at)->diffForHumans() ?? optional($announcement->created_at)->diffForHumans() }}
                    </span>
                    <span>View Only</span>
                </div>
            </article>
        @empty
            <div class="empty-state" style="grid-column: 1 / -1;">
                No announcements found matching your current filter.
            </div>
        @endforelse
    </section>

    @if ($announcements instanceof \Illuminate\Pagination\AbstractPaginator && $announcements->hasPages())
        <div class="announcements-pagination">
            {{ $announcements->links() }}
        </div>
    @elseif (is_object($announcements) && method_exists($announcements, 'links'))
        <div class="announcements-pagination">
            @include('partials.pagination', ['items' => $announcements])
        </div>
    @endif
@endsection