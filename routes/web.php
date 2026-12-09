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
use App\Http\Controllers\DocumentController;    
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Student\StudentEventController;
use App\Http\Controllers\Student\StudentUserController;
use App\Http\Controllers\Student\StudentAnnouncementController;
use App\Http\Controllers\Student\StudentDocumentController;
use App\Http\Controllers\Student\StudentMemberProfileController;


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

Route::middleware('auth')->prefix('student')->name('student.')->group(function () {
    Route::get('/student-dashboard', [StudentDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/membermodule', [StudentMemberProfileController::class, 'index'])
        ->name('membermodule');

    Route::get('/announcements', [StudentAnnouncementController::class, 'index'])
        ->name('announcements');

    Route::get('/events', [StudentEventController::class, 'index'])
        ->name('events');

    Route::get('/documents', [StudentDocumentController::class, 'index'])
        ->name('documents');
    
    Route::get('/student-member-profile', [StudentMemberProfileController::class, 'StudentMemberProfile'])
        ->name('student-member-profile');
    
    Route::put('/student-member-profile/{id}', [StudentMemberProfileController::class, 'update'])
    ->name('members.update');

   Route::post('/events/{event}/toggle-join', [StudentEventController::class, 'toggleJoin'])
    ->name('events.toggle-join');
});



Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/index', [UserController::class, 'index']);
Route::get('/signup', [UserController::class, 'Nsignup']);
Route::get('/login', [UserController::class, 'Nlogin']);

Route::get('/membermodule', [MemberProfileController::class, 'index'])->name('membermodule');
Route::get('/members/add', [MemberProfileController::class, 'adminCreate'])->name('members.admin.create');
Route::post('/members/add', [MemberProfileController::class, 'adminStore'])->name('members.admin.store');
Route::post('/members/batch', [MemberProfileController::class, 'batchAction'])
    ->name('members.batch');
Route::put('/members/{id}', [MemberProfileController::class, 'update'])->name('members.update');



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

Route::middleware('auth')->group(function () {
    // Every signed-in member
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings/preferences', [SettingController::class, 'updatePreferences'])->name('settings.preferences');
    Route::put('/settings/password', [SettingController::class, 'updatePassword'])
        ->middleware('throttle:6,1')->name('settings.password');

    // Officers only
    Route::middleware('can:manage-org')->group(function () {
     
        Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('/documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
        Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
        Route::patch('/announcements/{announcement}/pin', [AnnouncementController::class, 'pin'])->name('announcements.pin');
        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
        
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
    Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{report}/export', [ReportController::class, 'export'])->name('reports.export');
    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy');
            
       
        

        Route::put('/settings/organization', [SettingController::class, 'updateOrganization'])->name('settings.organization');
    });
});

Route::middleware(['auth', 'can:manage-org'])->group(function () {
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});


require __DIR__.'/adviser.php';