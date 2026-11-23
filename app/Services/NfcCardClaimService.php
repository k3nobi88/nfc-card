<?php

namespace App\Services;

use App\Models\NfcCard;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\NfcActivationInvitation;

class NfcCardClaimService
{

public function claim(
    User $user,
    string $activationCode,
    ?int $accountId = null,
    ?string $expectedNfcToken = null
): NfcCard {


        // Require a workspace before claiming an NFC card.
        if ($accountId === null) {
            throw ValidationException::withMessages([
                'account_id' => 'A workspace is required to claim an NFC card.',
            ]);
        }

        // Verify access to an active workspace.
        $hasWorkspaceAccess = $user->accounts()
            ->whereKey($accountId)
            ->where('status', 'active')
            ->exists();

        if (! $hasWorkspaceAccess) {
            throw ValidationException::withMessages([
                'account_id' => 'Invalid or inaccessible workspace.',
            ]);
        }



        // Normalize the activation code.
        $activationCode = strtoupper(trim($activationCode));

        if (! preg_match('/^[A-F0-9]{32}$/', $activationCode)) {
            throw ValidationException::withMessages([
                'activation_code' => 'Invalid or already used activation code.',
            ]);
        }

        $activationCodeHash = hash('sha256', $activationCode);


return DB::transaction(function () use (
    $user,
    $activationCodeHash,
    $accountId,
    $expectedNfcToken
) {

            $card = NfcCard::query()
                ->where('activation_code_hash', $activationCodeHash)
                ->lockForUpdate()
                ->first();


if (
    ! $card
    || $card->user_id !== null
    || $card->claimed_at !== null
    || (
        $expectedNfcToken !== null
        && ! hash_equals(
            (string) $card->token,
            $expectedNfcToken
        )
    )
) {
    throw ValidationException::withMessages([
        'activation_code' => 'Invalid or already used activation code.',
    ]);
}

            // Prevent manual activation code claims when
            // the card has been assigned through email.
            $hasEmailInvitation = NfcActivationInvitation::query()
                ->where('nfc_card_id', $card->id)
                ->exists();

            if ($hasEmailInvitation) {
                throw ValidationException::withMessages([
                    'activation_code' =>
                        'This NFC card is reserved for email activation. Please use the invitation link.',
                ]);
            }


            // Assign owner and workspace.
            $card->user_id = $user->id;
            $card->account_id = $accountId;
            $card->claimed_at = now();

            // Consume the activation code permanently.
            $card->activation_code_hash = null;

            // NFC stays inactive until a profile is linked.
            $card->is_active = false;

            $card->save();

            return $card->refresh();
        });
    }
}
