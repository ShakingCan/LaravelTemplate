@extends('layouts.student')
@section('title', 'Events & Calendar')

@push('styles')
<style> 
.join-toggle-btn {
    border: none;
    border-radius: 6px;
    padding: 6px 14px;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: background-color 0.15s ease;
}

.join-toggle-btn.is-join {
    background-color: #2563eb;
    color: #ffffff;
}

.join-toggle-btn.is-join:hover:not(:disabled) {
    background-color: #1d4ed8;
}

.join-toggle-btn.is-cancel {
    background-color: #dc2626;
    color: #ffffff;
}

.join-toggle-btn.is-cancel:hover:not(:disabled) {
    background-color: #b91c1c;
}

.join-toggle-btn:disabled {
    background-color: #e5e7eb;
    color: #9ca3af;
    cursor: not-allowed;
}
    .student-events-header {
        margin-bottom: 24px;
    }

    .student-stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(190px, 1fr));
        gap: 18px;
        margin-bottom: 22px;
    }

   .student-featured-card {
    background-color: #ffffff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
    display: grid;
    grid-template-columns: 1.55fr minmax(240px, 1fr);
    gap: 24px;
    align-items: start;
}

    .student-event-media {
        width: 100%;
        height: 300px;
        border-radius: 10px;
        overflow: hidden;
        background-color: #eff6ff;
        border: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #2563eb;
        font-weight: 700;
        font-size: 13px;
        margin-bottom: 14px;
    }
    .student-event-media img {
        width: 100%;
  height: 100%;
  object-fit: fill;
  display: block;
    }

    .student-event-media.featured-media {
    width: 100%;
    height: 220px;
    min-height: 0;
    margin-bottom: 0;
}

   .student-event-media.featured-media img {
  width: 100%;
  height: 100%;
  object-fit: fill;
  display: block;
}

    .student-featured-title {
        font-size: 22px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 10px;
    }

    .student-featured-desc {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.6;
        margin-bottom: 16px;
    }

    .student-info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(140px, 1fr));
        gap: 10px 16px;
        font-size: 13px;
        color: #374151;
        padding-top: 12px;
        border-top: 1px solid #f3f4f6;
    }

    .student-events-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(300px, 1fr));
        gap: 20px;
    }

    .student-event-card {
        background-color: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16 px;
    }

    .student-event-title {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 8px;
    }

    .student-event-desc {
        font-size: 14px;
        color: #4b5563;
        line-height: 1.55;
    }

    .student-meta-stack {
        display: flex;
        flex-direction: column;
        gap: 7px;
        font-size: 13px;
        color: #374151;
        padding-top: 12px;
        border-top: 1px solid #f3f4f6;
    }

    .student-card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding-top: 12px;
        border-top: 1px solid #f3f4f6;
        font-size: 12px;
        color: #6b7280;
    }

    @media (max-width: 1024px) {
        .student-stats-grid {
            grid-template-columns: 1fr;
        }
        .student-featured-card,
        .student-events-grid {
            grid-template-columns: 1fr;
        }
    }
     .status-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            background-color: #eff6ff;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
    .stat-note{
        font-size: 12px;
            font-weight: 600;
            color: #6b7280;
    }
            .featured-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 20px;
        }

        .status-pill {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
            background-color: #eff6ff;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }

        .featured-title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 8px;
        }

        .featured-desc {
            font-size: 13px;
            color: #4b5563;
            line-height: 1.5;
            margin-bottom: 14px;
        }

        .meta-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            font-size: 13px;
            color: #374151;
        }

        .featured-side {
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }

        .events-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(260px, 1fr));
            gap: 16px;
        }

        .event-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 12px;
        }

        .event-title {
            font-size: 16px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .event-desc {
            font-size: 13px;
            color: #6b7280;
            line-height: 1.45;
        }

        .calendar-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 18px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(110px, 1fr));
            gap: 8px;
        }

        .calendar-day {
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            min-height: 105px;
            padding: 8px;
            background-color: #f9fafb;
            font-size: 12px;
        }

        .calendar-day-num {
            font-weight: 700;
            color: #111827;
            margin-bottom: 6px;
        }

        .calendar-event-item {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-radius: 6px;
            padding: 4px 6px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 4px;
            word-break: break-word;
        }

        .empty-state {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            text-align: center;
            padding: 44px 20px;
            color: #6b7280;
            font-size: 14px;
        }

        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(160px, 1fr));
            }
            .events-grid,
            .featured-card {
                grid-template-columns: 1fr;
            }
        }
