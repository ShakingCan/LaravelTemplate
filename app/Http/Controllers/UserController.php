<?php

namespace App\Http\Controllers;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use App\Models\User;
use app\Models\Post;
use App\Models\MemberProfile;

class UserController extends Controller
{
        public function login(Request $request){
        $incomingFields = $request->validate([
            'loginname' => 'required',
            'loginpassword' => 'required'
        ]);
        if(auth()->attempt(['name' => $incomingFields['loginname'], 'password' => $incomingFields['loginpassword']]))
        {
            $request->session()->regenerate();
            
        }
        return redirect('/');
        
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
        return redirect('/');
    }   
    public function logout()
    {
        auth()->logout();
        return redirect('/');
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
    return view('index');
}



public function membermodule()
{
    $profiles = MemberProfile::with('user')->get();
    $totalMembers = MemberProfile::count();



    return view('membermodule', compact('profiles', 'totalMembers'));
}




}
