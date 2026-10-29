<?php

namespace App\Policies;

use App\Models\DigitalCard;
use App\Models\User;

class DigitalCardPolicy
{
    public function update(User $user, DigitalCard $card): bool
    {
        // Temporary support for existing cards
        // that have not been assigned to an account.
        if ($card->account_id === null) {
            return $card->user_id === $user->id;
        }

        $account = $card->account;

        // Account must exist and be active.
        if (! $account || $account->status !== 'active') {
            return false;
        }

        // User must belong to this account.
        $membership = $user->accounts()
            ->whereKey($account->id)
            ->first();

        if (! $membership) {
            return false;
        }

        $role = $membership->pivot->role;

        // Personal accounts: owner only.
        if ($account->type === 'personal') {
            return $role === 'owner';
        }

        // Business accounts: owner and admin
        // can manage all cards in their company.
        if ($account->type === 'business') {
            if (in_array($role, ['owner', 'admin'], true)) {
                return true;
            }

            // Employee can edit their own card only.
            return $role === 'employee'
                && $card->user_id === $user->id;
        }

        // Deny unknown account types.
        return false;
    }

    
public function delete(User $user, DigitalCard $card): bool
{
    return $this->update($user, $card);
}


public function view(User $user, DigitalCard $card): bool
{
    return $this->update($user, $card);
}

}
