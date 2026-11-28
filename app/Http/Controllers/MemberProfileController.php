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
            'roles'          => ['nullable', 'string', 'max:100'],
        ]);

        MemberProfile::updateOrCreate(
            ['user_id' => auth()->id()],
            [
                'student_number' => $validated['student_number'],
                'course_year'    => $validated['course_year'],
                'section'        => $validated['section'] ?? null,
                'roles'          => $validated['roles'] ?? 'Member',
            ]
        );

        return redirect('/membermodule')->with('status', 'Member profile completed.');
    }
}