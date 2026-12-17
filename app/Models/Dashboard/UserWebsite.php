<?php

namespace App\Models\Dashboard;

use App\Models\Dashboard\UserDatabase;
use App\Models\Domain;
use App\Models\User;
use App\Models\UserHosting;
use id;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserWebsite extends Model
{
    protected $table = 'user_websites';

    public const TYPE_CUSTOM = 'custom';
    public const TYPE_WORDPRESS = 'wordpress';

    public const STATUS_PENDING = 'pending';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_SUSPENDED = 'suspended';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'domain_id',
        'user_hosting_id',
        'type',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function domain(): BelongsTo
    {
        return $this->belongsTo(Domain::class);
    }

    public function userHosting(): BelongsTo
    {
        return $this->belongsTo(UserHosting::class);
    }

    public function databases(): HasMany
{
    return $this->hasMany(UserDatabase::class, 'user_website_id');
}

}
