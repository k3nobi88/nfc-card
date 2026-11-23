<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileEditorTest extends TestCase
{
    use RefreshDatabase;

    private function workspace(User $user, string $type = 'personal'): Account
    {
        $account = Account::create(['name' => 'Editor Workspace', 'type' => $type, 'status' => 'active']);
        $account->users()->attach($user->id, ['role' => 'owner']);
        return $account;
    }

    private function card(User $user, Account $account, string $slug = 'editor-card'): DigitalCard
    {
        return DigitalCard::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'slug' => $slug,
            'display_name' => 'Original Name',
            'is_active' => true,
        ]);
    }

    public function test_owner_can_open_editor_and_update_profile_details(): void
    {
        $user = User::factory()->create();
        $account = $this->workspace($user);
        $card = $this->card($user, $account);
        $this->actingAs($user)->withSession(['active_account_id' => $account->id]);

        $this->get(route('dashboard.digital-cards.edit', ['card' => $card->id]))->assertOk()->assertSee('Edit Digital Profile');

        Livewire::test('pages::profile-editor', ['card' => $card->id])
            ->set('displayName', 'Updated Name')
            ->set('jobTitle', 'Software Tester')
            ->set('bio', 'I help teams ship better software.')
            ->set('contactEmail', 'hello@example.com')
            ->set('location', 'Kuala Lumpur')
            ->set('theme', 'midnight')
            ->call('saveProfile')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('digital_cards', [
            'id' => $card->id,
            'display_name' => 'Updated Name',
            'job_title' => 'Software Tester',
            'contact_email' => 'hello@example.com',
            'location' => 'Kuala Lumpur',
            'theme' => 'midnight',
        ]);
    }

    public function test_editor_refuses_card_from_another_workspace(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $account = $this->workspace($owner);
        $otherAccount = $this->workspace($other);
        $card = $this->card($owner, $account, 'private-editor-card');

        $this->actingAs($other)->withSession(['active_account_id' => $otherAccount->id]);
        $this->get(route('dashboard.digital-cards.edit', ['card' => $card->id]))->assertNotFound();
        Livewire::test('pages::profile-editor', ['card' => $card->id])->assertNotFound();
    }

    public function test_owner_can_add_social_and_custom_links(): void
    {
        $user = User::factory()->create();
        $account = $this->workspace($user);
        $card = $this->card($user, $account);
        $this->actingAs($user)->withSession(['active_account_id' => $account->id]);

        Livewire::test('pages::profile-editor', ['card' => $card->id])
            ->set('socialPlatform', 'instagram')
            ->set('socialLabel', 'My Instagram')
            ->set('socialUrl', 'https://instagram.com/example')
            ->call('addSocialLink')
            ->assertHasNoErrors();

        Livewire::test('pages::profile-editor', ['card' => $card->id])
            ->set('customTitle', 'Portfolio')
            ->set('customUrl', 'https://example.com/portfolio')
            ->call('addCustomLink')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('social_links', ['digital_card_id' => $card->id, 'platform' => 'instagram']);
        $this->assertDatabaseHas('custom_links', ['digital_card_id' => $card->id, 'title' => 'Portfolio']);
    }

    public function test_owner_can_upload_profile_photo_to_public_storage(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $account = $this->workspace($user);
        $card = $this->card($user, $account);
        $this->actingAs($user)->withSession(['active_account_id' => $account->id]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAgAAAAICAIAAABLbSncAAAAFElEQVR4nGOUK41jwAaYsIoOWgkAwS4BAY9uvawAAAAASUVORK5CYII=');
        $file = UploadedFile::fake()->createWithContent('avatar.png', $png);

        Livewire::test('pages::profile-editor', ['card' => $card->id])
            ->set('photo', $file)
            ->call('saveProfile')
            ->assertHasNoErrors();

        $path = $card->fresh()->profile_photo;
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_rejects_unsafe_social_url(): void
    {
        $user = User::factory()->create();
        $account = $this->workspace($user);
        $card = $this->card($user, $account);
        $this->actingAs($user)->withSession(['active_account_id' => $account->id]);

        Livewire::test('pages::profile-editor', ['card' => $card->id])
            ->set('socialUrl', 'javascript:alert(1)')
            ->call('addSocialLink')
            ->assertHasErrors(['socialUrl']);

        $this->assertSame(0, $card->socialLinks()->count());
    }
}
