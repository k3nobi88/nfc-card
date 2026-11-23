<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Concerns\CreatesActivatedNfcCard;

class QrCodeApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesActivatedNfcCard;

    // Test generating a valid SVG QR Code
    public function test_can_generate_qr_code(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'john-doe',
            'display_name' => 'John Doe',
            'is_active' => true,
        ]);

        $this->attachActivatedNfcCard($card);
        $response = $this->get('/api/cards/john-doe/qrcode');

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $content = $response->getContent();

        $this->assertStringContainsString('<svg', $content);
        $this->assertStringContainsString('</svg>', $content);
        $this->assertStringContainsString(
            'http://www.w3.org/2000/svg',
            $content
        );
    }

    // Test inactive cards cannot generate QR Codes
    public function test_inactive_card_cannot_generate_qr_code(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'inactive-card',
            'display_name' => 'Inactive User',
            'is_active' => false,
        ]);

        $this->attachActivatedNfcCard($card);
        $this->get('/api/cards/inactive-card/qrcode')
            ->assertNotFound();
    }

    // Test non-existing card
    public function test_nonexistent_card_returns_404(): void
    {
        $this->get('/api/cards/unknown-card/qrcode')
            ->assertNotFound();
    }

    // Test public access without login
    public function test_guest_can_generate_qr_code(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'public-card',
            'display_name' => 'Public User',
            'is_active' => true,
        ]);

        $this->attachActivatedNfcCard($card);
        $this->get('/api/cards/public-card/qrcode')
            ->assertOk();
    }

public function test_profile_without_nfc_can_generate_qr_code(): void
{
    $user = \App\Models\User::factory()->create();

    $user->digitalCards()->create([
        'slug' => 'qr-without-nfc',
        'display_name' => 'QR Without NFC',
        'is_active' => true,
    ]);

    $this->get('/api/cards/qr-without-nfc/qrcode')
    ->assertOk()
    ->assertHeader('Content-Type', 'image/svg+xml');
}

}
