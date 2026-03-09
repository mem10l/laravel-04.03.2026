<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use App\Models\PublishedScope;

class Post extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'body', 'user_id', 'post_status_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(PostStatus::class, 'post_status_id');
    }

    protected static function booted()
    {
        static::addGlobalScope(new PublishedScope);
    }

    public function scopeWithComments($query): Builder
    {
        return $query->with('comments.user');
    }
}