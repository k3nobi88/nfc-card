<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Livewire\Livewire;

class WorkspaceIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_workspace_does_not_show_personal_digital_cards(): void
    {
        // Create user
        $user = User::factory()->create();

        // Personal Account
        $personal = Account::create([
            'name' => 'Personal Workspace',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $personal->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        // Business Account
        $business = Account::create([
            'name' => 'Test Company',
            'type' => 'business',
            'status' => 'active',
        ]);

        $business->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        // Create personal digital card
        DigitalCard::create([
            'user_id' => $user->id,
            'account_id' => $personal->id,
            'slug' => 'private-personal-test',
            'display_name' => 'PRIVATE PERSONAL CARD',
        ]);

        // Login and select Business Workspace
        $response = $this->actingAs($user)
            ->withSession([
                'active_account_id' => $business->id,
            ])
            ->get('/dashboard/digital-cards');

        $response->assertOk();

        // Personal card must not appear in Business Workspace
        $response->assertDontSee('PRIVATE PERSONAL CARD');
    }

public function test_business_workspace_creates_card_under_selected_account(): void
{
    $owner = User::factory()->create();

    $business = Account::create([
        'name' => 'Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    // Login and select the business workspace
    $this->actingAs($owner)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Create card through the actual Livewire component
    Livewire::test('pages::digital-cards')
        ->set('displayName', 'Business Employee')
        ->set('slug', 'business-workspace-test')
        ->set('jobTitle', 'Software Engineer')
        ->call('createCard');

    // Card must belong to the selected business account
    $this->assertDatabaseHas('digital_cards', [
        'account_id' => $business->id,
        'user_id' => $owner->id,
        'slug' => 'business-workspace-test',
    ]);
}


public function test_business_workspace_cannot_edit_personal_card(): void
{
    $user = User::factory()->create();

    $personal = Account::create([
        'name' => 'My Personal',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business = Account::create([
        'name' => 'My Company',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $personalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'display_name' => 'PRIVATE ORIGINAL',
        'slug' => 'private-original-card',
    ]);

    $this->actingAs($user)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Attempt to edit a card outside selected workspace
    Livewire::test('pages::digital-cards')
        ->call('startEdit', $personalCard->id)
        ->assertNotFound();

    // Original card must remain unchanged
    $this->assertDatabaseHas('digital_cards', [
        'id' => $personalCard->id,
        'display_name' => 'PRIVATE ORIGINAL',
        'account_id' => $personal->id,
    ]);
}


public function test_business_workspace_cannot_update_personal_card(): void
{
    $user = User::factory()->create();

    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $personalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'display_name' => 'ORIGINAL PERSONAL CARD',
        'slug' => 'original-personal-card',
    ]);

    $this->actingAs($user)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Try to update a personal card from business workspace
    Livewire::test('pages::digital-cards')
        ->set('editingCardId', $personalCard->id)
        ->set('editDisplayName', 'HACKED CARD')
        ->set('editSlug', 'hacked-personal-card')
        ->call('updateCard')
        ->assertNotFound();

    // Confirm the original card was not modified
    $this->assertDatabaseHas('digital_cards', [
        'id' => $personalCard->id,
        'account_id' => $personal->id,
        'display_name' => 'ORIGINAL PERSONAL CARD',
        'slug' => 'original-personal-card',
    ]);
}


public function test_business_workspace_cannot_toggle_personal_card_status(): void
{
    $user = User::factory()->create();

    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $personalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'display_name' => 'ACTIVE PERSONAL CARD',
        'slug' => 'active-personal-card',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Attempt to deactivate a card from another workspace
    Livewire::test('pages::digital-cards')
        ->call('toggleCardStatus', $personalCard->id)
        ->assertNotFound();

    // Verify the personal card remains active
    $this->assertDatabaseHas('digital_cards', [
        'id' => $personalCard->id,
        'account_id' => $personal->id,
        'is_active' => true,
    ]);
}


public function test_business_workspace_cannot_delete_personal_card(): void
{
    $user = User::factory()->create();

    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $personalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'display_name' => 'DO NOT DELETE',
        'slug' => 'protected-personal-card',
    ]);

    $this->actingAs($user)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Attempt to delete a card from another workspace
    Livewire::test('pages::digital-cards')
        ->call('deleteCard', $personalCard->id)
        ->assertNotFound();

    // Verify the original card still exists
    $this->assertDatabaseHas('digital_cards', [
        'id' => $personalCard->id,
        'account_id' => $personal->id,
        'display_name' => 'DO NOT DELETE',
    ]);
}

public function test_business_workspace_cannot_link_personal_profile_to_nfc_card(): void
{
    $user = User::factory()->create();

    // Create Personal Workspace
    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create Business Workspace
    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create digital card inside Personal Workspace
    $personalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'personal-nfc-security-test',
        'display_name' => 'Private Personal Profile',
    ]);

    // Provision and claim physical NFC card
    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Security Test NFC');


$nfcCard = app(\App\Services\NfcCardClaimService::class)
    ->claim(
        $user,
        $provisioned['activation_code'],
        $business->id
    );


    // Login and select Business Workspace
    $this->actingAs($user)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Attempt to link Personal profile from Business Workspace
    Livewire::test('pages::nfc-cards')
        ->set('selectedDigitalCardId', (string) $personalCard->id)
        ->call('linkDigitalProfile', $nfcCard->id)
        ->assertNotFound();

    // NFC card must remain unlinked
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => null,
    ]);
}

