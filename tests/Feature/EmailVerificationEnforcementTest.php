<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Account;
use App\Models\DigitalCard;

class EmailVerificationEnforcementTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_user_cannot_access_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('verification.notice'));
    }

    public function test_unverified_user_can_access_verification_page(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk();
    }

public function test_unverified_user_cannot_access_any_protected_web_page(): void
{
    $user = User::factory()->unverified()->create();

    $account = Account::create([
        'name' => 'Verification Test Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $card = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'verification-test-card',
        'display_name' => 'Verification Test',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->withSession(['active_account_id' => $account->id]);

    $protectedRoutes = [
        route('dashboard'),
        route('dashboard.digital-cards'),
        route('dashboard.nfc-cards'),
        route('dashboard.business'),
        route('dashboard.business.team-members'),
        route('dashboard.select-workspace'),
        route('dashboard.digital-cards.edit', ['card' => $card->id]),
    ];

    foreach ($protectedRoutes as $url) {
        $response = $this->get($url);

        $this->assertSame(
            302,
            $response->getStatusCode(),
            "Unexpected HTTP status for: {$url}"
        );

        $response->assertRedirect(route('verification.notice'));
    }
}

public function test_unverified_super_admin_cannot_access_admin_pages(): void
{
    $user = User::factory()->unverified()->create();

    $user->forceFill([
        'is_super_admin' => true,
    ])->save();

    $this->actingAs($user);

    foreach ([
        route('super-admin.dashboard'),
        route('super-admin.nfc-inventory'),
    ] as $url) {
        $this->get($url)
            ->assertRedirect(route('verification.notice'));
    }
}

public function test_unverified_user_can_logout(): void
{
    $user = User::factory()->unverified()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
}


}