</style>
@endpush
@section('content')
    @php
        $view = $view ?? request('view', 'list');
        $filter = $filter ?? request('filter', 'all');
        $search = $search ?? request('q', '');

        $eventsCollection = ($events instanceof \Illuminate\Pagination\AbstractPaginator)
            ? $events->getCollection()
            : collect($events ?? []);

        $stats = $stats ?? [
            'total' => ($events instanceof \Illuminate\Pagination\AbstractPaginator) ? $events->total() : $eventsCollection->count(),
            'upcoming' => $eventsCollection->where('status', '!=', 'completed')->count(),
            'participants' => $eventsCollection->sum('registered_count'),
        ];

        $featuredEvent = $featuredEvent ?? $eventsCollection->first();

        $resolveEventImage = function ($event) {
            $raw = trim((string) ($event->cover_image ?? ''));
            if ($raw === '') {
                return null;
            }

            if (\Illuminate\Support\Str::startsWith($raw, ['http://', 'https://', '/'])) {
                return $raw;
            }

            $trimmed = ltrim($raw, '/');

            if (\Illuminate\Support\Facades\Storage::disk('public')->exists($trimmed)) {
                return asset('storage/' . $trimmed);
            }

            if (file_exists(public_path($trimmed))) {
                return asset($trimmed);
            }

            return asset('storage/' . $trimmed);
        };

        $featuredImg = $featuredEvent ? $resolveEventImage($featuredEvent) : null;
    @endphp

    <div class="page-header student-events-header">
        <div>
            <span class="term-pill">STUDENT CALENDAR</span>
            <h1 class="page-title">Events &amp; Activities</h1>
            <p class="page-subtitle">Browse upcoming workshops, assemblies, competitions, and organization schedules.</p>
        </div>

        <div class="header-actions">
            <a href="{{ route('student.events', array_merge(request()->query(), ['view' => 'list'])) }}"
               class="btn {{ $view !== 'calendar' ? 'active-view' : '' }}">List View</a>
            <a href="{{ route('student.events', array_merge(request()->query(), ['view' => 'calendar'])) }}"
               class="btn {{ $view === 'calendar' ? 'active-view' : '' }}">Calendar Grid</a>
        </div>
    </div>

    <section class="student-stats-grid" aria-label="Student events summary">
        <div class="stat-card">
            <div class="stat-label">Available Events</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $stats['total'] ?? 0 }}</span>
                <span class="stat-note">Listed</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Upcoming &amp; Active</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $stats['upcoming'] ?? 0 }}</span>
                <span class="stat-note">On Schedule</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-label">Total Attendees</div>
            <div class="stat-value-row">
                <span class="stat-number">{{ $stats['participants'] ?? 0 }}</span>
                <span class="stat-note">Registered</span>
            </div>
        </div>
    </section>

    <section class="filter-card" aria-label="Filter events">
        <form method="GET" action="{{ route('student.events') }}">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <input type="hidden" name="view" value="{{ $view }}">
            <div class="filter-row">
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       class="filter-search"
                       placeholder="Search events by title, venue, category, or organizer...">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </form>

        <div class="chip-row">
            <a href="{{ route('student.events', ['filter' => 'all', 'view' => $view, 'q' => $search]) }}"
               class="chip {{ $filter === 'all' ? 'active' : '' }}">All Events</a>
            <a href="{{ route('student.events', ['filter' => 'upcoming', 'view' => $view, 'q' => $search]) }}"
               class="chip {{ $filter === 'upcoming' ? 'active' : '' }}">Upcoming &amp; Active</a>
            <a href="{{ route('student.events', ['filter' => 'completed', 'view' => $view, 'q' => $search]) }}"
               class="chip {{ $filter === 'completed' ? 'active' : '' }}">Completed</a>
        </div>
    </section>

    @if ($featuredEvent)
        @php $featuredImg = $resolveEventImage($featuredEvent); @endphp
        <section class="student-featured-card" aria-label="Featured event">
            <div>
                <span class="status-pill">
                    FEATURED &bull; {{ strtoupper($featuredEvent->status ?? 'UPCOMING') }}
                    @if (!empty($featuredEvent->category))
                        &bull; {{ $featuredEvent->category }}
                    @endif
                </span>
                <h2 class="student-featured-title">{{ $featuredEvent->title }}</h2>
                <p class="student-featured-desc">
                    {{ $featuredEvent->description ?? 'Check the schedule and venue details below for more information about this event.' }}
                </p>

                <div class="student-info-grid">
                    <div><strong>When:</strong> {{ optional($featuredEvent->starts_at)->format('M d, Y · g:i A') ?? ($featuredEvent->event_date ?? 'TBA') }}</div>
                    <div><strong>Where:</strong> {{ $featuredEvent->venue ?? $featuredEvent->location ?? 'TBA' }}</div>
                    <div><strong>Organizer:</strong> {{ $featuredEvent->organizer_name ?? 'Org Committee' }}</div>
                    <div>
                        <strong>Spots:</strong>
                        {{ $featuredEvent->registered_count ?? 0 }}
                        @if (!empty($featuredEvent->capacity))
                            / {{ $featuredEvent->capacity }} registered
                        @else
                            registered
                        @endif
                    </div>
                </div>
            </div>

          <div class="student-event-media featured-media">
    @if ($featuredImg)
        <img src="{{ $featuredImg }}" alt="{{ $featuredEvent->title }}">
    @else
        <span>{{ $featuredEvent->category ?? 'Event Poster Preview' }}</span>
    @endif
