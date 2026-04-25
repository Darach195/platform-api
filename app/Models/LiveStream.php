<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LiveStream extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'stream_key',
        'status',
        'viewer_count',
        'likes_count',
        'gift_value',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

class Service extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'price',
        'delivery_days',
        'category',
        'level',
        'status',
        'orders_count',
        'rating',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'price' => 'decimal:2',
            'rating' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

class Project extends Model
{
    protected $fillable = [
        'client_id',
        'title',
        'description',
        'budget_min',
        'budget_max',
        'type',
        'category',
        'experience_level',
        'status',
        'proposals_count',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'budget_min' => 'decimal:2',
            'budget_max' => 'decimal:2',
            'expires_at' => 'datetime',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }
}

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'pending_balance',
        'lifetime_earnings',
    ];

    protected function casts(): array
    {
        return [
            'balance' => 'decimal:2',
            'pending_balance' => 'decimal:2',
            'lifetime_earnings' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}