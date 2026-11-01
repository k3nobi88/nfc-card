<?php

namespace App\Services;

use App\Models\Account;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeamInvitationAcceptanceService
{
    public function accept(string $token, User $user): Account
    {
        $token = trim($token);

        // The invitation token must be 64 hexadecimal characters.
        if (! preg_match('/^[a-f0-9]{64}$/D', $token)) {
            throw ValidationException::withMessages([
                'invitation' => 'Invalid or unavailable invitation link.',
            ]);
        }

        // Only users with verified emails can accept invitations.
        if ($user->email_verified_at === null) {
            throw ValidationException::withMessages([
                'email' => 'Please verify your email before accepting.',
            ]);
        }

        return DB::transaction(function () use ($token, $user) {
            // Lock invitation to prevent simultaneous acceptance.
            $invitation = TeamInvitation::query()
                ->where('token_hash', hash('sha256', $token))
                ->lockForUpdate()
                ->first();

            // Reject invalid, expired, revoked or accepted invitations.
            if (! $invitation || ! $invitation->isPending()) {
                throw ValidationException::withMessages([
                    'invitation' => 'Invalid or unavailable invitation link.',
                ]);
            }

            // Only the invited email address can accept.
            $invitedEmail = strtolower(trim($invitation->email));
            $userEmail = strtolower(trim($user->email));

            if (! hash_equals($invitedEmail, $userEmail)) {
                throw ValidationException::withMessages([
                    'email' => 'This invitation belongs to another email address.',
                ]);
            }

            // Ensure the business account is still active.
            $account = Account::query()
                ->whereKey($invitation->account_id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $account->type === 'business'
                && $account->status === 'active',
                403
            );

            // Do not create a duplicate team membership.
            if ($account->users()->whereKey($user->id)->exists()) {
                throw ValidationException::withMessages([
                    'invitation' => 'You are already a member of this company.',
                ]);
            }

            // Add the invited user to the business account.
            $account->users()->attach($user->id, [
                'role' => $invitation->role,
            ]);

            // Mark invitation as accepted.
            $invitation->update([
                'accepted_at' => now(),
            ]);

            return $account;
        }, 3);
    }
}
