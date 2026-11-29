<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {

    
        $filter = $request->query('filter', 'all');
        $search = trim((string) $request->query('q', ''));
        $view   = $request->query('view', 'list'); // 'list' or 'calendar'

        $query = Event::query()->orderByDesc('starts_at');

        if ($filter === 'upcoming') {
            $query->whereIn('status', ['upcoming', 'active']);
        } elseif ($filter === 'completed') {
            $query->where('status', 'completed');
        } elseif ($filter === 'draft') {
            $query->where('status', 'draft');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $events = $query->get();
        $now = now();

$featuredEvent = Event::query()
    ->whereIn('status', ['active', 'ongoing'])
    ->orderBy('starts_at')
    ->first()
    ?? Event::query()
        ->where('status', 'upcoming')
        ->where('starts_at', '>=', $now)
        ->orderBy('starts_at')
        ->first()
    ?? Event::query()
        ->where('is_featured', true)
        ->orderBy('starts_at')
        ->first()
    ?? $events->first();
        $stats = [
            'total'        => Event::count(),
            'upcoming'     => Event::whereIn('status', ['upcoming', 'active'])->count(),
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
    'currentUserProfileId'
));

       return view('events.dashboard', compact('events', 'featuredEvent', 'stats', 'filter', 'search', 'view'));
    }



    
}