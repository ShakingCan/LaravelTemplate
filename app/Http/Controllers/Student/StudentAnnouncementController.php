<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentAnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['published', 'pinned'])],
        ]);

        $base = Announcement::visibleTo($request->user())
            ->where('status', '!=', 'draft');

        $featuredAnnouncement = (clone $base)->with('author')
            ->where('is_pinned', true)
            ->latest()
            ->orderByDesc('id')
            ->first()
            ?? (clone $base)->with('author')
                ->live()
                ->latest()
                ->orderByDesc('id')
                ->first();

        $announcements = (clone $base)->with('author')
            ->when($filters['status'] ?? null, function ($q, $s) {
                if ($s === 'pinned') {
                    $q->where('is_pinned', true);
                } elseif ($s === 'published') {
                    $q->live();
                }
            })
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('title', 'like', "%{$s}%")
                ->orWhere('body', 'like', "%{$s}%")))
            ->orderByDesc('is_pinned')
            ->latest()
            ->orderByDesc('id')
            ->paginate(Setting::perPage())
            ->withQueryString();

        return view('student.announcements', [
            'announcements' => $announcements,
            'featuredAnnouncement' => $featuredAnnouncement,
            'filters' => $filters,
            'stats' => [
                'Total' => (clone $base)->count(),
                'Live Now' => (clone $base)->live()->count(),
                'Pinned' => (clone $base)->where('is_pinned', true)->count(),
            ],
        ]);
    }
}