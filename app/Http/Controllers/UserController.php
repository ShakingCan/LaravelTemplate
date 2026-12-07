<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\User;
use app\Models\Post;
use App\Models\MemberProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityLog;
use app\Models\Setting;


class UserController extends Controller
{




  /* old login
     public function login(Request $request){
        $incomingFields = $request->validate([
            'loginname' => 'required',
            'loginpassword' => 'required'
        ]);
        if(auth()->attempt(['name' => $incomingFields['loginname'], 'password' => $incomingFields['loginpassword']]))
        {
            $request->session()->regenerate();
            
        }
        return redirect('/membermodule');
        
    }
*/

public function login(Request $request)
{
    $incomingFields = $request->validate([
        'loginname'     => ['required', 'string'],
        'loginpassword' => ['required', 'string', 'min:8'],
    ]);

    $user = User::with('memberProfile')->where('name', $incomingFields['loginname'])->first();

    // If admin reset their password, their typed password becomes the new one on next login
    if ($user && $user->password_reset_required) {
        $user->update([
            'password'                => $incomingFields['loginpassword'],
            'password_reset_required' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLog::record('Members', "Set new password upon login after admin reset ({$user->name})");

        return $this->redirectAfterLogin($user);
    }

    if (auth()->attempt([
        'name'     => $incomingFields['loginname'],
        'password' => $incomingFields['loginpassword'],
    ])) {
        $request->session()->regenerate();

        return $this->redirectAfterLogin(auth()->user());
    }

    return back()->withErrors([
        'loginname' => 'Invalid username or password.',
    ])->onlyInput('loginname');
}

protected function redirectAfterLogin(User $user)
{
    $role = $user->memberProfile?->roles;

    if ($role && strcasecmp(trim($role), 'Adviser') === 0) {
        return redirect()->route('adviser.dashboard');
    }
    if ($role && strcasecmp(trim($role), 'Student') === 0) {
        return redirect()->route('student.dashboard');
    }

    return redirect('/dashboard');
}

    public function register(Request $request)
    {
        $incomingFields = $request->validate([ 
        'name' => ['required', 'min:3', 'max:20',Rule::unique('users','name')],
        'email' => ['required', 'email', Rule::unique('users','email')],
        'password' => ['required', 'min:8', 'max:255']
        ]);
        $incomingFields['password'] = bcrypt($incomingFields['password']);
        $user = User::create($incomingFields);
        auth()->login($user);
       event(new Registered($user));
        return redirect()->route('profile.create');
        
    }   
    
    public function logout()
    {
        auth()->logout();
        return redirect('/');
    }
public function studentDashboard()
{
    return view('student.student-dashboard');
}
public function Nsignup()
{
    return view('signup');
}
public function Nlogin()
{
    return view('login');
}    
public function index()
{
    $org = class_exists(\App\Models\Setting::class)
        ? \App\Models\Setting::forScope('org')
        : [];

    return view('index', compact('org'));
}



public function membermodule()
{
    $profiles = MemberProfile::with('user')->get();
    $totalMembers = MemberProfile::count();
    $totalHigherUps = MemberProfile::where('roles', '!=', 'Member')->count();
    $totalVerifiedMembers = MemberProfile::whereHas('user', function ($query) {
        $query->whereNotNull('email_verified_at');
    })->count();
    $totalunverifiedMembers = MemberProfile::whereHas('user', function ($query) {
        $query->whereNull('email_verified_at');
    })->count();
    $searchQuery = request('search');
    if ($searchQuery) {
        $profiles = $profiles->filter(function ($profile) use ($searchQuery) {
            return str_contains(strtolower($profile->student_number), strtolower($searchQuery)) ||
                   str_contains(strtolower($profile->course_year), strtolower($searchQuery)) ||
                   str_contains(strtolower($profile->section), strtolower($searchQuery)) ||
                   str_contains(strtolower($profile->roles), strtolower($searchQuery)) ||
                   str_contains(strtolower($profile->user->name), strtolower($searchQuery)) ||
                   str_contains(strtolower($profile->user->email), strtolower($searchQuery));
        });
    }

    //this block for getting the current logged in user's name and roles to display in the top right corner of the membermodule page
  $user = auth()->user();
$currentUserFirstNameInitial = strtoupper(substr(explode(' ', $user->name)[0], 0, 1));
$currentUserLastNameInitial = strtoupper(substr(explode(' ', $user->name)[1] ?? '', 0, 1));
$currentUserProfileName = $user->name;

$currentUserRoles = $user->memberProfile?->roles ?? 'Member';
$initials = collect(explode(' ', $currentUserProfileName))
    ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
    ->take(2)
    ->join('');


$currentUserProfileId = $user->memberProfile?->id;

    return view('membermodule', compact('profiles', 'totalMembers', 'totalVerifiedMembers', 'totalunverifiedMembers', 'searchQuery', 'totalHigherUps',
     'currentUserProfileName', 'currentUserRoles', 'currentUserFirstNameInitial', 'currentUserLastNameInitial', 'currentUserProfileId', 'initials'));
}




}
