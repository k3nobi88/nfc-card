<?php

namespace App\Services;

use App\Models\NfcCard;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class NfcCardClaimService
{
    public function claim(User $user, string $activationCode): NfcCard
    {
        // Normalize the activation code.
        $activationCode = strtoupper(trim($activationCode));

        // Only accept the expected 32-character hexadecimal format.
        if (! preg_match('/^[A-F0-9]{32}$/', $activationCode)) {
            throw ValidationException::withMessages([
                'activation_code' => 'Invalid or already used activation code.',
            ]);
        }

        $activationCodeHash = hash('sha256', $activationCode);

        return DB::transaction(function () use ($user, $activationCodeHash) {

            // Lock the card record during the claim process.
            $card = NfcCard::query()
                ->where('activation_code_hash', $activationCodeHash)
                ->lockForUpdate()
                ->first();

            // Reject invalid or already claimed cards.
            if (! $card || $card->user_id !== null || $card->claimed_at !== null) {
                throw ValidationException::withMessages([
                    'activation_code' => 'Invalid or already used activation code.',
                ]);
            }

            // Assign ownership to the authenticated user.
            $card->user_id = $user->id;
            $card->claimed_at = now();

            // Consume the activation code permanently.
            $card->activation_code_hash = null;

            // Keep the card inactive until a digital profile is linked.
            $card->is_active = false;

            $card->save();

            return $card->refresh();
        });
    }
}
