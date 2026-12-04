<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

class StudentMemberProfileController extends Controller
{
    public const ROLES = [
        'Treasurer',
        'President',
        'VP',
        'Student',
        'Adviser',
        'Officer',
    ];

    public const STUDENT_STATUSES = [
        'Regular',
        'Irregular',
        'Dropped',
        'Alumni',
    ];

    private function memberIndexUrl(): string
    {
        return Route::has('student.membermodule')
            ? route('student.membermodule')
            : url('/student/membermodule');
    }

    public function index(Request $request)
    {
        $totalMembers = MemberProfile::count();
        $totalHigherUps = MemberProfile::where('roles', '!=', 'Student')->count();
        $totalVerifiedMembers = MemberProfile::whereHas('user', function ($query) {
            $query->whereNotNull('email_verified_at');
        })->count();
        $totalunverifiedMembers = MemberProfile::whereHas('user', function ($query) {
            $query->whereNull('email_verified_at');
        })->count();

        $searchQuery = $request->input('search');

        $profiles = MemberProfile::with('user')
            ->when($searchQuery, function ($query) use ($searchQuery) {
                $like = '%' . $searchQuery . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('student_number', 'like', $like)
                        ->orWhere('course_year', 'like', $like)
                        ->orWhere('section', 'like', $like)
                        ->orWhere('roles', 'like', $like)
                        ->orWhere('student_status', 'like', $like)
                        ->orWhereHas('user', function ($userQuery) use ($like) {
                            $userQuery->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        });
                });
            })
            ->paginate(7)
            ->withQueryString();

        return view('student.membermodule', compact(
            'profiles',
            'totalMembers',
            'totalVerifiedMembers',
            'totalunverifiedMembers',
            'searchQuery',
            'totalHigherUps'
        ));
    }

    public function create()
    {
        $profile = MemberProfile::where('user_id', auth()->id())->first();

        if ($profile) {
            return redirect($this->memberIndexUrl());
        }

        return view('onboarding-profile');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_number' => ['required', 'string', 'max:50'],
            'course_year'    => ['required', 'string', 'max:100'],
            'section'        => ['nullable', 'string', 'max:50'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'birthdate'      => ['required', 'date', 'before:today'],
            'student_status' => ['required', 'string', 'in:' . implode(',', self::STUDENT_STATUSES)],
            'bio'            => ['nullable', 'string', 'max:500'],
        ]);

        MemberProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'student_number' => $validated['student_number'],
                'course_year'    => $validated['course_year'],
                'section'        => $validated['section'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'birthdate'      => $validated['birthdate'],
                'student_status' => $validated['student_status'],
                'bio'            => $validated['bio'] ?? null,
                'roles'          => 'Student',
            ]
        );

        ActivityLog::record('Members', "Completed member profile ({$validated['student_number']})");

        return redirect($this->memberIndexUrl())->with('status', 'Member profile completed.');
    }

  public function show($id)
{
    $profile = MemberProfile::with('user')->findOrFail($id);

    $name = $profile->user->name ?? 'Member';
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->join('') ?: 'M';

    $isOwnProfile = auth()->id() === $profile->user_id;

    return view('student.student-member-profile', compact('profile', 'initials', 'isOwnProfile'));
}   

    public function update(Request $request, $id)
    {
        $profile = MemberProfile::with('user')->findOrFail($id);

        if ($profile->user_id !== auth()->id()) {
            abort(403, 'You can only edit your own profile.');
        }

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'course_year'    => ['required', 'string', 'max:100'],
            'section'        => ['nullable', 'string', 'max:50'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'bio'            => ['nullable', 'string', 'max:500'],
            'avatar'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $avatarPath = $profile->avatar_path;

        if ($request->hasFile('avatar')) {
            if ($profile->avatar_path && Storage::disk('public')->exists($profile->avatar_path)) {
                Storage::disk('public')->delete($profile->avatar_path);
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
        }

        DB::transaction(function () use ($validated, $profile, $avatarPath) {
            if ($profile->user) {
                $profile->user->update([
                    'name' => $validated['name'],
                ]);
            }

            $profile->update([
                'course_year'    => $validated['course_year'],
                'section'        => $validated['section'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'bio'            => $validated['bio'] ?? null,
                'avatar_path'    => $avatarPath,
            ]);
        });

        ActivityLog::record('Members', "Updated own profile ({$profile->student_number})");

        $redirectRoute = Route::has('student.student-member-profile')
        ? route('student.student-member-profile')
        : route('members.show', $profile->id);

        return redirect($redirectRoute)->with('status', 'Profile updated.');
    }
       public function StudentMemberProfile($id = null)
{
    $profile = $id
        ? MemberProfile::with('user')->findOrFail($id)
        : MemberProfile::with('user')->where('user_id', auth()->id())->first();

    $name = $profile?->user?->name ?? auth()->user()?->name ?? 'Member';
    $initials = collect(explode(' ', trim($name)))
        ->filter()
        ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
        ->take(2)
        ->join('') ?: 'M';

    $isOwnProfile = $profile ? (auth()->id() === $profile->user_id) : false;

    $extraData = method_exists($this, 'baseStudentData') ? $this->baseStudentData() : [];

    return view('student.student-member-profile', array_merge($extraData, [
        'profile' => $profile,
        'initials' => $initials,
        'isOwnProfile' => $isOwnProfile,
    ]));
}

}
