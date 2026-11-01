<?php

namespace App\Services;

use App\Models\NfcCard;

class NfcCardProvisioningService
{
    /**
     * Create an unclaimed physical NFC card.
     *
     * @return array{card: NfcCard, activation_code: string}
     */
    public function provision(?string $label = null): array
    {
        // Generate a cryptographically secure activation code.
        $activationCode = strtoupper(
            bin2hex(random_bytes(16))
        );

        // Store only its SHA-256 hash.
        $activationCodeHash = hash('sha256', $activationCode);

        // Create the card without assigning an owner.
        $card = new NfcCard();

        $card->label = $label;
        $card->user_id = null;
        $card->digital_card_id = null;
        $card->is_active = false;
        $card->activation_code_hash = $activationCodeHash;

        // NfcCard model automatically generates the public NFC token.
        $card->save();

        return [
            'card' => $card,
            'activation_code' => $activationCode,
        ];
    }
}
