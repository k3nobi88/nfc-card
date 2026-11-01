<?php

namespace Tests\Feature;

use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NfcCardProvisioningServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_provisioned_card_is_unclaimed_and_inactive(): void
    {
        $result = app(NfcCardProvisioningService::class)
            ->provision('Test NFC Card');

        $card = $result['card'];

        $this->assertNull($card->user_id);
        $this->assertNull($card->digital_card_id);
        $this->assertFalse($card->is_active);
        $this->assertNull($card->claimed_at);
        $this->assertSame('Test NFC Card', $card->label);

        $this->assertDatabaseHas('nfc_cards', [
            'id' => $card->id,
            'user_id' => null,
            'is_active' => 0,
        ]);
    }

    public function test_activation_code_is_hashed_in_database(): void
    {
        $result = app(NfcCardProvisioningService::class)
            ->provision();

        $card = $result['card'];
        $activationCode = $result['activation_code'];

        $this->assertSame(32, strlen($activationCode));

        $this->assertSame(
            hash('sha256', $activationCode),
            $card->activation_code_hash
        );

        $this->assertNotSame(
            $activationCode,
            $card->activation_code_hash
        );

        $this->assertDatabaseMissing('nfc_cards', [
            'activation_code_hash' => $activationCode,
        ]);
    }

    public function test_each_card_has_unique_tokens_and_activation_codes(): void
    {
        $service = app(NfcCardProvisioningService::class);

        $first = $service->provision('Card One');
        $second = $service->provision('Card Two');

        $this->assertSame(48, strlen($first['card']->token));
        $this->assertSame(48, strlen($second['card']->token));

        $this->assertNotSame(
            $first['card']->token,
            $second['card']->token
        );

        $this->assertNotSame(
            $first['activation_code'],
            $second['activation_code']
        );

        $this->assertNotSame(
            $first['card']->activation_code_hash,
            $second['card']->activation_code_hash
        );
    }

public function test_activation_code_hash_is_hidden_from_json(): void
{
    $provisioned = app(
        \App\Services\NfcCardProvisioningService::class
    )->provision('Secure NFC Card');

    $card = $provisioned['card'];

    // Confirm the hash exists in the database.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $card->id,
        'activation_code_hash' => hash(
            'sha256',
            $provisioned['activation_code']
        ),
    ]);

    // Convert the NFC card model into an API-style array.
    $data = $card->toArray();

    // The activation code hash must not be exposed.
    $this->assertArrayNotHasKey(
        'activation_code_hash',
        $data
    );

    // The original activation code must not be exposed either.
    $this->assertArrayNotHasKey(
        'activation_code',
        $data
    );
}

}
