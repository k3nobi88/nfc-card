<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TeamMemberRoleLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_promote_employee_through_livewire(): void
    {
        // Create an active business account.
        $account = Account::create([
            'name' => 'NFC Connect Test Company',
            'type' => 'business',
            'status' => 'active',
        ]);

        // Create Owner and Employee.
        $owner = User::factory()->create();
        $employee = User::factory()->create();

        $account->users()->attach($owner->id, [
            'role' => 'owner',
        ]);

        $account->users()->attach($employee->id, [
            'role' => 'employee',
        ]);

        // Login as Owner and select Business Workspace.
        $this->actingAs($owner)
            ->withSession([
                'active_account_id' => $account->id,
            ]);

        // Change Employee role through Livewire.
        Livewire::test('pages::team-members')
            ->call('changeMemberRole', $employee->id, 'admin')
            ->assertHasNoErrors();

        // Confirm the new role is saved.
        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $employee->id,
            'role' => 'admin',
        ]);
    }
public function test_demoted_owner_cannot_change_role_using_open_page(): void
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

    $this->actingAs($owner)
        ->withSession([
            'active_account_id' => $account->id,
        ]);

    // Owner opens Team Members while authorized.
    $component = Livewire::test('pages::team-members');

    // Simulate ownership being changed elsewhere.
    $account->users()->updateExistingPivot(
        $owner->id,
        ['role' => 'admin']
    );

    // The open page must not allow a role change.
    $component
        ->call('changeMemberRole', $employee->id, 'admin')
        ->assertForbidden();

    // Employee's role must remain unchanged.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'role' => 'employee',
    ]);
}

public function test_admin_cannot_change_employee_role_through_livewire(): void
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

    // Admin tries to change Employee role directly.
    Livewire::test('pages::team-members')
        ->call('changeMemberRole', $employee->id, 'admin')
        ->assertForbidden();

    // Employee role must remain unchanged.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'role' => 'employee',
    ]);
}

}
