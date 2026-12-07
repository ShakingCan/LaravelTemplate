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
    @endphp

    <div class="page-header">
        <div>
            <span class="term-pill">STUDENT PORTAL</span>
            <h1 class="page-title">Welcome back, {{ $user->name ?? 'Student' }}</h1>
            <p class="page-subtitle">
                {{ $programLabel !== '' ? $programLabel . ' · ' : '' }}Stay updated on organization announcements, shared files, and upcoming events.
            </p>
        </div>

        
    </div>

    @include('partials.stats', ['stats' => [
        'Student ID' => $profile?->student_number ?? 'Not Set',
        'Membership Status' => $profile?->student_status ?? 'Active',
        'Live Announcements' => $liveAnnouncements ?? $announcements->count(),
        'Shared Documents' => $totalDocuments ?? $documents->count(),
    ]])

    <div class="two-col">
        <section class="table-card">
            <div class="card-head">
                <h2 class="card-title">Latest Announcements</h2>
                @if (Route::has('student.announcements'))
                    <a class="btn btn-sm" href="{{ route('student.announcements') }}">View All</a>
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
                    <a class="btn btn-sm" href="{{ route('student.documents') }}">View All</a>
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
                <a class="btn btn-sm" href="{{ route('student.events') }}">View All</a>
            @endif
        </div>
        <table>
            <thead>
                <tr>
                    <th>Event</th>
                    <th>Schedule</th>
                    <th>Location / Venue</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($upcomingEvents as $event)
                    <tr>
                        <td><strong>{{ $event->title }}</strong></td>
                        <td>{{ $event->event_date ?? $event->start_date ?? $event->created_at?->format('M d, Y') }}</td>
                        <td>{{ $event->location ?? $event->venue ?? 'TBA' }}</td>
                        <td>{{ $event->status ?? 'Upcoming' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty-state">No upcoming events scheduled yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection