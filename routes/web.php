<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('posts', PostController::class);
Route::get('posts/trashed', [PostController::class, 'trashed']);
Route::delete('/posts/{id}', [PostController::class, 'destroy']);
Route::patch('/posts/{id}/restore', [PostController::class, 'restore']);
Route::delete('/posts/{id}/force', [PostController::class, 'forceDelete']);

Route::post('/posts/{id}/comment', [CommentController::class, 'store'])->name('comments.store');

Route::resource('users', UserController::class);
