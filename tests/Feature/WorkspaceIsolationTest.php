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

}