</div>
        </section>
    @endif

    @if ($view === 'calendar')
        @php
            $startOfMonth = now()->startOfMonth();
            $daysInMonth = now()->daysInMonth;
            $eventsByDay = $eventsCollection->groupBy(fn ($e) => optional($e->starts_at)->format('Y-m-d'));
        @endphp
        <section class="calendar-card" aria-label="Monthly events calendar">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <h2 style="font-size: 16px; font-weight: 700; color: #111827;">{{ now()->format('F Y') }}</h2>
                <span style="font-size: 12px; color: #6b7280;">Read-only student schedule</span>
            </div>
            <div class="calendar-grid">
                @for ($day = 1; $day <= $daysInMonth; $day++)
                    @php $dateKey = $startOfMonth->copy()->day($day)->format('Y-m-d'); @endphp
                    <div class="calendar-day">
                        <div class="calendar-day-num">{{ $day }}</div>
                        @foreach ($eventsByDay->get($dateKey, collect()) as $dayEvent)
                            <div class="calendar-event-item">{{ $dayEvent->title }}</div>
                        @endforeach
                    </div>
                @endfor
            </div>
        </section>
    @else
        <section class="student-events-grid" aria-label="Events list">
 @forelse ($eventsCollection as $event)
    @php $eventImg = $resolveEventImage($event); @endphp
    <article class="student-event-card">
        <div>
            <div class="student-event-media">
                @if ($eventImg)
                    <img src="{{ $eventImg }}" alt="{{ $event->title }}">
                @else
                    <span>{{ $event->category ?? 'Event Highlight' }}</span>
                @endif
            </div>

                        <span class="status-pill">
                            {{ ucfirst($event->status ?? 'Upcoming') }}
                            @if (!empty($event->category))
                                &bull; {{ $event->category }}
                            @endif
                        </span>
                        <h3 class="student-event-title">{{ $event->title }}</h3>
                        <p class="student-event-desc">
                            {{ \Illuminate\Support\Str::limit($event->description ?? 'Event details will be announced soon.', 160) }}
                        </p>
                    </div>

                    <div>
                        <div class="student-meta-stack">
                            <div><strong>Date &amp; Time:</strong> {{ optional($event->starts_at)->format('M d, Y · g:i A') ?? ($event->event_date ?? 'TBA') }}</div>
                            <div><strong>Venue:</strong> {{ $event->venue ?? $event->location ?? 'TBA' }}</div>
                            <div><strong>Host:</strong> {{ $event->organizer_name ?? 'Org Committee' }}</div>
                            <div>
                                <strong>Attendance:</strong>
                                {{ $event->registered_count ?? 0 }}
                                @if (!empty($event->capacity))
                                    / {{ $event->capacity }} slots
                                @endif
                            </div>
                        </div>

                       @php
    $joinedEventIds = session('student_joined_events_' . auth()->id(), []);
    $isJoined = in_array($event->id, $joinedEventIds, true);
    $isFull = !$isJoined && !is_null($event->capacity) && ($event->registered_count ?? 0) >= $event->capacity;
@endphp

<div class="student-card-footer">
    <span style="font-weight: 700; color: #4b5563;">{{ $event->code ?? 'EVT-' . $event->id }}</span>

    <form action="{{ route('student.events.toggle-join', $event->id) }}" method="POST" style="margin: 0;">
        @csrf
        @if ($isJoined)
            <button type="submit" class="join-toggle-btn is-cancel">Cancel</button>
        @elseif ($isFull)
            <button type="button" class="join-toggle-btn" disabled>Full</button>
        @else
            <button type="submit" class="join-toggle-btn is-join">Join</button>
        @endif
    </form>
</div>
                    </div>
                </article>
            @empty
                <div class="empty-state" style="grid-column: 1 / -1;">
                    No events found matching your current filter.
                </div>
            @endforelse
        </section>

        @if ($events instanceof \Illuminate\Pagination\AbstractPaginator && $events->hasPages())
            <div style="margin-top: 20px;">
                {{ $events->links() }}
            </div>
        @endif
    @endif
@endsection