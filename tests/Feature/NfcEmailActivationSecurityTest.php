<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\NfcActivationInvitationService;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;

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

public function test_customer_returns_to_nfc_invitation_after_email_verification(): void
{
    // Create an unverified customer.
    $customer = User::factory()->unverified()->create();

    $workspace = $this->createWorkspace($customer);
    $data = $this->createInvitation($customer);

    $claimUrl = route('nfc.invitation.show', [
        'token' => $data['token'],
    ]);

    $this->actingAs($customer)
        ->withSession([
            'active_account_id' => $workspace->id,
        ]);

    // Step 1: Customer opens NFC invitation.
    $this->get($claimUrl)
        ->assertRedirect(route('verification.notice'))
        ->assertSessionHas('url.intended', $claimUrl);

    // Step 2: Generate a real signed verification URL.
    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $customer->id,
            'hash' => sha1(
                $customer->getEmailForVerification()
            ),
        ]
    );

    // Step 3: Customer verifies their email.
    $this->get($verificationUrl)
        ->assertRedirect($claimUrl);

    $this->assertTrue(
        $customer->fresh()->hasVerifiedEmail()
    );

    // Step 4: Customer can open the original NFC invitation.
    $this->get($claimUrl)->assertOk();

    // Card is not claimed until customer confirms.
    $this->assertNull(
        $data['card']->fresh()->user_id
    );
}

public function test_unverified_customer_with_multiple_workspaces_can_resume_invitation(): void
{
    $customer = User::factory()->unverified()->create();

    $personal = $this->createWorkspace($customer);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($customer->id, [
        'role' => 'owner',
    ]);

    $data = $this->createInvitation($customer);

    $claimUrl = route('nfc.invitation.show', [
        'token' => $data['token'],
    ]);

    $this->actingAs($customer);

    // Step 1: Unverified customer opens invitation.
    $this->get($claimUrl)
        ->assertRedirect(route('verification.notice'));

    // Step 2: Customer verifies email.
    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $customer->id,
            'hash' => sha1(
                $customer->getEmailForVerification()
            ),
        ]
    );

    $this->get($verificationUrl)
        ->assertRedirect($claimUrl);

    // Step 3: Invitation asks customer to select workspace.
    $this->get($claimUrl)
        ->assertOk()
        ->assertSee('Select Workspace');

    $this->assertSame(
        $claimUrl,
        session('url.intended')
    );

    // Step 4: Customer selects Business Workspace.
    Livewire::test('pages::workspace-select')
        ->call('selectWorkspace', $business->id)
        ->assertRedirect($claimUrl);

    // Step 5: Return to NFC claim confirmation.
    $this->get($claimUrl)
    ->assertOk()
    ->assertSee('Business Workspace')
    ->assertSee('Claim NFC Card');

    // Viewing the page must not automatically claim the card.
    $this->assertNull(
        $data['card']->fresh()->user_id
    );
}

}
