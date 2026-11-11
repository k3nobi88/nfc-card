<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\NfcCardClaimService;
use App\Services\NfcCardProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;
use App\Models\Account;

class NfcCardClaimServiceTest extends TestCase
{
    use RefreshDatabase;


public function test_user_can_claim_card_with_valid_activation_code(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('Test NFC Card');

    $card = app(NfcCardClaimService::class)->claim(
        $user,
        $provisioned['activation_code'],
        $account->id
    );

    $this->assertSame($user->id, $card->user_id);
    $this->assertSame($account->id, $card->account_id);
    $this->assertNotNull($card->claimed_at);
    $this->assertNull($card->activation_code_hash);
    $this->assertFalse($card->is_active);
    $this->assertNull($card->digital_card_id);
}



public function test_activation_code_cannot_be_reused(): void
{
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();

    $firstAccount = Account::create([
        'name' => 'First Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $secondAccount = Account::create([
        'name' => 'Second Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $firstAccount->users()->attach($firstUser->id, [
        'role' => 'owner',
    ]);

    $secondAccount->users()->attach($secondUser->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision();

    $service = app(NfcCardClaimService::class);

    // First user claims successfully.
    $service->claim(
        $firstUser,
        $provisioned['activation_code'],
        $firstAccount->id
    );

    // Second user cannot reuse the same activation code.
    try {
        $service->claim(
            $secondUser,
            $provisioned['activation_code'],
            $secondAccount->id
        );

        $this->fail('Activation code should not be reusable.');
    } catch (ValidationException $e) {
        $this->assertArrayHasKey(
            'activation_code',
            $e->errors()
        );
    }

    // Card remains with the first user and workspace.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => $firstUser->id,
        'account_id' => $firstAccount->id,
        'activation_code_hash' => null,
    ]);
}



public function test_invalid_activation_code_is_rejected(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    try {
        app(NfcCardClaimService::class)->claim(
            $user,
            str_repeat('A', 32),
            $account->id
        );

        $this->fail('Invalid activation code should be rejected.');
    } catch (ValidationException $e) {
        $this->assertArrayHasKey(
            'activation_code',
            $e->errors()
        );
    }
}



public function test_malformed_activation_code_is_rejected(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    try {
        app(NfcCardClaimService::class)->claim(
            $user,
            'INVALID-CODE',
            $account->id
        );

        $this->fail('Malformed activation code should be rejected.');
    } catch (ValidationException $e) {
        $this->assertArrayHasKey(
            'activation_code',
            $e->errors()
        );
    }
}



public function test_activation_code_is_case_insensitive_and_trimmed(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision();

    $code = '  ' .
        strtolower($provisioned['activation_code']) .
        '  ';

    $card = app(NfcCardClaimService::class)->claim(
        $user,
        $code,
        $account->id
    );

    $this->assertSame($user->id, $card->user_id);
    $this->assertSame($account->id, $card->account_id);
    $this->assertNull($card->activation_code_hash);
}

public function test_user_cannot_claim_card_without_workspace_id(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('Unassigned NFC Card');

    try {
        app(NfcCardClaimService::class)->claim(
            $user,
            $provisioned['activation_code']
        );

        $this->fail('Workspace ID must be required.');
    } catch (ValidationException $e) {
        $this->assertArrayHasKey(
            'account_id',
            $e->errors()
        );
    }

    // NFC card must remain unclaimed.
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $provisioned['card']->id,
        'user_id' => null,
        'account_id' => null,
        'claimed_at' => null,
    ]);
}

public function test_user_can_claim_card_with_matching_nfc_token(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Token Match Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $provisioned = app(NfcCardProvisioningService::class)
        ->provision('Matching NFC Card');

    $card = app(NfcCardClaimService::class)->claim(
        $user,
        $provisioned['activation_code'],
        $account->id,
        $provisioned['card']->token
    );

    $this->assertSame(
        $provisioned['card']->id,
        $card->id
    );

    $this->assertSame($user->id, $card->user_id);
    $this->assertSame($account->id, $card->account_id);
    $this->assertNotNull($card->claimed_at);
    $this->assertNull($card->activation_code_hash);
    $this->assertFalse($card->is_active);
}

public function test_user_cannot_claim_card_with_wrong_nfc_token(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Token Mismatch Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    $cardA = app(NfcCardProvisioningService::class)
        ->provision('Card A');

    $cardB = app(NfcCardProvisioningService::class)
        ->provision('Card B');

    $service = app(NfcCardClaimService::class);

    // Customer tapped Card A but entered Card B's code.
    try {
        $service->claim(
            $user,
            $cardB['activation_code'],
            $account->id,
            $cardA['card']->token
        );

        $this->fail(
            'Activation code from another NFC card must be rejected.'
        );
    } catch (ValidationException $e) {
        $this->assertArrayHasKey(
            'activation_code',
            $e->errors()
        );
    }

    // Neither card should be claimed.
    foreach ([$cardA, $cardB] as $provisioned) {
        $this->assertDatabaseHas('nfc_cards', [
            'id' => $provisioned['card']->id,
            'user_id' => null,
            'account_id' => null,
            'claimed_at' => null,
        ]);
    }

    // A failed attempt must not consume Card B's code.
    $claimedCardB = $service->claim(
        $user,
        $cardB['activation_code'],
        $account->id,
        $cardB['card']->token
    );

    $this->assertSame(
        $cardB['card']->id,
        $claimedCardB->id
    );
}

}
