<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\Domains\BackendTransferInternalDomainController;
use App\Http\Controllers\Backend\Domains\BackendTransferExternalDomainController;


Route::middleware('auth')->group(function () {

    /** Routes for internal domain transfers */
    Route::prefix('/transfers/internal')->group(function () {

        Route::get('/', [BackendTransferInternalDomainController::class, 'index'])->name('backend.domain-transfers.index');

        Route::post('/find-user', [BackendTransferInternalDomainController::class, 'findUser'])->middleware('throttle:10,1')->name('backend.domain-transfers.find-user');

        Route::post('/initiate', [BackendTransferInternalDomainController::class, 'initiateTransfer'])->middleware('throttle:10,1')->name('backend.domain-transfers.initiate');

        Route::get('/{internalDomainTransfer}', [BackendTransferInternalDomainController::class, 'show'])->whereNumber('internalDomainTransfer')->name('backend.domain-transfers.show');

        Route::post('/{internalDomainTransfer}/accept', [BackendTransferInternalDomainController::class, 'acceptTransfer'])->whereNumber('internalDomainTransfer')->name('backend.domain-transfers.accept');

        Route::post('/{internalDomainTransfer}/reject', [BackendTransferInternalDomainController::class, 'rejectTransfer'])->whereNumber('internalDomainTransfer')->name('backend.domain-transfers.reject');

        Route::post('/{internalDomainTransfer}/cancel', [BackendTransferInternalDomainController::class, 'cancelTransfer'])->whereNumber('internalDomainTransfer')->name('backend.domain-transfers.cancel');

    });


    /** Routes for external domain transfers */
    Route::prefix('/transfers/external')->group(function () {

        Route::get('/transfer', [BackendTransferExternalDomainController::class, 'transfer'])
            ->name('backend.domain.transfer');

        Route::post('/check-pricing', [BackendTransferExternalDomainController::class, 'checkDomainTransferPricing'])
            ->name('backend.domain.transfer.check-pricing');

        Route::post('/payment', [BackendTransferExternalDomainController::class, 'createPayment'])
            ->name('backend.domain.transfer.payment');

        Route::get('/verify-payment', [BackendTransferExternalDomainController::class, 'verifyPayment'])
            ->name('backend.domain.transfer.verify');

        Route::get('/apply-epp-code/{domainTransfer}', [BackendTransferExternalDomainController::class, 'showEppCode'])
            ->name('backend.domain.transfer.epp');

        Route::post('/apply-epp-code/{domainTransfer}', [BackendTransferExternalDomainController::class, 'applyEppCode'])
            ->name('backend.domain.transfer.epp.submit');



    });

});
