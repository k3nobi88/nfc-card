<?php

namespace Tests\Feature;

use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use App\Models\Account;

class NfcCardApiTest extends TestCase
{
    use RefreshDatabase;

    private function createDigitalCard(User $user, string $slug): DigitalCard
    {
        return $user->digitalCards()->create([
            'slug' => $slug,
            'display_name' => 'Test User',
            'is_active' => true,
        ]);
    }



public function test_user_can_claim_and_link_nfc_card(): void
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

    $digitalCard = $this->createDigitalCard(
        $user,
        'my-profile'
    );

    // Assign digital profile to the same workspace.
    $digitalCard->account_id = $account->id;
    $digitalCard->save();

    // Provision a physical NFC card.
    $provisioned = app(
        \App\Services\NfcCardProvisioningService::class
    )->provision('My Work NFC Card');

    Sanctum::actingAs($user);

    // Claim NFC card under Personal Workspace.
    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => $provisioned['activation_code'],
        'account_id' => $account->id,
    ])->assertOk();

    // Link NFC card to its digital profile.
    $this->patchJson(
        "/api/nfc-cards/{$provisioned['card']->id}",
        ['digital_card_id' => $digitalCard->id]
    )
        ->assertOk()
        ->assertJsonPath('digital_card_id', $digitalCard->id);

    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => $user->id,
        'account_id' => $account->id,
        'digital_card_id' => $digitalCard->id,
        'label' => 'My Work NFC Card',
    ]);
}




public function test_nfc_token_is_generated_automatically_and_unique(): void
{
    $service = app(
        \App\Services\NfcCardProvisioningService::class
    );

    // Provision two physical NFC cards.
    $first = $service->provision('Card One');
    $second = $service->provision('Card Two');

    $firstToken = $first['card']->token;
    $secondToken = $second['card']->token;

    // Each card must have a 48-character public token.
    $this->assertSame(48, strlen($firstToken));
    $this->assertSame(48, strlen($secondToken));

    // Public NFC tokens must be unique.
    $this->assertNotSame($firstToken, $secondToken);

    // Verify both tokens are saved in the database.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $first['card']->id,
        'token' => $firstToken,
    ]);

    $this->assertDatabaseHas('nfc_cards', [
        'id' => $second['card']->id,
        'token' => $secondToken,
    ]);
}


    public function test_user_can_list_only_own_nfc_cards(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->nfcCards()->create(['label' => 'My Card']);
        $otherUser->nfcCards()->create(['label' => 'Other Card']);

        Sanctum::actingAs($user);

        $this->getJson('/api/nfc-cards')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['label' => 'My Card'])
            ->assertJsonMissing(['label' => 'Other Card']);
    }

    public function test_user_can_view_own_nfc_card(): void
    {
        $user = User::factory()->create();

        $card = $user->nfcCards()->create([
            'label' => 'Personal NFC',
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/nfc-cards/{$card->id}")
            ->assertOk()
            ->assertJsonPath('id', $card->id)
            ->assertJsonPath('label', 'Personal NFC');
    }

    public function test_user_can_update_nfc_card_and_linked_profile(): void
    {
        $user = User::factory()->create();

        $firstProfile = $this->createDigitalCard($user, 'first-profile');
        $secondProfile = $this->createDigitalCard($user, 'second-profile');

        $card = $user->nfcCards()->create([
            'digital_card_id' => $firstProfile->id,
            'label' => 'Old Label',
        ]);

        $originalToken = $card->token;

        Sanctum::actingAs($user);

        $this->patchJson("/api/nfc-cards/{$card->id}", [
            'digital_card_id' => $secondProfile->id,
            'label' => 'Updated NFC Card',
            'is_active' => false,
            'token' => 'hacked-token',
        ])
            ->assertOk()
            ->assertJsonPath('label', 'Updated NFC Card')
            ->assertJsonPath('digital_card_id', $secondProfile->id)
            ->assertJsonPath('is_active', false);

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $card->id,
            'digital_card_id' => $secondProfile->id,
            'token' => $originalToken,
            'is_active' => false,
        ]);
    }

    public function test_user_can_unlink_digital_profile(): void
    {
        $user = User::factory()->create();
        $profile = $this->createDigitalCard($user, 'linked-profile');

        $card = $user->nfcCards()->create([
            'digital_card_id' => $profile->id,
        ]);

        Sanctum::actingAs($user);

        $this->patchJson("/api/nfc-cards/{$card->id}", [
            'digital_card_id' => null,
        ])
            ->assertOk()
            ->assertJsonPath('digital_card_id', null);
    }


