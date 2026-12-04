<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
   public function index(Request $request)
    {
        $filters =$request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['draft', 'published', 'pinned'])],
        ]);

        $base = Announcement::visibleTo($request->user());

        $featuredAnnouncement = (clone$base)->with('author')
            ->where('is_pinned', true)
            ->latest()
            ->orderByDesc('id')
            ->first()
            ?? (clone $base)->with('author')
                ->live()
                ->latest()
                ->orderByDesc('id')
                ->first();

        $announcements = (clone$base)->with('author')
            ->when($filters['status'] ?? null, function ($q,$s) {
                if ($s === 'pinned') {$q->where('is_pinned', true);
                } elseif ($s === 'published') {$q->live();
                } else {
                    $q->where('status',$s);
                }
            })
            ->when($filters['search'] ?? null, fn ($q, $s) =>$q->where(fn ($w) =>$w
                ->where('title', 'like', "%{$s}%")
                ->orWhere('body', 'like', "%{$s}%")))
            ->orderByDesc('is_pinned')
            ->latest()
            ->orderByDesc('id')
            ->paginate(Setting::perPage())
            ->withQueryString();

        return view('announcements', [
            'announcements' => $announcements,
            'featuredAnnouncement' => $featuredAnnouncement,
            'filters' => $filters,
            'stats' => [
                'Total' => (clone $base)->count(),
                'Live Now' => (clone $base)->live()->count(),
                'Pinned' => (clone $base)->where('is_pinned', true)->count(),
                'Drafts' => (clone $base)->where('status', 'draft')->count(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $announcement = Announcement::create(
            $this->validated($request) + ['created_by' => $request->user()->id]
        );
        $this->log('Created', $announcement);

        return back()->with('success', 'Announcement saved.');
    }

    public function update(Request $request, Announcement $announcement)
    {
        $announcement->update($this->validated($request));
        $this->log('Updated', $announcement);

        return back()->with('success', 'Announcement updated.');
    }

    public function togglePin(Announcement $announcement)
    {
        $announcement->update(['is_pinned' => ! $announcement->is_pinned]);

        return back()->with('success', $announcement->is_pinned ? 'Pinned.' : 'Unpinned.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        ActivityLog::record('Announcements', "Deleted \"{$announcement->title}\"");

        return back()->with('success', 'Announcement deleted.');
    }

    /** Members only see activity for posts they are allowed to read. */
    private function log(string $verb, Announcement $a): void
    {
        $public = $a->audience === 'all'
            && Announcement::live()->whereKey($a->id)->exists();

        ActivityLog::record('Announcements', "{$verb} \"{$a->title}\"", $public ? 'members' : 'officers');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
            'audience' => ['required', Rule::in(['all', 'officers'])],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'publish_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', Rule::when($request->filled('publish_at'), 'after:publish_at')],
        ]);

        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['publish_at'] = $data['publish_at'] ?? ($data['status'] === 'published' ? now() : null);
        $data['expires_at'] = $data['expires_at'] ?? null;

        return $data;
    }

    public function create()
    {
        return view('announcements.create');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', compact('announcement'));
    }
}
