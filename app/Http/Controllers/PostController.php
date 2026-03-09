<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Post::all();
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $fields = $request->validate([
        'title' => 'required|max:255',
        'body' => 'required',
    ]);

    $fields['user_id'] = auth()->id();

    $post = Post::create($fields);

    return response()->json($post);
}

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return $post;
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Post $post)
    {
        if ($post->user_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $fields = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required'
        ]);

        $post->update($fields);

        return $post;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        Gate::authorize('modify', $post);
        $post->delete();
        return ['message' => "The post ($post->id) has been deleted"];
    }

public function changeStatus(Request $request, Post $post)
{
    abort_if($post->user_id !== auth()->id(), 403, 'Only the author can change the post status');

    $validated = $request->validate([
        'status_id' => 'required|exists:post_statuses,id'
    ]);

    $post->update([
        'post_status_id' => $validated['status_id']
    ]);

    return response()->json([
        'message' => 'Post status updated',
        'post' => $post
    ]);
}
}
