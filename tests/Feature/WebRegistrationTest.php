<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WebRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_registration_screen(): void
    {
        $this->get('/register')->assertOk()->assertSee('Create your account');
    }

    public function test_sign_in_screen_links_to_registration(): void
    {
        $this->get('/login')->assertOk()->assertSee('Create an account');
    }

    public function test_registration_creates_a_personal_workspace_and_owner_membership(): void
    {
        Livewire::test('pages::register')
            ->set('name', 'Security Test User')
            ->set('email', 'Security.TEST@example.test')
            ->set('password', 'StrongPassword123!')
            ->set('password_confirmation', 'StrongPassword123!')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'security.test@example.test')->firstOrFail();
        $workspace = Account::where('name', "Security Test User's Workspace")->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame('personal', $workspace->type);
        $this->assertSame('active', $workspace->status);
        $this->assertDatabaseHas('account_user', [
            'account_id' => $workspace->id,
            'user_id' => $user->id,
            'role' => 'owner',
        ]);
        $this->assertSame($workspace->id, session('active_account_id'));
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'existing@example.test']);

        Livewire::test('pages::register')
            ->set('name', 'Another User')
            ->set('email', 'EXISTING@example.test')
            ->set('password', 'StrongPassword123!')
            ->set('password_confirmation', 'StrongPassword123!')
            ->call('register')
            ->assertHasErrors(['email' => 'unique']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_rejects_mismatched_password_confirmation(): void
    {
        Livewire::test('pages::register')
            ->set('name', 'Another User')
            ->set('email', 'different@example.test')
            ->set('password', 'StrongPassword123!')
            ->set('password_confirmation', 'Mismatch123!')
            ->call('register')
            ->assertHasErrors(['password_confirmation' => 'same']);
    }

    public function test_registration_rejects_weak_password(): void
    {
        Livewire::test('pages::register')
            ->set('name', 'Another User')
            ->set('email', 'weak@example.test')
            ->set('password', 'password')
            ->set('password_confirmation', 'password')
            ->call('register')
            ->assertHasErrors(['password']);
    }

    public function test_authenticated_user_cannot_see_registration_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/register')
            ->assertRedirect();
    }
}
