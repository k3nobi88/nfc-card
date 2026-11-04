<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\Account;

class NfcCardClaimApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_claim_nfc_card(): void
    {
        $user = User::factory()->create();

$account = Account::create([
    'name' => 'Personal Workspace',
    'type' => 'personal',
    'status' => 'active',
]);

$account->users()->attach($user->id, [
    'role' => 'owner',
]);

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('My NFC Card');

        Sanctum::actingAs($user);


$this->postJson('/api/nfc-cards/claim', [
    'activation_code' => $provisioned['activation_code'],
    'account_id' => $account->id,
])

            ->assertOk()
            ->assertJsonPath(
                'message',
                'NFC card claimed successfully.'
            )
            ->assertJsonPath(
                'card.id',
                $provisioned['card']->id
            )
            ->assertJsonPath('card.is_active', false);

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $provisioned['card']->id,
            'user_id' => $user->id,
            'activation_code_hash' => null,
            'is_active' => 0,
        ]);
    }

    public function test_guest_cannot_claim_nfc_card(): void
    {
        $provisioned = app(NfcCardProvisioningService::class)
            ->provision();

        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => $provisioned['activation_code'],
        ])->assertUnauthorized();

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $provisioned['card']->id,
            'user_id' => null,
        ]);
    }


public function test_invalid_activation_code_returns_validation_error(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    Sanctum::actingAs($user);

    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => str_repeat('A', 32),
        'account_id' => $account->id,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['activation_code']);
}



public function test_activation_code_cannot_be_claimed_twice(): void
{
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    $firstAccount = Account::create([
        'name' => 'First Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $secondAccount = Account::create([
        'name' => 'Second Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $firstAccount->users()->attach($firstUser->id, [
        'role' => 'owner',
    ]);

    $secondAccount->users()->attach($secondUser->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision();

    // First user claims successfully.
    Sanctum::actingAs($firstUser);

    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => $provisioned['activation_code'],
        'account_id' => $firstAccount->id,
    ])->assertOk();

    // Second user attempts to reuse the same code.
    Sanctum::actingAs($secondUser);

    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => $provisioned['activation_code'],
        'account_id' => $secondAccount->id,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['activation_code']);

    // NFC card must remain with the first user and workspace.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => $firstUser->id,
        'account_id' => $firstAccount->id,
    ]);
}


    public function test_legacy_nfc_card_creation_api_is_disabled(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/nfc-cards', [
            'label' => 'Unauthorized Card',
        ])->assertStatus(405);

        $this->assertDatabaseMissing('nfc_cards', [
            'label' => 'Unauthorized Card',
        ]);
    }

    public function test_claim_api_is_rate_limited(): void
    {
        Sanctum::actingAs(User::factory()->create());

        // Five attempts within the rate-limit window.
        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->postJson('/api/nfc-cards/claim', [
                'activation_code' => str_repeat('F', 32),
            ])->assertUnprocessable();
        }

        // The sixth attempt must be blocked.
        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => str_repeat('F', 32),
        ])->assertStatus(429);
    }
public function test_user_cannot_claim_nfc_card_for_another_users_workspace(): void
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    // Business Workspace belongs to the owner.
    $business = Account::create([
        'name' => 'Private Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    // Create a new unclaimed NFC card.
    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('Private NFC Card');

    // Another user attempts to claim it for this workspace.
    Sanctum::actingAs($otherUser);

    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => $provisioned['activation_code'],
        'account_id' => $business->id,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['account_id']);

    // The NFC card must remain unclaimed.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => null,
        'account_id' => null,
    ]);
}

public function test_claimed_nfc_card_is_assigned_to_selected_workspace(): void
{
    $user = User::factory()->create();

    $business = Account::create([
        'name' => 'My Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Provision a new physical NFC card.
    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('Business NFC Card');

    Sanctum::actingAs($user);

    // Claim the NFC card for Business Workspace.
    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => $provisioned['activation_code'],
        'account_id' => $business->id,
    ])
        ->assertOk()
        ->assertJsonPath('card.id', $provisioned['card']->id);

    // Verify ownership and workspace assignment.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => $user->id,
        'account_id' => $business->id,
        'is_active' => false,
        'activation_code_hash' => null,
    ]);
}

public function test_user_cannot_claim_nfc_card_without_workspace(): void
{
    $user = User::factory()->create();

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('No Workspace NFC');

    Sanctum::actingAs($user);

    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => $provisioned['activation_code'],
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['account_id']);

    // The card must remain unclaimed.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => null,
        'account_id' => null,
        'activation_code_hash' => hash(
            'sha256',
            $provisioned['activation_code']
        ),
    ]);
}

}
