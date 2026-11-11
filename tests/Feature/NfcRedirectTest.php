<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesActivatedNfcCard;
use Tests\TestCase;

class NfcRedirectTest extends TestCase
{
    use RefreshDatabase;
    use CreatesActivatedNfcCard;

    private function createProfile(User $user, string $slug): DigitalCard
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

        $nfcCard = $this->attachActivatedNfcCard($profile);

        $this->get("/n/{$nfcCard->token}")
            ->assertRedirect('/cards/work-profile');
    }

    public function test_guest_can_use_nfc_redirect(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'public-profile');

        $nfcCard = $this->attachActivatedNfcCard($profile);

        $this->get("/n/{$nfcCard->token}")
            ->assertRedirect('/cards/public-profile');
    }

    public function test_inactive_nfc_card_returns_404(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'inactive-nfc');

        $nfcCard = $this->attachActivatedNfcCard($profile);
        $nfcCard->update(['is_active' => false]);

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

        $nfcCard = $this->attachActivatedNfcCard($profile);

        $profile->update(['is_active' => false]);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }

    public function test_unlinked_nfc_card_returns_404(): void
    {
        $user = User::factory()->create();

        $nfcCard = $user->nfcCards()->create([
            'label' => 'Unlinked NFC Card',
            'is_active' => true,
        ]);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }

    public function test_nfc_url_stays_same_when_linked_profile_changes(): void
    {
        $user = User::factory()->create();

        $firstProfile = $this->createProfile($user, 'first-profile');
        $secondProfile = $this->createProfile($user, 'second-profile');

        $nfcCard = $this->attachActivatedNfcCard($firstProfile);

        $originalToken = $nfcCard->token;

        $this->get("/n/{$originalToken}")
            ->assertRedirect('/cards/first-profile');

        $nfcCard->update([
            'digital_card_id' => $secondProfile->id,
        ]);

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

        $account = Account::create([
            'name' => 'Test Business',
            'type' => 'business',
            'status' => 'active',
        ]);

        $account->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        $profile = DigitalCard::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'slug' => 'suspended-business-nfc',
            'display_name' => 'Business Profile',
            'is_active' => true,
        ]);

        $nfcCard = $this->attachActivatedNfcCard($profile);

        $this->get("/n/{$nfcCard->token}")
            ->assertRedirect('/cards/suspended-business-nfc');

        $account->update(['status' => 'suspended']);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }

    public function test_active_but_unclaimed_nfc_card_returns_404(): void
    {
        $user = User::factory()->create();
        $profile = $this->createProfile($user, 'unclaimed-nfc');

        $nfcCard = $user->nfcCards()->create([
            'digital_card_id' => $profile->id,
            'is_active' => true,
        ]);

        $this->assertNull($nfcCard->claimed_at);

        $this->get("/n/{$nfcCard->token}")
            ->assertNotFound();
    }
}
