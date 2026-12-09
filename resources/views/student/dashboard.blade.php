@extends('layouts.student')
@section('title', 'Student Dashboard')

@section('content')
    @php
        $user = auth()->user();
        $profile = $user?->memberProfile;
        $programLabel = trim(($profile?->course_year ?? '') . (!empty($profile?->section) ? ' - ' . $profile->section : ''));

        $announcements = $announcements ?? collect();
        $documents = $documents ?? collect();
        $upcomingEvents = $upcomingEvents ?? collect();
        $joinedEventIds = $joinedEventIds ?? [];
    @endphp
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

        </style>

    <div class="page-header">
        <div>
            <span class="term-pill">STUDENT PORTAL</span>
            <h1 class="page-title">Welcome, {{ $user->name ?? 'Student' }}</h1>
            <p class="page-subtitle">
                {{ $programLabel !== '' ? $programLabel . ' · ' : '' }}Stay updated on organization announcements, shared files, and upcoming events.
            </p>
        </div>

        
    </div>

    @include('partials.stats', ['stats' => [
        'Events joined' => $eventsJoined ?? 'Not Set',
        'Upcoming events' => $upcomingEvents->count() ?? 'Active',
        'Live Announcements' => $liveAnnouncements ?? $announcements->count(),
        'Shared Documents' => $totalDocuments ?? $documents->count(),
    ]])

    <div class="two-col">
        <section class="table-card">
            <div class="card-head">
                <h2 class="card-title">Latest Announcements</h2>
                @if (Route::has('student.announcements'))
                    <a class="card-link" href="{{ route('student.announcements') }}">View All</a>
                @endif
            </div>
            <table>
                <tbody>
                    @forelse ($announcements as $a)
                        <tr>
                            <td>
                                <strong>{{ $a->title }}</strong>
                                @if (!empty($a->is_pinned))
                                    <span class="term-pill">PINNED</span>
                                @endif
                                <div class="muted">{{ \Illuminate\Support\Str::limit($a->body, 120) }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state">No live announcements right now.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="table-card">
            <div class="card-head">
                <h2 class="card-title">Recent Documents</h2>
                @if (Route::has('student.documents'))
                    <a class="card-link" href="{{ route('student.documents') }}">View All</a>
                @endif
            </div>
            <table>
                <tbody>
                    @forelse ($documents as $d)
                        <tr>
                            <td>
                                <strong>{{ $d->title }}</strong>
                                <div class="muted">{{ $d->category }} · {{ $d->created_at?->diffForHumans() }}</div>
                            </td>
                            <td style="text-align: right;">
                                @if (Route::has('documents.download'))
                                    <a class="btn" href="{{ route('documents.download', $d) }}">Download</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty-state">No documents available yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <section class="table-card">
    <div class="card-head">
        <h2 class="card-title">Upcoming Events</h2>
        @if (Route::has('student.events'))
            <a class="card-link" href="{{ route('student.events') }}">View All</a>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Event</th>
                <th>Schedule</th>
                <th>Location / Venue</th>
                <th>Status</th>
                <th>Slots</th>
                <th style="text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($upcomingEvents as $event)
                @php
                    $isJoined = in_array($event->id, $joinedEventIds, true);
                @endphp
                <tr>
                    <td><strong>{{ $event->title }}</strong></td>
                    <td>{{ $event->event_date ?? $event->start_date ?? $event->created_at?->format('M d, Y') }}</td>
                    <td>{{ $event->location ?? $event->venue ?? 'TBA' }}</td>
                    <td>{{ $event->status ?? 'Upcoming' }}</td>
                    <td>{{ $event->registered_count ?? 0 }}/{{ $event->capacity }}</td>
                    <td style="text-align: right;">
                        @if (Route::has('student.events.toggle-join'))
                            <form action="{{ route('student.events.toggle-join', $event) }}" method="POST" style="display: inline;">
                                @csrf
                                @if ($isJoined)
                                    <button type="submit" class="join-toggle-btn is-cancel">Cancel</button>
                                @else
                                    <button type="submit" class="join-toggle-btn is-join">Join</button>
                                @endif
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty-state">No upcoming events scheduled yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</section>
@endsection