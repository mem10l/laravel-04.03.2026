<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CommentController extends Controller 
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function index(Post $post)
    {
        $userId = auth()->id();
        $commentsQuery = $post->comments()->with('user');

        // Hide flagged comments for users who are not the post owner
        if ($post->user_id !== $userId) {
            $commentsQuery->whereNull('flagged_at');
        }

        return response()->json($commentsQuery->get());
    }

  
    public function store(Request $request, Post $post)
    {
        $fields = $request->validate([
            'contents' => 'required|string|max:1000'
        ]);

        $comment = $post->comments()->create([
            'contents' => $fields['contents'],
            'user_id' => auth()->id()
        ]);

        return response()->json($comment);
    }

    public function show(Post $post, Comment $comment)
    {
        if ($comment->post_id !== $post->id) {
            return response()->json(['error' => 'Comment does not belong to this post'], 404);
        }

        if ($comment->flagged_at && $post->user_id !== auth()->id()) {
            return response()->json(['error' => 'Comment is hidden'], 403);
        }

        return response()->json($comment);
    }

    public function update(Request $request, Comment $comment)
    {
        if ($comment->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $fields = $request->validate([
            'contents' => 'required|string|max:1000'
        ]);

        $comment->update($fields);

        return response()->json($comment);
    }

    public function destroy(Post $post, Comment $comment)
    {
        if ($comment->post_id !== $post->id) {
            return response()->json(['error' => 'Comment does not belong to this post'], 404);
        }

        $userId = auth()->id();

        if ($comment->user_id !== $userId && $post->user_id !== $userId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment->delete();

        return response()->json(['message' => 'Comment deleted'], 200);
    }

    /**
     * Flag a comment (only post owner)
     */
    public function flag(Post $post, Comment $comment)
    {
        if ($post->user_id !== auth()->id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $comment->update([
            'flagged_at' => Carbon::now()
        ]);

        return response()->json(['message' => 'Comment flagged successfully'], 200);
    }
}