<?php

use App\Http\Controllers\DomainController;
use Illuminate\Support\Facades\Route;





/** Protected administration routes */
Route::middleware(['auth', 'super_admin'])->group(function () {

    Route::prefix('/api/v1')->group(function () {

        /** Webhook subscriptions */
        Route::prefix('/webhooks')->group(function () {

        });

        /** Domain management */
        Route::prefix('/domain')->group(function () {

            Route::get('/listing', [DomainController::class, 'listAllDomains']);
            Route::get('/register-domain/{domain_name}', [DomainController::class, 'registerDomain'])->name('register.domain');
        });
    });
});
