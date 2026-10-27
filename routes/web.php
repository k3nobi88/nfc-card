<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicCardController;

Route::get('/', function () {
    return view('welcome');
});

// Public Digital Business Card Profile
Route::get('/cards/{slug}', [PublicCardController::class, 'show'])
    ->name('cards.show');
