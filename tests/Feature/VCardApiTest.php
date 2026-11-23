<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Concerns\CreatesActivatedNfcCard;

class VCardApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesActivatedNfcCard;

    // Test downloading a valid vCard
    public function test_can_download_vcard(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'john-doe',
            'display_name' => 'John Doe',
            'job_title' => 'Software Developer',
            'company' => 'Tech Company',
            'contact_email' => 'john@example.com',
            'phone' => '0123456789',
            'website' => 'https://example.com',
        ]);

        $this->attachActivatedNfcCard($card);
        $response = $this->get('/api/cards/john-doe/vcard');

        $response->assertOk()
            ->assertHeader(
                'Content-Type',
                'text/vcard; charset=utf-8'
            );

        $content = $response->getContent();

        $this->assertStringContainsString(
            'BEGIN:VCARD',
            $content
        );

        $this->assertStringContainsString(
            'FN:John Doe',
            $content
        );

        $this->assertStringContainsString(
            'john@example.com',
            $content
        );

        $this->assertStringContainsString(
            'END:VCARD',
            $content
        );
    }

    // Test inactive cards cannot be downloaded
    public function test_inactive_card_cannot_download_vcard(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'inactive-card',
            'display_name' => 'Inactive User',
            'is_active' => false,
        ]);

        $this->attachActivatedNfcCard($card);
        $this->get('/api/cards/inactive-card/vcard')
            ->assertNotFound();
    }

    // Test non-existing card
    public function test_nonexistent_card_returns_404(): void
    {
        $this->get('/api/cards/unknown-card/vcard')
            ->assertNotFound();
    }

    // Test public access without login
    public function test_guest_can_download_active_vcard(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'public-card',
            'display_name' => 'Public User',
            'is_active' => true,
        ]);

        $this->attachActivatedNfcCard($card);
        $this->get('/api/cards/public-card/vcard')
            ->assertOk();
    }

public function test_profile_without_nfc_can_download_vcard(): void
{
    $user = \App\Models\User::factory()->create();

    $user->digitalCards()->create([
        'slug' => 'vcard-without-nfc',
        'display_name' => 'vCard Without NFC',
        'is_active' => true,
    ]);

    $this->get('/api/cards/vcard-without-nfc/vcard')
    ->assertOk()
    ->assertHeader(
        'Content-Type',
        'text/vcard; charset=utf-8'
    );
}

}