public function test_business_workspace_can_link_own_profile_to_nfc_card(): void
{
    $user = User::factory()->create();

    $business = Account::create([
        'name' => 'Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create profile in Business Workspace
    $digitalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $business->id,
        'slug' => 'business-nfc-link-test',
        'display_name' => 'Business Profile',
    ]);

    // Provision and claim physical NFC card
    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Business NFC Card');


$nfcCard = app(\App\Services\NfcCardClaimService::class)
    ->claim(
        $user,
        $provisioned['activation_code'],
        $business->id
    );


    // Select Business Workspace
    $this->actingAs($user)
        ->withSession([
            'active_account_id' => $business->id,
        ]);

    // Link a profile from the same workspace
    Livewire::test('pages::nfc-cards')
        ->set('selectedDigitalCardId', (string) $digitalCard->id)
        ->call('linkDigitalProfile', $nfcCard->id)
        ->assertHasNoErrors();

    // Verify NFC card is linked correctly
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'user_id' => $user->id,
        'digital_card_id' => $digitalCard->id,
    ]);
}

public function test_user_can_activate_nfc_card_from_dashboard(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'dashboard-activation-test',
        'display_name' => 'Active Business Profile',
        'is_active' => true,
    ]);

    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Dashboard Test NFC');


$nfcCard = app(\App\Services\NfcCardClaimService::class)
    ->claim(
        $user,
        $provisioned['activation_code'],
        $account->id
    );


    $nfcCard->update([
        'digital_card_id' => $profile->id,
    ]);

    $this->actingAs($user)->withSession([
        'active_account_id' => $account->id,
    ]);

    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertHasNoErrors();

    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'is_active' => true,
    ]);
}

public function test_user_can_deactivate_nfc_card_from_dashboard(): void
{
    $user = User::factory()->create();

    // Create an active digital profile.
    $profile = $user->digitalCards()->create([
        'slug' => 'dashboard-deactivation-test',
        'display_name' => 'Test Profile',
        'is_active' => true,
    ]);

    // Create an already active NFC card.
    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    $this->actingAs($user);

    // Deactivate through the Livewire Dashboard.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertHasNoErrors();

    // NFC card must now be inactive.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'is_active' => false,
    ]);

    // Public NFC tap must stop working.
    $this->get("/n/{$nfcCard->token}")
        ->assertNotFound();
}

