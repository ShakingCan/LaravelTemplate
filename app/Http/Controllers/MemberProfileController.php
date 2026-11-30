<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityLog;
use Illuminate\Support\Str;

class MemberProfileController extends Controller
{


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
            'bio'            => ['nullable', 'string', 'max:500'],
            'roles'          => ['nullable', 'string', 'max:100'],
        ]);

        MemberProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'student_number' => $validated['student_number'],
                'course_year'    => $validated['course_year'],
                'section'        => $validated['section'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'bio'            => $validated['bio'] ?? null,
                'roles'          => $validated['roles'] ?? 'Member',
            ]
        );
        ActivityLog::record('Members', "Completed member profile ({$validated['student_number']})");
        return redirect('/membermodule')->with('status', 'Member profile completed.');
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
        $currentUserRoles       = $user?->memberProfile?->roles ?? 'Member';
        $initials               = collect(explode(' ', trim($currentUserProfileName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('') ?: 'U';
        $currentUserProfileId   = $user?->memberProfile?->id;

        return view('members.admin-create', compact(
            'currentUserProfileName',
            'currentUserRoles',
            'initials',
            'currentUserProfileId'
        ));
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255', 'unique:users,email'],
            'password'       => ['required', 'string', 'min:8'],
            'student_number' => ['required', 'string', 'max:50', 'unique:member_profiles,student_number'],
            'course_year'    => ['required', 'string', 'max:100'],
            'section'        => ['nullable', 'string', 'max:50'],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'bio'            => ['nullable', 'string', 'max:500'],
            'roles'          => ['nullable', 'string', 'max:100'],
        ]);

        DB::transaction(function () use ($validated) {
            $newUser = User::create([
                'name'              => $validated['name'],
                'email'             => $validated['email'],
                'password'          => Hash::make($validated['password']),
                'email_verified_at' => now(),
            ]);

            MemberProfile::create([
                'user_id'        => $newUser->id,
                'student_number' => $validated['student_number'],
                'course_year'    => $validated['course_year'],
                'section'        => $validated['section'] ?? null,
                'contact_number' => $validated['contact_number'] ?? null,
                'bio'            => $validated['bio'] ?? null,
                'roles'          => $validated['roles'] ?? 'Member',
            ]);
        });

        ActivityLog::record('Members', "Created new member profile ({$validated['student_number']})");

        return redirect('/membermodule')->with('status', 'Member account and profile added.');
    }


public function batchAction(Request $request)
{
    $validated = $request->validate([
        'action' => ['required', 'in:verify,change_role,delete,reset_password'],
        'member_ids'   => ['required', 'array', 'min:1'],
        'member_ids.*' => ['integer', 'exists:member_profiles,id'],
        'target_role'  => ['required_if:action,change_role', 'nullable', 'string', 'max:100'],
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
                $count = MemberProfile::whereIn('id', $profiles->pluck('id'))
                    ->update(['roles' => $validated['target_role']]);
                    ActivityLog::record('Members', "Batch assigned role \"{$validated['target_role']}\" to {$count} member(s)");
                break;

            case 'delete':
                foreach ($profiles as $profile) {
                    // Prevent deleting the currently logged-in admin
                    if ($profile->user_id === auth()->id()) {
                        continue;
                    }
                    $user = $profile->user;
                    $profile->delete();
                    if ($user) {
                        $user->delete();
                    }
                    $count++;
                    ActivityLog::record('Members', "Batch deleted {$count} member account(s)");
                break;
                }
                case 'reset_password':
                    $userIds = $profiles->pluck('user_id')->filter()->reject(fn ($id) => $id === auth()->id());

                    $count = User::whereIn('id', $userIds)->update([
                        'password'              => Hash::make(Str::random(40)), // locks old password immediately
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
    $totalHigherUps = MemberProfile::where('roles', '!=', 'Member')->count();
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

// MemberProfileController.php
public function update(Request $request, $id)
{
    $profile = MemberProfile::with('user')->findOrFail($id);

    // Strictly allow editing only if this profile belongs to the logged-in user
    if ($profile->user_id !== auth()->id()) {
        abort(403, 'You can only edit your own profile.');
    }

    $validated = $request->validate([
        'name'           => ['required', 'string', 'max:255'],
        'course_year'    => ['required', 'string', 'max:100'],
        'section'        => ['nullable', 'string', 'max:50'],
        'contact_number' => ['nullable', 'string', 'max:20'],
        'bio'            => ['nullable', 'string', 'max:500'],
    ]);

    DB::transaction(function () use ($validated, $profile) {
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
        ]);
    });
ActivityLog::record('Members', "Updated own profile ({$profile->student_number})");
    return redirect()->route('members.show', $profile->id)
        ->with('status', 'Profile updated.');
}





}