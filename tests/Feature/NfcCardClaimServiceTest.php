<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\NfcCardClaimService;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class NfcCardClaimServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_claim_card_with_valid_activation_code(): void
    {
        $user = User::factory()->create();

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('Test NFC Card');

        $card = app(NfcCardClaimService::class)->claim(
            $user,
            $provisioned['activation_code']
        );

        $this->assertSame($user->id, $card->user_id);
        $this->assertNotNull($card->claimed_at);
        $this->assertNull($card->activation_code_hash);
        $this->assertFalse($card->is_active);
        $this->assertNull($card->digital_card_id);
    }

    public function test_activation_code_cannot_be_reused(): void
    {
        $firstUser = User::factory()->create();
        $secondUser = User::factory()->create();

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision();

        $service = app(NfcCardClaimService::class);

        $service->claim(
            $firstUser,
            $provisioned['activation_code']
        );

        try {
            $service->claim(
                $secondUser,
                $provisioned['activation_code']
            );

            $this->fail('Activation code should not be reusable.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey(
                'activation_code',
                $e->errors()
            );
        }

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $provisioned['card']->id,
            'user_id' => $firstUser->id,
            'activation_code_hash' => null,
        ]);
    }

    public function test_invalid_activation_code_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        app(NfcCardClaimService::class)->claim(
            $user,
            str_repeat('A', 32)
        );
    }

    public function test_malformed_activation_code_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->expectException(ValidationException::class);

        app(NfcCardClaimService::class)->claim(
            $user,
            'INVALID-CODE'
        );
    }

    public function test_activation_code_is_case_insensitive_and_trimmed(): void
    {
        $user = User::factory()->create();

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision();

        $code = '  ' .
            strtolower($provisioned['activation_code']) .
            '  ';

        $card = app(NfcCardClaimService::class)->claim(
            $user,
            $code
        );

        $this->assertSame($user->id, $card->user_id);
        $this->assertNull($card->activation_code_hash);
    }
}
