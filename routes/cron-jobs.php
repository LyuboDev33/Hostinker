<?php

use App\Http\Controllers\CronJobs\DomainCronController;
use Illuminate\Support\Facades\Route;

Route::prefix('cron-jobs')->group(function () {

    Route::post('/domains/renew', [DomainCronController::class, 'renewDomains'])
        ->name('cron.domains.renew');

});