public function test_user_cannot_activate_unlinked_nfc_card_from_dashboard(): void
{
    $user = User::factory()->create();

    // Create an inactive NFC card without a linked profile.
    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => null,
        'is_active' => false,
    ]);

    $this->actingAs($user);

    // Attempt activation through Livewire.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertHasErrors(['nfcCard']);

    // NFC card must remain inactive.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => null,
        'is_active' => false,
    ]);
}

public function test_user_cannot_deactivate_another_users_nfc_card(): void
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    // Digital profile belongs to the owner.
    $profile = $owner->digitalCards()->create([
        'slug' => 'owner-private-profile',
        'display_name' => 'Owner Profile',
        'is_active' => true,
    ]);

    // Owner's NFC card is already active.
    $nfcCard = $owner->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    // Login as another user.
    $this->actingAs($otherUser);

    // Attempt to deactivate someone else's NFC card.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertNotFound();

    // Owner's NFC card must remain active.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'user_id' => $owner->id,
        'is_active' => true,
    ]);
}

public function test_user_cannot_activate_nfc_from_suspended_workspace(): void
{
    $user = User::factory()->create();

    $business = Account::create([
        'name' => 'Suspended Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $business->id,
        'slug' => 'suspended-dashboard-profile',
        'display_name' => 'Business Profile',
        'is_active' => true,
    ]);

    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => false,
    ]);

    // Suspend workspace after linking.
    $business->update([
        'status' => 'suspended',
    ]);

    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Activation must be rejected.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertHasErrors(['nfcCard']);

    // NFC card must remain inactive.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'is_active' => false,
    ]);
}

public function test_business_workspace_does_not_show_personal_nfc_card(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'personal-nfc-isolation',
        'display_name' => 'Personal Private Profile',
        'is_active' => true,
    ]);

    $user->nfcCards()->create([
        'label' => 'PERSONAL ONLY NFC',
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    $this->get('/dashboard/nfc-cards')
        ->assertOk()
        ->assertDontSee('PERSONAL ONLY NFC');
}

public function test_business_workspace_cannot_deactivate_personal_nfc_card(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'personal-nfc-deactivation-test',
        'display_name' => 'Personal Profile',
        'is_active' => true,
    ]);

    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    // Switch to Business Workspace.
    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Business Workspace cannot manage Personal NFC.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertNotFound();

    // Personal NFC must remain active.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'is_active' => true,
    ]);
}

public function test_business_workspace_cannot_open_personal_nfc_linking_form(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'personal-nfc-linking-test',
        'display_name' => 'Personal Private Profile',
        'is_active' => true,
    ]);

    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    // Switch to Business Workspace.
    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Cannot open linking form for Personal NFC.
    Livewire::test('pages::nfc-cards')
        ->call('startLinkingProfile', $nfcCard->id)
        ->assertNotFound();
    // Business Workspace cannot activate Personal NFC.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertNotFound();

}

public function test_business_workspace_cannot_relink_personal_nfc_card(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $personalProfile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'personal-nfc-relink-test',
        'display_name' => 'Personal Profile',
        'is_active' => true,
    ]);

    $businessProfile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $business->id,
        'slug' => 'business-nfc-relink-test',
        'display_name' => 'Business Profile',
        'is_active' => true,
    ]);

    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $personalProfile->id,
        'is_active' => true,
    ]);

    // Switch to Business Workspace.
    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Attempt to change Personal NFC to Business Profile.
    Livewire::test('pages::nfc-cards')
        ->set('selectedDigitalCardId', (string) $businessProfile->id)
        ->call('linkDigitalProfile', $nfcCard->id)
        ->assertNotFound();

    // Original link must remain unchanged.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => $personalProfile->id,
        'is_active' => true,
    ]);
}

