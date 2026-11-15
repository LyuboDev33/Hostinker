<?php

namespace App\Services;

use App\Models\UserHosting;
use Illuminate\Support\Facades\Auth;

class HostingService
{

    /**
     * Determine whether the currently authenticated user
     * has at least one active hosting account.
     *
     * @return bool
     */
    public function userHasHosting(): bool
    {
        if (!Auth::check()) {
            return false;
        }

        return UserHosting::where('user_id', Auth::id())
            ->where('status', 'active')
            ->exists();
    }

    /** Create the user hosting
     *
     */
    public function buyHostingPlan() {}

    public function destroyHostingPlan() {}


    /**
     * Calculate the total allocated storage across hosting accounts
     * whose resources have not been released.
     *
     * @return int
     */
    public function calculateAllocatedStorage(): int
    {
        return (int) UserHosting::whereNotIn('status', ['deleted', 'failed'])
            ->sum('storage_gb');
    }
}
