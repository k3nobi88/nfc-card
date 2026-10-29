<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DigitalCard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class CompanyDigitalCardApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_admin_can_update_employee_digital_card(): void
    {
        // Create company admin and employee
        $admin = User::factory()->create();
        $employee = User::factory()->create();

        // Create a business account
        $account = Account::create([
            'name' => 'ABC Sdn Bhd',
            'type' => 'business',
            'status' => 'active',
        ]);

        // Assign users to the same company
        $account->users()->attach([
            $admin->id => ['role' => 'admin'],
            $employee->id => ['role' => 'employee'],
        ]);

        // Create a digital card owned by the employee
        $card = DigitalCard::create([
            'user_id' => $employee->id,
            'account_id' => $account->id,
            'slug' => 'abc-employee-test',
            'display_name' => 'Employee Original Name',
            'job_title' => 'Software Developer',
        ]);

        // Authenticate as company admin
        Sanctum::actingAs($admin);

        // Company admin tries to edit employee's card
        $response = $this->patchJson(
            "/api/digital-cards/{$card->id}",
            [
                'job_title' => 'Senior Software Developer',
            ]
        );

        // The API should allow this action
        $response->assertOk();

        // Verify the database was updated
        $this->assertDatabaseHas('digital_cards', [
            'id' => $card->id,
            'account_id' => $account->id,
            'job_title' => 'Senior Software Developer',
        ]);
    }

    
public function test_employee_cannot_update_another_employees_card(): void
{
    // Create two employees
    $employeeA = User::factory()->create();
    $employeeB = User::factory()->create();

    // Create business account
    $account = Account::create([
        'name' => 'ABC Sdn Bhd',
        'type' => 'business',
        'status' => 'active',
    ]);

    // Both employees belong to the same company
    $account->users()->attach([
        $employeeA->id => ['role' => 'employee'],
        $employeeB->id => ['role' => 'employee'],
    ]);

    // Digital card belongs to Employee A
    $card = DigitalCard::create([
        'user_id' => $employeeA->id,
        'account_id' => $account->id,
        'slug' => 'employee-a-security-test',
        'display_name' => 'Employee A',
        'job_title' => 'Software Developer',
    ]);

    // Login as Employee B
    Sanctum::actingAs($employeeB);

    // Attempt to edit Employee A's card
    $response = $this->patchJson(
        "/api/digital-cards/{$card->id}",
        [
            'job_title' => 'Hacked Job Title',
        ]
    );

    // Access must be denied
    $response->assertForbidden();

    // Original data must remain unchanged
    $this->assertDatabaseHas('digital_cards', [
        'id' => $card->id,
        'job_title' => 'Software Developer',
    ]);
}


public function test_company_a_cannot_update_company_b_digital_card(): void
{
    // Create users for two different companies
    $ownerA = User::factory()->create();
    $ownerB = User::factory()->create();

    // Create Company A
    $companyA = Account::create([
        'name' => 'Company A',
        'type' => 'business',
        'status' => 'active',
    ]);

    // Create Company B
    $companyB = Account::create([
        'name' => 'Company B',
        'type' => 'business',
        'status' => 'active',
    ]);

    // Assign each owner to their company
    $companyA->users()->attach($ownerA->id, [
        'role' => 'owner',
    ]);

    $companyB->users()->attach($ownerB->id, [
        'role' => 'owner',
    ]);

    // Digital card belongs to Company B
    $cardB = DigitalCard::create([
        'user_id' => $ownerB->id,
        'account_id' => $companyB->id,
        'slug' => 'company-b-security-test',
        'display_name' => 'Company B Profile',
        'job_title' => 'Company B Director',
    ]);

    // Authenticate as Company A owner
    Sanctum::actingAs($ownerA);

    // Attempt to update Company B's card
    $response = $this->patchJson(
        "/api/digital-cards/{$cardB->id}",
        [
            'job_title' => 'Unauthorized Change',
        ]
    );

    // Company B's card must not be accessible
    $response->assertNotFound();

    // Verify original card data remains unchanged
    $this->assertDatabaseHas('digital_cards', [
        'id' => $cardB->id,
        'account_id' => $companyB->id,
        'job_title' => 'Company B Director',
    ]);
}


public function test_suspended_company_cannot_update_digital_card(): void
{
    // Create company owner
    $owner = User::factory()->create();

    // Create suspended business account
    $account = Account::create([
        'name' => 'Suspended Company',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    // Assign owner to the company
    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    // Create digital card
    $card = DigitalCard::create([
        'user_id' => $owner->id,
        'account_id' => $account->id,
        'slug' => 'suspended-company-card',
        'display_name' => 'Suspended Company Profile',
        'job_title' => 'Managing Director',
    ]);

    // Authenticate as company owner
    Sanctum::actingAs($owner);

    // Attempt to update the digital card
    $response = $this->patchJson(
        "/api/digital-cards/{$card->id}",
        [
            'job_title' => 'Updated Director',
        ]
    );

    // Suspended account must be denied
    $response->assertForbidden();

    // Ensure data remains unchanged
    $this->assertDatabaseHas('digital_cards', [
        'id' => $card->id,
        'job_title' => 'Managing Director',
    ]);
}


public function test_suspended_company_cannot_delete_digital_card(): void
{
    // Create company owner
    $owner = User::factory()->create();

    // Create suspended business account
    $account = Account::create([
        'name' => 'Suspended Company',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    // Assign owner to company
    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    // Create company digital card
    $card = DigitalCard::create([
        'user_id' => $owner->id,
        'account_id' => $account->id,
        'slug' => 'suspended-delete-test',
        'display_name' => 'Suspended Company Profile',
    ]);

    // Authenticate as suspended company owner
    Sanctum::actingAs($owner);

    // Attempt to delete the card
    $response = $this->deleteJson(
        "/api/digital-cards/{$card->id}"
    );

    // Deletion must be forbidden
    $response->assertForbidden();

    // Digital card must still exist
    $this->assertDatabaseHas('digital_cards', [
        'id' => $card->id,
        'account_id' => $account->id,
    ]);
}


public function test_company_admin_can_delete_employee_digital_card(): void
{
    // Create company admin and employee
    $admin = User::factory()->create();
    $employee = User::factory()->create();

    // Create business account
    $account = Account::create([
        'name' => 'ABC Sdn Bhd',
        'type' => 'business',
        'status' => 'active',
    ]);

    // Assign both users to the company
    $account->users()->attach($admin->id, [
        'role' => 'admin',
    ]);

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    // Create employee digital card
    $card = DigitalCard::create([
        'user_id' => $employee->id,
        'account_id' => $account->id,
        'slug' => 'employee-delete-test',
        'display_name' => 'Employee Profile',
    ]);

    // Authenticate as company admin
    Sanctum::actingAs($admin);

    // Admin attempts to delete employee card
    $response = $this->deleteJson(
        "/api/digital-cards/{$card->id}"
    );

    // Deletion should succeed
    $response->assertOk();

    // Card should no longer exist
    $this->assertDatabaseMissing('digital_cards', [
        'id' => $card->id,
    ]);
}

}
