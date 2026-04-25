<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceOrder extends Model
{
    protected $fillable = [
        'service_id',
        'buyer_id',
        'requirements',
        'amount',
        'status',
        'delivered_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'amount' => 'decimal:2',
            'delivered_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }
}

class ProjectProposal extends Model
{
    protected $fillable = [
        'project_id',
        'freelancer_id',
        'cover_letter',
        'bid_amount',
        'delivery_days',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'bid_amount' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }
}

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'reference_type',
        'reference_id',
        'amount',
        'fee',
        'status',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'amount' => 'decimal:2',
            'fee' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

class Withdrawal extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'method',
        'account_details',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'string',
            'amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}