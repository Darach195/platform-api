<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Video extends Model
{
    protected $fillable = [
        'user_id',
        'video_url',
        'thumbnail_url',
        'description',
        'likes_count',
        'comments_count',
        'views_count',
        'shares_count',
        'status',
        'duration',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function likes(): MorphMany
    {
        return $this->morphMany(VideoLike::class, 'likeable');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(VideoComment::class);
    }
}

class VideoLike extends Model
{
    protected $table = 'video_likes';

    protected $fillable = [
        'user_id',
        'video_id',
    ];

    public function likeable(): MorphMany
    {
        return $this->morphMany(VideoLike::class, 'likeable');
    }
}

class VideoComment extends Model
{
    protected $table = 'video_comments';

    protected $fillable = [
        'user_id',
        'video_id',
        'parent_id',
        'content',
        'likes_count',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    public function replies(): HasMany
    {
        return $this->hasMany(VideoComment::class, 'parent_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(VideoComment::class, 'parent_id');
    }
}