<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_super_admin_dashboard(): void
    {
        $this->get('/super-admin')
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_super_admin_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/super-admin')
            ->assertForbidden();
    }

    public function test_super_admin_can_access_dashboard(): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'is_super_admin' => true,
        ])->save();

        $this->actingAs($user)
            ->get('/super-admin')
            ->assertOk()
            ->assertSee('Platform Overview');
    }
}
