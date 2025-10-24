<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $posts = Post::with('user:id,username,email', 'likes', 'comments')
            ->withCount('likes', 'comments')
            ->latest()
            ->paginate(10);

        $posts->map(function ($post) use ($request)
        {
            $post->liked_by_user = $post->likes->contains('user_id', $request->user()->id);
            $post->comments_by_user = $post->comments->contains('user_id', $request->user()->id);
            unset($post->likes, $post->comments);
            return $post;
        });


        return response()->json([
            'posts' => $posts
        ], 200);
    }

    public function feed(Request $request)
    {
        $user = $request->user();
        $following_id = $user->following()->pluck('following_id');
        $followedIds = $following_id->push($user->id);
        $posts = Post::with('user:id,username,email', 'likes', 'comments')
            ->whereIn('user_id', $followedIds)
            ->withCount('likes', 'comments')
            ->latest()
            ->paginate(10);

        $posts->map(function ($post) use($request) {
            $post->liked_by_user = $post->likes->contains('user_id', $request->user()->id);
            $post->comments_by_user = $post->comments->contains('user_id', $request->user()->id);
            unset($post->likes, $post->comments);
            return $post;
        });

        return response()->json(['feed' => $posts], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => 'required|string|max:1000',
            'image' => 'string|nullable'
        ]);
        $data['user_id'] = $request->user()->id;
        $post = Post::create($data);

        return response()->json([
            'message' => 'Post created successfully',
            'post' => $post
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post, Request $request)
    {
        $post->load('user:id,username,email')
            ->loadCount('likes');

        $post->liked_by_user = $post->likes->contains('user_id', $request->user()->id);
        unset($post->likes);

        return response()->json([
            'post' => $post
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $data = $request->validate([
            'content' => 'required|string|max:1000',
            'image' => 'string|nullable'
        ]);
        $post->update($data);
        return response()->json([
            'message' => 'Post updated successfully',
            'post' => $post
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json([
            'message' => 'Post deleted successfully'
        ], 200);
    }
}
