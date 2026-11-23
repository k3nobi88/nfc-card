<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    // Test user registration
    public function test_user_can_register(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonStructure([
                'data' => ['user', 'token'],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
        ]);
    }

    // Test successful login
    public function test_user_can_login(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.id', $user->id)
            ->assertJsonStructure([
                'data' => ['user', 'token'],
            ]);
    }

    // Test incorrect password
    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'login@example.com',
            'password' => 'WrongPassword123!',
        ]);

        $response->assertStatus(401);
    }

    // Test logout and token revocation
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
        // Reset cached authentication guards between test requests
        $this->app['auth']->forgetGuards();

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertUnauthorized();
    }

    // Test unauthenticated access
    public function test_guest_cannot_access_digital_cards(): void
    {
        $this->getJson('/api/digital-cards')
            ->assertUnauthorized();
    }

public function test_api_registration_sends_verification_email(): void
{
    Notification::fake();

    $this->postJson('/api/register', [
        'name' => 'API Verification User',
        'email' => 'api-verify@example.test',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertCreated();

    $user = User::where('email', 'api-verify@example.test')
        ->firstOrFail();

    $this->assertNull($user->email_verified_at);

    Notification::assertSentTo(
        $user,
        VerifyEmail::class
    );
}

public function test_api_registration_creates_personal_workspace(): void
{
    $this->postJson('/api/register', [
        'name' => 'API Workspace User',
        'email' => 'api-workspace@example.test',
        'password' => 'StrongPassword123!',
        'password_confirmation' => 'StrongPassword123!',
    ])->assertCreated();

    $user = User::where(
        'email',
        'api-workspace@example.test'
    )->firstOrFail();

    $workspace = $user->accounts()->firstOrFail();

    $this->assertSame('personal', $workspace->type);
    $this->assertSame('active', $workspace->status);
    $this->assertSame('owner', $workspace->pivot->role);

    $this->assertSame(
        "API Workspace User's Workspace",
        $workspace->name
    );

    $this->assertSame(1, $user->accounts()->count());
    $this->assertFalse((bool) $user->is_super_admin);
}

}
