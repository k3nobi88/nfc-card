<?php

namespace App\Http\Controllers;

use App\Models\NfcCard;
use Illuminate\Contracts\View\View;

class NfcActivationController extends Controller
{
    public function __invoke(string $token): View
    {
        // Only newly provisioned, unclaimed cards
        // can access the activation landing page.
        NfcCard::query()
            ->where('token', $token)
            ->whereNull('user_id')
            ->whereNull('claimed_at')
            ->where('is_active', false)
            ->whereNotNull('activation_code_hash')
            ->firstOrFail();
// Remember the NFC card during login.

if (! auth()->check()) {
    request()->session()->put(
        'pending_nfc_activation_token',
        $token
    );
} else {
    request()->session()->forget(
        'pending_nfc_activation_token'
    );
}

        return view('nfc.activate');
    }
}
