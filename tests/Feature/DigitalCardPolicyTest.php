<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class DigitalCardPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_owner_can_update_their_card(): void
    {
        $user = User::factory()->create();

        $account = Account::create([
            'name' => 'Personal Account',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $account->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        $card = DigitalCard::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'slug' => 'personal-test-card',
            'display_name' => 'Personal Test',
        ]);

        $this->assertTrue(
            Gate::forUser($user)->allows('update', $card)
        );
    }

    public function test_company_owner_and_admin_can_update_company_cards(): void
    {
        $owner = User::factory()->create();
        $admin = User::factory()->create();
        $employee = User::factory()->create();

        $account = Account::create([
            'name' => 'ABC Sdn Bhd',
            'type' => 'business',
            'status' => 'active',
        ]);

        $account->users()->attach([
            $owner->id => ['role' => 'owner'],
            $admin->id => ['role' => 'admin'],
            $employee->id => ['role' => 'employee'],
        ]);

        $card = DigitalCard::create([
            'user_id' => $employee->id,
            'account_id' => $account->id,
            'slug' => 'abc-employee-card',
            'display_name' => 'ABC Employee',
        ]);

        $this->assertTrue(
            Gate::forUser($owner)->allows('update', $card)
        );

        $this->assertTrue(
            Gate::forUser($admin)->allows('update', $card)
        );
    }

    public function test_employee_cannot_update_another_employees_card(): void
    {
        $employeeA = User::factory()->create();
        $employeeB = User::factory()->create();

        $account = Account::create([
            'name' => 'ABC Sdn Bhd',
            'type' => 'business',
            'status' => 'active',
        ]);

        $account->users()->attach([
            $employeeA->id => ['role' => 'employee'],
            $employeeB->id => ['role' => 'employee'],
        ]);

        $card = DigitalCard::create([
            'user_id' => $employeeA->id,
            'account_id' => $account->id,
            'slug' => 'employee-a-card',
            'display_name' => 'Employee A',
        ]);

        $this->assertTrue(
            Gate::forUser($employeeA)->allows('update', $card)
        );

        $this->assertFalse(
            Gate::forUser($employeeB)->allows('update', $card)
        );
    }

    public function test_user_cannot_update_card_from_another_company(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $accountA = Account::create([
            'name' => 'Company A',
            'type' => 'business',
            'status' => 'active',
        ]);

        $accountB = Account::create([
            'name' => 'Company B',
            'type' => 'business',
            'status' => 'active',
        ]);

        $accountA->users()->attach($userA->id, [
            'role' => 'owner',
        ]);

        $accountB->users()->attach($userB->id, [
            'role' => 'owner',
        ]);

        $cardB = DigitalCard::create([
            'user_id' => $userB->id,
            'account_id' => $accountB->id,
            'slug' => 'company-b-card',
            'display_name' => 'Company B Employee',
        ]);

        $this->assertFalse(
            Gate::forUser($userA)->allows('update', $cardB)
        );
    }

    public function test_suspended_account_cannot_update_cards(): void
    {
        $user = User::factory()->create();

        $account = Account::create([
            'name' => 'Suspended Business',
            'type' => 'business',
            'status' => 'suspended',
        ]);

        $account->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        $card = DigitalCard::create([
            'user_id' => $user->id,
            'account_id' => $account->id,
            'slug' => 'suspended-card',
            'display_name' => 'Suspended Card',
        ]);

        $this->assertFalse(
            Gate::forUser($user)->allows('update', $card)
        );
    }
}