public function test_user_cannot_delete_physical_nfc_card(): void
{
    $user = User::factory()->create();

    $card = $user->nfcCards()->create([
        'label' => 'Protected Physical NFC Card',
    ]);

    $originalToken = $card->token;

    Sanctum::actingAs($user);

    // Physical NFC card deletion is not allowed.
    $this->deleteJson("/api/nfc-cards/{$card->id}")
        ->assertStatus(405);

    // The physical card record must still exist.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $card->id,
        'user_id' => $user->id,
        'token' => $originalToken,
    ]);
}


public function test_user_cannot_link_other_users_digital_profile(): void
{
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $otherProfile = $this->createDigitalCard(
        $otherUser,
        'other-profile'
    );

    // Create an existing NFC card owned by the user.
    $card = $user->nfcCards()->create([
        'label' => 'My NFC Card',
    ]);

    Sanctum::actingAs($user);

    // Attempt to link another user's digital profile.
    $this->patchJson("/api/nfc-cards/{$card->id}", [
        'digital_card_id' => $otherProfile->id,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('digital_card_id');

    // Confirm that the unauthorized profile was not linked.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $card->id,
        'user_id' => $user->id,
        'digital_card_id' => null,
    ]);
}


    public function test_user_cannot_access_other_users_nfc_card(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $card = $otherUser->nfcCards()->create([
            'label' => 'Private Card',
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/nfc-cards/{$card->id}")
            ->assertNotFound();

        $this->patchJson("/api/nfc-cards/{$card->id}", [
            'label' => 'Hacked',
        ])->assertNotFound();

        $this->deleteJson("/api/nfc-cards/{$card->id}")
    ->assertStatus(405);

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $card->id,
            'label' => 'Private Card',
        ]);
    }

public function test_guest_cannot_access_nfc_cards_api(): void
{
    // Guests cannot view NFC cards.
    $this->getJson('/api/nfc-cards')
        ->assertUnauthorized();

    // Guests cannot claim physical NFC cards.
    $this->postJson('/api/nfc-cards/claim', [
        'activation_code' => str_repeat('A', 32),
    ])->assertUnauthorized();

    // Legacy NFC card creation is disabled for everyone.
    $this->postJson('/api/nfc-cards', [
        'label' => 'Guest Card',
    ])->assertStatus(405);

    // No NFC card should have been created.
    $this->assertDatabaseCount('nfc_cards', 0);
}

public function test_nfc_api_does_not_expose_activation_code_hash(): void
{
    $user = User::factory()->create();

    $card = $user->nfcCards()->create([
        'label' => 'Protected NFC Card',
    ]);

    // Simulate a record that still contains an activation hash.
    $card->activation_code_hash = hash(
        'sha256',
        'TEST-ACTIVATION-CODE'
    );
    $card->save();

    Sanctum::actingAs($user);

    // Check the individual NFC card API.
    $this->getJson("/api/nfc-cards/{$card->id}")
        ->assertOk()
        ->assertJsonMissingPath('activation_code_hash');

    // Check the NFC card listing API.
    $this->getJson('/api/nfc-cards')
        ->assertOk()
        ->assertJsonMissingPath('0.activation_code_hash');

    // The hash must still exist in the database.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $card->id,
        'activation_code_hash' => hash(
            'sha256',
            'TEST-ACTIVATION-CODE'
        ),
    ]);
}

public function test_cannot_link_nfc_card_to_suspended_workspace_profile(): void
{
    $user = User::factory()->create();

    // Create suspended business workspace
    $account = \App\Models\Account::create([
        'name' => 'Suspended Business',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create digital profile under suspended workspace
    $profile = \App\Models\DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'suspended-nfc-profile',
        'display_name' => 'Suspended Profile',
    ]);

    // Create user's NFC card
    $nfcCard = $user->nfcCards()->create([
        'label' => 'Security Test NFC',
    ]);

    Sanctum::actingAs($user);

    // Attempt to link suspended workspace profile
    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'digital_card_id' => $profile->id,
    ])->assertStatus(422);

    // NFC card must remain unlinked
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => null,
    ]);
}

