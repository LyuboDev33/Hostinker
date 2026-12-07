<?php

use App\Http\Controllers\DomainController;
use App\Listeners\NameComWebhook;
use Illuminate\Support\Facades\Route;


/** Public webhook receiver */
Route::prefix('/api/v1')->group(function () {

    Route::post('/webhooks/namecom', [NameComWebhook::class, 'handle'])->name('webhooks.namecom');
    Route::get('/namecom/subscriptions', [NameComWebhook::class, 'retrieveAllWebhookSubscriptions'])->name('webhooks.namecom.subscriptions');
    Route::get('/namecom/subscriptions/{id}', [NameComWebhook::class, 'updateWebhookSubscription'])->whereNumber('id')->name('webhooks.namecom.update');
});


/** Protected administration routes */
Route::middleware(['auth', 'super_admin'])->group(function () {

    Route::prefix('/api/v1')->group(function () {

        /** Webhook subscriptions */
        Route::prefix('/webhooks')->group(function () {

            Route::get('/namecom/subscribe', [NameComWebhook::class, 'subscribe'])->name('webhooks.namecom.subscribe');
        });

        /** Domain management */
        Route::prefix('/domain')->group(function () {

            Route::get('/listing', [DomainController::class, 'listAllDomains']);
            Route::get('/register-domain/{domain_name}', [DomainController::class, 'registerDomain'])->name('register.domain');
        });
    });
});
