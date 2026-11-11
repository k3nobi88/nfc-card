<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiEmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_user_cannot_access_protected_api(): void
    {
        $user = User::factory()->unverified()->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/digital-cards')
            ->assertForbidden();

        $this->getJson('/api/nfc-cards')
            ->assertForbidden();
    }

    public function test_verified_user_can_access_protected_api(): void
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/digital-cards')
            ->assertOk();

        $this->getJson('/api/nfc-cards')
            ->assertOk();
    }
}