public function test_cannot_activate_nfc_card_without_linked_profile(): void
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


    // Provision a physical NFC card
    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Activation Test NFC');

    // Claim the card
    $nfcCard = app(\App\Services\NfcCardClaimService::class)
    ->claim($user, $provisioned['activation_code'], $account->id);

    Sanctum::actingAs($user);

    // Try to activate without linking a profile
    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'is_active' => true,
    ])->assertStatus(422);

    // NFC card must remain inactive
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => null,
        'is_active' => false,
    ]);
}

public function test_unlinking_profile_automatically_deactivates_nfc_card(): void
{
    $user = User::factory()->create();

    $profile = $this->createDigitalCard(
        $user,
        'unlink-deactivation-test'
    );

    // Create NFC card that is active and linked.
    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    Sanctum::actingAs($user);

    // Unlink the profile.
    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'digital_card_id' => null,
    ])->assertOk();

    // NFC card must be inactive and unlinked.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => null,
        'is_active' => false,
    ]);
}

public function test_cannot_activate_nfc_card_with_inactive_profile(): void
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


    // Create an inactive digital profile.
    $profile = $this->createDigitalCard(
        $user,
        'inactive-activation-test'
    );

$profile->account_id = $account->id;
$profile->save();

    $profile->update([
        'is_active' => false,
    ]);

    // Provision and claim a physical NFC card.
    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Inactive Profile Test');

    $nfcCard = app(\App\Services\NfcCardClaimService::class)
        ->claim($user, $provisioned['activation_code'], $account->id);

    // Link the inactive profile for this test.
    $nfcCard->update([
        'digital_card_id' => $profile->id,
    ]);

    Sanctum::actingAs($user);

    // Activation must be rejected.
    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'is_active' => true,
    ])->assertStatus(422);

    // NFC card must remain inactive.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => $profile->id,
        'is_active' => false,
    ]);
}

public function test_cannot_activate_nfc_card_when_workspace_is_suspended(): void
{
    $user = User::factory()->create();

    $account = \App\Models\Account::create([
        'name' => 'Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = \App\Models\DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'suspended-activation-test',
        'display_name' => 'Business Profile',
        'is_active' => true,
    ]);

    // Provision and claim NFC card
    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Workspace Suspension Test');


$nfcCard = app(\App\Services\NfcCardClaimService::class)
    ->claim(
        $user,
        $provisioned['activation_code'],
        $account->id
    );


    // Link profile while workspace is active
    $nfcCard->update([
        'digital_card_id' => $profile->id,
    ]);

    // Business gets suspended
    $account->update([
        'status' => 'suspended',
    ]);

    Sanctum::actingAs($user);

    // Activation must be rejected
    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'is_active' => true,
    ])->assertStatus(422);

    // NFC must remain inactive
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => $profile->id,
        'is_active' => false,
    ]);
}

public function test_cannot_link_profile_from_another_workspace_to_nfc_card(): void
{
    $user = User::factory()->create();

    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, ['role' => 'owner']);
    $business->users()->attach($user->id, ['role' => 'owner']);

    $personalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'cross-workspace-api-test',
        'display_name' => 'Personal Profile',
        'is_active' => true,
    ]);

    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Business NFC Security Test');

    $nfcCard = app(\App\Services\NfcCardClaimService::class)
        ->claim($user, $provisioned['activation_code'], $business->id);

    Sanctum::actingAs($user);

    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'digital_card_id' => $personalCard->id,
    ])->assertStatus(422);

    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'account_id' => $business->id,
        'digital_card_id' => null,
    ]);
}

public function test_cannot_activate_nfc_card_with_profile_from_another_workspace(): void
{
    $user = User::factory()->create();

    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, ['role' => 'owner']);
    $business->users()->attach($user->id, ['role' => 'owner']);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'cross-workspace-activation-test',
        'display_name' => 'Personal Profile',
        'is_active' => true,
    ]);

    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Business Activation Security Test');

    $nfcCard = app(\App\Services\NfcCardClaimService::class)
        ->claim($user, $provisioned['activation_code'], $business->id);

    // Simulate an invalid existing link from legacy data.
    $nfcCard->update([
        'digital_card_id' => $profile->id,
    ]);

    Sanctum::actingAs($user);

    $this->patchJson("/api/nfc-cards/{$nfcCard->id}", [
        'is_active' => true,
    ])->assertStatus(422);

    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'is_active' => false,
    ]);
}

}
