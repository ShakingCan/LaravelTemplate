<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class EventController extends Controller
{
 public function index(Request $request)
    {   
      $activeTerm = \App\Models\Setting::forScope('org')['active_term'] ?? 'Active Term Slot';
        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));
        $view   = $request->query('view', 'list'); // 'list' or 'calendar'
        $now = now();

// Active / not-yet-ended condition:
// - If ends_at is set: still running/upcoming as long as ends_at > $now
// - If ends_at is null: upcoming as long as starts_at > $now
$notEndedScope = function ($query) use ($now) {
    $query->where(function ($q) use ($now) {
        $q->whereNotNull('ends_at')->where('ends_at', '>', $now);
    })->orWhere(function ($q) use ($now) {
        $q->whereNull('ends_at')->where('starts_at', '>', $now);
    });
};

$featuredEvent = Event::query()
    ->where($notEndedScope)
    ->whereIn('status', ['active', 'ongoing'])
    ->orderBy('starts_at', 'asc')
    ->first()
    ?? Event::query()
        ->where($notEndedScope)
        ->where('status', 'upcoming')
        ->orderBy('starts_at', 'asc')
        ->first()
    ?? Event::query()
        ->where($notEndedScope)
        ->where('is_featured', true)
        ->orderBy('starts_at', 'asc')
        ->first()
    ?? Event::query()
        ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, starts_at, ?)) ASC', [$now])
        ->first();

$query = Event::query();

