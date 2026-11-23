<?php

namespace Tests\Feature;

use App\Models\NfcCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Livewire\Livewire;
use App\Mail\NfcActivationInvitationMail;
use App\Services\NfcCardProvisioningService;
use Illuminate\Support\Facades\Mail;
use App\Services\NfcActivationInvitationService;
use Illuminate\Mail\PendingMail;

class SuperAdminNfcInventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_nfc_inventory(): void
    {
        $this->get('/super-admin/nfc-inventory')
            ->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_nfc_inventory(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/super-admin/nfc-inventory')
            ->assertForbidden();
    }

    public function test_super_admin_can_view_nfc_inventory(): void
    {
        $admin = User::factory()->create();

        $admin->forceFill([
            'is_super_admin' => true,
        ])->save();

        NfcCard::create([
            'label' => 'Inventory Test Card',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->get('/super-admin/nfc-inventory')
            ->assertOk()
            ->assertSee('NFC Inventory')
            ->assertSee('Inventory Test Card')
            ->assertSee('Unclaimed')
            ->assertSee('Inactive');
    }

public function test_super_admin_can_search_nfc_cards(): void
{
    $admin = User::factory()->create();
    $admin->forceFill(['is_super_admin' => true])->save();

    NfcCard::create([
        'label' => 'Alpha NFC Card',
        'is_active' => false,
    ]);

    NfcCard::create([
        'label' => 'Beta NFC Card',
        'is_active' => false,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->set('search', 'Alpha')
        ->assertSee('Alpha NFC Card')
        ->assertDontSee('Beta NFC Card');
}

public function test_super_admin_can_filter_claimed_cards(): void
{
    $admin = User::factory()->create();
    $admin->forceFill(['is_super_admin' => true])->save();

    $claimed = NfcCard::create([
        'label' => 'Blue NFC Card',
        'is_active' => false,
    ]);

    $claimed->forceFill([
        'user_id' => $admin->id,
        'claimed_at' => now(),
    ])->save();

    NfcCard::create([
        'label' => 'Orange NFC Card',
        'is_active' => false,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->set('status', 'claimed')
        ->assertSee('Blue NFC Card')
        ->assertDontSee('Orange NFC Card');
}

public function test_super_admin_can_paginate_nfc_cards(): void
{
    $admin = User::factory()->create();
    $admin->forceFill(['is_super_admin' => true])->save();

    for ($i = 1; $i <= 16; $i++) {
        NfcCard::create([
            'label' => sprintf('Inventory Item %02d', $i),
            'is_active' => false,
        ]);
    }

    Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->assertSee('Inventory Item 16')
        ->assertDontSee('Inventory Item 01')
        ->call('nextPage')
        ->assertSee('Inventory Item 01')
        ->assertDontSee('Inventory Item 16');
}

public function test_super_admin_can_provision_nfc_card(): void
{
    $admin = User::factory()->create();

    $admin->forceFill([
        'is_super_admin' => true,
    ])->save();

    $component = Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->set('newCardLabel', 'Dashboard NFC Test')
        ->call('provisionCard')
        ->assertHasNoErrors()
        ->assertSee('NFC Card Provisioned Successfully');

    $this->assertDatabaseCount('nfc_cards', 1);

    $card = NfcCard::query()->sole();

    $this->assertSame('Dashboard NFC Test', $card->label);
    $this->assertFalse($card->is_active);
    $this->assertNull($card->user_id);
    $this->assertNull($card->account_id);
    $this->assertNull($card->claimed_at);
    $this->assertNull($card->digital_card_id);

    $activationCode = $component->get('lastActivationCode');

    $this->assertIsString($activationCode);

    $this->assertMatchesRegularExpression(
        '/^[A-F0-9]{32}$/',
        $activationCode
    );

    $this->assertSame(
        hash('sha256', $activationCode),
        $card->activation_code_hash
    );

    $component
        ->assertSet('lastCardId', $card->id)
        ->assertSet(
            'lastNfcPath',
            route('nfc.redirect', ['token' => $card->token], false)
        )
        ->call('dismissProvisionResult')
        ->assertSet('lastActivationCode', null)
        ->assertSet('lastNfcPath', null)
        ->assertSet('lastCardId', null);
}

public function test_provisioning_rejects_invalid_card_label(): void
{
    $admin = User::factory()->create();

    $admin->forceFill([
        'is_super_admin' => true,
    ])->save();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->set('newCardLabel', str_repeat('A', 101))
        ->call('provisionCard')
        ->assertHasErrors(['newCardLabel' => 'max']);

    $this->assertDatabaseCount('nfc_cards', 0);
}


public function test_revoked_super_admin_cannot_provision_nfc_card(): void
{
    $admin = User::factory()->create();

    $admin->forceFill([
        'is_super_admin' => true,
    ])->save();

    // Open component while still authorized.
    $component = Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->set('newCardLabel', 'Unauthorized NFC Card');

    // Revoke admin permission.
    $admin->forceFill([
        'is_super_admin' => false,
    ])->save();

    // Route access must now be denied.
    $this->actingAs($admin)
        ->get('/super-admin/nfc-inventory')
        ->assertForbidden();

    // Test the action's authorization guard directly.
    try {
        $component->instance()->provisionCard(
            app(\App\Services\NfcCardProvisioningService::class)
        );

        $this->fail('Revoked admin was allowed to provision.');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        $this->assertSame(403, $e->getStatusCode());
    }

    // Ensure no NFC card was generated.
    $this->assertDatabaseCount('nfc_cards', 0);
}

public function test_super_admin_can_send_nfc_activation_email(): void
{
    Mail::fake();

    $admin = User::factory()->create();

    $admin->forceFill([
        'is_super_admin' => true,
    ])->save();

    $customer = User::factory()->create();

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('Email Test NFC Card');

    $card = $provisioned['card'];

    Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->call('openCard', $card->id)
        ->set('invitationEmail', $customer->email)
        ->call('sendActivationInvitation')
        ->assertHasNoErrors();

    // Invitation is stored for the correct card and email.
    $this->assertDatabaseHas('nfc_activation_invitations', [
        'nfc_card_id' => $card->id,
        'recipient_email' => $customer->email,
    ]);

    // Email is addressed to the intended customer.
    Mail::assertSent(
        NfcActivationInvitationMail::class,
        function (NfcActivationInvitationMail $mail) use ($customer) {
            return $mail->hasTo($customer->email)
                && str_contains(
                    $mail->activationUrl,
                    '/nfc/claim/'
                );
        }
    );

    Mail::assertSentCount(1);
}

public function test_failed_email_send_preserves_previous_invitation(): void
{
    $admin = User::factory()->create();

    $admin->forceFill([
        'is_super_admin' => true,
    ])->save();

    $customer = User::factory()->create();

    // Provision a fresh NFC card.
    $card = app(NfcCardProvisioningService::class)
        ->provision('SMTP Failure Test Card')['card'];

    $service = app(NfcActivationInvitationService::class);

    // Simulate an invitation successfully sent earlier.
    $original = $service->create(
        $card,
        $customer->email
    );

    $original['invitation']->update([
        'sent_at' => now(),
    ]);

    $originalHash = hash('sha256', $original['token']);

    // Simulate SMTP throwing an exception on send.
    $pendingMail = \Mockery::mock(PendingMail::class);

    $pendingMail->shouldReceive('send')
        ->once()
        ->andThrow(new \RuntimeException('SMTP unavailable'));

    Mail::shouldReceive('to')
        ->once()
        ->with($customer->email)
        ->andReturn($pendingMail);

    // Admin attempts to resend the invitation.
    Livewire::actingAs($admin)
        ->test('pages::super-admin.nfc-inventory')
        ->call('openCard', $card->id)
        ->set('invitationEmail', $customer->email)
        ->call('sendActivationInvitation')
        ->assertHasErrors(['invitationEmail']);

    // Original invitation must be preserved.
    $this->assertDatabaseHas('nfc_activation_invitations', [
        'nfc_card_id' => $card->id,
        'recipient_email' => $customer->email,
        'token_hash' => $originalHash,
        'claimed_at' => null,
    ]);

    $this->assertNotNull(
        $original['invitation']->fresh()->sent_at
    );

    // Physical card must remain unclaimed.
    $this->assertNull($card->fresh()->user_id);
}


}
