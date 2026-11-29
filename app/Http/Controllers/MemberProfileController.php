<?php

namespace App\Http\Controllers;

use App\Models\MemberProfile;
use Illuminate\Http\Request;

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
    

}