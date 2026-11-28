<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;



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

Route::get('/index', [UserController::class, 'index']);
Route::get('/signup', [UserController::class, 'Nsignup']);
Route::get('/login', [UserController::class, 'Nlogin']);
Route::get('/membermodule', [UserController::class, 'membermodule']);

//blogpost related routes
Route::post('/create-post',[PostController::class, 'createPost']);
//Route::get('/delete-post',[PostController::class, 'deletePost']);
Route::get('/edit-post/{post}',[PostController::class, 'editPost']);
Route::put('/edit-post/{post}',[PostController::class, 'SaveChanges']);
