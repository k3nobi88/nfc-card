<?php

namespace App\Http\Controllers;

use App\Models\NfcCard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;

class NfcRedirectController extends Controller
{
    public function __invoke(string $token): RedirectResponse
    {

// A newly provisioned NFC card opens the activation page.
$unclaimedCard = NfcCard::query()
    ->where('token', $token)
    ->whereNull('user_id')
    ->whereNull('claimed_at')
    ->where('is_active', false)
    ->whereNotNull('activation_code_hash')
    ->first();

if ($unclaimedCard !== null) {
    return redirect()->route(
        'nfc.activate',
        ['token' => $unclaimedCard->token]
    );
}

        $nfcCard = NfcCard::query()
            ->where('token', $token)
            ->where('is_active', true)
            ->whereNotNull('user_id')
            ->whereNotNull('claimed_at')
            ->whereHas('digitalCard', function (Builder $query) {
                $query
                    ->where('is_active', true)
                    ->where(function (Builder $profileQuery) {
                        $profileQuery
                            ->whereNull('account_id')
                            ->orWhereHas('account', function (Builder $account) {
                                $account->where('status', 'active');
                            });
                    })
                    ->where(function (Builder $workspaceQuery) {
                        $workspaceQuery
                            ->whereColumn(
                                'digital_cards.account_id',
                                'nfc_cards.account_id'
                            )
                            ->orWhere(function (Builder $legacyQuery) {
                                $legacyQuery
                                    ->whereNull('digital_cards.account_id')
                                    ->whereNull('nfc_cards.account_id');
                            });
                    });
            })
            ->with('digitalCard')
            ->firstOrFail();

        return redirect()->route(
            'cards.show',
            ['slug' => $nfcCard->digitalCard->slug]
        );
    }
}
