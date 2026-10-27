<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CustomLinkApiTest extends TestCase
{
    use RefreshDatabase;

    private function createCard(User $user, string $slug)
    {
        return $user->digitalCards()->create([
            'slug' => $slug,
            'display_name' => 'Test User',
            'is_active' => true,
        ]);
    }

    public function test_user_can_create_custom_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        Sanctum::actingAs($user);

        $this->postJson("/api/digital-cards/{$card->id}/custom-links", [
            'title' => 'My Portfolio',
            'description' => 'View my projects',
            'url' => 'https://example.com/portfolio',
            'sort_order' => 1,
        ])
            ->assertCreated()
            ->assertJsonPath('title', 'My Portfolio')
            ->assertJsonPath('description', 'View my projects');

        $this->assertDatabaseHas('custom_links', [
            'digital_card_id' => $card->id,
            'title' => 'My Portfolio',
        ]);
    }

    public function test_user_can_list_custom_links_in_order(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $card->customLinks()->create([
            'title' => 'Book Appointment',
            'url' => 'https://example.com/booking',
            'sort_order' => 2,
        ]);

        $card->customLinks()->create([
            'title' => 'My Portfolio',
            'url' => 'https://example.com/portfolio',
            'sort_order' => 1,
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/digital-cards/{$card->id}/custom-links")
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.title', 'My Portfolio')
            ->assertJsonPath('1.title', 'Book Appointment');
    }

    public function test_user_can_view_custom_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $link = $card->customLinks()->create([
            'title' => 'Company Website',
            'url' => 'https://example.com',
        ]);

        Sanctum::actingAs($user);

        $this->getJson(
            "/api/digital-cards/{$card->id}/custom-links/{$link->id}"
        )
            ->assertOk()
            ->assertJsonPath('title', 'Company Website');
    }

    public function test_user_can_update_custom_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $link = $card->customLinks()->create([
            'title' => 'Old Portfolio',
            'url' => 'https://example.com/old',
        ]);

        Sanctum::actingAs($user);

        $this->patchJson(
            "/api/digital-cards/{$card->id}/custom-links/{$link->id}",
            [
                'title' => 'Updated Portfolio',
                'url' => 'https://example.com/new',
                'is_active' => false,
            ]
        )
            ->assertOk()
            ->assertJsonPath('title', 'Updated Portfolio')
            ->assertJsonPath('url', 'https://example.com/new')
            ->assertJsonPath('is_active', false);
    }

    public function test_user_can_delete_custom_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $link = $card->customLinks()->create([
            'title' => 'My Portfolio',
            'url' => 'https://example.com',
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson(
            "/api/digital-cards/{$card->id}/custom-links/{$link->id}"
        )->assertNoContent();

        $this->assertDatabaseMissing('custom_links', [
            'id' => $link->id,
        ]);
    }

    public function test_invalid_custom_link_url_is_rejected(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        Sanctum::actingAs($user);

        $this->postJson("/api/digital-cards/{$card->id}/custom-links", [
            'title' => 'Unsafe Link',
            'url' => 'javascript:alert(1)',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('url');
    }

    public function test_user_cannot_access_another_users_custom_links(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $card = $this->createCard($owner, 'private-card');

        $link = $card->customLinks()->create([
            'title' => 'Private Portfolio',
            'url' => 'https://example.com/private',
        ]);

        Sanctum::actingAs($otherUser);

        $baseUrl = "/api/digital-cards/{$card->id}/custom-links";

        $this->getJson($baseUrl)->assertNotFound();

        $this->postJson($baseUrl, [
            'title' => 'Unauthorized Link',
            'url' => 'https://example.com',
        ])->assertNotFound();

        $this->getJson("{$baseUrl}/{$link->id}")
            ->assertNotFound();

        $this->patchJson("{$baseUrl}/{$link->id}", [
            'title' => 'Hacked',
        ])->assertNotFound();

        $this->deleteJson("{$baseUrl}/{$link->id}")
            ->assertNotFound();
    }

    public function test_user_cannot_access_link_from_different_card(): void
    {
        $user = User::factory()->create();

        $cardA = $this->createCard($user, 'card-a');
        $cardB = $this->createCard($user, 'card-b');

        $link = $cardA->customLinks()->create([
            'title' => 'Portfolio A',
            'url' => 'https://example.com/a',
        ]);

        Sanctum::actingAs($user);

        $this->getJson(
            "/api/digital-cards/{$cardB->id}/custom-links/{$link->id}"
        )->assertNotFound();
    }

    public function test_guest_cannot_access_custom_links_api(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $this->getJson(
            "/api/digital-cards/{$card->id}/custom-links"
        )->assertUnauthorized();
    }
}
