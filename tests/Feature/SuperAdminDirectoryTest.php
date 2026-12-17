<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SuperAdminDirectoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_directory_pages_require_a_verified_super_admin(): void
    {
        $customer = User::factory()->create();
        $workspace = $this->workspace('Test workspace');
        $paths = [
            route('super-admin.customers.index'),
            route('super-admin.customers.show', $customer->id),
            route('super-admin.workspaces.index'),
            route('super-admin.workspaces.show', $workspace->id),
        ];

        foreach ($paths as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }

        $this->actingAs($customer);
        foreach ($paths as $path) {
            $this->get($path)->assertForbidden();
        }

        $admin = User::factory()->unverified()->create(['is_super_admin' => true]);
        $this->actingAs($admin);
        foreach ($paths as $path) {
            $this->get($path)->assertRedirect(route('verification.notice'));
        }

        $admin->markEmailAsVerified();
        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_livewire_updates_recheck_super_admin_authorization(): void
    {
        $admin = $this->admin();
        $customers = Livewire::actingAs($admin)->test('pages::super-admin.customers');

        $admin->forceFill(['is_super_admin' => false])->save();

        $customers->set('search', 'test')->assertForbidden();
        Livewire::test('pages::super-admin.workspaces')->assertForbidden();
    }

    public function test_customer_list_excludes_super_admins_and_shows_registration_and_membership_data(): void
    {
        $admin = $this->admin();
        $otherAdmin = $this->admin();
        $customer = User::factory()->unverified()->create([
            'name' => 'Avery Customer',
            'email' => 'avery@example.test',
            'created_at' => '2026-01-12 09:00:00',
        ]);
        $customer->accounts()->attach($this->workspace('Avery Studio'), ['role' => 'owner']);
        $customer->accounts()->attach($this->workspace('North Team', 'business'), ['role' => 'employee']);

        $this->actingAs($admin)->get(route('super-admin.customers.index'))
            ->assertOk()
            ->assertSee('aria-current="page"', false)
            ->assertSeeInOrder(['Avery Customer', 'avery@example.test', 'Unverified', 'Jan 12, 2026', 'Workspaces</span>', '2'], false)
            ->assertSee(route('super-admin.customers.show', $customer->id))
            ->assertDontSee($otherAdmin->email)
            ->assertDontSee($customer->password)
            ->assertDontSee($customer->remember_token);
    }

    public function test_customer_list_searches_name_and_email_and_resets_pagination(): void
    {
        $admin = $this->admin();

        Livewire::actingAs($admin)->test('pages::super-admin.customers')
            ->assertSee('No customers have registered yet.');

        User::factory()->create(['name' => 'First Customer', 'email' => 'lookup@example.test']);
        User::factory()->count(14)->create();
        User::factory()->create(['name' => 'Newest Customer']);
        User::factory()->create(['name' => 'Newest Admin', 'email' => 'lookup-admin@example.test', 'is_super_admin' => true]);

        Livewire::test('pages::super-admin.customers')
            ->assertSee('Newest Customer')
            ->assertDontSee('First Customer')
            ->call('nextPage')
            ->assertSee('First Customer')
            ->assertDontSee('Newest Customer')
            ->set('search', 'Newest')
            ->assertSet('paginators.page', 1)
            ->assertSee('Newest Customer')
            ->assertDontSee('First Customer')
            ->assertDontSee('Newest Admin')
            ->set('search', 'lookup')
            ->assertSee('First Customer')
            ->assertDontSee('lookup-admin@example.test')
            ->set('search', 'no-match')
            ->assertSee('No customers match your search.');
    }

    public function test_workspace_list_searches_filters_and_paginates_accounts(): void
    {
        $admin = $this->admin();
        Livewire::actingAs($admin)->test('pages::super-admin.workspaces')
            ->assertSee('No workspaces have been created yet.');

        $this->workspace('Oldest Studio');
        for ($index = 1; $index <= 13; $index++) {
            $this->workspace("Studio {$index}");
        }
        $business = $this->workspace('Blue Studio', 'business', 'inactive');
        $business->users()->attach(User::factory()->create(), ['role' => 'owner']);
        $this->workspace('Blue Personal');
        $this->workspace('Excluded Account', 'other', 'hidden_state');

        Livewire::test('pages::super-admin.workspaces')
            ->assertSee('Blue Personal')
            ->assertSeeInOrder(['Blue Studio', 'Business', 'Inactive', 'Members</span>', '1'], false)
            ->assertDontSee('Oldest Studio')
            ->assertDontSee('Excluded Account')
            ->assertDontSee('Hidden State')
            ->call('nextPage')
            ->assertSee('Oldest Studio')
            ->assertDontSee('Blue Personal')
            ->set('search', 'blue')
            ->assertSet('paginators.page', 1)
            ->assertSee('Blue Personal')
            ->assertSee('Blue Studio')
            ->set('type', 'business')
            ->assertDontSee('Blue Personal')
            ->assertSee('Blue Studio')
            ->set('status', 'active')
            ->assertSee('No workspaces match your search or filters.')
            ->set('status', 'inactive')
            ->assertSee('Blue Studio');
    }

    public function test_detail_pages_show_real_membership_roles_and_reject_unknown_records(): void
    {
        $admin = $this->admin();
        $owner = User::factory()->create(['name' => 'Arden Owner', 'email' => 'arden@example.test']);
        $employee = User::factory()->create(['name' => 'Blair Employee', 'email' => 'blair@example.test']);
        $outsider = User::factory()->create();
        $company = $this->workspace('Cedar Company', 'business');
        $personal = $this->workspace('Arden Studio');
        $company->users()->attach([$owner->id => ['role' => 'owner'], $employee->id => ['role' => 'employee']]);
        $personal->users()->attach($owner, ['role' => 'admin']);

        $this->actingAs($admin)->get(route('super-admin.customers.show', $owner->id))
            ->assertOk()
            ->assertSee('aria-current="location"', false)
            ->assertSeeInOrder(['Arden Studio', 'Personal', 'Admin', 'Cedar Company', 'Business', 'Owner'])
            ->assertSee(route('super-admin.workspaces.show', $company->id))
            ->assertDontSee($employee->email);

        $this->get(route('super-admin.workspaces.show', $company->id))
            ->assertOk()
            ->assertSee('aria-current="location"', false)
            ->assertSee('Members (2)')
            ->assertSeeInOrder(['Arden Owner', 'arden@example.test', 'Owner', 'Blair Employee', 'blair@example.test', 'Employee'])
            ->assertDontSee($outsider->email)
            ->assertDontSee($owner->password)
            ->assertDontSee($owner->remember_token);

        $this->get(route('super-admin.customers.show', $admin->id))->assertNotFound();
        $this->get(route('super-admin.customers.show', $outsider->id + 100))->assertNotFound();
        $this->get(route('super-admin.workspaces.show', $company->id + 100))->assertNotFound();
    }

    private function admin(): User
    {
        return User::factory()->create(['is_super_admin' => true]);
    }

    private function workspace(string $name, string $type = 'personal', string $status = 'active'): Account
    {
        return Account::create(compact('name', 'type', 'status'));
    }
}
