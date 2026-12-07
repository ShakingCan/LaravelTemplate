<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MemberProfileController extends Controller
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

    public function create()
    {
        $profile = MemberProfile::where('user_id', auth()->id())->first();

        if ($profile) {
            return redirect('/membermodule');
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

    return redirect()->route('student.dashboard')->with('status', 'Member profile completed.');
}
    public function show($id)
    {
        $profile = MemberProfile::with('user')->findOrFail($id);

        $name = $profile->user->name ?? 'Member';
        $initials = collect(explode(' ', trim($name)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('');

        $isOwnProfile = auth()->id() === $profile->user_id;

        return view('member-profile', compact('profile', 'initials', 'isOwnProfile'));
    }

    public function adminCreate()
    {
        $user = auth()->user();
        $currentUserProfileName = $user?->name ?? 'Guest';
        $currentUserRoles       = $user?->memberProfile?->roles ?? 'Student';
        $initials               = collect(explode(' ', trim($currentUserProfileName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'U';
        $currentUserProfileId   = $user?->memberProfile?->id;

        return view('members.admin-create', [
            'currentUserProfileName' => $currentUserProfileName,
            'currentUserRoles'       => $currentUserRoles,
            'initials'               => $initials,
            'currentUserProfileId'   => $currentUserProfileId,
            'rolesList'              => self::ROLES,
            'studentStatuses'        => self::STUDENT_STATUSES,
        ]);
    }

    public function adminStore(Request $request)
    {
       $validated = $request->validate([
    'name'           => ['required', 'string', 'max:255'],
    'email'          => ['required', 'email', 'max:255', 'unique:users,email'],
    'password'       => ['required', 'string', 'min:8'],
    'roles'          => ['required', 'string', 'in:' . implode(',', self::ROLES)],
    'student_status' => ['required_if:roles,Student', 'nullable', 'string', 'in:' . implode(',', self::STUDENT_STATUSES)],
    'student_number' => ['required_if:roles,Student', 'nullable', 'string', 'max:50', 'unique:member_profiles,student_number'],
    'course_year'    => ['required_if:roles,Student', 'nullable', 'string', 'max:100'],
    'section'        => ['nullable', 'string', 'max:50'],
    'contact_number' => ['nullable', 'string', 'max:20'],
    'birthdate'      => ['required', 'date', 'before:today'],
    'bio'            => ['nullable', 'string', 'max:500'],
]);

        $studentStatus = $validated['roles'] === 'Student'
            ? ($validated['student_status'] ?? 'Regular')
            : null;

        DB::transaction(function () use ($validated, $studentStatus) {
            $newUser = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

           MemberProfile::create([
    'user_id'        => $newUser->id,
    'student_number' => $validated['student_number'] ?? null,
    'course_year'    => $validated['course_year'] ?? null,
    'section'        => $validated['section'] ?? null,
    'contact_number' => $validated['contact_number'] ?? null,
    'birthdate'      => $validated['birthdate'],
    'bio'            => $validated['bio'] ?? null,
    'roles'          => $validated['roles'],
    'student_status' => $studentStatus,
]);
        });

        $identifier = $validated['student_number'] ?? $validated['email'];
        ActivityLog::record('Members', "Created new {$validated['roles']} account & profile ({$identifier})");

        return redirect('/membermodule')->with('status', 'Member account and profile added.');
    }

    public function batchAction(Request $request)
    {
        
        $validated = $request->validate([
    'action'       => ['required', 'in:verify,change_role,delete,reset_password'],
    'member_ids'   => ['required', 'array', 'min:1'],
    'member_ids.*' => ['integer', 'exists:member_profiles,id'],
    'target_role'  => [
        'exclude_unless:action,change_role',
        'required',
        'string',
        'in:' . implode(',', self::ROLES),
    ],
]);
        $profiles = MemberProfile::with('user')
            ->whereIn('id', $validated['member_ids'])
            ->get();

        $count = 0;

        DB::transaction(function () use ($validated, $profiles, &$count) {
            switch ($validated['action']) {
                case 'verify':
                    $userIds = $profiles->pluck('user_id')->filter();
                    $count = User::whereIn('id', $userIds)
                        ->whereNull('email_verified_at')
                        ->update(['email_verified_at' => now()]);
                    ActivityLog::record('Members', "Batch verified email for {$count} member(s)");
                    break;

                case 'change_role':
                    $updates = ['roles' => $validated['target_role']];
                    if ($validated['target_role'] !== 'Student') {
                        $updates['student_status'] = null;
                    }
                    $count = MemberProfile::whereIn('id', $profiles->pluck('id'))
                        ->update($updates);
                    ActivityLog::record('Members', "Batch assigned role \"{$validated['target_role']}\" to {$count} member(s)");
                    break;

                case 'delete':
                    foreach ($profiles as $profile) {
                        if ($profile->user_id === auth()->id()) {
                            continue;
                        }
                        $user = $profile->user;
                        $profile->delete();
                        if ($user) {
                            $user->delete();
                        }
                        $count++;
                    }
                    ActivityLog::record('Members', "Batch deleted {$count} member account(s)");
                    break;

                case 'reset_password':
                    $userIds = $profiles->pluck('user_id')->filter()->reject(fn ($id) => $id === auth()->id());

                    $count = User::whereIn('id', $userIds)->update([
                        'password'              => Hash::make(Str::random(40)),
                        'password_reset_required' => true,
                    ]);

                    ActivityLog::record('Members', "Reset password state for {$count} member account(s)");
                    break;
            }
        });

        return redirect('/membermodule')->with('status', "Batch action completed ({$count} member(s) updated).");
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

        return view('membermodule', compact(
            'profiles',
            'totalMembers',
            'totalVerifiedMembers',
            'totalunverifiedMembers',
            'searchQuery',
            'totalHigherUps'
        ));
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

    return redirect()->route('members.show', $profile->id)
        ->with('status', 'Profile updated.');
}
}