if ($filter === 'upcoming') {
    $query->whereIn('status', ['upcoming', 'active', 'ongoing'])
          ->where($notEndedScope);
} elseif ($filter === 'completed') {
    $query->where('status', 'completed');
} elseif ($filter === 'draft') {
    $query->where('status', 'draft')
          ->where($notEndedScope);
} else {
    // 'all' tab: hide events whose end time has already arrived unless marked completed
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
          ->orWhere('code', 'like', "%{$search}%");
    });
}
//old events query
//$events = $query
  //  ->orderByRaw('ABS(TIMESTAMPDIFF(SECOND, starts_at, ?)) ASC', [$now])
    //->get();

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
    'total'        => Event::count(),
    'upcoming'     => Event::whereIn('status', ['upcoming', 'active', 'ongoing'])->where($notEndedScope)->count(),
    'participants' => (int) Event::sum('registered_count'),
    'drafts'       => Event::where('status', 'draft')->count(),
];
        $user = auth()->user();
        $currentUserProfileName = $user?->name ?? 'Guest';
        $currentUserRoles       = $user?->memberProfile?->roles ?? 'Member';
        $initials               = collect(explode(' ', trim($currentUserProfileName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'U';
        $currentUserProfileId   = $user?->memberProfile?->id;

        return view('events.dashboard', compact(
            'events',
            'featuredEvent',
            'stats',
            'filter',
            'search',
            'view',
            'currentUserProfileName',
            'currentUserRoles',
            'initials',
            'currentUserProfileId',
            'activeTerm'
            
        ));
    }

    public function create()
{
    $user = auth()->user();
    $currentUserProfileName = $user?->name ?? 'Guest';
    $currentUserRoles       = $user?->memberProfile?->roles ?? 'Member';
    $initials               = collect(explode(' ', trim($currentUserProfileName)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->join('') ?: 'U';
    $currentUserProfileId   = $user?->memberProfile?->id;

    return view('events.create', compact(
        'currentUserProfileName',
        'currentUserRoles',
        'initials',
        'currentUserProfileId'
    ));
}

public function store(Request $request)
{
    $validated = $request->validate([
        'code'           => ['nullable', 'string', 'max:50', 'unique:events,code'],
        'title'          => ['required', 'string', 'max:255'],
        'description'    => ['nullable', 'string'],
        'category'       => ['required', 'string', 'max:100'],
        'status'         => ['required', 'in:upcoming,active,completed,draft'],
        'is_featured'    => ['nullable', 'boolean'],
        'starts_at'      => ['required', 'date'],
        'ends_at'        => ['nullable', 'date', 'after_or_equal:starts_at'],
        'venue'          => ['nullable', 'string', 'max:255'],
        'capacity'       => ['required', 'integer', 'min:1', 'max:10000'],
        'organizer_name' => ['nullable', 'string', 'max:255'],
        'organizer_role' => ['nullable', 'string', 'max:255'],
        'cover_image'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $user = auth()->user();

    $coverPath = null;
    if ($request->hasFile('cover_image')) {
        $coverPath = $request->file('cover_image')->store('events', 'public');
    }

    // If marking this event as featured, unfeature previous ones so only one flagship stays highlighted
    $isFeatured = $request->boolean('is_featured');
    if ($isFeatured) {
        Event::where('is_featured', true)->update(['is_featured' => false]);
    }

    $event = Event::create([
        'code'             => filled($validated['code'] ?? null)
                                ? strtoupper(trim($validated['code']))
                                : 'EVT-' . now()->format('Y') . '-' . strtoupper(Str::random(4)),
        'title'            => $validated['title'],
        'description'      => $validated['description'] ?? null,
        'category'         => $validated['category'],
        'status'           => $validated['status'],
        'is_featured'      => $isFeatured,
        'starts_at'        => $validated['starts_at'],
        'ends_at'          => $validated['ends_at'] ?? null,
        'venue'            => $validated['venue'] ?? null,
        'capacity'         => $validated['capacity'],
        'registered_count' => 0,
        'organizer_name'   => filled($validated['organizer_name'] ?? null)
                                ? $validated['organizer_name']
                                : ($user?->name ?? 'SITE Org Committee'),
        'organizer_role'   => filled($validated['organizer_role'] ?? null)
                                ? $validated['organizer_role']
                                : ($user?->memberProfile?->roles ?? 'Event Coordinator'),
        'cover_image'      => $coverPath,
    ]);

    ActivityLog::record('Events', "Created event \"{$event->title}\"");
ActivityLog::record('Events', "Created event \"{$event->title}\"");
    return redirect()
        ->route('events.index')
        ->with('success', 'Event created successfully.');
}

public function edit(Event $event)
{
    $user = auth()->user();
    $currentUserProfileName = $user?->name ?? 'Guest';
    $currentUserRoles       = $user?->memberProfile?->roles ?? 'Member';
    $initials               = collect(explode(' ', trim($currentUserProfileName)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->join('') ?: 'U';
    $currentUserProfileId   = $user?->memberProfile?->id;

    return view('events.edit', compact(
        'event',
        'currentUserProfileName',
        'currentUserRoles',
        'initials',
        'currentUserProfileId'
    ));
}

public function update(Request $request, Event $event)
{
    $validated = $request->validate([
        'code'             => ['nullable', 'string', 'max:50', 'unique:events,code,' . $event->id],
        'title'            => ['required', 'string', 'max:255'],
        'description'      => ['nullable', 'string'],
        'category'         => ['required', 'string', 'max:100'],
        'status'           => ['required', 'in:upcoming,active,ongoing,completed,draft,cancelled'],
        'is_featured'      => ['nullable', 'boolean'],
        'starts_at'        => ['required', 'date'],
        'ends_at'          => ['nullable', 'date', 'after_or_equal:starts_at'],
        'venue'            => ['nullable', 'string', 'max:255'],
        'capacity'         => ['required', 'integer', 'min:1', 'max:10000'],
        'registered_count' => ['nullable', 'integer', 'min:0', 'max:10000'],
        'organizer_name'   => ['nullable', 'string', 'max:255'],
        'organizer_role'   => ['nullable', 'string', 'max:255'],
        'cover_image'      => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $coverPath = $event->cover_image;
    if ($request->hasFile('cover_image')) {
        if ($coverPath && Storage::disk('public')->exists($coverPath)) {
            Storage::disk('public')->delete($coverPath);
        }
        $coverPath = $request->file('cover_image')->store('events', 'public');
    }

    $isFeatured = $request->boolean('is_featured');
    if ($isFeatured) {
        Event::where('id', '!=', $event->id)
            ->where('is_featured', true)
            ->update(['is_featured' => false]);
    }

    $event->update([
        'code'             => filled($validated['code'] ?? null)
                                ? strtoupper(trim($validated['code']))
                                : ($event->code ?? 'EVT-' . now()->format('Y') . '-' . strtoupper(Str::random(4))),
        'title'            => $validated['title'],
        'description'      => $validated['description'] ?? null,
        'category'         => $validated['category'],
        'status'           => $validated['status'],
        'is_featured'      => $isFeatured,
        'starts_at'        => $validated['starts_at'],
        'ends_at'          => $validated['ends_at'] ?? null,
        'venue'            => $validated['venue'] ?? null,
        'capacity'         => $validated['capacity'],
        'registered_count' => $validated['registered_count'] ?? $event->registered_count,
        'organizer_name'   => filled($validated['organizer_name'] ?? null)
                                ? $validated['organizer_name']
                                : $event->organizer_name,
        'organizer_role'   => filled($validated['organizer_role'] ?? null)
                                ? $validated['organizer_role']
                                : $event->organizer_role,
        'cover_image'      => $coverPath,
    ]);
ActivityLog::record('Events', "Updated event \"{$event->title}\"");
    return redirect()
        ->route('events.index')
        ->with('success', 'Event updated successfully.');
}


    
}