<?php

namespace Tests\Concerns;

use App\Models\DigitalCard;
use App\Models\NfcCard;

trait CreatesActivatedNfcCard
{
    protected function attachActivatedNfcCard(DigitalCard $digitalCard): NfcCard
    {
        $nfcCard = NfcCard::create([
            'digital_card_id' => $digitalCard->id,
            'label' => 'Test NFC Card',
            'is_active' => true,
        ]);

        // Simulate an already claimed and activated physical NFC card.
        $nfcCard->forceFill([
            'user_id' => $digitalCard->user_id,
            'account_id' => $digitalCard->account_id,
            'claimed_at' => now(),
        ])->save();

        return $nfcCard;
    }
}
