<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\TeamInvitationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class TeamInvitationServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createAccount(
        string $type = 'business',
        string $status = 'active'
    ): Account {
        return Account::create([
            'name' => 'NFC Connect Test Company',
            'type' => $type,
            'status' => $status,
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

    public function test_owner_can_invite_admin_with_secure_token(): void
    {
        $account = $this->createAccount();
        $owner = $this->addMember($account, 'owner');

        $result = app(TeamInvitationService::class)->create(
            $account,
            $owner,
            'NEW.ADMIN@example.com',
            'admin'
        );

        $invitation = $result['invitation'];
        $token = $result['token'];

        $this->assertSame('new.admin@example.com', $invitation->email);
        $this->assertSame('admin', $invitation->role);
        $this->assertSame($account->id, $invitation->account_id);
        $this->assertSame($owner->id, $invitation->invited_by);

        $this->assertSame(64, strlen($token));
        $this->assertNotSame($token, $invitation->token_hash);
        $this->assertSame(hash('sha256', $token), $invitation->token_hash);

        $this->assertTrue($invitation->isPending());
        $this->assertTrue($invitation->expires_at->isAfter(now()->addDays(6)));

        $this->assertDatabaseCount('team_invitations', 1);
    }

    public function test_admin_can_invite_employee(): void
    {
        $account = $this->createAccount();
        $admin = $this->addMember($account, 'admin');

        $result = app(TeamInvitationService::class)->create(
            $account,
            $admin,
            'employee@example.com',
            'employee'
        );

        $this->assertSame('employee', $result['invitation']->role);
        $this->assertDatabaseCount('team_invitations', 1);
    }

    public function test_admin_cannot_invite_another_admin(): void
    {
        $account = $this->createAccount();
        $admin = $this->addMember($account, 'admin');

        $this->expectException(HttpException::class);

        app(TeamInvitationService::class)->create(
            $account,
            $admin,
            'newadmin@example.com',
            'admin'
        );
    }

    public function test_employee_cannot_send_invitations(): void
    {
        $account = $this->createAccount();
        $employee = $this->addMember($account, 'employee');

        $this->expectException(HttpException::class);

        app(TeamInvitationService::class)->create(
            $account,
            $employee,
            'newemployee@example.com',
            'employee'
        );
    }

    public function test_user_cannot_invite_to_another_company(): void
    {
        $companyA = $this->createAccount();
        $companyB = $this->createAccount();

        $ownerA = $this->addMember($companyA, 'owner');

        $this->expectException(HttpException::class);

        app(TeamInvitationService::class)->create(
            $companyB,
            $ownerA,
            'outsider@example.com',
            'employee'
        );
    }

    public function test_existing_member_cannot_be_invited_again(): void
    {
        $account = $this->createAccount();
        $owner = $this->addMember($account, 'owner');
        $employee = $this->addMember($account, 'employee');

        $this->expectException(ValidationException::class);

        app(TeamInvitationService::class)->create(
            $account,
            $owner,
            $employee->email,
            'employee'
        );
    }

    public function test_duplicate_active_invitation_is_rejected(): void
    {
        $account = $this->createAccount();
        $owner = $this->addMember($account, 'owner');

        $service = app(TeamInvitationService::class);

        $service->create(
            $account,
            $owner,
            'duplicate@example.com',
            'employee'
        );

        $this->expectException(ValidationException::class);

        $service->create(
            $account,
            $owner,
            'DUPLICATE@example.com',
            'employee'
        );
    }

    public function test_invalid_email_is_rejected(): void
    {
        $account = $this->createAccount();
        $owner = $this->addMember($account, 'owner');

        $this->expectException(ValidationException::class);

        app(TeamInvitationService::class)->create(
            $account,
            $owner,
            'not-an-email',
            'employee'
        );
    }

    public function test_personal_account_cannot_send_team_invitations(): void
    {
        $account = $this->createAccount('personal');
        $owner = $this->addMember($account, 'owner');

        $this->expectException(HttpException::class);

        app(TeamInvitationService::class)->create(
            $account,
            $owner,
            'person@example.com',
            'employee'
        );
    }

    public function test_inactive_company_cannot_send_invitations(): void
    {
        $account = $this->createAccount('business', 'inactive');
        $owner = $this->addMember($account, 'owner');

        $this->expectException(HttpException::class);

        app(TeamInvitationService::class)->create(
            $account,
            $owner,
            'person@example.com',
            'employee'
        );
    }
}
