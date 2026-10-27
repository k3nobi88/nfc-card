<?php

namespace Tests\Feature;

use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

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

    public function test_user_can_register_nfc_card(): void
    {
        $user = User::factory()->create();
        $digitalCard = $this->createDigitalCard($user, 'my-profile');

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/nfc-cards', [
            'digital_card_id' => $digitalCard->id,
            'label' => 'My Work NFC Card',
        ]);

        $response->assertCreated()
            ->assertJsonPath('label', 'My Work NFC Card')
            ->assertJsonPath('digital_card_id', $digitalCard->id);

        $this->assertDatabaseHas('nfc_cards', [
            'user_id' => $user->id,
            'digital_card_id' => $digitalCard->id,
            'label' => 'My Work NFC Card',
        ]);
    }

    public function test_nfc_token_is_generated_automatically_and_unique(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $first = $this->postJson('/api/nfc-cards', [
            'label' => 'Card One',
            'token' => 'fake-token',
        ])->assertCreated()->json();

        $second = $this->postJson('/api/nfc-cards', [
            'label' => 'Card Two',
        ])->assertCreated()->json();

        $this->assertSame(48, strlen($first['token']));
        $this->assertSame(48, strlen($second['token']));
        $this->assertNotSame($first['token'], $second['token']);
        $this->assertNotSame('fake-token', $first['token']);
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

    public function test_user_can_delete_own_nfc_card(): void
    {
        $user = User::factory()->create();

        $card = $user->nfcCards()->create([
            'label' => 'Delete Me',
        ]);

        Sanctum::actingAs($user);

        $this->deleteJson("/api/nfc-cards/{$card->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('nfc_cards', [
            'id' => $card->id,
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

        Sanctum::actingAs($user);

        $this->postJson('/api/nfc-cards', [
            'digital_card_id' => $otherProfile->id,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('digital_card_id');

        $this->assertDatabaseCount('nfc_cards', 0);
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
            ->assertNotFound();

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $card->id,
            'label' => 'Private Card',
        ]);
    }

    public function test_guest_cannot_access_nfc_cards_api(): void
    {
        $this->getJson('/api/nfc-cards')->assertUnauthorized();

        $this->postJson('/api/nfc-cards', [
            'label' => 'Guest Card',
        ])->assertUnauthorized();
    }
}
