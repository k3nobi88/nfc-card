<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicCardController;
use App\Http\Controllers\NfcRedirectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// Public Digital Business Card Profile
Route::get('/cards/{slug}', [PublicCardController::class, 'show'])
    ->name('cards.show');
    

// NFC Card Redirect

Route::get('/n/{token}', NfcRedirectController::class)
    ->name('nfc.redirect');


Route::livewire('/dashboard', 'pages::dashboard')
    ->middleware('auth')
    ->name('dashboard');


Route::livewire('/login', 'pages::login')
    ->middleware('guest')
    ->name('login');
    

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');


Route::livewire('/dashboard/digital-cards', 'pages::digital-cards')
    ->middleware('auth')
    ->name('dashboard.digital-cards');


Route::livewire('/dashboard/nfc-cards', 'pages::nfc-cards')
    ->middleware('auth')
    ->name('dashboard.nfc-cards');

Route::livewire('/dashboard/business', 'pages::business')
    ->middleware('auth')
    ->name('dashboard.business');

Route::livewire('/dashboard/business/team-members', 'pages::team-members')
    ->middleware('auth')
    ->name('dashboard.business.team-members');

Route::livewire('/dashboard/select-workspace', 'pages::workspace-select')
    ->middleware('auth')
    ->name('dashboard.select-workspace');