<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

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

        return redirect('/membermodule')->with('status', 'Member account and profile added.');
    }




}