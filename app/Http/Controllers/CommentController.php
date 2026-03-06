<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;


class CommentController extends Controller 
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Post $post)
    {
        return response()->json($post->comments()->with('user')->get());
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
        return response()->json($comment);
    }

    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment); 

        $fields = $request->validate([
            'contents' => 'required|string|max:1000'
        ]);

        $comment->update($fields);

        return response()->json($comment);
    }

    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return response()->json(null);
    }
}