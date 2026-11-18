<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Tests\Concerns\CreatesActivatedNfcCard;

class PublicCardTest extends TestCase
{
    use RefreshDatabase;
    use CreatesActivatedNfcCard;

    // Test active digital card profile
    public function test_active_card_profile_can_be_viewed(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'john-doe',
            'display_name' => 'John Doe',
            'job_title' => 'Software Developer',
            'company' => 'Tech Company',
            'bio' => 'Passionate about technology.',
            'contact_email' => 'john@example.com',
            'phone' => '0123456789',
            'website' => 'https://example.com',
            'is_active' => true,
        ]);
$this->attachActivatedNfcCard($card);
        $response = $this->get('/cards/john-doe');

        $response->assertOk()
            ->assertViewIs('cards.show')
            ->assertSeeText('John Doe')
            ->assertSeeText('Software Developer')
            ->assertSeeText('Tech Company')
            ->assertSeeText('Passionate about technology.')
            ->assertSee('john@example.com')
            ->assertSee('0123456789')
            ->assertSee('https://example.com');
    }

    // Test Save Contact and QR Code links
    public function test_profile_contains_vcard_and_qrcode_links(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'jane-doe',
            'display_name' => 'Jane Doe',
            'is_active' => true,
        ]);

        $this->attachActivatedNfcCard($card);
        $response = $this->get('/cards/jane-doe');

        $response->assertOk()
            ->assertSee(
                route('cards.vcard', ['slug' => 'jane-doe']),
                false
            )
            ->assertSee(
                route('cards.qrcode', ['slug' => 'jane-doe']),
                false
            )
            ->assertSeeText('Save Contact');
    }

    // Test inactive cards cannot be viewed
    public function test_inactive_card_returns_404(): void
    {
        $user = User::factory()->create();

        $user->digitalCards()->create([
            'slug' => 'inactive-card',
            'display_name' => 'Inactive User',
            'is_active' => false,
        ]);

        $this->get('/cards/inactive-card')
            ->assertNotFound();
    }

    // Test unknown card slug
    public function test_nonexistent_card_returns_404(): void
    {
        $this->get('/cards/unknown-card')
            ->assertNotFound();
    }

    // Test guests can view public cards
    public function test_guest_can_view_public_profile(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'public-user',
            'display_name' => 'Public User',
            'is_active' => true,
        ]);

        $this->attachActivatedNfcCard($card);
        $this->get('/cards/public-user')
            ->assertOk()
            ->assertSeeText('Public User');
    }

    // Test user content is safely escaped
    public function test_profile_escapes_unsafe_html(): void
    {
        $user = User::factory()->create();

        $card = $user->digitalCards()->create([
            'slug' => 'safe-card',
            'display_name' => 'Safe User',
            'bio' => '<script>alert("test")</script>',
            'is_active' => true,
        ]);

        $this->attachActivatedNfcCard($card);
        $this->get('/cards/safe-card')
            ->assertOk()
            ->assertSee('&lt;script&gt;', false)
            ->assertDontSee('<script>', false);
    }


