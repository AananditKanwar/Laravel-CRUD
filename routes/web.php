<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PostController;
use App\Models\Post;

Route::get('/', function () {
    $posts = [];

    // making use of the model relationships
    if(auth()->check()){
        $posts = auth()->user()->usersPosts()->latest()->get();
    }
    
    // $posts = Post::where('user_id', auth()->id())->get();
    // $posts = Post::all();
    return view('home', ['posts' => $posts]);
});

Route::post('register', [UserController::class, 'register']);
Route::post('logout', [UserController::class, 'logout']);
Route::post('login', [UserController::class, 'login']);

// blog related routes
Route::post('create-post', [PostController::class, 'createPost']);
Route::get('edit-post/{post}', [PostController::class, 'showEditScreen']);
Route::put('edit-post/{post}', [PostController::class, 'actuallyUpdatePost']);
Route::delete('delete-post/{post}', [PostController::class, 'deletePost']);