<?php

namespace App\Models;

use App\Models\Admin\HostingPlan;
use App\Models\Admin\VPS;
use App\Models\Dashboard\UserWebsite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserHosting extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_DELETED = 'deleted';
    public const STATUS_CANCELLATION_REQUESTED = 'cancellation_requested';
    public const STATUS_CANCELED = 'canceled';
    public const STATUS_PENDING = 'pending';

    public const STATUSES = [
        self::STATUS_ACTIVE,
        self::STATUS_DELETED,
        self::STATUS_CANCELLATION_REQUESTED,
        self::STATUS_CANCELED,
        self::STATUS_PENDING
    ];

    protected $table = 'user_hosting';

    protected $fillable = [
        'user_id',
        'hosting_plan_id',
        'vps_id',
        'stripe_subscription_id',
        'storage_gb',
        'ssh_port',
        'container_name',
        'starts_at',
        'last_paid_at',
        'expires_at',
        'suspended_at',
        'deletion_due_at',
        'resources_deleted_at',
        'status',
    ];

    protected $casts = [
        'storage_gb' => 'integer',
        'starts_at' => 'datetime',
        'last_paid_at' => 'datetime',
        'expires_at' => 'datetime',
        'suspended_at' => 'datetime',
        'deletion_due_at' => 'datetime',
        'resources_deleted_at' => 'datetime',
    ];

    /**
     * Get the user who owns this hosting account.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the hosting plan purchased for this account.
     */
    public function hostingPlan(): BelongsTo
    {
        return $this->belongsTo(HostingPlan::class, 'hosting_plan_id');
    }

    /**
     * Get the VPS assigned to this hosting account.
     */
    public function vps(): BelongsTo
    {
        return $this->belongsTo(VPS::class, 'vps_id');
    }

    /**
     * Get all websites associated with this hosting account.
     */
    public function websites(): HasMany
    {
        return $this->hasMany(UserWebsite::class, 'user_hosting_id');
    }
}
