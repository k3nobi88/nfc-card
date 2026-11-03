<?php

namespace App\Http\Controllers;

use App\Models\NfcCard;
use Illuminate\Http\RedirectResponse;

class NfcRedirectController extends Controller
{
    public function __invoke(string $token): RedirectResponse
    {
        // Find an active NFC card with an active digital profile
        $nfcCard = NfcCard::query()
            ->where('token', $token)
            ->where('is_active', true)

->whereHas('digitalCard', function ($query) {
    $query->where('is_active', true)
        ->where(function ($profileQuery) {
            $profileQuery
                ->whereNull('account_id')
                ->orWhereHas('account', function ($accountQuery) {
                    $accountQuery->where('status', 'active');
                });
        });
})

            ->with('digitalCard')
            ->firstOrFail();

        // Redirect to the linked public digital business card
        return redirect(
            '/cards/' . rawurlencode($nfcCard->digitalCard->slug)
        );
    }
}
