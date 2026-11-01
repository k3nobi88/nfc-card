<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class NfcCardClaimApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_claim_nfc_card(): void
    {
        $user = User::factory()->create();

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('My NFC Card');

        Sanctum::actingAs($user);

        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => $provisioned['activation_code'],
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
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => str_repeat('A', 32),
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['activation_code']);
    }

    public function test_activation_code_cannot_be_claimed_twice(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision();

        Sanctum::actingAs($firstUser);

        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => $provisioned['activation_code'],
        ])->assertOk();

        Sanctum::actingAs($secondUser);

        $this->postJson('/api/nfc-cards/claim', [
            'activation_code' => $provisioned['activation_code'],
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['activation_code']);

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $provisioned['card']->id,
            'user_id' => $firstUser->id,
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
}
