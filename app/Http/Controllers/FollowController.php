<?php

namespace App\Http\Controllers;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow(User $user, Request $request)
    {
        $authUser = $request->user();

        if ($user->id == $authUser->id)
        {
            return response()->json([
                'message' => 'you cannot follow yourself.'
            ], 400);
        }

        $authUser->following()->syncWithoutDetaching($user->id);
        return response()->json([
            'message' => "You are now following {$user->username}"
        ], 200);
    }

    public function unfollow(User $user, Request $request)
    {
        $authUser = $request->user();

        $authUser->following()->detach($user->id);
        return response()->json([
            'message' => "You have unfollowed {$user->username}"
        ], 200);
    }

    public function following(User $user)
    {

        return response()->json([
            'count' => $user->following()->count(),
            'following' => $user->following()->get(['users.id', 'users.username'])
        ], 200);
    }

    public function followers(User $user)
    {
        return response()->json([
            'count' => $user->followers()->count(),
            'followers' => $user->followers()->get(['users.id', 'users.username'])
        ], 200);
    }
}
