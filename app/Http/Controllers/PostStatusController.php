<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostStatus;
use Illuminate\Http\Request;


class PostStatusController extends Controller
{
    public function index()
    {
        $statuses = PostStatus::withCount('posts')->get();

        return response()->json($statuses);
    }

    public function show(PostStatus $postStatus)
    {
        $postStatus->load('posts'); // eager load posts
        return response()->json($postStatus);
    }

    public function postsByName($name)
    {
        $status = PostStatus::where('name', $name)->firstOrFail();
        $posts = $status->posts()->with('user')->get();

        return response()->json([
            'status' => $status->name,
            'posts' => $posts,
        ]);
    }

}
