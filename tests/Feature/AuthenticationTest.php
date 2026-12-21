<?php

namespace Tests\Feature;

use App\Models\ProblemRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_is_redirected_to_the_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN100',
            'password' => 'valid-password',
            'role' => 'admin',
        ]);

        $this->post(route('login.store'), [
            'employee_number' => 'ADMIN100',
            'password' => 'valid-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_root_login_form_posts_are_supported(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN102',
            'password' => 'valid-password',
            'role' => 'admin',
        ]);

        $this->post(route('login'), [
            'employee_number' => 'ADMIN102',
            'password' => 'valid-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_employee_is_redirected_to_the_employee_dashboard_after_login(): void
    {
        User::factory()->create([
            'employee_number' => 'EMP100',
            'password' => 'valid-password',
            'role' => 'employee',
        ]);

        $this->post(route('login.store'), [
            'employee_number' => 'EMP100',
            'password' => 'valid-password',
        ])->assertRedirect(route('employee.dashboard'));

        $this->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Employee Dashboard')
            ->assertSee('IT Support / Problem Request');
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'employee_number' => 'EMP101',
            'password' => 'valid-password',
        ]);

        $this->from(route('login'))
            ->followingRedirects()
            ->post(route('login.store'), [
                'employee_number' => 'EMP101',
                'password' => 'wrong-password',
            ])
            ->assertOk()
            ->assertSee('id="password-error"', false)
            ->assertSee('aria-describedby="password-error"', false)
            ->assertSee('Employee number or password is incorrect.');

        $this->assertGuest();
    }

    public function test_archived_user_cannot_log_in(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP-ARCHIVED',
            'password' => 'valid-password',
            'role' => 'employee',
        ]);
        $employee->delete();

        $this->from(route('login'))
            ->post(route('login.store'), [
                'employee_number' => 'EMP-ARCHIVED',
                'password' => 'valid-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('password');

        $this->assertGuest();
    }

    public function test_required_login_fields_display_errors_beside_each_input(): void
    {
        $this->from(route('login'))
            ->followingRedirects()
            ->post(route('login.store'), [])
            ->assertOk()
            ->assertSee('id="employee-number-error"', false)
            ->assertSee('id="password-error"', false)
            ->assertSee('aria-describedby="employee-number-error"', false)
            ->assertSee('aria-describedby="password-error"', false);
    }

    public function test_dashboard_routes_require_login_and_enforce_roles(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $employee = User::factory()->create([
            'employee_number' => 'EMP102',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }

    public function test_user_management_redirects_guests_to_login(): void
    {
        $this->get(route('admin.users'))->assertRedirect(route('login'));
    }

    public function test_user_management_forbids_employees(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP103',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.users'))
            ->assertForbidden();
    }

    public function test_admin_can_view_user_management(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN103',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('User Management')
            ->assertSee($admin->name)
            ->assertSee($admin->employee_number)
            ->assertSee('Workspace users')
            ->assertSee('Add user')
            ->assertSee('Save user')
            ->assertSee('name="employee_number"', false)
            ->assertSee('inputmode="numeric"', false)
            ->assertSee('pattern="[0-9]{1,6}"', false)
            ->assertSee('maxlength="6"', false)
            ->assertSee('Employee ID (login)')
            ->assertSee('sign-in uses the employee ID and password');
    }

    public function test_user_temporary_password_default_uses_the_current_year(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN108',
            'role' => 'admin',
        ]);

        $this->travelTo('2026-11-25 12:00:00');

        $this->actingAs($admin)
            ->get(route('admin.users'))
            ->assertOk()
            ->assertSee('value="NIA-102026"', false);

        $this->travelTo('2027-01-01 00:00:00');

        $this->get(route('admin.users'))
            ->assertOk()
            ->assertSee('value="NIA-102027"', false);
    }

    public function test_computer_management_redirects_guests_to_login(): void
    {
        $this->get(route('admin.computers'))->assertRedirect(route('login'));
    }

    public function test_computer_management_forbids_employees(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP104',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.computers'))
            ->assertForbidden();
    }

    public function test_admin_can_view_computer_management(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN104',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.computers'))
            ->assertOk()
            ->assertSee('Computer Management')
            ->assertSee('IT assets inventory')
            ->assertSee('Register a computer')
            ->assertSee('Save computer')
            ->assertSee('data-modal-open="computer-modal"', false)
            ->assertSee('name="user_id"', false)
            ->assertSee('data-server-submit', false);
    }

    public function test_software_inventory_redirects_guests_to_login(): void
    {
        $this->get(route('admin.software'))->assertRedirect(route('login'));
    }

    public function test_software_inventory_forbids_employees(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP105',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.software'))
            ->assertForbidden();
    }

    public function test_admin_can_view_software_inventory(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN105',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Software Inventory')
            ->assertSee('Software catalog')
            ->assertSee('Add software')
            ->assertSee('Save software');
    }

    public function test_problem_requests_redirect_guests_to_login(): void
    {
        $this->get(route('admin.problem-requests'))->assertRedirect(route('login'));
    }

    public function test_problem_requests_forbid_employees(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP106',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.problem-requests'))
            ->assertForbidden();
    }

    public function test_admin_can_view_problem_requests(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN106',
            'role' => 'admin',
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-0248',
            'issue' => 'Unable to connect to VPN',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee('Problem Requests')
            ->assertSee('REQ-0248')
            ->assertSee('Service requests')
            ->assertSee('Admin controls')
            ->assertSee('Save changes');
    }

    public function test_reports_redirect_guests_to_login(): void
    {
        $this->get(route('admin.reports'))->assertRedirect(route('login'));
    }

    public function test_reports_forbid_employees(): void
    {
        $employee = User::factory()->create([
            'employee_number' => 'EMP107',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.reports'))
            ->assertForbidden();
    }

    public function test_admin_can_view_reports(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN107',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('Reports')
            ->assertSee('Computer utilization')
            ->assertSee('Asset inventory summary');
    }

    public function test_admin_dashboard_help_and_sidebar_settings_modals_remain_available(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN110',
            'email' => 'admin.settings@example.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Archive')
            ->assertSee('href="'.route('admin.archive').'"', false)
            ->assertDontSee('aria-label="Help and resources"', false)
            ->assertSee('data-modal-open="help-modal"', false)
            ->assertSee('data-modal-open="settings-modal"', false)
            ->assertSee('id="help-modal"', false)
            ->assertSee('id="settings-modal"', false)
            ->assertSee('1.', false)
            ->assertSee('Review requests')
            ->assertSee('Register computers')
            ->assertSee('Track software')
            ->assertSee('Check reports')
            ->assertSee('Send an employee message')
            ->assertSee('name="current_password"', false)
            ->assertSee('name="password_confirmation"', false)
            ->assertSee('admin.settings@example.test');
    }

    public function test_logout_ends_the_authenticated_session(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN101',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
