<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class SettingController extends Controller
{
    public function index()
    {
        return view('settings', [
            'org' => Setting::forScope('org'),
            'perPage' => Setting::perPage(),
        ]);
    }

    public function updateOrganization(Request $request)
    {
        Setting::putMany('org', $request->validate([
            'org_name'         => ['required', 'string', 'max:120'],
            'active_term'      => ['required', 'string', 'max:120'],
            'contact_email'    => ['nullable', 'email', 'max:150'],
            'hero_title'       => ['required', 'string', 'max:200'],
            'hero_paragraph_1' => ['required', 'string', 'max:1000'],
            'hero_paragraph_2' => ['required', 'string', 'max:1000'],
        ]));

        ActivityLog::record('Settings', 'Updated organization settings');

        return back()->with('success', 'Organization settings saved.');
    }

    public function updatePreferences(Request $request)
    {
        Setting::putMany('user:' . $request->user()->id, $request->validate([
            'per_page' => ['required', Rule::in([10, 25, 50])],
        ]));

        return back()->with('success', 'Preferences saved.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($data['password']),
        ])->save();

        ActivityLog::record('Settings', 'Updated account password');

        return back()->with('success', 'Password changed.');
    }
    
   
}