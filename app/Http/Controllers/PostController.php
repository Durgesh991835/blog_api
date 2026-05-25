<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Get All Posts
     */
    public function index(Request $request)
    {
        $posts = Post::with('user')
            ->when($request->search, function ($query) use ($request) {

                $query->where('title', 'like', '%' . $request->search . '%');
            })
            ->latest()
            ->paginate(5);

        return response()->json($posts);
    }

    /**
     * Create Post
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required'
        ]);

        $post = $request->user()->posts()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Post Created',
            'data' => $post
        ]);
    }

    /**
     * Single Post
     */
    public function show(string $id)
    {
        $post = Post::with('user')->findOrFail($id);

        return response()->json($post);
    }

    /**
     * Update Post
     */
    public function update(Request $request, string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id != auth()->id()) {

            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required'
        ]);

        $post->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Post Updated',
            'data' => $post
        ]);
    }

    /**
     * Delete Post
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->user_id != auth()->id()) {

            return response()->json([
                'message' => 'Unauthorized'
            ], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post Deleted'
        ]);
    }
}