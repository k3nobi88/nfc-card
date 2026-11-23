<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class NfcInvitationLoginRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_returns_to_nfc_invitation_after_login(): void
    {
        $password = 'TestPassword123!';

        $user = User::factory()->create([
            'email' => 'customer@example.test',
            'password' => Hash::make($password),
        ]);

        $account = Account::create([
            'name' => 'Customer Workspace',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $account->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        $activationUrl = route('nfc.invitation.show', [
            'token' => str_repeat('A', 64),
        ]);

        // Customer opens the email link while logged out.
        $this->get($activationUrl)
            ->assertRedirect(route('login'));

        // Customer logs in using the same browser session.
        Livewire::test('pages::login')
            ->set('email', $user->email)
            ->set('password', $password)
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect($activationUrl);

        $this->assertAuthenticatedAs($user);
    }

public function test_multiple_workspace_customer_returns_to_invitation(): void
{
    $password = 'TestPassword123!';

    $user = User::factory()->create([
        'email' => 'multi-workspace@example.test',
        'password' => Hash::make($password),
    ]);

    $personal = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $business = Account::create([
        'name' => 'Business Workspace',
        'type' => 'business',
        'status' => 'active',
    ]);

    $personal->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $business->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $activationUrl = route('nfc.invitation.show', [
        'token' => str_repeat('B', 64),
    ]);

    // Customer clicks invitation link before login.
    $this->get($activationUrl)
        ->assertRedirect(route('login'));

    // Login sends customer to workspace selection.
    Livewire::test('pages::login')
        ->set('email', $user->email)
        ->set('password', $password)
        ->call('login')
        ->assertHasNoErrors()
        ->assertRedirect(route('dashboard.select-workspace'));

    // Selecting workspace returns to original invitation.
    Livewire::test('pages::workspace-select')
        ->call('selectWorkspace', $personal->id)
        ->assertRedirect($activationUrl);
}

}
