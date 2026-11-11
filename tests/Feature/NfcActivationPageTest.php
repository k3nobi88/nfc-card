<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NfcActivationPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_nfc_card_redirects_to_activation_page(): void
    {
        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('New Customer Card');

        $card = $provisioned['card'];

        $this->get(route('nfc.redirect', [
            'token' => $card->token,
        ]))->assertRedirect(
            route('nfc.activate', [
                'token' => $card->token,
            ])
        );
    }

    public function test_guest_can_view_activation_page(): void
    {
        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('Unclaimed Card');

        $this->get(route('nfc.activate', [
            'token' => $provisioned['card']->token,
        ]))
            ->assertOk()
            ->assertSee('Activate Your NFC Card')
            ->assertSee('Sign in to Continue');
    }

    public function test_claimed_inactive_card_cannot_be_claimed_again(): void
    {
        $user = User::factory()->create();

        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('Claimed Card');

        $card = $provisioned['card'];

        $card->forceFill([
            'user_id' => $user->id,
            'claimed_at' => now(),
            'activation_code_hash' => null,
            'is_active' => false,
        ])->save();

        $this->get(route('nfc.redirect', [
            'token' => $card->token,
        ]))->assertNotFound();

        $this->get(route('nfc.activate', [
            'token' => $card->token,
        ]))->assertNotFound();
    }

    public function test_invalid_nfc_token_cannot_open_activation_page(): void
    {
        $this->get(route('nfc.activate', [
            'token' => 'invalid-token',
        ]))->assertNotFound();
    }

    public function test_active_unclaimed_card_cannot_open_activation_page(): void
    {
        $provisioned = app(NfcCardProvisioningService::class)
            ->provision('Invalid Active Card');

        $card = $provisioned['card'];

        $card->forceFill([
            'is_active' => true,
        ])->save();

        $this->get(route('nfc.activate', [
            'token' => $card->token,
        ]))->assertNotFound();
    }
}
