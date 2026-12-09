<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class StudentEventController extends Controller
{
    public function index(Request $request)
    {
        
        $org = class_exists(Setting::class) && Schema::hasTable('settings')
            ? Setting::forScope('org')
            : [];
        $activeTerm = $org['active_term'] ?? 'Active Term Slot';

        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));
        $view   = $request->query('view', 'list'); // 'list' or 'calendar'
        $now    = now();

        $notEndedScope = function ($query) use ($now) {
            $query->where(function ($q) use ($now) {
                $q->whereNotNull('ends_at')->where('ends_at', '>', $now);
            })->orWhere(function ($q) use ($now) {
                $q->whereNull('ends_at')->where('starts_at', '>', $now);
            });
        };

        // Students should never see draft proposals
        $publishedScope = function ($query) {
            $query->where('status', '!=', 'draft');
        };

        $featuredEvent = Event::query()
            ->where($publishedScope)
            ->where($notEndedScope)
            ->whereIn('status', ['active', 'ongoing'])
            ->orderBy('starts_at', 'asc')
            ->first()
            ?? Event::query()
                ->where($publishedScope)
                ->where($notEndedScope)
                ->where('status', 'upcoming')
                ->orderBy('starts_at', 'asc')
                ->first()
            ?? Event::query()
                ->where($publishedScope)
                ->where($notEndedScope)
                ->where('is_featured', true)
                ->orderBy('starts_at', 'asc')
                ->first()
            ?? Event::query()
                ->where($publishedScope)
                ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, starts_at, ?)) ASC', [$now])
                ->first();

        $query = Event::query()->where($publishedScope);

        if ($filter === 'upcoming') {
            $query->whereIn('status', ['upcoming', 'active', 'ongoing'])
                  ->where($notEndedScope);
        } elseif ($filter === 'completed') {
            $query->where('status', 'completed');
        } else {
            // 'all' tab: hide events whose end time has passed unless marked completed
            $query->where(function ($q) use ($notEndedScope) {
                $q->where($notEndedScope)
                  ->orWhere('status', 'completed');
            });
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('organizer_name', 'like', "%{$search}%");
            });
        }

        $windowEnd   = $now->copy()->addDays(28);
        $windowStart = $now->copy()->subDays(28);

        $events = $query
            ->orderByRaw("
                CASE
                    WHEN status = 'completed' THEN 4
                    WHEN starts_at BETWEEN ? AND ? THEN 1
                    WHEN starts_at > ? THEN 2
                    ELSE 3
                END ASC
            ", [$windowStart, $windowEnd, $windowEnd])
            ->orderByRaw("
                CASE
                    WHEN status = 'completed' THEN TIMESTAMPDIFF(SECOND, starts_at, ?)
                    WHEN starts_at BETWEEN ? AND ? THEN ABS(TIMESTAMPDIFF(SECOND, starts_at, ?))
                    WHEN starts_at > ? THEN TIMESTAMPDIFF(SECOND, ?, starts_at)
                    ELSE TIMESTAMPDIFF(SECOND, starts_at, ?)
                END ASC
            ", [$now, $windowStart, $windowEnd, $now, $windowEnd, $now, $now])
            ->orderByDesc('id')
            ->get();

        $stats = [
            'total'        => Event::where($publishedScope)->count(),
            'upcoming'     => Event::where($publishedScope)->whereIn('status', ['upcoming', 'active', 'ongoing'])->where($notEndedScope)->count(),
            'participants' => (int) Event::where($publishedScope)->sum('registered_count'),
        ];

        $user                   = auth()->user();
        $profile                = $user?->memberProfile;
        $currentUserProfileName = $user?->name ?? 'Student';
        $currentUserRoles       = $profile?->roles ?? 'Student';
        $initials               = collect(explode(' ', trim($currentUserProfileName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'ST';
        $currentUserProfileId   = $profile?->id;
        $currentUserAvatarPath  = $profile?->avatar_path ?? null;

        return view('student.events', compact(
            'events',
            'featuredEvent',
            'stats',
            'filter',
            'search',
            'view',
            'org',
            'activeTerm',
            'currentUserProfileName',
            'currentUserRoles',
            'initials',
            'currentUserProfileId',
            'currentUserAvatarPath'
        ));
    }
    public function toggleJoin(Request $request, Event $event)
    {
    $sessionKey = 'student_joined_events_' . auth()->id();
    $joinedIds = $request->session()->get($sessionKey, []);
    $isJoined = in_array($event->id, $joinedIds, true);

    if ($isJoined) {
        $event->decrement('registered_count');
        $joinedIds = array_values(array_diff($joinedIds, [$event->id]));
        $request->session()->put($sessionKey, $joinedIds);
        $message = 'Cancelled your registration for ' . $event->title . '.';
    } else {
        if (!is_null($event->capacity) && $event->registered_count >= $event->capacity) {
            return back()->with('error', 'This event has already reached full capacity.');
        }

        $event->increment('registered_count');
        $joinedIds[] = $event->id;
        $request->session()->put($sessionKey, array_unique($joinedIds));
        $message = 'You have joined ' . $event->title . '.';
    }

    return back()->with('success', $message);
    }
}