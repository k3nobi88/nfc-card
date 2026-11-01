<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\TeamInvitation;
use App\Models\User;
use App\Services\TeamInvitationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TeamInvitationRevocationTest extends TestCase
{
    use RefreshDatabase;

    private function createCompany(): Account
    {
        return Account::create([
            'name' => 'NFC Connect Test Company',
            'type' => 'business',
            'status' => 'active',
        ]);
    }

    private function addMember(Account $account, string $role): User
    {
        $user = User::factory()->create();

        $account->users()->attach($user->id, [
            'role' => $role,
        ]);

        return $user;
    }

    private function createInvitation(
        Account $account,
        User $inviter,
        string $role = 'employee'
    ): TeamInvitation {
        return app(TeamInvitationService::class)->create(
            $account,
            $inviter,
            'invite-' . uniqid() . '@example.test',
            $role
        )['invitation'];
    }

    private function loginToCompany(User $user, Account $account): void
    {
        $this->actingAs($user)
            ->withSession([
                'active_account_id' => $account->id,
            ]);
    }

    public function test_owner_can_revoke_employee_invitation(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');

        $invitation = $this->createInvitation($account, $owner);

        $originalExpiry = $invitation->expires_at->toDateTimeString();

        $this->loginToCompany($owner, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasNoErrors();

        $invitation->refresh();

        $this->assertNotNull($invitation->revoked_at);
        $this->assertFalse($invitation->isPending());

        // Revoking must not modify the expiry.
        $this->assertSame(
            $originalExpiry,
            $invitation->expires_at->toDateTimeString()
        );
    }

    public function test_owner_can_revoke_admin_invitation(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');

        $invitation = $this->createInvitation(
            $account,
            $owner,
            'admin'
        );

        $this->loginToCompany($owner, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasNoErrors();

        $this->assertNotNull($invitation->fresh()->revoked_at);
    }

    public function test_admin_can_revoke_employee_invitation(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');
        $admin = $this->addMember($account, 'admin');

        $invitation = $this->createInvitation($account, $owner);

        $this->loginToCompany($admin, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasNoErrors();

        $this->assertNotNull($invitation->fresh()->revoked_at);
    }

    public function test_admin_cannot_revoke_admin_invitation(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');
        $admin = $this->addMember($account, 'admin');

        $invitation = $this->createInvitation(
            $account,
            $owner,
            'admin'
        );

        $this->loginToCompany($admin, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertForbidden();

        $this->assertNull($invitation->fresh()->revoked_at);
    }

public function test_employee_cannot_revoke_invitation(): void
{
    $account = $this->createCompany();
    $owner = $this->addMember($account, 'owner');
    $employee = $this->addMember($account, 'employee');

    $invitation = $this->createInvitation($account, $owner);

    $this->loginToCompany($employee, $account);

    // Employee must be blocked from Team Management.
    $this->get(route('dashboard.business.team-members'))
        ->assertForbidden();

    // Invitation must remain unchanged.
    $this->assertNull($invitation->fresh()->revoked_at);
}

    public function test_owner_cannot_revoke_another_company_invitation(): void
    {
        $companyA = $this->createCompany();
        $companyB = $this->createCompany();

        $ownerA = $this->addMember($companyA, 'owner');
        $ownerB = $this->addMember($companyB, 'owner');

        $invitation = $this->createInvitation(
            $companyB,
            $ownerB
        );

        $this->loginToCompany($ownerA, $companyA);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertNotFound();

        $this->assertNull($invitation->fresh()->revoked_at);
    }

    public function test_accepted_invitation_cannot_be_revoked(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');

        $invitation = $this->createInvitation($account, $owner);

        $invitation->update([
            'accepted_at' => now(),
        ]);

        $this->loginToCompany($owner, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasErrors(['invitation']);

        $this->assertNull($invitation->fresh()->revoked_at);
    }

    public function test_expired_invitation_cannot_be_revoked(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');

        $invitation = $this->createInvitation($account, $owner);

        $invitation->update([
            'expires_at' => now()->subMinute(),
        ]);

        $this->loginToCompany($owner, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasErrors(['invitation']);

        $this->assertNull($invitation->fresh()->revoked_at);
    }

    public function test_revoked_invitation_cannot_be_revoked_again(): void
    {
        $account = $this->createCompany();
        $owner = $this->addMember($account, 'owner');

        $invitation = $this->createInvitation($account, $owner);

        $this->loginToCompany($owner, $account);

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasNoErrors();

        $firstRevocation = $invitation->fresh()->revoked_at;

        Livewire::test('pages::team-members')
            ->call('revokeInvitation', $invitation->id)
            ->assertHasErrors(['invitation']);

        $this->assertTrue(
            $firstRevocation->equalTo($invitation->fresh()->revoked_at)
        );
    }
public function test_demoted_member_cannot_revoke_using_open_livewire_page(): void
{
    $account = $this->createCompany();

    $owner = $this->addMember($account, 'owner');
    $admin = $this->addMember($account, 'admin');

    $invitation = $this->createInvitation(
        $account,
        $owner
    );

    $this->loginToCompany($admin, $account);

    // Admin initially has permission to open Team Members.
    $component = Livewire::test('pages::team-members');

    // Simulate Owner demoting Admin to Employee
    // while the page is still open.
    $account->users()->updateExistingPivot(
        $admin->id,
        ['role' => 'employee']
    );

    // The previously opened page must not allow revocation.
    $component
        ->call('revokeInvitation', $invitation->id)
        ->assertForbidden();

    // Invitation must remain pending and unchanged.
    $this->assertNull(
        $invitation->fresh()->revoked_at
    );
}


public function test_demoted_member_cannot_invite_using_open_livewire_page(): void
{
    $account = $this->createCompany();

    $admin = $this->addMember($account, 'admin');

    $this->loginToCompany($admin, $account);

    // Admin opens the page while still authorized.
    $component = Livewire::test('pages::team-members');

    // Admin fills the form before being demoted.
    $component
        ->set('inviteEmail', 'unauthorized@example.test')
        ->set('inviteRole', 'employee');

    // Owner demotes Admin while the page remains open.
    $account->users()->updateExistingPivot(
        $admin->id,
        ['role' => 'employee']
    );

    // Admin attempts to submit the already-filled form.
    $component
        ->call('inviteMember')
        ->assertForbidden();

    // No unauthorized invitation should be created.
    $this->assertDatabaseMissing('team_invitations', [
        'account_id' => $account->id,
        'email' => 'unauthorized@example.test',
    ]);
}


}
