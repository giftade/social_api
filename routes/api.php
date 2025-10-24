<?php

use App\Http\Controllers\FollowController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;

Route::get('/ping', function ()
{
    return response()->json(['message' => 'API is working']);
});

Route::middleware('auth:sanctum')->group(function ()
{
    Route::get('/profile', [AuthController::class, 'profile']);

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('users', UserController::class);

    Route::apiResource('posts', PostController::class);

    Route::get('feed', [PostController::class, 'feed']);

    Route::post('posts/{post}/like', [LikeController::class, 'like']);
    Route::delete('posts/{post}/unlike', [LikeController::class, 'unlike']);

    Route::get('posts/{post}/comments',[CommentController::class, 'index']);
    Route::post('posts/{post}/comments',[CommentController::class, 'store']);

    Route::get('comments/{comment}',[CommentController::class, 'show']);
    Route::put('comments/{comment}',[CommentController::class, 'update']);
    Route::delete('comments/{comment}',[CommentController::class, 'destroy']);

    Route::post('users/{user}/follow', [FollowController::class, 'follow']);
    Route::delete('users/{user}/unfollow', [FollowController::class, 'unfollow']);

    Route::get('users/{user}/followers', [FollowController::class, 'followers']);
    Route::get('users/{user}/following', [FollowController::class, 'following']);
});

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);