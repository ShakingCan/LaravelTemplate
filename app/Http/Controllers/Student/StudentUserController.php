<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\Event;
use App\Models\MemberProfile;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StudentUserController extends Controller
{
    public function dashboard()
    {   
        $user = auth()->user();
        $joinedEventIds = $user
         ? $request->session()->get('student_joined_events_' . $user->id, [])
            : [];

        $eventsJoined = count($joinedEventIds);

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
        $upcomingEventsCount = class_exists(Event::class)
            ? Event::count()
            : 0;

        $data = array_merge($this->baseStudentData(), compact(
            'announcements',
            'documents',
            'upcomingEvents',
            'liveAnnouncements',
            'totalDocuments',
            'upcomingEventsCount',
            'eventsJoined',
            
        ));

        return view('student.dashboard', $data);
    }

    public function membermodule(Request $request)
    {
        $search = $request->input('search');

        $profiles = class_exists(MemberProfile::class)
            ? MemberProfile::with('user')
                ->when($search, function ($query) use ($search) {
                    $like = '%' . $search . '%';
                    $query->where(function ($q) use ($like) {
                        $q->where('student_number', 'like', $like)
                            ->orWhere('course_year', 'like', $like)
                            ->orWhere('section', 'like', $like)
                            ->orWhere('roles', 'like', $like)
                            ->orWhereHas('user', function ($userQuery) use ($like) {
                                $userQuery->where('name', 'like', $like)
                                    ->orWhere('email', 'like', $like);
                            });
                    });
                })
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('student.membermodule', array_merge($this->baseStudentData(), compact(
            'profiles',
            'search'
        )));
    }

    public function announcements(Request $request)
    {
        $search = $request->input('search');

        $announcements = class_exists(Announcement::class)
            ? Announcement::when($search, function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('body', 'like', $like);
                });
            })
                ->latest()
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('student.announcements', array_merge($this->baseStudentData(), compact(
            'announcements',
            'search'
        )));
    }

    public function events(Request $request)
    {
        $search = $request->input('search');

        $events = class_exists(Event::class)
            ? Event::when($search, function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where('title', 'like', $like);
            })
                ->latest()
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('student.events', array_merge($this->baseStudentData(), compact(
            'events',
            'search'
        )));
    }

    public function documents(Request $request)
    {
        $search = $request->input('search');

        $documents = class_exists(Document::class)
            ? Document::when($search, function ($query) use ($search) {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhere('category', 'like', $like);
                });
            })
                ->latest()
                ->paginate(10)
                ->withQueryString()
            : collect();

        return view('student.documents', array_merge($this->baseStudentData(), compact(
            'documents',
            'search'
        )));
    }

    protected function baseStudentData(): array
    {
        $user = auth()->user();
        $profile = $user?->memberProfile;
        $fullName = $user?->name ?? 'Student';

        $initials = collect(explode(' ', trim($fullName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'ST';

        $org = class_exists(Setting::class) && Schema::hasTable('settings')
            ? Setting::forScope('org')
            : [];

        return [
            'profile'                => $profile,
            'org'                    => $org,
            'activeTerm'             => $org['active_term'] ?? 'Active Term',
            'initials'               => $initials,
            'currentUserProfileName' => $fullName,
            'currentUserRoles'       => $profile?->roles ?? 'Student',
            'currentUserProfileId'   => $profile?->id ?? null,
            'currentUserAvatarPath'  => $profile?->avatar_path ?? null,
        ];
    }
}