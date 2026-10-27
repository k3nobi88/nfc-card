<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SocialLinkApiTest extends TestCase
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

    public function test_user_can_create_social_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        Sanctum::actingAs($user);

        $this->postJson("/api/digital-cards/{$card->id}/social-links", [
            'platform' => 'instagram',
            'label' => 'My Instagram',
            'url' => 'https://instagram.com/johndoe',
            'sort_order' => 1,
        ])
            ->assertCreated()
            ->assertJsonPath('platform', 'instagram')
            ->assertJsonPath('label', 'My Instagram');

        $this->assertDatabaseHas('social_links', [
            'digital_card_id' => $card->id,
            'platform' => 'instagram',
        ]);
    }

    public function test_user_can_list_social_links_in_order(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $card->socialLinks()->create([
            'platform' => 'linkedin',
            'url' => 'https://linkedin.com',
            'sort_order' => 2,
        ]);

        $card->socialLinks()->create([
            'platform' => 'instagram',
            'url' => 'https://instagram.com',
            'sort_order' => 1,
        ]);

        Sanctum::actingAs($user);

        $this->getJson("/api/digital-cards/{$card->id}/social-links")
            ->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.platform', 'instagram')
            ->assertJsonPath('1.platform', 'linkedin');
    }

    public function test_user_can_view_social_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $link = $card->socialLinks()->create([
            'platform' => 'tiktok',
            'url' => 'https://tiktok.com/@johndoe',
        ]);

        Sanctum::actingAs($user);

        $this->getJson(
            "/api/digital-cards/{$card->id}/social-links/{$link->id}"
        )
            ->assertOk()
            ->assertJsonPath('platform', 'tiktok');
    }

    public function test_user_can_update_social_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $link = $card->socialLinks()->create([
            'platform' => 'instagram',
            'url' => 'https://instagram.com/old',
        ]);

        Sanctum::actingAs($user);

        $this->patchJson(
            "/api/digital-cards/{$card->id}/social-links/{$link->id}",
            [
                'url' => 'https://instagram.com/new',
                'is_active' => false,
            ]
        )
            ->assertOk()
            ->assertJsonPath('url', 'https://instagram.com/new')
            ->assertJsonPath('is_active', false);
    }

    public function test_user_can_delete_social_link(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $link = $card->socialLinks()->create([
            'platform' => 'linkedin',
            'url' => 'https://linkedin.com',
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson(
            "/api/digital-cards/{$card->id}/social-links/{$link->id}"
        )->assertNoContent();

        $this->assertDatabaseMissing('social_links', [
            'id' => $link->id,
        ]);
    }

    public function test_invalid_social_link_url_is_rejected(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        Sanctum::actingAs($user);

        $this->postJson("/api/digital-cards/{$card->id}/social-links", [
            'platform' => 'instagram',
            'url' => 'javascript:alert(1)',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('url');
    }

    public function test_user_cannot_access_another_users_social_links(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $card = $this->createCard($owner, 'private-card');

        $link = $card->socialLinks()->create([
            'platform' => 'instagram',
            'url' => 'https://instagram.com/owner',
        ]);

        Sanctum::actingAs($otherUser);

        $baseUrl = "/api/digital-cards/{$card->id}/social-links";

        $this->getJson($baseUrl)->assertNotFound();

        $this->postJson($baseUrl, [
            'platform' => 'linkedin',
            'url' => 'https://linkedin.com',
        ])->assertNotFound();

        $this->patchJson("{$baseUrl}/{$link->id}", [
            'url' => 'https://example.com',
        ])->assertNotFound();

        $this->deleteJson("{$baseUrl}/{$link->id}")
            ->assertNotFound();
    }

    public function test_user_cannot_access_link_from_different_card(): void
    {
        $user = User::factory()->create();

        $cardA = $this->createCard($user, 'card-a');
        $cardB = $this->createCard($user, 'card-b');

        $link = $cardA->socialLinks()->create([
            'platform' => 'instagram',
            'url' => 'https://instagram.com/example',
        ]);

        Sanctum::actingAs($user);

        $this->getJson(
            "/api/digital-cards/{$cardB->id}/social-links/{$link->id}"
        )->assertNotFound();
    }

    public function test_guest_cannot_access_social_links_api(): void
    {
        $user = User::factory()->create();
        $card = $this->createCard($user, 'john-doe');

        $this->getJson(
            "/api/digital-cards/{$card->id}/social-links"
        )->assertUnauthorized();
    }
}
