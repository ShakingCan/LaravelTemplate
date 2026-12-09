<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\Event;
use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = $user?->memberProfile;

        $announcements = class_exists(Announcement::class)
            ? Announcement::latest()->take(5)->get()
            : collect();

        $documents = class_exists(Document::class)
            ? Document::latest()->take(5)->get()
            : collect();

        $upcomingEvents = class_exists(Event::class)
            ? Event::latest()->take(5)->get()
            : collect();

        $liveAnnouncements = class_exists(Announcement::class)
            ? Announcement::count()
            : 0;

        $totalDocuments = class_exists(Document::class)
            ? Document::count()
            : 0;

        $joinedEventIds = $user
            ? session()->get('student_joined_events_' . $user->id, [])
            : [];

        $eventsJoined = is_array($joinedEventIds) ? count($joinedEventIds) : 0;

        $org = class_exists(Setting::class) && Schema::hasTable('settings')
            ? Setting::forScope('org')
            : [];

        $activeTerm = $org['active_term'] ?? 'Active Term';

        $fullName = $user?->name ?? 'Student';
        $initials = collect(explode(' ', trim($fullName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'ST';

        $currentUserProfileName = $fullName;
        $currentUserRoles = $profile?->roles ?? 'Student';
        $currentUserProfileId = $profile?->id ?? null;
        $currentUserAvatarPath = $profile?->avatar_path ?? null;

        return view('student.dashboard', compact(
            'profile',
            'announcements',
            'documents',
            'upcomingEvents',
            'liveAnnouncements',
            'totalDocuments',
            'org',
            'activeTerm',
            'initials',
            'currentUserProfileName',
            'currentUserRoles',
            'currentUserProfileId',
            'currentUserAvatarPath',
            'eventsJoined',
            'joinedEventIds'
        ));
    }
}