<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- add this

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'body', 'user_id', 'post_status_id']; // include post_status_id

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all comments for this post
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get the status for this post
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(PostStatus::class, 'post_status_id');
    }
}