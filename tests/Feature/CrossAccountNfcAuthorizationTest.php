<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\NfcCardClaimService;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Livewire\Livewire;

class CrossAccountNfcAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_account_b_cannot_access_or_update_account_a_nfc_card(): void
    {
        // Create two independent users.
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // Create separate personal workspaces.
        $accountA = Account::create([
            'name' => 'Workspace A',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $accountB = Account::create([
            'name' => 'Workspace B',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $userA->accounts()->attach($accountA->id, [
            'role' => 'owner',
        ]);

        $userB->accounts()->attach($accountB->id, [
            'role' => 'owner',
        ]);

        // Provision and claim a card for Account A.
        $provisioned = app(
            NfcCardProvisioningService::class
        )->provision('Private Card A');

        $card = app(NfcCardClaimService::class)->claim(
            $userA,
            $provisioned['activation_code'],
            $accountA->id
        );

        $originalToken = $card->token;

        // Authenticate as Account B.
        Sanctum::actingAs($userB);

        // Account B cannot view Account A's card.
        $this->getJson("/api/nfc-cards/{$card->id}")
            ->assertNotFound();

        // Account B cannot modify Account A's card.
        $this->patchJson("/api/nfc-cards/{$card->id}", [
            'label' => 'UNAUTHORIZED UPDATE',
        ])->assertNotFound();

        // Confirm that Account A's card is unchanged.
        $this->assertDatabaseHas('nfc_cards', [
            'id' => $card->id,
            'user_id' => $userA->id,
            'account_id' => $accountA->id,
            'label' => 'Private Card A',
            'token' => $originalToken,
        ]);
    }

public function test_account_b_cannot_manage_account_a_card_through_livewire(): void
{
    // Create two independent users.
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    // Create separate workspaces.
    $accountA = Account::create([
        'name' => 'Workspace A',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $accountB = Account::create([
        'name' => 'Workspace B',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $userA->accounts()->attach($accountA->id, [
        'role' => 'owner',
    ]);

    $userB->accounts()->attach($accountB->id, [
        'role' => 'owner',
    ]);

    // Create Account A's digital profile.
    $profileA = $userA->digitalCards()->create([
        'account_id' => $accountA->id,
        'slug' => 'security-profile-a',
        'display_name' => 'Private Profile A',
        'is_active' => true,
    ]);

    // Create Account B's own digital profile.
    $profileB = $userB->digitalCards()->create([
        'account_id' => $accountB->id,
        'slug' => 'security-profile-b',
        'display_name' => 'Profile B',
        'is_active' => true,
    ]);

    // Provision and claim Account A's NFC card.
    $provisioned = app(
        NfcCardProvisioningService::class
    )->provision('Private NFC Card A');

    $card = app(NfcCardClaimService::class)->claim(
        $userA,
        $provisioned['activation_code'],
        $accountA->id
    );

    $card->update([
        'digital_card_id' => $profileA->id,
        'is_active' => true,
    ]);

    $originalToken = $card->token;

    // Login as Account B.
    $this->actingAs($userB)->withSession([
        'active_account_id' => $accountB->id,
    ]);

    // Account B cannot open Account A's linking form.
    Livewire::test('pages::nfc-cards')
        ->call('startLinkingProfile', $card->id)
        ->assertNotFound();

    // Account B cannot change Account A's linked profile.
    Livewire::test('pages::nfc-cards')
        ->set('selectedDigitalCardId', (string) $profileB->id)
        ->call('linkDigitalProfile', $card->id)
        ->assertNotFound();

    // Account B cannot deactivate Account A's NFC card.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $card->id)
        ->assertNotFound();

    // Verify original data remains unchanged.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $card->id,
        'user_id' => $userA->id,
        'account_id' => $accountA->id,
        'digital_card_id' => $profileA->id,
        'is_active' => true,
        'token' => $originalToken,
    ]);
}

}
