<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostStatusController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('posts', PostController::class);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::apiResource('posts.comments', CommentController::class)->middleware('auth:sanctum');
Route::apiResource('comment-statuses', PostStatusController::class)->only(['index', 'show']);
Route::patch('/posts/{post}/status', [PostController::class, 'changeStatus'])
    ->middleware('auth:sanctum');
Route::patch('/posts/{post}/comments/{comment}/flag', [CommentController::class, 'flag'])
    ->middleware('auth:sanctum');