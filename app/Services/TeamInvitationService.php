<?php

namespace App\Services;

use App\Models\Account;
use App\Models\TeamInvitation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TeamInvitationService
{
    public function create(
        Account $account,
        User $inviter,
        string $email,
        string $role
    ): array {
        $email = strtolower(trim($email));

        Validator::make(
            ['email' => $email, 'role' => $role],
            [
                'email' => ['required', 'email', 'max:255'],
                'role' => ['required', Rule::in(['admin', 'employee'])],
            ]
        )->validate();

        return DB::transaction(function () use (
            $account,
            $inviter,
            $email,
            $role
        ) {
            $account = Account::query()
                ->whereKey($account->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $account->type === 'business'
                && $account->status === 'active',
                403
            );

            $member = $account->users()
                ->whereKey($inviter->id)
                ->first();

            abort_unless(
                $member
                && in_array($member->pivot->role, ['owner', 'admin'], true),
                403
            );

            // Only the owner can grant admin access.
            abort_if(
                $role === 'admin' && $member->pivot->role !== 'owner',
                403
            );

            $alreadyMember = $account->users()
                ->where('users.email', $email)
                ->exists();

            if ($alreadyMember) {
                throw ValidationException::withMessages([
                    'email' => 'This user is already a team member.',
                ]);
            }

            $pendingInvitation = $account->teamInvitations()
                ->where('email', $email)
                ->whereNull('accepted_at')
                ->whereNull('revoked_at')
                ->where('expires_at', '>', now())
                ->exists();

            if ($pendingInvitation) {
                throw ValidationException::withMessages([
                    'email' => 'An active invitation already exists.',
                ]);
            }

            $token = bin2hex(random_bytes(32));

            $invitation = $account->teamInvitations()->create([
                'invited_by' => $inviter->id,
                'email' => $email,
                'role' => $role,
                'token_hash' => hash('sha256', $token),
                'expires_at' => now()->addDays(7),
            ]);

            return [
                'invitation' => $invitation,
                'token' => $token,
            ];
        });
    }
}
