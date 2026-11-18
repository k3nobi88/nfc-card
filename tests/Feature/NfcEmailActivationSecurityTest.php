<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\NfcActivationInvitationService;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NfcEmailActivationSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createWorkspace(User $user): Account
    {
        $account = Account::create([
            'name' => 'Test Workspace',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $account->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        return $account;
    }

    private function createInvitation(User $customer): array
    {
        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('Security Test NFC Card');

        $result = app(NfcActivationInvitationService::class)
            ->create(
                $provisioned['card'],
                $customer->email
            );

        return [
            'card' => $provisioned['card'],
            'activation_code' => $provisioned['activation_code'],
            'token' => $result['token'],
            'invitation' => $result['invitation'],
        ];
    }

    public function test_correct_customer_can_claim_only_once(): void
    {
        $customer = User::factory()->create();
        $workspace = $this->createWorkspace($customer);
        $data = $this->createInvitation($customer);

        $url = route('nfc.invitation.show', [
            'token' => $data['token'],
        ]);

        $this->actingAs($customer)
            ->withSession(['active_account_id' => $workspace->id]);

        $this->get($url)->assertOk();

        $this->post(route('nfc.invitation.claim', [
            'token' => $data['token'],
        ]))->assertRedirect(route('dashboard.nfc-cards'));

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $data['card']->id,
            'user_id' => $customer->id,
            'account_id' => $workspace->id,
            'activation_code_hash' => null,
            'is_active' => false,
        ]);

        $this->assertNotNull(
            $data['invitation']->fresh()->claimed_at
        );

        // Used links must no longer open.
        $this->get($url)->assertNotFound();
    }

    public function test_wrong_email_cannot_claim_card(): void
    {
        $customer = User::factory()->create();
        $attacker = User::factory()->create();

        $workspace = $this->createWorkspace($attacker);
        $data = $this->createInvitation($customer);

        $this->actingAs($attacker)
            ->withSession(['active_account_id' => $workspace->id]);

        $this->get(route('nfc.invitation.show', [
            'token' => $data['token'],
        ]))->assertForbidden();

        $this->post(route('nfc.invitation.claim', [
            'token' => $data['token'],
        ]))->assertSessionHasErrors('invitation');

        $this->assertNull($data['card']->fresh()->user_id);
    }

    public function test_expired_activation_link_is_rejected(): void
    {
        $customer = User::factory()->create();
        $workspace = $this->createWorkspace($customer);
        $data = $this->createInvitation($customer);

        $data['invitation']->update([
            'expires_at' => now()->subMinute(),
        ]);

        $this->actingAs($customer)
            ->withSession(['active_account_id' => $workspace->id]);

        $this->get(route('nfc.invitation.show', [
            'token' => $data['token'],
        ]))->assertNotFound();

        $this->post(route('nfc.invitation.claim', [
            'token' => $data['token'],
        ]))->assertSessionHasErrors('invitation');

        $this->assertNull($data['card']->fresh()->user_id);
    }

    public function test_activation_code_cannot_bypass_email_invitation(): void
    {
        $customer = User::factory()->create();
        $otherUser = User::factory()->create();

        $workspace = $this->createWorkspace($otherUser);
        $data = $this->createInvitation($customer);

        Sanctum::actingAs($otherUser);

        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => $data['activation_code'],
            'account_id' => $workspace->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('activation_code');

        $this->assertNull($data['card']->fresh()->user_id);
    }

public function test_regenerating_invitation_invalidates_old_link(): void
{
    $customer = User::factory()->create();
    $workspace = $this->createWorkspace($customer);
    $data = $this->createInvitation($customer);

    $service = app(NfcActivationInvitationService::class);

    // Generate another invitation for the same NFC card.
    $newInvitation = $service->create(
        $data['card'],
        $customer->email
    );

    $this->assertNotSame(
        $data['token'],
        $newInvitation['token']
    );

    $this->actingAs($customer)
        ->withSession(['active_account_id' => $workspace->id]);

    // Old invitation must no longer work.
    $this->get(route('nfc.invitation.show', [
        'token' => $data['token'],
    ]))->assertNotFound();

    // New invitation should work.
    $this->get(route('nfc.invitation.show', [
        'token' => $newInvitation['token'],
    ]))->assertOk();

    // Card must still be unclaimed.
    $this->assertNull($data['card']->fresh()->user_id);
}

public function test_unverified_customer_cannot_claim_nfc_card(): void
{
    $customer = User::factory()->unverified()->create();

    $workspace = $this->createWorkspace($customer);
    $data = $this->createInvitation($customer);

    $this->actingAs($customer)
        ->withSession(['active_account_id' => $workspace->id]);

    // Both GET and POST require verified email.
    $this->get(route('nfc.invitation.show', [
        'token' => $data['token'],
    ]))->assertRedirect(route('verification.notice'));

    $this->post(route('nfc.invitation.claim', [
        'token' => $data['token'],
    ]))->assertRedirect(route('verification.notice'));

    $this->assertNull($data['card']->fresh()->user_id);
}

}
