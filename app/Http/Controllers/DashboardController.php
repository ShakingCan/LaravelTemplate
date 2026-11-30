<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\Document;
use App\Models\MemberProfile;
use App\Providers\OrgServiceProvider;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $officerCount = MemberProfile::where(function ($q) {
            foreach (OrgServiceProvider::OFFICER_KEYWORDS as $word) {
                $q->orWhereRaw('LOWER(roles) LIKE ?', ["%{$word}%"]);
            }
        })->count();

        return view('dashboard', [
            'totalMembers' => MemberProfile::count(),
            'totalOfficers' => $officerCount,
            'totalDocuments' => Document::visibleTo($user)->count(),
            'liveAnnouncements' => Announcement::visibleTo($user)->live()->count(),
            'announcements' => Announcement::visibleTo($user)->live()
                ->orderByDesc('is_pinned')->latest('publish_at')->limit(5)->get(),
            'documents' => Document::visibleTo($user)->latest()->limit(5)->get(),
            'activities' => ActivityLog::with('user')
                ->when($user->cannot('manage-org'), fn ($q) => $q->where('visibility', 'members'))
                ->latest()->latest('id')->limit(8)->get(),
        ]);
    }
}