public function test_unlinked_personal_nfc_card_is_hidden_from_business_workspace(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Provision and claim NFC for Personal Workspace.
    $provisioned = app(
        \App\Services\NfcCardProvisioningService::class
    )->provision('PERSONAL UNLINKED NFC');

    $card = app(
        \App\Services\NfcCardClaimService::class
    )->claim(
        $user,
        $provisioned['activation_code'],
        $personal->id
    );

    // Card belongs to Personal but has no linked profile.
    $this->assertNull($card->digital_card_id);
    $this->assertEquals($personal->id, $card->account_id);

    // Switch to Business Workspace.
    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Personal unlinked NFC must not appear.
    $this->get('/dashboard/nfc-cards')
        ->assertOk()
        ->assertDontSee('PERSONAL UNLINKED NFC');
}

public function test_business_workspace_cannot_manage_unlinked_personal_nfc_card(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Claim an unlinked NFC card for Personal Workspace.
    $provisioned = app(
        \App\Services\NfcCardProvisioningService::class
    )->provision('Personal Unlinked NFC');

    $nfcCard = app(
        \App\Services\NfcCardClaimService::class
    )->claim(
        $user,
        $provisioned['activation_code'],
        $personal->id
    );

    // Switch to Business Workspace.
    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Cannot open Link Profile for Personal NFC.
    Livewire::test('pages::nfc-cards')
        ->call('startLinkingProfile', $nfcCard->id)
        ->assertNotFound();

    // Business Workspace cannot activate Personal NFC.
    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertNotFound();

    // Original card remains unchanged.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'account_id' => $personal->id,
        'digital_card_id' => null,
        'is_active' => false,
    ]);
}

public function test_business_workspace_cannot_relink_unlinked_personal_nfc_card(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $businessProfile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $business->id,
        'slug' => 'business-unlinked-nfc-test',
        'display_name' => 'Business Profile',
        'is_active' => true,
    ]);

    // Claim an unlinked card for Personal Workspace.
    $provisioned = app(
        \App\Services\NfcCardProvisioningService::class
    )->provision('Personal Unlinked NFC');

    $nfcCard = app(
        \App\Services\NfcCardClaimService::class
    )->claim(
        $user,
        $provisioned['activation_code'],
        $personal->id
    );

    // Switch to Business Workspace.
    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    // Attempt to link Personal NFC to Business Profile directly.
    Livewire::test('pages::nfc-cards')
        ->set('selectedDigitalCardId', (string) $businessProfile->id)
        ->call('linkDigitalProfile', $nfcCard->id)
        ->assertNotFound();

    // Card must remain assigned to Personal Workspace.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'account_id' => $personal->id,
        'digital_card_id' => null,
        'is_active' => false,
    ]);
}

public function test_business_workspace_cannot_activate_nfc_with_personal_profile(): void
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

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $personal->id,
        'slug' => 'livewire-cross-workspace-test',
        'display_name' => 'Personal Profile',
        'is_active' => true,
    ]);

    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Business NFC Security Test');

    $nfcCard = app(\App\Services\NfcCardClaimService::class)
        ->claim(
            $user,
            $provisioned['activation_code'],
            $business->id
        );

    // Simulate an invalid existing link.
    $nfcCard->update([
        'digital_card_id' => $profile->id,
    ]);

    $this->actingAs($user)->withSession([
        'active_account_id' => $business->id,
    ]);

    Livewire::test('pages::nfc-cards')
        ->call('toggleNfcStatus', $nfcCard->id)
        ->assertHasErrors(['nfcCard']);

    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'account_id' => $business->id,
        'is_active' => false,
    ]);
}

public function test_nfc_claim_displays_error_for_suspended_workspace(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Suspended Workspace',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Suspended Workspace NFC');

    $this->actingAs($user)->withSession([
        'active_account_id' => $account->id,
    ]);


Livewire::test('pages::nfc-cards')
    ->set('showRegisterForm', true)
    ->set('activationCode', $provisioned['activation_code'])
    ->call('registerNfcCard')
    ->assertHasErrors(['activationCode'])
    ->assertSee('Invalid or inaccessible workspace.');

}

}
