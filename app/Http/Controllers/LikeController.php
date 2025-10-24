<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Http\Request;

class LikeController extends Controller
{
    /**
     * Like Post.
     */
    public function like(Post $post, Request $request)
    {
        $exists = Like::where('user_id', $request->user()->id)
            ->where('post_id', $post->id)
            ->first();

        if ($exists)
        {
            return response()->json([
                'message' => "Already liked this post"
            ], 400);
        }

        $like = Like::create([
            'user_id' => $request->user()->id,
            'post_id' => $post->id
        ]);

        return response()->json([
            'message' => 'Post liked',
            'like' => $like,
        ], 201);
    }

    public function unlike(Post $post, Request $request)
    {
        $like = Like::where('user_id', $request->user()->id)
            ->where('post_id', $post->id)
            ->first();

        if (!$like) {
            return response()->json([
                'message' => "You haven't liked this post"
            ], 400);
        }

        $like->delete();

        return response()->json([
            'message' => 'Post unliked'
        ], 201);
    }
}
