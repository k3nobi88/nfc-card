<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DigitalCardController;
use App\Http\Controllers\Api\VCardController;
use App\Http\Controllers\Api\QrCodeController;
use App\Http\Controllers\Api\SocialLinkController;
use App\Http\Controllers\Api\CustomLinkController;
use App\Http\Controllers\Api\NfcCardController;
use App\Http\Controllers\Api\NfcCardClaimController;

// Public vCard download
Route::get('/cards/{slug}/vcard', [VCardController::class, 'download'])
    ->name('cards.vcard');

// Public QR Code generation
Route::get('/cards/{slug}/qrcode', [QrCodeController::class, 'generate'])
    ->name('cards.qrcode');

// Public authentication routes
Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});


/*
|--------------------------------------------------------------------------
| Protected API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    // Allow authenticated users to check their account.
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Allow logout even when email is not verified.
    Route::post('/logout', [AuthController::class, 'logout']);

    /*
    |--------------------------------------------------------------------------
    | Verified Users Only
    |--------------------------------------------------------------------------
    */

    Route::middleware(['verified', 'customer'])->group(function () {

        // Digital Business Card CRUD
        Route::apiResource(
            'digital-cards',
            DigitalCardController::class
        );

        // Social Links CRUD
        Route::apiResource(
            'digital-cards.social-links',
            SocialLinkController::class
        );

        // Custom Links CRUD
        Route::apiResource(
            'digital-cards.custom-links',
            CustomLinkController::class
        );

        // Secure NFC Card Claim
        Route::post(
            'nfc-cards/claim',
            NfcCardClaimController::class
        )
            ->middleware('throttle:5,1')
            ->name('nfc-cards.claim');

        // Physical NFC Cards
        Route::apiResource(
            'nfc-cards',
            NfcCardController::class
        )->except(['store', 'destroy']);

    });

});
