<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostStatus;
use Illuminate\Http\Request;


class PostStatusController extends Controller
{
    /**
     * List all statuses with post counts
     */
    public function index()
    {
        // Get all statuses and include how many posts each has
        $statuses = PostStatus::withCount('posts')->get();

        return response()->json($statuses);
    }

    /**
     * Show a specific status with all posts
     */
    public function show(PostStatus $postStatus)
    {
        $postStatus->load('posts'); // eager load posts
        return response()->json($postStatus);
    }

    /**
     * Optional: Get posts by status name
     */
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
