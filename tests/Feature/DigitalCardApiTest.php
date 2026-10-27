<?php

namespace Tests\Feature;

use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DigitalCardApiTest extends TestCase
{
    use RefreshDatabase;

    // Test creating a digital card
    public function test_user_can_create_digital_card(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/digital-cards', [
            'slug' => 'test-user',
            'display_name' => 'Test User',
            'job_title' => 'Software Developer',
            'company' => 'Test Company',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user_id', $user->id);

        $this->assertDatabaseHas('digital_cards', [
            'user_id' => $user->id,
            'slug' => 'test-user',
        ]);
    }

    // Test listing only the user's cards
    public function test_user_can_list_own_cards(): void
    {
        $user = User::factory()->create();
        $otherUser = User::factory()->create();

        $user->digitalCards()->create([
            'slug' => 'my-card',
            'display_name' => 'My Card',
        ]);

        $otherUser->digitalCards()->create([
            'slug' => 'other-card',
            'display_name' => 'Other Card',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/digital-cards')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'my-card');
    }

    // Test viewing a digital card
    public function test_user_can_view_own_card(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'my-profile',
            'display_name' => 'My Profile',
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/digital-cards/{$card->id}")
            ->assertOk()
            ->assertJsonPath('data.slug', 'my-profile');
    }

    // Test updating a digital card
    public function test_user_can_update_own_card(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'old-profile',
            'display_name' => 'Old Name',
        ]);

        Sanctum::actingAs($user);

        $this->patchJson("/api/digital-cards/{$card->id}", [
            'display_name' => 'Updated Name',
            'slug' => 'new-profile',
        ])
            ->assertOk()
            ->assertJsonPath('data.display_name', 'Updated Name');

        $this->assertDatabaseHas('digital_cards', [
            'id' => $card->id,
            'slug' => 'new-profile',
        ]);
    }

    // Test deleting a digital card
    public function test_user_can_delete_own_card(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'delete-me',
            'display_name' => 'Delete Me',
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/digital-cards/{$card->id}")
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('digital_cards', [
            'id' => $card->id,
        ]);
    }

    // Test ownership protection
    public function test_user_cannot_access_another_users_card(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $card = $owner->digitalCards()->create([
            'slug' => 'private-card',
            'display_name' => 'Private Card',
        ]);

        Sanctum::actingAs($otherUser);

        $this->getJson("/api/digital-cards/{$card->id}")
            ->assertNotFound();

        $this->patchJson("/api/digital-cards/{$card->id}", [
            'display_name' => 'Hacked Name',
        ])->assertNotFound();

        $this->deleteJson("/api/digital-cards/{$card->id}")
            ->assertNotFound();

        $this->assertDatabaseHas('digital_cards', [
            'id' => $card->id,
            'display_name' => 'Private Card',
        ]);
    }

    // Test duplicate slugs
    public function test_duplicate_card_slug_is_rejected(): void
    {
        $user = User::factory()->create();

        $user->digitalCards()->create([
            'slug' => 'existing-card',
            'display_name' => 'Existing Card',
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/digital-cards', [
            'slug' => 'existing-card',
            'display_name' => 'Another Card',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['slug']);
    }
}