public function test_public_profile_shows_only_active_social_links_in_order(): void
{
    $user = User::factory()->create();

    $card = $user->digitalCards()->create([
        'slug' => 'social-demo',
        'display_name' => 'Social Demo',
        'is_active' => true,
    ]);

    $this->attachActivatedNfcCard($card);
    $card->socialLinks()->create([
        'platform' => 'linkedin',
        'label' => 'LinkedIn Demo',
        'url' => 'https://linkedin.com',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $card->socialLinks()->create([
        'platform' => 'instagram',
        'label' => 'Instagram Demo',
        'url' => 'https://instagram.com',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $card->socialLinks()->create([
        'platform' => 'tiktok',
        'label' => 'Hidden TikTok',
        'url' => 'https://tiktok.com',
        'sort_order' => 3,
        'is_active' => false,
    ]);

    $this->get('/cards/social-demo')
        ->assertOk()
        ->assertSeeInOrder([
            'Instagram Demo',
            'LinkedIn Demo',
        ])
        ->assertDontSee('Hidden TikTok')
        ->assertSee('Connect With Me');
}


public function test_public_profile_shows_only_active_custom_links_in_order(): void
{
    $user = User::factory()->create();

    $card = $user->digitalCards()->create([
        'slug' => 'custom-demo',
        'display_name' => 'Custom Demo',
        'is_active' => true,
    ]);

    $this->attachActivatedNfcCard($card);
    $card->customLinks()->create([
        'title' => 'Book Appointment',
        'description' => 'Schedule a meeting',
        'url' => 'https://example.com/booking',
        'sort_order' => 2,
        'is_active' => true,
    ]);

    $card->customLinks()->create([
        'title' => 'My Portfolio',
        'description' => 'View my projects',
        'url' => 'https://example.com/portfolio',
        'sort_order' => 1,
        'is_active' => true,
    ]);

    $card->customLinks()->create([
        'title' => 'Hidden Website',
        'url' => 'https://example.com/hidden',
        'sort_order' => 3,
        'is_active' => false,
    ]);

    $this->get('/cards/custom-demo')
        ->assertOk()
        ->assertSeeInOrder([
            'My Portfolio',
            'Book Appointment',
        ])
        ->assertSeeText('View my projects')
        ->assertSeeText('Schedule a meeting')
        ->assertDontSee('Hidden Website')
        ->assertSeeText('My Links');
}

public function test_suspended_workspace_public_profile_returns_404(): void
{
    $user = \App\Models\User::factory()->create();

    $account = \App\Models\Account::create([
        'name' => 'Suspended Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $profile = \App\Models\DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'suspended-business-profile',
        'display_name' => 'Business Profile',
        'is_active' => true,
    ]);

    $this->attachActivatedNfcCard($profile);
    // Public profile works while workspace is active.
    $this->get("/cards/{$profile->slug}")
        ->assertOk();

    // Suspend the workspace.
    $account->update([
        'status' => 'suspended',
    ]);

    // Direct public URL must no longer work.
    $this->get("/cards/{$profile->slug}")
        ->assertNotFound();
}


public function test_suspended_workspace_qrcode_returns_404(): void
{
    $user = \App\Models\User::factory()->create();

    // Create active business workspace
    $account = \App\Models\Account::create([
        'name' => 'QR Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create active digital profile
    $profile = \App\Models\DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'suspended-business-qr',
        'display_name' => 'Business QR Profile',
        'is_active' => true,
    ]);

    $this->attachActivatedNfcCard($profile);
    // QR Code should work while workspace is active
    $this->get("/api/cards/{$profile->slug}/qrcode")
        ->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml');

    // Suspend business workspace
    $account->update([
        'status' => 'suspended',
    ]);

    // QR Code must no longer be generated
    $this->get("/api/cards/{$profile->slug}/qrcode")
        ->assertNotFound();
}


public function test_suspended_workspace_vcard_returns_404(): void
{
    $user = \App\Models\User::factory()->create();

    // Create active business workspace
    $account = \App\Models\Account::create([
        'name' => 'vCard Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create active digital profile
    $profile = \App\Models\DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'suspended-business-vcard',
        'display_name' => 'Business vCard Profile',
        'contact_email' => 'test@example.com',
        'is_active' => true,
    ]);

    $this->attachActivatedNfcCard($profile);
    // vCard works while workspace is active
    $this->get("/api/cards/{$profile->slug}/vcard")
        ->assertOk()
        ->assertHeader('Content-Type', 'text/vcard; charset=utf-8');

    // Suspend business workspace
    $account->update([
        'status' => 'suspended',
    ]);

    // vCard must no longer be downloadable
    $this->get("/api/cards/{$profile->slug}/vcard")
        ->assertNotFound();
}


public function test_profile_without_nfc_card_can_be_shared(): void
{
    $user = User::factory()->create();

    $profile = $user->digitalCards()->create([
        'slug' => 'digital-only-profile',
        'display_name' => 'Digital Only User',
        'is_active' => true,
    ]);

    // Public profile works without NFC card
    $this->get('/cards/digital-only-profile')
        ->assertOk()
        ->assertSeeText('Digital Only User');

    // QR code works without NFC card
    $this->get('/api/cards/digital-only-profile/qrcode')
        ->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml');

    // Save Contact works without NFC card
    $this->get('/api/cards/digital-only-profile/vcard')
        ->assertOk();
}



public function test_deactivating_nfc_does_not_disable_public_profile(): void
{
    $user = User::factory()->create();

    $profile = $user->digitalCards()->create([
        'slug' => 'nfc-activation-test',
        'display_name' => 'NFC Activation Test',
        'is_active' => true,
    ]);

    $nfcCard = $this->attachActivatedNfcCard($profile);

    $urls = [
        '/cards/nfc-activation-test',
        '/api/cards/nfc-activation-test/qrcode',
        '/api/cards/nfc-activation-test/vcard',
    ];

    // Profile and NFC both work initially.
    foreach ($urls as $url) {
        $this->get($url)->assertOk();
    }

    $this->get("/n/{$nfcCard->token}")
        ->assertRedirect('/cards/nfc-activation-test');

    // Deactivate physical NFC card.
    $nfcCard->update(['is_active' => false]);

    // Digital profile, QR and vCard remain accessible.
    foreach ($urls as $url) {
        $this->get($url)->assertOk();
    }

    // Physical NFC link must stop working.
    $this->get("/n/{$nfcCard->token}")
        ->assertNotFound();

    // Reactivate physical NFC card.
    $nfcCard->update(['is_active' => true]);

    $this->get("/n/{$nfcCard->token}")
        ->assertRedirect('/cards/nfc-activation-test');
}


}
