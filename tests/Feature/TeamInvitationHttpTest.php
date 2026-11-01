<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\TeamInvitationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamInvitationHttpTest extends TestCase
{
    use RefreshDatabase;

    private function createInvitation(string $email): array
    {
        $account = Account::create([
            'name' => 'ABC Sdn Bhd',
            'type' => 'business',
            'status' => 'active',
        ]);

        $owner = User::factory()->create();

        $account->users()->attach($owner->id, [
            'role' => 'owner',
        ]);

        $result = app(TeamInvitationService::class)->create(
            $account,
            $owner,
            $email,
            'employee'
        );

        return [
            'account' => $account,
            'invitation' => $result['invitation'],
            'token' => $result['token'],
        ];
    }

    public function test_invited_user_can_view_invitation_page(): void
    {
        $user = User::factory()->create([
            'email' => 'ali@example.com',
        ]);

        $data = $this->createInvitation($user->email);

        $this->actingAs($user)
            ->get(route('team-invitations.show', [
                'token' => $data['token'],
            ]))
            ->assertOk()
            ->assertSee('ABC Sdn Bhd')
            ->assertSee('Employee')
            ->assertSee('Accept Invitation');

        // Viewing the page must not accept the invitation.
        $this->assertNull(
            $data['invitation']->fresh()->accepted_at
        );
    }

    public function test_other_user_cannot_view_invitation(): void
    {
        $data = $this->createInvitation('ali@example.com');

        $wrongUser = User::factory()->create([
            'email' => 'abu@example.com',
        ]);

        $this->actingAs($wrongUser)
            ->get(route('team-invitations.show', [
                'token' => $data['token'],
            ]))
            ->assertForbidden();
    }

    public function test_expired_invitation_page_returns_404(): void
    {
        $user = User::factory()->create([
            'email' => 'ali@example.com',
        ]);

        $data = $this->createInvitation($user->email);

        $data['invitation']->update([
            'expires_at' => now()->subMinute(),
        ]);

        $this->actingAs($user)
            ->get(route('team-invitations.show', [
                'token' => $data['token'],
            ]))
            ->assertNotFound();
    }

    public function test_user_can_accept_invitation_through_post(): void
    {
        $user = User::factory()->create([
            'email' => 'ali@example.com',
        ]);

        $data = $this->createInvitation($user->email);

        $this->actingAs($user)
            ->post(route('team-invitations.accept', [
                'token' => $data['token'],
            ]))
            ->assertRedirect(route('dashboard.business'))
            ->assertSessionHas(
                'active_account_id',
                $data['account']->id
            );

        $this->assertDatabaseHas('account_user', [
            'account_id' => $data['account']->id,
            'user_id' => $user->id,
            'role' => 'employee',
        ]);

        $this->assertNotNull(
            $data['invitation']->fresh()->accepted_at
        );
    }

    public function test_unverified_user_cannot_accept_invitation(): void
    {
        $user = User::factory()->unverified()->create([
            'email' => 'ali@example.com',
        ]);

        $data = $this->createInvitation($user->email);

        $this->actingAs($user)
            ->from(route('team-invitations.show', [
                'token' => $data['token'],
            ]))
            ->post(route('team-invitations.accept', [
                'token' => $data['token'],
            ]))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('account_user', [
            'account_id' => $data['account']->id,
            'user_id' => $user->id,
        ]);
    }
}
