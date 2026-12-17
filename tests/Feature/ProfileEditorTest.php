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

    public function test_fixed_layouts_render_preview_and_public_actions_and_preserve_classic_colors(): void
    {
        $user = User::factory()->create();
        $account = $this->workspace($user);
        $card = $this->card($user, $account);
        $card->update([
            'custom_primary_color' => '#123456',
            'custom_secondary_color' => '#654321',
            'contact_email' => 'hello@example.com',
            'hero_cover' => 'covers/sample.jpg',
            'hero_cover_mobile_x' => 13,
            'hero_cover_desktop_y' => 79,
        ]);
        $card->customLinks()->create(['title' => 'Work', 'url' => 'https://example.com/work', 'is_active' => true]);
        $card->customLinks()->create(['title' => 'Unsafe link', 'url' => 'javascript:void(0)', 'is_active' => true]);
        $this->actingAs($user)->withSession(['active_account_id' => $account->id]);
        $editor = Livewire::test('pages::profile-editor', ['card' => $card->id]);
        foreach (['immersive_hero' => 'dp-cinema', 'bento' => 'dp-bento'] as $layout => $class) {
            $editor->set('primaryColor', '#112233')->set('profileLayout', $layout)
                ->assertSee($class)->call('saveProfile')->assertHasNoErrors();
            $this->assertSame('#123456', $card->fresh()->custom_primary_color);
            $this->assertSame('#654321', $card->fresh()->custom_secondary_color);
            $response = $this->get(route('cards.show', $card->slug))->assertOk()
                ->assertSee($class)->assertSee('mailto:hello@example.com')
                ->assertSee('https://example.com/work')->assertDontSee('javascript:void(0)')
                ->assertSee(route('cards.vcard', $card->slug))->assertSee(route('cards.qrcode', $card->slug));
            if ($layout === 'immersive_hero') {
                $response->assertSee('covers/sample.jpg')->assertSee('--mx:13%')->assertSee('--dy:79%');
            }
        }
    }

    public function test_cover_upload_discard_and_removal_preserve_the_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $account = $this->workspace($user);
        $card = $this->card($user, $account);
        $card->update(['profile_layout' => 'immersive_hero', 'profile_photo' => 'profiles/avatar.png']);
        $this->actingAs($user)->withSession(['active_account_id' => $account->id]);
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAgAAAAICAIAAABLbSncAAAAFElEQVR4nGOUK41jwAaYsIoOWgkAwS4BAY9uvawAAAAASUVORK5CYII=');
        $editor = Livewire::test('pages::profile-editor', ['card' => $card->id]);
        $editor->set('heroCover', UploadedFile::fake()->createWithContent('cover.png', $png))
            ->set('heroCoverMobileZoom', 1.7)->set('heroCoverDesktopY', 85)
            ->call('saveProfile')->assertHasNoErrors();
        $path = $card->fresh()->hero_cover;
        Storage::disk('public')->assertExists($path);
        $this->get(route('cards.show', $card->slug))->assertSee($path)
            ->assertSee('--mz:1.7')->assertSee('--dy:85%')->assertDontSee('profiles/avatar.png');
        $editor->call('removeHeroCover')->call('discardChanges')->assertSet('removeHeroCoverRequested', false);
        $editor->call('removeHeroCover')->call('saveProfile')->assertHasNoErrors();
        Storage::disk('public')->assertMissing($path);
        $this->get(route('cards.show', $card->slug))->assertDontSee('class="dp-cover"', false)->assertSee('profiles/avatar.png');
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
