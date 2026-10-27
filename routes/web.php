<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicCardController;
use App\Http\Controllers\NfcRedirectController;

Route::get('/', function () {
    return view('welcome');
});

// Public Digital Business Card Profile
Route::get('/cards/{slug}', [PublicCardController::class, 'show'])
    ->name('cards.show');
    

// NFC Card Redirect

Route::get('/n/{token}', NfcRedirectController::class)
    ->name('nfc.redirect');

    