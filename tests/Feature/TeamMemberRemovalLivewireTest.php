<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TeamMemberRemovalLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_remove_employee_through_livewire(): void
    {
        $account = Account::create([
            'name' => 'NFC Connect Test Company',
            'type' => 'business',
            'status' => 'active',
        ]);

        $admin = User::factory()->create();
        $employee = User::factory()->create();

        $account->users()->attach($admin->id, [
            'role' => 'admin',
        ]);

        $account->users()->attach($employee->id, [
            'role' => 'employee',
        ]);

        // Login as Company Admin.
        $this->actingAs($admin)
            ->withSession([
                'active_account_id' => $account->id,
            ]);

        // Admin attempts to remove Employee directly.
        Livewire::test('pages::team-members')
            ->call('removeTeamMember', $employee->id)
            ->assertForbidden();

        // Employee must remain in the company.
        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $employee->id,
            'role' => 'employee',
        ]);

        // Employee's login account must still exist.
        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
        ]);
    }
public function test_owner_can_remove_employee_through_livewire(): void
{
    $account = Account::create([
        'name' => 'NFC Connect Test Company',
        'type' => 'business',
        'status' => 'active',
    ]);

    $owner = User::factory()->create();
    $employee = User::factory()->create();

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    // Login as Company Owner.
    $this->actingAs($owner)
        ->withSession([
            'active_account_id' => $account->id,
        ]);

    // Owner removes Employee through Livewire.
    Livewire::test('pages::team-members')
        ->call('removeTeamMember', $employee->id)
        ->assertHasNoErrors();

    // Employee membership must be removed.
    $this->assertDatabaseMissing('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
    ]);

    // Employee's login account must still exist.
    $this->assertDatabaseHas('users', [
        'id' => $employee->id,
    ]);

    // Owner must remain in the company.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $owner->id,
        'role' => 'owner',
    ]);
}

public function test_removed_employee_loses_business_workspace_access(): void
{
    $account = Account::create([
        'name' => 'NFC Connect Test Company',
        'type' => 'business',
        'status' => 'active',
    ]);

    $owner = User::factory()->create();
    $employee = User::factory()->create();

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    // Employee is logged in with the company selected.
    $this->actingAs($employee)
        ->withSession([
            'active_account_id' => $account->id,
        ]);

    // Employee initially has access to the company.
    $this->get(route('dashboard.business'))
        ->assertOk()
        ->assertSee('NFC Connect Test Company');

    // Owner removes Employee while their session is active.
    app(\App\Services\TeamMemberManagementService::class)
        ->removeMember(
            $account,
            $owner,
            $employee->id
        );

    // Employee still has the old company ID in session,
    // but must no longer see the company's dashboard data.
    $this->get(route('dashboard.business'))
        ->assertOk()
        ->assertDontSee('NFC Connect Test Company')
->assertSee(
    "You don't have an active Business Account yet.",
    false
);


    // Membership must remain removed.
    $this->assertDatabaseMissing('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
    ]);
}

}
