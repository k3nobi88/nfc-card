<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use App\Services\TeamMemberManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeamMemberManagementServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_promote_employee_to_admin(): void
    {
        // Create an active business company.
        $account = Account::create([
            'name' => 'NFC Connect Test Company',
            'type' => 'business',
            'status' => 'active',
        ]);

        // Create company Owner and Employee.
        $owner = User::factory()->create();
        $employee = User::factory()->create();

        $account->users()->attach($owner->id, [
            'role' => 'owner',
        ]);

        $account->users()->attach($employee->id, [
            'role' => 'employee',
        ]);

        // Owner promotes Employee to Admin.
        app(TeamMemberManagementService::class)->updateRole(
            $account,
            $owner,
            $employee->id,
            'admin'
        );

        // Check the employee's updated role.
        $this->assertDatabaseHas('account_user', [
            'account_id' => $account->id,
            'user_id' => $employee->id,
            'role' => 'admin',
        ]);
    }
public function test_admin_cannot_change_employee_role(): void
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

    // Admin attempts to promote Employee.
    try {
        app(TeamMemberManagementService::class)->updateRole(
            $account,
            $admin,
            $employee->id,
            'admin'
        );

        $this->fail('Admin should not be allowed to change roles.');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        $this->assertSame(403, $e->getStatusCode());
    }

    // Employee role must remain unchanged.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'role' => 'employee',
    ]);
}

public function test_employee_cannot_promote_themselves_to_admin(): void
{
    $account = Account::create([
        'name' => 'NFC Connect Test Company',
        'type' => 'business',
        'status' => 'active',
    ]);

    $employee = User::factory()->create();

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    // Employee attempts to promote themselves.
    try {
        app(TeamMemberManagementService::class)->updateRole(
            $account,
            $employee,
            $employee->id,
            'admin'
        );

        $this->fail('Employee should not be able to promote themselves.');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        $this->assertSame(403, $e->getStatusCode());
    }

    // Employee's role must remain unchanged.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'role' => 'employee',
    ]);
}

public function test_owner_cannot_demote_themselves(): void
{
    $account = Account::create([
        'name' => 'NFC Connect Test Company',
        'type' => 'business',
        'status' => 'active',
    ]);

    $owner = User::factory()->create();

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    // Owner attempts to change their own role.
    try {
        app(TeamMemberManagementService::class)->updateRole(
            $account,
            $owner,
            $owner->id,
            'employee'
        );

        $this->fail('Owner role should be protected.');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        $this->assertSame(403, $e->getStatusCode());
    }

    // Owner must still have the owner role.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $owner->id,
        'role' => 'owner',
    ]);
}

public function test_owner_cannot_change_another_company_employee_role(): void
{
    // Create two separate companies.
    $companyA = Account::create([
        'name' => 'Company A',
        'type' => 'business',
        'status' => 'active',
    ]);

    $companyB = Account::create([
        'name' => 'Company B',
        'type' => 'business',
        'status' => 'active',
    ]);

    $ownerA = User::factory()->create();
    $employeeB = User::factory()->create();

    // Owner belongs to Company A.
    $companyA->users()->attach($ownerA->id, [
        'role' => 'owner',
    ]);

    // Employee belongs to Company B only.
    $companyB->users()->attach($employeeB->id, [
        'role' => 'employee',
    ]);

    // Owner A attempts to promote Company B employee.
    try {
        app(TeamMemberManagementService::class)->updateRole(
            $companyA,
            $ownerA,
            $employeeB->id,
            'admin'
        );

        $this->fail('Cross-company role changes must be blocked.');
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        $this->assertTrue(true);
    }

    // Company B employee must remain unchanged.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $companyB->id,
        'user_id' => $employeeB->id,
        'role' => 'employee',
    ]);
}

public function test_suspended_company_cannot_change_employee_role(): void
{
    // Create a suspended company.
    $account = Account::create([
        'name' => 'Suspended Test Company',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    $owner = User::factory()->create();
    $employee = User::factory()->create();

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    // Owner attempts to promote an employee.
    try {
        app(TeamMemberManagementService::class)->updateRole(
            $account,
            $owner,
            $employee->id,
            'admin'
        );

        $this->fail('Suspended company must not allow role changes.');
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        $this->assertTrue(true);
    }

    // Employee role must remain unchanged.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'role' => 'employee',
    ]);
}

public function test_owner_cannot_demote_another_owner(): void
{
    $account = Account::create([
        'name' => 'NFC Connect Test Company',
        'type' => 'business',
        'status' => 'active',
    ]);

    $ownerA = User::factory()->create();
    $ownerB = User::factory()->create();

    $account->users()->attach($ownerA->id, [
        'role' => 'owner',
    ]);

    $account->users()->attach($ownerB->id, [
        'role' => 'owner',
    ]);

    // Owner A attempts to demote Owner B.
    try {
        app(TeamMemberManagementService::class)->updateRole(
            $account,
            $ownerA,
            $ownerB->id,
            'employee'
        );

        $this->fail('One owner must not demote another owner.');
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        $this->assertSame(403, $e->getStatusCode());
    }

    // Owner B must retain ownership.
    $this->assertDatabaseHas('account_user', [
        'account_id' => $account->id,
        'user_id' => $ownerB->id,
        'role' => 'owner',
    ]);
}

}
