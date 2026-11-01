<?php

namespace App\Services;

use App\Models\Account;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TeamMemberManagementService
{
    public function updateRole(
        Account $account,
        User $actor,
        int $targetUserId,
        string $newRole
    ): void {
        if (! in_array($newRole, ['admin', 'employee'], true)) {
            throw ValidationException::withMessages([
                'role' => 'Invalid team member role.',
            ]);
        }

        DB::transaction(function () use (
            $account,
            $actor,
            $targetUserId,
            $newRole
        ) {
            // Lock the company while updating membership.
            $company = Account::query()
                ->whereKey($account->id)
                ->where('type', 'business')
                ->where('status', 'active')
                ->lockForUpdate()
                ->firstOrFail();

            // Always check the actor's current role.
            $actingMember = $company->users()
                ->whereKey($actor->id)
                ->first();

            abort_unless(
                $actingMember?->pivot->role === 'owner',
                403
            );

            // Target must belong to this company.
            $target = $company->users()
                ->whereKey($targetUserId)
                ->firstOrFail();

            // Never modify an Owner's role.
            abort_if(
                $target->pivot->role === 'owner',
                403
            );

            $company->users()->updateExistingPivot(
                $target->id,
                ['role' => $newRole]
            );
        });
    }
public function removeMember(
    Account $account,
    User $actor,
    int $targetUserId
): void {
    DB::transaction(function () use (
        $account,
        $actor,
        $targetUserId
    ) {
        // Resolve and lock the active business account.
        $company = Account::query()
            ->whereKey($account->id)
            ->where('type', 'business')
            ->where('status', 'active')
            ->lockForUpdate()
            ->firstOrFail();

        // Check the actor's current role.
        $actingMember = $company->users()
            ->whereKey($actor->id)
            ->first();

        abort_unless(
            $actingMember?->pivot->role === 'owner',
            403
        );

        // Target must belong to this company.
        $target = $company->users()
            ->whereKey($targetUserId)
            ->firstOrFail();

        // Protect all company owners.
        abort_if(
            $target->pivot->role === 'owner',
            403
        );

        // Remove company membership only.
        // Do not delete the user's account or digital cards.
        $company->users()->detach($target->id);
    });
}

}
