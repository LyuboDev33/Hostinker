<?php

namespace App\Models;

use App\Models\Dashboard\InternalDomainTransfer;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Domain extends Model
{

    // public const STATUSES = [
    //     'active' => 'Активен',
    //     'expired' => 'Изтекъл',
    //     'pending' => 'В процес',
    //     'neutral' => 'Очаква информация',
    //     'expecting_transfer' => 'Очаква трансфер'
    // ];

    protected $fillable = [
        'user_id',
        'domain_name',
        'price',
        'is_active',
        'is_used',
        'is_domain_locked',
        'period_in_years',
        'registered_at',
        'expires_at',

        /** Automatic renewal fields. */
        'auto_renew',

    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'expires_at'    => 'datetime',
        'price'         => 'decimal:2',
        'is_active'     => 'boolean'
    ];


    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the internal transfer history of the domain.
     *
     * @return HasMany
     */
    public function internalTransfers(): HasMany
    {
        return $this->hasMany(InternalDomainTransfer::class, 'domain_id');
    }
}
