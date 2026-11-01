<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\TeamInvitationAcceptanceService;
use App\Services\TeamInvitationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class TeamInvitationAcceptanceServiceTest extends TestCase
{
    use RefreshDatabase;

    private function createCompany(): array
    {
        $account = Account::create([
            'name' => 'NFC Connect Test Company',
            'type' => 'business',
            'status' => 'active',
        ]);

        $owner = User::factory()->create();

        $account->users()->attach($owner->id, [
            'role' => 'owner',
        ]);

        return [$account, $owner];
    }

    private function createInvitation(
        Account $account,
        User $owner,
        string $email,
        string $role = 'employee'
    ): array {
        return app(TeamInvitationService::class)->create(
            $account,
            $owner,
            $email,
            $role
        );
    }

    public function test_verified_employee_can_accept_invitation(): void
    {
        [$account, $owner] = $this->createCompany();

        $employee = User::factory()->create([
            'email' => 'employee@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $employee->email
        );

        $joinedAccount = app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $employee);

        $this->assertSame($account->id, $joinedAccount->id);

        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $employee->id,
            'role' => 'employee',
        ]);

        $this->assertNotNull(
            $result['invitation']->fresh()->accepted_at
        );
    }

    public function test_invited_admin_receives_admin_role(): void
    {
        [$account, $owner] = $this->createCompany();

        $admin = User::factory()->create([
            'email' => 'admin@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $admin->email,
            'admin'
        );

        app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $admin);

        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $admin->id,
            'role' => 'admin',
        ]);
    }

    public function test_wrong_email_cannot_accept_invitation(): void
    {
        [$account, $owner] = $this->createCompany();

        $result = $this->createInvitation(
            $account,
            $owner,
            'ali@example.com'
        );

        $wrongUser = User::factory()->create([
            'email' => 'abu@example.com',
        ]);

        try {
            app(TeamInvitationAcceptanceService::class)
                ->accept($result['token'], $wrongUser);

            $this->fail('Wrong email was allowed.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('email', $e->errors());
        }

        $this->assertDatabaseMissing('account_user', [
            'account_id' => $account->id,
            'user_id' => $wrongUser->id,
        ]);
    }

    public function test_unverified_email_cannot_accept(): void
    {
        [$account, $owner] = $this->createCompany();

        $user = User::factory()->unverified()->create([
            'email' => 'unverified@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $user->email
        );

        $this->expectException(ValidationException::class);

        app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $user);
    }

    public function test_expired_invitation_is_rejected(): void
    {
        [$account, $owner] = $this->createCompany();

        $user = User::factory()->create([
            'email' => 'expired@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $user->email
        );

        $result['invitation']->update([
            'expires_at' => now()->subMinute(),
        ]);

        $this->expectException(ValidationException::class);

        app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $user);
    }

    public function test_revoked_invitation_is_rejected(): void
    {
        [$account, $owner] = $this->createCompany();

        $user = User::factory()->create([
            'email' => 'revoked@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $user->email
        );

        $result['invitation']->update([
            'revoked_at' => now(),
        ]);

        $this->expectException(ValidationException::class);

        app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $user);
    }

    public function test_invitation_cannot_be_used_twice(): void
    {
        [$account, $owner] = $this->createCompany();

        $user = User::factory()->create([
            'email' => 'once@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $user->email
        );

        $service = app(TeamInvitationAcceptanceService::class);

        $service->accept($result['token'], $user);

        $this->expectException(ValidationException::class);

        $service->accept($result['token'], $user);
    }

    public function test_existing_member_cannot_accept_invitation(): void
    {
        [$account, $owner] = $this->createCompany();

        $user = User::factory()->create([
            'email' => 'member@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $user->email
        );

        // Simulate membership added after invitation creation.
        $account->users()->attach($user->id, [
            'role' => 'employee',
        ]);

        $this->expectException(ValidationException::class);

        app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $user);
    }

    public function test_inactive_company_invitation_cannot_be_accepted(): void
    {
        [$account, $owner] = $this->createCompany();

        $user = User::factory()->create([
            'email' => 'inactive@example.com',
        ]);

        $result = $this->createInvitation(
            $account,
            $owner,
            $user->email
        );

        $account->update([
            'status' => 'inactive',
        ]);

        $this->expectException(HttpException::class);

        app(TeamInvitationAcceptanceService::class)
            ->accept($result['token'], $user);
    }

    public function test_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        app(TeamInvitationAcceptanceService::class)
            ->accept('invalid-token', $user);
    }
}
