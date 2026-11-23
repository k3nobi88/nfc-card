<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_open_forgot_password_screen(): void
    {
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Reset your password');

        $this->get(route('login'))
            ->assertSee('Forgot password?');
    }

    public function test_guest_can_request_password_reset_email(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_unknown_email_receives_same_generic_confirmation(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'unknown-account@example.test'])
            ->assertRedirect()
            ->assertSessionHas('status');

        Notification::assertNothingSent();
    }

    public function test_valid_reset_token_changes_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('OldPassword123!')]);
        $token = Password::createToken($user);
        $password = 'StrongerNewPassword123!';

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check($password, $user->fresh()->password));
        $this->assertFalse(Hash::check('OldPassword123!', $user->fresh()->password));
    }

    public function test_invalid_token_does_not_change_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('OldPassword123!')]);

        $this->post(route('password.update'), [
            'token' => 'not-a-valid-token',
            'email' => $user->email,
            'password' => 'StrongerNewPassword123!',
            'password_confirmation' => 'StrongerNewPassword123!',
        ])->assertSessionHasErrors('email');

        $this->assertTrue(Hash::check('OldPassword123!', $user->fresh()->password));
    }

    public function test_weak_password_is_rejected(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('password');
    }

    public function test_authenticated_user_cannot_open_guest_only_recovery_screens(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('password.request'))
            ->assertRedirect();
    }
}
