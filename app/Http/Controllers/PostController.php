<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class PostController extends Controller
{
    

    public function SaveChanges( Post $post, Request $request){
   if (!auth()->check() || auth()->id() !== $post->user_id) {
    return redirect('/')->with('error', 'You do not have permission to edit this post.');
}
    
    
    $incomingFields = $request->validate([
        'title' => 'required',
        'body' => 'required'
    ]);
     $incomingFields['title'] = strip_tags($incomingFields['title']);
    $incomingFields['body'] = strip_tags($incomingFields['body']);

    $post->update($incomingFields);
    return redirect('/');

    }


    public function editPost(Post $post){
    if (!auth()->check() || auth()->id() !== $post->user_id) {
    return redirect('/')->with('error', 'You do not have permission to edit this post.');
}
    return view ('edit-post', ['post' => $post]);
    }



   public function createPost(Request $request)
   {
    $incomingFields = $request->validate([
        'title' => 'required',
        'body' => 'required'
    ]);
    $incomingFields['title'] = strip_tags($incomingFields['title']);
    $incomingFields['body'] = strip_tags($incomingFields['body']);
    $incomingFields['user_id'] = auth()->id();
    Post::create($incomingFields);
    return redirect('/');
   }
    

}

