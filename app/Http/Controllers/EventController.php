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
        $featuredEvent = Event::where('is_featured', true)->first() ?? $events->first();

        $stats = [
            'total'        => Event::count(),
            'upcoming'     => Event::whereIn('status', ['upcoming', 'active'])->count(),
            'participants' => (int) Event::sum('registered_count'),
            'drafts'       => Event::where('status', 'draft')->count(),
        ];

       return view('events.dashboard', compact('events', 'featuredEvent', 'stats', 'filter', 'search', 'view'));
    }
}