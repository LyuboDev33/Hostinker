<?php

use App\Http\Controllers\CronJobs\DomainRenewalCronController;
use Illuminate\Support\Facades\Route;

/**
 * Cron job routes.
 */
Route::prefix('cron-jobs')->group(function () {

    /** Automatically renew domains approaching their expiration date. */
    Route::post('/domains/renew', [DomainRenewalCronController::class, 'renewDomains'])
        ->name('cron.domains.renew');

    /** Synchronize the status of pending external domain transfers. */
    Route::post('/domains/synchronize-transfers', [DomainRenewalCronController::class, 'synchronizeDomainTransfers'])
        ->name('cron.domains.synchronize-transfers');

});
