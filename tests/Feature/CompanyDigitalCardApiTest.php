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


public function test_company_admin_can_list_employee_digital_cards(): void
{
    $admin = User::factory()->create();
    $employee = User::factory()->create();

    $account = Account::create([
        'name' => 'ABC Sdn Bhd',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($admin->id, [
        'role' => 'admin',
    ]);

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    $card = DigitalCard::create([
        'user_id' => $employee->id,
        'account_id' => $account->id,
        'slug' => 'employee-list-test',
        'display_name' => 'Employee Profile',
    ]);

    Sanctum::actingAs($admin);

    $response = $this->getJson('/api/digital-cards');

    $response->assertOk();

    $response->assertJsonFragment([
        'id' => $card->id,
        'slug' => 'employee-list-test',
    ]);
}


public function test_employee_can_list_only_their_own_digital_cards(): void
{
    $employeeA = User::factory()->create();
    $employeeB = User::factory()->create();

    $account = Account::create([
        'name' => 'ABC Sdn Bhd',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($employeeA->id, [
        'role' => 'employee',
    ]);

    $account->users()->attach($employeeB->id, [
        'role' => 'employee',
    ]);

    DigitalCard::create([
        'user_id' => $employeeA->id,
        'account_id' => $account->id,
        'slug' => 'employee-a-list-test',
        'display_name' => 'Employee A',
    ]);

    DigitalCard::create([
        'user_id' => $employeeB->id,
        'account_id' => $account->id,
        'slug' => 'employee-b-list-test',
        'display_name' => 'Employee B',
    ]);

    // Login as Employee A
    Sanctum::actingAs($employeeA);

    $response = $this->getJson('/api/digital-cards');

    $response->assertOk();

    // Employee A can see their own card
    $response->assertJsonFragment([
        'slug' => 'employee-a-list-test',
    ]);

    // Employee A cannot see Employee B's card
    $response->assertJsonMissing([
        'slug' => 'employee-b-list-test',
    ]);
}


public function test_suspended_company_cannot_list_its_digital_cards(): void
{
    $owner = User::factory()->create();

    $account = Account::create([
        'name' => 'Suspended Business',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    DigitalCard::create([
        'user_id' => $owner->id,
        'account_id' => $account->id,
        'slug' => 'suspended-list-test',
        'display_name' => 'Suspended Business Profile',
    ]);

    // Authenticate as suspended company owner
    Sanctum::actingAs($owner);

    $response = $this->getJson('/api/digital-cards');

    // API responds successfully but reveals no suspended cards
    $response->assertOk();

    $response->assertJsonMissing([
        'slug' => 'suspended-list-test',
    ]);

    $response->assertJsonCount(0, 'data');
}


public function test_company_admin_can_view_employee_digital_card(): void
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

    // Assign users to the same company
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
        'slug' => 'employee-view-test',
        'display_name' => 'Employee Profile',
    ]);

    // Authenticate as company admin
    Sanctum::actingAs($admin);

    // Request employee card details
    $response = $this->getJson(
        "/api/digital-cards/{$card->id}"
    );

    // Company admin should be able to view the card
    $response->assertOk();

    $response->assertJsonFragment([
        'slug' => 'employee-view-test',
        'display_name' => 'Employee Profile',
    ]);
}


public function test_employee_cannot_view_another_employees_digital_card(): void
{
    $employeeA = User::factory()->create();
    $employeeB = User::factory()->create();

    $account = Account::create([
        'name' => 'ABC Sdn Bhd',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($employeeA->id, [
        'role' => 'employee',
    ]);

    $account->users()->attach($employeeB->id, [
        'role' => 'employee',
    ]);

    $card = DigitalCard::create([
        'user_id' => $employeeA->id,
        'account_id' => $account->id,
        'slug' => 'employee-view-security',
        'display_name' => 'Employee A',
    ]);

    // Login as Employee B
    Sanctum::actingAs($employeeB);

    // Attempt to view Employee A's card
    $response = $this->getJson(
        "/api/digital-cards/{$card->id}"
    );

    // Employee B must not have permission
    $response->assertForbidden();
}


public function test_company_a_cannot_view_company_b_digital_card(): void
{
    $ownerA = User::factory()->create();
    $ownerB = User::factory()->create();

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

    $companyA->users()->attach($ownerA->id, [
        'role' => 'owner',
    ]);

    $companyB->users()->attach($ownerB->id, [
        'role' => 'owner',
    ]);

    $cardB = DigitalCard::create([
        'user_id' => $ownerB->id,
        'account_id' => $companyB->id,
        'slug' => 'company-b-private-view-test',
        'display_name' => 'Company B Director',
    ]);

    // Authenticate as Company A owner
    Sanctum::actingAs($ownerA);

    // Attempt to access Company B's private card API
    $response = $this->getJson(
        "/api/digital-cards/{$cardB->id}"
    );

    // Company A should not discover Company B's card
    $response->assertNotFound();
}


public function test_company_admin_can_create_employee_digital_card(): void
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

    // Assign users to the same account
    $account->users()->attach($admin->id, [
        'role' => 'admin',
    ]);

    $account->users()->attach($employee->id, [
        'role' => 'employee',
    ]);

    // Authenticate as company admin
    Sanctum::actingAs($admin);

    // Create card for employee
    $response = $this->postJson('/api/digital-cards', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'slug' => 'new-company-employee',
        'display_name' => 'New Employee',
        'job_title' => 'Software Engineer',
    ]);

    // Card should be created
    $response->assertCreated();

    // Verify the correct account and employee
    $this->assertDatabaseHas('digital_cards', [
        'account_id' => $account->id,
        'user_id' => $employee->id,
        'slug' => 'new-company-employee',
    ]);
}


public function test_company_admin_cannot_create_card_for_another_company_employee(): void
{
    $adminA = User::factory()->create();
    $employeeB = User::factory()->create();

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

    $companyA->users()->attach($adminA->id, [
        'role' => 'admin',
    ]);

    $companyB->users()->attach($employeeB->id, [
        'role' => 'employee',
    ]);

    Sanctum::actingAs($adminA);

    // Company A attempts to create a card for Company B's employee
    $response = $this->postJson('/api/digital-cards', [
        'account_id' => $companyA->id,
        'user_id' => $employeeB->id,
        'slug' => 'unauthorized-employee-card',
        'display_name' => 'Unauthorized Employee',
    ]);

    $response->assertForbidden();

    // Ensure the card was not created
    $this->assertDatabaseMissing('digital_cards', [
        'slug' => 'unauthorized-employee-card',
    ]);
}


public function test_suspended_company_cannot_create_digital_card(): void
{
    $owner = User::factory()->create();

    // Create suspended business account
    $account = Account::create([
        'name' => 'Suspended Company',
        'type' => 'business',
        'status' => 'suspended',
    ]);

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    // Authenticate as suspended company owner
    Sanctum::actingAs($owner);

    // Attempt to create a digital card
    $response = $this->postJson('/api/digital-cards', [
        'account_id' => $account->id,
        'user_id' => $owner->id,
        'slug' => 'suspended-create-test',
        'display_name' => 'Suspended Company Card',
    ]);

    // Suspended company must be denied
    $response->assertForbidden();

    // Ensure no card was created
    $this->assertDatabaseMissing('digital_cards', [
        'slug' => 'suspended-create-test',
    ]);
}

public function test_personal_workspace_cannot_create_more_than_one_digital_card(): void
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

    Sanctum::actingAs($user);

    // First digital card should be allowed
    $this->postJson('/api/digital-cards', [
        'account_id' => $account->id,
        'slug' => 'personal-first-card',
        'display_name' => 'My First Card',
    ])->assertCreated();

    // Second digital card must be rejected
    $this->postJson('/api/digital-cards', [
        'account_id' => $account->id,
        'slug' => 'personal-second-card',
        'display_name' => 'My Second Card',
    ])->assertStatus(422);

    // Verify only one card exists
    $this->assertEquals(
        1,
        DigitalCard::where('account_id', $account->id)->count()
    );

    // Ensure rejected card was not saved
    $this->assertDatabaseMissing('digital_cards', [
        'account_id' => $account->id,
        'slug' => 'personal-second-card',
    ]);
}

public function test_business_workspace_can_create_multiple_digital_cards(): void
{
    $owner = User::factory()->create();

    $account = Account::create([
        'name' => 'Test Business',
        'type' => 'business',
        'status' => 'active',
    ]);

    $account->users()->attach($owner->id, [
        'role' => 'owner',
    ]);

    Sanctum::actingAs($owner);

    // Create first card
    $this->postJson('/api/digital-cards', [
        'account_id' => $account->id,
        'slug' => 'business-card-one',
        'display_name' => 'Business Card One',
    ])->assertCreated();

    // Create second card
    $this->postJson('/api/digital-cards', [
        'account_id' => $account->id,
        'slug' => 'business-card-two',
        'display_name' => 'Business Card Two',
    ])->assertCreated();

    // Both cards must belong to this business
    $this->assertEquals(
        2,
        DigitalCard::where('account_id', $account->id)->count()
    );
}

public function test_cannot_delete_digital_card_linked_to_nfc_card(): void
{
    $user = User::factory()->create();

    $account = Account::create([
        'name' => 'Test Personal Workspace',
        'type' => 'personal',
        'status' => 'active',
    ]);

    $account->users()->attach($user->id, [
        'role' => 'owner',
    ]);

    // Create digital profile
    $digitalCard = DigitalCard::create([
        'user_id' => $user->id,
        'account_id' => $account->id,
        'slug' => 'linked-profile-test',
        'display_name' => 'Linked Profile',
    ]);

    // Provision and claim physical NFC card
    $provisioned = app(\App\Services\NfcCardProvisioningService::class)
        ->provision('Test Physical NFC Card');


$nfcCard = app(\App\Services\NfcCardClaimService::class)
    ->claim(
        $user,
        $provisioned['activation_code'],
        $account->id
    );


    // Link NFC card to digital profile
    $nfcCard->digital_card_id = $digitalCard->id;
    $nfcCard->save();

    Sanctum::actingAs($user);

    // Attempt to delete linked digital profile
    $this->deleteJson("/api/digital-cards/{$digitalCard->id}")
        ->assertStatus(422)
        ->assertJsonPath('success', false);

    // Digital profile must still exist
    $this->assertDatabaseHas('digital_cards', [
        'id' => $digitalCard->id,
    ]);

    // NFC card must remain linked
    $this->assertDatabaseHas('nfc_cards', [
        'id' => $nfcCard->id,
        'digital_card_id' => $digitalCard->id,
    ]);
}

}
