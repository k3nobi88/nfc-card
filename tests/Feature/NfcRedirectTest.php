<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NfcRedirectTest extends TestCase
{
    use RefreshDatabase;

    private function createProfile(User $user, string $slug)
    {
        return $user->digitalCards()->create([
            'slug' => $slug,
            'display_name' => 'Test Profile',
            'is_active' => true,
        ]);
    }

    public function test_active_nfc_card_redirects_to_linked_profile(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'work-profile');

        $nfcCard = $user->nfcCards()->create([
            'digital_card_id' => $profile->id,
            'is_active' => true,
        ]);

        $this->get("/n/{$nfcCard->token}")
            ->assertRedirect('/cards/work-profile');
    }

    public function test_guest_can_use_nfc_redirect(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'public-profile');

        $nfcCard = $user->nfcCards()->create([
            'digital_card_id' => $profile->id,
        ]);

        // No authentication required
        $this->get("/n/{$nfcCard->token}")
            ->assertRedirect('/cards/public-profile');
    }

    public function test_inactive_nfc_card_returns_404(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'inactive-nfc');

        $nfcCard = $user->nfcCards()->create([
            'digital_card_id' => $profile->id,
            'is_active' => false,
        ]);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }

    public function test_invalid_nfc_token_returns_404(): void
    {
        $this->get('/n/invalid-token-12345')
            ->assertNotFound();
    }

    public function test_inactive_digital_profile_returns_404(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'hidden-profile');

        $profile->update([
            'is_active' => false,
        ]);

        $nfcCard = $user->nfcCards()->create([
            'digital_card_id' => $profile->id,
        ]);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }

    public function test_unlinked_nfc_card_returns_404(): void
    {
        $user = User::factory()->create();

        $nfcCard = $user->nfcCards()->create([
            'label' => 'Unlinked NFC Card',
        ]);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }

    public function test_nfc_url_stays_same_when_linked_profile_changes(): void
    {
        $user = User::factory()->create();

        $firstProfile = $this->createProfile($user, 'first-profile');
        $secondProfile = $this->createProfile($user, 'second-profile');

        $nfcCard = $user->nfcCards()->create([
            'digital_card_id' => $firstProfile->id,
        ]);

        $originalToken = $nfcCard->token;

        // Initially redirects to the first profile
        $this->get("/n/{$originalToken}")
            ->assertRedirect('/cards/first-profile');

        // Change the linked digital profile
        $nfcCard->update([
            'digital_card_id' => $secondProfile->id,
        ]);

        // Same NFC URL now opens the second profile
        $this->get("/n/{$originalToken}")
            ->assertRedirect('/cards/second-profile');

        $this->assertSame(
            $originalToken,
            $nfcCard->fresh()->token
        );
    }
public function test_suspended_workspace_nfc_card_cannot_redirect(): void
{
    $user = User::factory()->create();

    // Create active business workspace
    $account = \App\Models\Account::create([
        'name' => 'Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create active business profile
    $profile = \App\Models\DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'suspended-business-nfc',
        'display_name' => 'Business Profile',
        'is_active' => true,
    ]);

    // NFC card is already active and linked
    $nfcCard = $user->nfcCards()->create([
        'digital_card_id' => $profile->id,
        'is_active' => true,
    ]);

    // Business workspace gets suspended
    $account->update([
        'status' => 'suspended',
    ]);

    // Public NFC tap must no longer redirect
    $this->get("/n/{$nfcCard->token}")
        ->assertNotFound();
}

}
