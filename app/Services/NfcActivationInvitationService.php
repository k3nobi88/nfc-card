<?php

namespace App\Services;

use App\Models\NfcCard;
use App\Models\NfcActivationInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class NfcActivationInvitationService
{
    public function create(
        NfcCard $card,
        string $recipientEmail
    ): array {
        $validated = Validator::make(
            ['email' => trim($recipientEmail)],
            ['email' => ['required', 'email', 'max:255']]
        )->validate();

        $email = Str::lower($validated['email']);

        return DB::transaction(function () use ($card, $email) {
            $lockedCard = NfcCard::query()
                ->lockForUpdate()
                ->findOrFail($card->id);

            if (
                $lockedCard->user_id !== null ||
                $lockedCard->claimed_at !== null ||
                $lockedCard->is_active ||
                $lockedCard->activation_code_hash === null
            ) {
                throw ValidationException::withMessages([
                    'card' => 'This NFC card cannot be invited.',
                ]);
            }

            $token = Str::random(64);

            $invitation = NfcActivationInvitation::updateOrCreate(
                ['nfc_card_id' => $lockedCard->id],
                [
                    'recipient_email' => $email,
                    'token_hash' => hash('sha256', $token),
                    'expires_at' => now()->addDays(14),
                    'claimed_at' => null,
                    'sent_at' => null,
                ]
            );

            return [
                'invitation' => $invitation,
                'token' => $token,
            ];
        });
    }

    public function claim(
        string $token,
        User $user,
        int $accountId
    ): NfcCard {
        $tokenHash = hash('sha256', $token);

        return DB::transaction(function () use (
            $tokenHash,
            $user,
            $accountId
        ) {
            $preview = NfcActivationInvitation::query()
                ->where('token_hash', $tokenHash)
                ->first();

            if (! $preview) {
                throw ValidationException::withMessages([
                    'invitation' => 'Invalid activation link.',
                ]);
            }

            $card = NfcCard::query()
                ->whereKey($preview->nfc_card_id)
                ->lockForUpdate()
                ->first();

            $invitation = NfcActivationInvitation::query()
                ->where('nfc_card_id', $preview->nfc_card_id)
                ->lockForUpdate()
                ->first();

            if (
                ! $invitation ||
                ! hash_equals($invitation->token_hash, $tokenHash) ||
                ! $invitation->expires_at->isFuture() ||
                $invitation->claimed_at !== null
            ) {
                throw ValidationException::withMessages([
                    'invitation' => 'Activation link is expired or invalid.',
                ]);
            }

            if (
                ! $user->hasVerifiedEmail() ||
                Str::lower(trim($user->email)) !== $invitation->recipient_email
            ) {
                throw ValidationException::withMessages([
                    'invitation' => 'This activation link belongs to another account.',
                ]);
            }

            $hasAccess = $user->accounts()
                ->whereKey($accountId)
                ->where('status', 'active')
                ->exists();

            if (! $hasAccess) {
                throw ValidationException::withMessages([
                    'account_id' => 'Invalid or inactive workspace.',
                ]);
            }

            if (
                ! $card ||
                $card->user_id !== null ||
                $card->claimed_at !== null ||
                $card->is_active ||
                $card->activation_code_hash === null
            ) {
                throw ValidationException::withMessages([
                    'invitation' => 'This NFC card is no longer available.',
                ]);
            }

            $card->user_id = $user->id;
            $card->account_id = $accountId;
            $card->claimed_at = now();
            $card->activation_code_hash = null;
            $card->is_active = false;
            $card->save();

            $invitation->claimed_at = now();
            $invitation->save();

            return $card->refresh();
        });
    }
}
