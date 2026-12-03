@extends('layouts.org')
@section('title', 'Activity Log Archive')

@section('content')
    <style>
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .header-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .filter-card {
            padding: 16px 20px;
        }
        .filter-bar-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }
        .filter-search-group {
            display: flex;
            align-items: center;
            gap: 8px;
            flex: 1 1 320px;
            min-width: 240px;
        }
        .filter-search-input {
            flex: 1;
            min-width: 180px;
            padding: 8px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.4;
            background: #ffffff;
            color: #111827;
        }
        .filter-date-group {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #6b7280;
            white-space: nowrap;
            margin-left: auto;
        }
        .filter-date-input {
            padding: 7px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.4;
            background: #ffffff;
            color: #374151;
        }
        .filter-pills {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            align-items: center;
        }
        .filter-pill {
            padding: 5px 12px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            font-size: 13px;
            line-height: 1.3;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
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
        .card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid #e5e7eb;
        }
        .card-head .card-title {
            margin: 0;
            padding: 0;
            border: 0;
            font-size: 15px;
        }
        .pagination-bar {
            padding: 12px 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 13px;
            color: #6b7280;
            background-color: #ffffff;
            border-top: 1px solid #e5e7eb;
        }
        .page-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }
        .page-btn {
            padding: 5px 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            background-color: #ffffff;
            color: #374151;
            font-size: 13px;
            text-decoration: none;
            cursor: pointer;
        }
        .page-btn:hover:not(.disabled):not(.active) {
            background-color: #f9fafb;
        }
        .page-btn.active {
            background-color: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 700;
        }
        .page-btn.disabled {
            opacity: 0.5;
            pointer-events: none;
        }
        @media (max-width: 1024px) {
            .filter-date-group {
                margin-left: 0;
            }
        }
    </style>

    <div class="page-header">
        <div>
            <span class="term-pill">ARCHIVE</span>
            <h1 class="page-title">Activity Log Archive</h1>
            <p class="page-subtitle">Complete history of organization and system activities.</p>
        </div>
        <div class="header-actions">
            <a class="btn" href="{{ route('dashboard') }}">Back to Dashboard</a>
        </div>
    </div>

    @include('partials.stats', ['stats' => $metrics])

    <section class="table-card">
        <div class="filter-card">
            <form method="GET" action="{{ route('activity-logs.index') }}">
                @if (!empty($filters['module']))
                    <input type="hidden" name="module" value="{{ $filters['module'] }}">
                @endif

                <div class="filter-bar-row">
                    <div class="filter-search-group">
                        <input
                            type="text"
                            name="q"
                            value="{{ $filters['q'] ?? '' }}"
                            placeholder="Search activity description, module, or user name..."
                            class="filter-search-input"
                        >
                        <button type="submit" class="btn btn-primary">Search</button>
                    </div>

                    <div class="filter-date-group">
                        <span>From</span>
                        <input type="date" name="from" value="{{ $filters['from'] ?? '' }}" class="filter-date-input">
                        <span>To</span>
                        <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" class="filter-date-input">
                    </div>
                </div>

                <div class="filter-pills">
                    <a
                        href="{{ route('activity-logs.index', array_filter(array_merge($filters, ['module' => null]))) }}"
                        @class(['filter-pill', 'active' => empty($filters['module'])])
                    >
                        All Activity
                    </a>
                    @foreach ($modules as $mod)
                        <a
                            href="{{ route('activity-logs.index', array_filter(array_merge($filters, ['module' => $mod]))) }}"
                            @class(['filter-pill', 'active' => ($filters['module'] ?? '') === $mod])
                        >
                            {{ $mod }}
                        </a>
                    @endforeach
                </div>
            </form>
        </div>
    </section>

    <section class="table-card">
        <div class="card-head">
            <h2 class="card-title">All Recorded Activity ({{ $logs->total() }})</h2>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Module</th>
                    <th>Activity</th>
                    <th>By</th>
                    <th>Visibility</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>
                            <a href="{{ route('activity-logs.index', array_filter(array_merge($filters, ['module' => $log->module]))) }}" style="font-weight: 600; text-decoration: none; color: inherit;">
                                {{ $log->module }}
                            </a>
                        </td>
                        <td>{{ $log->description }}</td>
                        <td>{{ $log->user->name ?? 'System' }}</td>
                        <td>{{ ucfirst($log->visibility ?? 'all') }}</td>
                        <td>
                            <div>{{ $log->created_at->format('M d, Y h:i A') }}</div>
                            <div class="muted">{{ $log->created_at->diffForHumans() }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-state">No matching activity logs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-bar">
            <div>
                @if ($logs->total() > 0)
                    Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ $logs->total() }} results
                    (Page {{ $logs->currentPage() }} of {{ $logs->lastPage() }})
                @else
                    Showing 0 results
                @endif
            </div>

            @if ($logs->hasPages())
                <div class="page-buttons">
                    @if ($logs->onFirstPage())
                        <span class="page-btn disabled">Previous</span>
                    @else
                        <a href="{{ $logs->previousPageUrl() }}" class="page-btn">Previous</a>
                    @endif

                    @foreach ($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                        @if ($page === $logs->currentPage())
                            <span class="page-btn active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}" class="page-btn">Next</a>
                    @else
                        <span class="page-btn disabled">Next</span>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection