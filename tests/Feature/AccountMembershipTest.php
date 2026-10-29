<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountMembershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_personal_account_can_have_an_owner(): void
    {
        $user = User::factory()->create();

        $account = Account::create([
            'name' => 'Personal Test',
            'type' => 'personal',
            'status' => 'active',
        ]);

        $account->users()->attach($user->id, [
            'role' => 'owner',
        ]);

        $this->assertEquals(1, $account->users()->count());

        $this->assertEquals(
            'owner',
            $user->accounts()->first()->pivot->role
        );

        $this->assertEquals(
            'personal',
            $account->type
        );
    }

    public function test_business_account_supports_multiple_users_and_roles(): void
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

        $this->assertEquals(3, $account->users()->count());

        $this->assertEquals(
            'owner',
            $owner->accounts()->first()->pivot->role
        );

        $this->assertEquals(
            'admin',
            $admin->accounts()->first()->pivot->role
        );

        $this->assertEquals(
            'employee',
            $employee->accounts()->first()->pivot->role
        );
    }

    public function test_digital_cards_are_associated_with_the_correct_account(): void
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

        DigitalCard::create([
            'user_id' => $userA->id,
            'account_id' => $accountA->id,
            'slug' => 'company-a-profile',
            'display_name' => 'Employee A',
        ]);

        DigitalCard::create([
            'user_id' => $userB->id,
            'account_id' => $accountB->id,
            'slug' => 'company-b-profile',
            'display_name' => 'Employee B',
        ]);

        $this->assertEquals(
            ['company-a-profile'],
            $accountA->digitalCards()->pluck('slug')->all()
        );

        $this->assertEquals(
            ['company-b-profile'],
            $accountB->digitalCards()->pluck('slug')->all()
        );
    }
}
