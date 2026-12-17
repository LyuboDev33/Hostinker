<?php

namespace App\Models\Dashboard;

use App\Models\Dashboard\UserWebsite;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserDatabase extends Model
{
    protected $fillable = [
        'user_id',
        'user_website_id',
        'database_name',
        'database_username',
        'database_password',
    ];

    protected $hidden = [
        'database_password',
    ];

    protected $casts = [
        'database_password' => 'encrypted',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(UserWebsite::class, 'user_website_id');
    }
}