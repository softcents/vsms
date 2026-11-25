<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AccountController;
use App\Http\Controllers\Api\AudioController;
use App\Http\Controllers\Api\BalanceController;
use App\Http\Controllers\Api\CallController;
use App\Http\Controllers\Api\CallerController;
use App\Http\Controllers\Api\CampaignController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\DepositController;
use App\Http\Controllers\Api\GroupController;
use App\Http\Controllers\Api\OtpController;
use App\Http\Controllers\Api\TemplateController;
use App\Http\Controllers\Api\TTS\ArtistController;
use App\Http\Controllers\Api\TTS\LanguageController;
use App\Http\Controllers\Api\WhmcsProvisioningController;
use App\Http\Controllers\SsoController;
use App\Http\Middleware\EnsureApiIpWhitelisted;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum', EnsureApiIpWhitelisted::class]], function () {
    Route::prefix('account')->group(function () {
        Route::get('/', [AccountController::class, 'index']);
        Route::put('/', [AccountController::class, 'update']);
        Route::put('/password', [AccountController::class, 'changePassword']);

        Route::get('/balance', [BalanceController::class, 'show']);
    });

    Route::apiResource('audio', AudioController::class);
    Route::apiResource('groups', GroupController::class);
    Route::apiResource('contacts', ContactController::class);
    Route::apiResource('templates', TemplateController::class);
    Route::apiResource('callers', CallerController::class)->only('index');
    Route::apiResource('campaigns', CampaignController::class);
    Route::apiResource('calls', CallController::class)->only(['index', 'store', 'show']);
    Route::get('calls/send', [CallController::class, 'store'])->name('calls.send');

    Route::apiResource('otp', OtpController::class)->only('index', 'store');
    Route::get('otp/send', [OtpController::class, 'store'])->name('otp.send');

    Route::post('deposits/{deposit}/verify', [DepositController::class, 'verify'])->name('deposits.verify');
    Route::apiResource('deposits', DepositController::class)->only(['index', 'store', 'show']);

    Route::group(['prefix' => 'tts'], function () {
        Route::apiResource('languages', LanguageController::class)->only(['index', 'show']);
        Route::apiResource('artists', ArtistController::class)->only(['index', 'show']);
    });

    // Single Sign-On (SSO) Token Generation for WHMCS / External Portals
    Route::post('sso/token', [SsoController::class, 'generateToken'])->name('sso.token');
    Route::get('sso/token', [SsoController::class, 'generateToken'])->name('sso.token.get');

    // WHMCS Billing & Provisioning API (Admin & Resellers)
    Route::prefix('whmcs')->name('whmcs.')->group(function () {
        Route::get('/ping', [WhmcsProvisioningController::class, 'ping'])->name('ping');
        Route::get('/resources', [WhmcsProvisioningController::class, 'resources'])->name('resources');
        Route::get('/accounts/lookup', [WhmcsProvisioningController::class, 'lookup'])->name('accounts.lookup');
        Route::post('/accounts', [WhmcsProvisioningController::class, 'provision'])->name('accounts.provision');
        Route::get('/accounts/{userId}', [WhmcsProvisioningController::class, 'show'])->whereNumber('userId')->name('accounts.show');
        Route::post('/accounts/{userId}/credit', [WhmcsProvisioningController::class, 'credit'])->whereNumber('userId')->name('accounts.credit');
        Route::post('/accounts/{userId}/suspend', [WhmcsProvisioningController::class, 'suspend'])->whereNumber('userId')->name('accounts.suspend');
        Route::post('/accounts/{userId}/unsuspend', [WhmcsProvisioningController::class, 'unsuspend'])->whereNumber('userId')->name('accounts.unsuspend');
        Route::post('/accounts/{userId}/terminate', [WhmcsProvisioningController::class, 'terminate'])->whereNumber('userId')->name('accounts.terminate');
        Route::put('/accounts/{userId}/package', [WhmcsProvisioningController::class, 'changePackage'])->whereNumber('userId')->name('accounts.package');
        Route::put('/accounts/{userId}/password', [WhmcsProvisioningController::class, 'changePassword'])->whereNumber('userId')->name('accounts.password');
    });
});

Route::post('/sync/user', [\App\Http\Controllers\Api\UserSyncController::class, 'sync']);
