<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleSeparationTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_cannot_access_customer_dashboard(): void
    {
        $admin = User::factory()->create([
            'is_super_admin' => true,
        ]);

        $this->actingAs($admin);

        $this->get(route('dashboard'))
            ->assertForbidden();

        $this->get(route('dashboard.digital-cards'))
            ->assertForbidden();

        $this->get(route('dashboard.nfc-cards'))
            ->assertForbidden();
    }

    public function test_customer_cannot_access_super_admin_dashboard(): void
    {
        $customer = User::factory()->create([
            'is_super_admin' => false,
        ]);

        $this->actingAs($customer);

        $this->get(route('super-admin.dashboard'))
            ->assertForbidden();
    }

    public function test_super_admin_cannot_access_customer_apis(): void
    {
        $admin = User::factory()->create([
            'is_super_admin' => true,
        ]);

        Sanctum::actingAs($admin);

        $this->getJson('/api/digital-cards')
            ->assertForbidden();

        $this->getJson('/api/nfc-cards')
            ->assertForbidden();
    }

    public function test_customer_can_access_customer_apis(): void
    {
        $customer = User::factory()->create([
            'is_super_admin' => false,
        ]);

        Sanctum::actingAs($customer);

        $this->getJson('/api/digital-cards')
            ->assertOk();

        $this->getJson('/api/nfc-cards')
            ->assertOk();
    }

public function test_guest_can_open_nfc_activation_but_super_admin_cannot(): void
{
    $provisioned = app(
        \App\Services\NfcCardProvisioningService::class
    )->provision('Role Separation Test Card');

    $url = route('nfc.activate', [
        'token' => $provisioned['card']->token,
    ]);

    // Guest can open the activation landing page.
    $this->get($url)->assertOk();

    // Super Admin cannot activate a customer NFC card.
    $admin = User::factory()->create([
        'is_super_admin' => true,
    ]);

    $this->actingAs($admin)
        ->get($url)
        ->assertForbidden();
}

public function test_super_admin_cannot_access_customer_invitations(): void
{
    $admin = User::factory()->create([
        'is_super_admin' => true,
    ]);

    $this->actingAs($admin);

    // Valid token format for both invitation routes.
    // The middleware should reject Super Admin
    // before the controller checks the token.
    $token = str_repeat('a', 64);

    // Business Team Invitation
    $this->get(route('team-invitations.show', [
        'token' => $token,
    ]))->assertForbidden();

    $this->post(route('team-invitations.accept', [
        'token' => $token,
    ]))->assertForbidden();

    // NFC Email Activation Invitation
    $this->get(route('nfc.invitation.show', [
        'token' => $token,
    ]))->assertForbidden();

    $this->post(route('nfc.invitation.claim', [
        'token' => $token,
    ]))->assertForbidden();
}

}
