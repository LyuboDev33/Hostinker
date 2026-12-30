<?php

use App\Http\Controllers\Backend\BackendDatabaseController;
use App\Http\Controllers\Backend\BackendDirectoriesController;
use App\Http\Controllers\Backend\BackendDomainController;
use App\Http\Controllers\Backend\BackendFilesController;
use App\Http\Controllers\Backend\BackendHostingController;
use App\Http\Controllers\Backend\BackendWebsitesController;
use App\Http\Controllers\DomainController;
use App\Http\Controllers\FrontEndController;
use App\Http\Controllers\HostingController;
use App\Http\Controllers\Payments\HostingPaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::fallback(function () {
    return view('errors.404');
});



Route::get('/',        [FrontEndController::class, 'welcome'])->name('welcome');
Route::get('/contact', [FrontEndController::class, 'contact'])->name('contact');
Route::get('/about',   [FrontEndController::class, 'about'])->name('about');
// Route::get('/pricing', [FrontEndController::class, 'pricing'])->name('pricing');
Route::get('/legal/conditions',     [FrontEndController::class, 'conditions'])->name('legal.conditions');
Route::get('/legal/privacy-policy', [FrontEndController::class, 'privacy'])->name('legal.privacy');

# Hosting routing
Route::prefix('/hosting')->group(function () {
    Route::get('/', [HostingController::class, 'index'])->name('hosting.shared');
    // Route::get('/wordpress', [HostingController::class, 'wordpress'])->name('hosting.wordpress');
});


/** All Subscription Routing  */
Route::prefix('/subscription')->group(function () {
    Route::post('/create/{priceId}/{plan}', [HostingPaymentController::class, 'createSubscription'])->name('subscription.create');
    Route::get('/verify', [HostingPaymentController::class, 'verifySubscription'])->name('subscription.verify');
    Route::post('/cancel/{hostingId}', [HostingPaymentController::class, 'cancelSubscription'])->whereNumber('hostingId')->name('subscription.cancel');
    Route::get('/fail', [HostingPaymentController::class, 'fail'])->name('subscription.fail');
    Route::get('/{hostingId}', [HostingPaymentController::class, 'subscription'])->whereNumber('hostingId')->name('subscription.show');
});


# Domain routing
Route::prefix('/domain')->group(function () {
    Route::get('/', [DomainController::class, 'domain'])->name('domain');
    Route::get('/transfer', [DomainController::class, 'transfer'])->name('domain.transfer');
    Route::get('/migration', [DomainController::class, 'migration'])->name('domain.migration');


    Route::post('/check-availability', [DomainController::class, 'checkAvailability'])->name('domain.check.availability');
    Route::post('/add-domain-to-cart/{domainName}', [DomainController::class, 'addDomainToCart'])->name('domain.add.to.cart');
    Route::post('/register-domain', [DomainController::class, 'registerDomain'])->name('domain.register');

    Route::get('/cart', [DomainController::class, 'cart'])->name('domain.cart');
    Route::delete('/cart/destroy', [DomainController::class, 'cartDestroy'])->name('domain.cart.destroy');
    Route::get('/tlds', [DomainController::class, 'getTldPricing']);
    Route::get('/list', [DomainController::class, 'listAllDomains']);

    Route::get('/payment/success', [DomainController::class, 'successfullPayment'])->name('successPayment');
    Route::get('/payment/fail', [DomainController::class, 'failPayment'])->name('failPayment');
    Route::get('/payment/complete', [DomainController::class, 'completeDomainPayment'])->name('completeDomainPayment');
});



