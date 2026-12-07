<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainTransfer extends Model
{
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_AWAITING_EPP = 'awaiting_epp';
    public const STATUS_PENDING_TRANSFER = 'pending_transfer';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'domain_name',
        'price',
        'currency',
        'is_paid',
        'stripe_checkout_session_id',
        'stripe_payment_intent_id',
        'checkout_attempt_id',
        'paid_at',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
