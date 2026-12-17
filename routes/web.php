<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicCardController;
use App\Http\Controllers\NfcRedirectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\TeamInvitationController;
use App\Http\Controllers\NfcActivationController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

Route::get('/', function () {
    return view('welcome');
});

// Public Digital Business Card Profile
Route::get('/cards/{slug}', [PublicCardController::class, 'show'])
    ->name('cards.show');


// NFC Card Redirect

Route::get('/n/{token}', NfcRedirectController::class)
    ->name('nfc.redirect');

Route::get('/activate/{token}', NfcActivationController::class)
    ->name('nfc.activate');


Route::livewire('/dashboard', 'pages::dashboard')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard');


Route::livewire('/login', 'pages::login')
    ->middleware('guest')
    ->name('login');

Route::livewire('/register', 'pages::register')
    ->middleware('guest')
    ->name('register');

// NFC Connect — Password recovery (Laravel password broker).
Route::get('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showRequestForm'])
    ->middleware('guest')->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'sendLink'])
    ->middleware(['guest', 'throttle:5,1'])->name('password.email');
Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\PasswordResetController::class, 'showResetForm'])
    ->middleware('guest')->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\Auth\PasswordResetController::class, 'reset'])
    ->middleware(['guest', 'throttle:5,1'])->name('password.update');

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');


Route::livewire('/dashboard/digital-cards', 'pages::digital-cards')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard.digital-cards');


Route::livewire('/dashboard/nfc-cards', 'pages::nfc-cards')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard.nfc-cards');

Route::livewire('/dashboard/business', 'pages::business')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard.business');

Route::livewire('/dashboard/business/team-members', 'pages::team-members')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard.business.team-members');

Route::livewire('/dashboard/select-workspace', 'pages::workspace-select')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard.select-workspace');


/*
|--------------------------------------------------------------------------
| Business Team Invitations
|--------------------------------------------------------------------------
*/

// Display invitation details.
Route::get('/team-invitations/{token}', [
    TeamInvitationController::class,
    'show',
])
    ->middleware(['auth', 'customer', 'throttle:30,1'])
    ->where('token', '[a-f0-9]{64}')
    ->name('team-invitations.show');

// Accept an invitation.
Route::post('/team-invitations/{token}/accept', [
    TeamInvitationController::class,
    'accept',
])
    ->middleware(['auth', 'customer', 'throttle:5,1'])
    ->where('token', '[a-f0-9]{64}')
    ->name('team-invitations.accept');


/*
|--------------------------------------------------------------------------
| Super Admin Dashboard
|--------------------------------------------------------------------------
*/


Route::livewire('/super-admin', 'pages::super-admin.overview')
    ->middleware(['auth', 'verified', 'super.admin'])
    ->name('super-admin.dashboard');


Route::livewire('/super-admin/nfc-inventory', 'pages::super-admin.nfc-inventory')
    ->middleware(['auth', 'verified', 'super.admin'])
    ->name('super-admin.nfc-inventory');

Route::prefix('super-admin')->name('super-admin.')
    ->middleware(['auth', 'verified', 'super.admin'])
    ->group(function () {
        Route::livewire('/customers', 'pages::super-admin.customers')->name('customers.index');
        Route::livewire('/customers/{customerId}', 'pages::super-admin.customer-details')
            ->whereNumber('customerId')->name('customers.show');

        Route::livewire('/workspaces', 'pages::super-admin.workspaces')->name('workspaces.index');
        Route::livewire('/workspaces/{workspaceId}', 'pages::super-admin.workspace-details')
            ->whereNumber('workspaceId')->name('workspaces.show');
    });

/*
|--------------------------------------------------------------------------
| Email Verification
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/email/verify', function () {
        return view('auth.verify-email');
    })->name('verification.notice');

    Route::get('/email/verify/{id}/{hash}',
        function (EmailVerificationRequest $request) {
            $request->fulfill();


return redirect()
    ->intended(route('dashboard'))
    ->with('success', 'Email verified successfully.');

        }
    )->middleware(['signed', 'throttle:6,1'])
     ->name('verification.verify');

    Route::post('/email/verification-notification',
        function (Request $request) {

            if (! $request->user()->hasVerifiedEmail()) {
                $request->user()->sendEmailVerificationNotification();
            }

            return back()->with(
                'status',
                'verification-link-sent'
            );
        }
    )->middleware('throttle:6,1')
     ->name('verification.send');

});

// Dedicated Digital Profile Editor

Route::livewire('/dashboard/digital-cards/{card}/edit', 'pages::profile-editor')
    ->middleware(['auth', 'verified', 'customer'])
    ->name('dashboard.digital-cards.edit');

/*
|--------------------------------------------------------------------------
| NFC Email Activation Invitation
|--------------------------------------------------------------------------
*/

Route::get(
    '/nfc/claim/{token}',
    \App\Http\Controllers\NfcInvitationController::class
)
    ->middleware(['auth', 'customer', 'throttle:10,1'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('nfc.invitation.show');

Route::post(
    '/nfc/claim/{token}',
    [\App\Http\Controllers\NfcInvitationController::class, 'claim']
)
    ->middleware(['auth', 'verified', 'customer', 'throttle:5,1'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('nfc.invitation.claim');