Route::get('/dashboard', function () {
    return view('Backend.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/** All authentication routes under auth middleware */
Route::middleware('auth')->group(function () {

    Route::prefix('/dashboard/domains')->group(function () {

        Route::get('/', [BackendDomainController::class, 'index'])->name('backend.domain.index');
        Route::patch('/update/{domain_name}', [BackendDomainController::class, 'update'])->name('backend.domain.update');

        // Domain management
        Route::get('/{domainName}/manage', [BackendDomainController::class, 'domainManage'])->name('backend.domain.manage');
        Route::post('/get-auth-code/{domainName}', [BackendDomainController::class, 'getDomainAuthCode'])->name('backend.domain.get-auth-code');
        Route::post('/change-lock', [BackendDomainController::class, 'changeDomainLock'])->name('backend.domain.change-lock');

        // Domain renewals
        Route::get('/renew', [BackendDomainController::class, 'renewDomain'])->name('backend.domain.renew');

        // Nameservers
        Route::get('/nameservers/{domain}', [BackendDomainController::class, 'retrieveNameservers'])->name('backend.domain.nameservers');
        Route::put('/nameservers/update/{domain}', [BackendDomainController::class, 'updateNameservers'])->name('backend.domain.update.nameservers');

        // DNS Records
        Route::get('/dns-records/{domain}', [BackendDomainController::class, 'retrieveDNSrecords'])->name('backend.domain.dns-records');
        Route::post('/dns-records/{domain}/create', [BackendDomainController::class, 'createDNSrecord'])->name('backend.create.dns-record');
        Route::put('/domains/{domain}/dns-records/{recordId}', [BackendDomainController::class, 'updateDNSrecord'])->name('backend.update.dns-record');
        Route::delete('/domains/{domain}/dns-records/{recordId}', [BackendDomainController::class, 'deleteDNSrecord'])->name('backend.delete.dns-record');
    });

    /** ------------------------------------------------------------------------------------------------------------- */
    /**                                 Below is the section for uploading websites
     *        Here is the middleware that controls whether you have an active subscription or not and what you can do
     */


    Route::prefix('websites')->group(function () {

        Route::get('/', [BackendWebsitesController::class, 'index'])
            ->name('backend.websites.index');

        /** Routes that require active hosting */
        Route::middleware(['active.hosting'])->group(function () {

            // SSH access
            Route::prefix('ssh-access')->group(function () {

                Route::get('/{domainName}', [BackendWebsitesController::class, 'sshAccess'])
                    ->name('backend.websites.ssh-access');

                Route::post('/{userHosting}/enable', [BackendWebsitesController::class, 'enableSSH'])
                    ->name('backend.websites.enable-ssh');

                Route::post('/{userHosting}/password', [BackendWebsitesController::class, 'updateSSHPassword'])
                    ->name('backend.websites.update-ssh-password');
            });


            // Website types
            Route::prefix('website-type')->group(function () {

                // Custom websites
                Route::get('/create-website/{userHosting}', [BackendWebsitesController::class, 'createWebsiteView'])
                    ->name('backend.websites.create-website');

                Route::post('/connect-empty-website/{userHosting}', [BackendWebsitesController::class, 'connectEmptyWebsite'])
                    ->name('backend.websites.connect-empty-website');

                // WordPress websites
                Route::get('/create-wordpress/{userHosting}', [BackendWebsitesController::class, 'createWordPressView'])
                    ->name('backend.websites.create-wordpress');

                Route::post('/connect-wordpress/{userHosting}', [BackendWebsitesController::class, 'connectWordPressWebsite'])
                    ->name('backend.websites.connect-wordpress');
            });


            // Directory management
            Route::prefix('directory-change')->group(function () {

                Route::post('/files/{domainName}/create-directory', [BackendDirectoriesController::class, 'createDirectory'])
                    ->name('backend.files.create-directory');

                Route::delete('/files/{domainName}/delete-directory', [BackendDirectoriesController::class, 'deleteDirectory'])
                    ->name('backend.files.delete-directory');
            });


            // File management
            Route::prefix('file-change')->group(function () {

                Route::post('/files/{domainName}/create-file', [BackendFilesController::class, 'createFile'])
                    ->name('backend.files.create-file');

                Route::delete('/files/{domainName}/delete-file', [BackendFilesController::class, 'deleteFile'])
                    ->name('backend.files.delete-file');

                Route::post('/files/{domainName}/save-file', [BackendFilesController::class, 'saveFile'])
                    ->name('backend.files.save-file');

                Route::post('/files/{domainName}/upload-file', [BackendFilesController::class, 'uploadFile'])
                    ->name('backend.files.upload-file');

                Route::post('/files/{domainName}/rename', [BackendFilesController::class, 'renameFolderOrFile'])
                    ->name('backend.files.rename');
            });


            // PHP configuration
            Route::get('/php-configuration/{domainName}', [BackendWebsitesController::class, 'phpConfig'])
                ->name('backend.websites.php-configuration');

            Route::post('/php-configuration/{userHosting}', [BackendWebsitesController::class, 'updatePhpConfig'])
                ->name('backend.websites.update-php-configuration');


            // Database management
            Route::prefix('databases')->group(function () {

                Route::get('/{domainName}', [BackendDatabaseController::class, 'database'])
                    ->name('backend.databases.index');

                Route::post('/{domainName}/create-database', [BackendDatabaseController::class, 'createDatabase'])
                    ->name('backend.databases.create');

                Route::put('/{domainName}/update-database/{database}', [BackendDatabaseController::class, 'updateDatabase'])
                    ->name('backend.databases.update');

                Route::delete('/{domainName}/delete-database/{database}', [BackendDatabaseController::class, 'deleteDatabase'])
                    ->name('backend.databases.delete');

                Route::post('/{domainName}/phpmyadmin/{database}', [BackendDatabaseController::class, 'phpMyAdmin'])
                    ->name('backend.databases.phpmyadmin');
            });


            // File manager
            Route::get('/files/{domainName}/content', [BackendWebsitesController::class, 'showFileContent'])
                ->name('backend.files.content');

            Route::get('/files/{domainName}/{path?}', [BackendWebsitesController::class, 'showFileManager'])
                ->where('path', '.*')
                ->name('backend.files.show');


            // Website overview
            Route::get('/{domainName}', [BackendWebsitesController::class, 'show'])
                ->name('backend.websites.show');
        });
    });

    /** Hosting plans of a user routing */
    Route::prefix('my-hosting-plans')->group(function () {

        Route::get('/', [BackendHostingController::class, 'index'])->name('backend.hosting-plan.index');
        Route::get('/{id}', [BackendHostingController::class, 'show'])->name('backend.hosting-plan.show');
        Route::post('/{id}/cancel', [BackendHostingController::class, 'cancel'])->name('backend.hosting-plan.cancel');
    });



    /** Profile update routing */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
require __DIR__ . '/api.php';
require __DIR__ . '/admin.php';
require __DIR__ . '/dashboard/domain-transfers.php';
require __DIR__ . '/cron-jobs.php';
