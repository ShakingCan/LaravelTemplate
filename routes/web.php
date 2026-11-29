<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use App\Http\Controllers\MemberProfileController;
use App\Http\Controllers\EventController;



//verify stuff
//Auth::routes(['verify' => true]);
Route::get('/email/verify', function () {
    return view('auth.verify-email'); // or redirect('/') if you don't have a separate notice view yet
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();

    return redirect('/membermodule'); // or wherever you want them to land after verifying
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();

    return back()->with('message', 'Verification link sent!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

//member profile routes
Route::middleware('auth')->group(function () {
    Route::get('/onboarding/profile', [MemberProfileController::class, 'create'])->name('profile.create');
    Route::post('/onboarding/profile', [MemberProfileController::class, 'store'])->name('profile.store');
});




Route::get('/', function () {
$posts = [];

     //uses relationship to get posts for logged in user    
if(auth()->check()){
 $posts = auth()->user()->posts()->latest()->get();
 return view('home', ['posts'=>$posts]);
}
//below uses no relationship, just gets all posts
//$posts = Post::where('user_id', auth()->id())->get();
    return view('index');
});

Route::post('/register',[UserController::class, 'register']);
Route::post('/login',[UserController::class, 'login']);
Route::post('/logout',[UserController::class, 'logout']);

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/index', [UserController::class, 'index']);
Route::get('/signup', [UserController::class, 'Nsignup']);
Route::get('/login', [UserController::class, 'Nlogin']);


Route::get('/membermodule', [UserController::class, 'membermodule'])->name('membermodule');
Route::get('/members/add', [MemberProfileController::class, 'adminCreate'])->name('members.admin.create');
Route::post('/members/add', [MemberProfileController::class, 'adminStore'])->name('members.admin.store');


Route::middleware('auth')->group(function () {
   // Route::get('/membermodule', [UserController::class, 'membermodule'])->name('membermodule');
    //Route::get('/members/{id}', [MemberProfileController::class, 'show'])->name('members.show');
    // existing profile.create & profile.store routes...
    Route::get('/members/{id}', [MemberProfileController::class, 'show'])->name('members.show');
});


//blogpost related routes
Route::post('/create-post',[PostController::class, 'createPost']);
//Route::get('/delete-post',[PostController::class, 'deletePost']);
Route::get('/edit-post/{post}',[PostController::class, 'editPost']);
Route::put('/edit-post/{post}',[PostController::class, 'SaveChanges']);


//event related routes 
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
Route::post('/events', [EventController::class, 'store'])->name('events.store');
Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');