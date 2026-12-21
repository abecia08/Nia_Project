<?php

namespace Tests\Feature\Employee;

use App\Models\Computer;
use App\Models\Software;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeePortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_dashboard_shows_owned_asset_and_support_summaries(): void
    {
        $employee = User::factory()->create(['name' => 'Maya Employee']);
        $otherEmployee = User::factory()->create(['name' => 'Other Employee']);
        $computer = Computer::factory()->for($employee)->create([
            'asset_id' => 'NIA-MY-001',
            'status' => 'assigned',
            'assigned_at' => '2026-12-01',
        ]);
        $software = Software::factory()->create([
            'name' => 'Assigned Office Suite',
            'license_type' => 'Subscription',
            'renewal_date' => today()->addDays(60),
        ]);
        $software->licenseAssignments()->create([
            'user_id' => $employee->id,
            'computer_id' => $computer->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);
        $otherComputer = Computer::factory()->for($otherEmployee)->create([
            'asset_id' => 'NIA-OTHER-001',
            'status' => 'assigned',
        ]);
        $otherSoftware = Software::factory()->create(['name' => 'Other Employee Software']);
        $otherSoftware->licenseAssignments()->create([
            'user_id' => $otherEmployee->id,
            'computer_id' => $otherComputer->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-EMPLOYEE-PENDING',
            'issue' => 'Laptop issue',
            'affected_asset' => 'NIA-MY-001',
            'requester' => $employee->name,
            'category' => 'hardware',
            'description' => 'The laptop needs support.',
            'priority' => 'medium',
            'status' => 'open',
            'reported_at' => today(),
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-EMPLOYEE-COMPLETED',
            'issue' => 'Software issue resolved',
            'affected_asset' => 'Assigned Office Suite',
            'requester' => $employee->name,
            'category' => 'software',
            'description' => 'The issue is resolved.',
            'priority' => 'low',
            'status' => 'resolved',
            'reported_at' => today(),
        ]);

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Total assigned IT assets: 1"', false)
            ->assertSee('aria-label="Total assigned software: 1"', false)
            ->assertSee('aria-label="Pending support requests: 1"', false)
            ->assertSee('aria-label="Completed support requests: 1"', false)
            ->assertSee('NIA-MY-001')
            ->assertSee('Assigned Office Suite')
            ->assertSee('REQ-EMPLOYEE-PENDING')
            ->assertDontSee('NIA-OTHER-001')
            ->assertDontSee('Other Employee Software');
    }

    public function test_employee_computer_search_and_details_are_scoped_to_the_signed_in_employee(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $computer = Computer::factory()->for($employee)->create([
            'asset_id' => 'NIA-OWN-042',
            'status' => 'assigned',
            'assigned_at' => '2026-12-02',
        ]);
        $otherComputer = Computer::factory()->for($otherEmployee)->create([
            'asset_id' => 'NIA-OTHER-042',
            'status' => 'assigned',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.computers.index', ['search' => 'NIA-OWN']))
            ->assertOk()
            ->assertSee('NIA-OWN-042')
            ->assertDontSee('NIA-OTHER-042');

        $this->actingAs($employee)
            ->get(route('employee.computers.show', $computer))
            ->assertOk()
            ->assertSee($computer->manufacturer)
            ->assertSee('NIA-OWN-042')
            ->assertSee('Dec 2, 2026')
            ->assertDontSee('NIA-OTHER-042');

        $this->actingAs($employee)
            ->get(route('employee.computers.show', $otherComputer))
            ->assertNotFound();
    }

    public function test_employee_computer_status_filter_only_shows_matching_assigned_equipment(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        Computer::factory()->for($employee)->create([
            'asset_id' => 'NIA-STATUS-ASSIGNED',
            'status' => 'assigned',
        ]);
        Computer::factory()->for($employee)->create([
            'asset_id' => 'NIA-STATUS-MAINTENANCE',
            'status' => 'maintenance',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.computers.index', ['status' => 'maintenance']))
            ->assertOk()
            ->assertSee('NIA-STATUS-MAINTENANCE')
            ->assertDontSee('NIA-STATUS-ASSIGNED');
    }

    public function test_employee_software_view_shows_assigned_licenses_and_never_renders_secrets(): void
    {
        $this->freezeTime();
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $software = Software::factory()->create([
            'name' => 'Employee Design Suite',
            'version' => '3.2',
            'publisher' => 'NIA Publisher',
            'license_type' => 'Subscription',
            'activation_date' => '2026-11-01',
            'duration_months' => 12,
            'renewal_date' => today()->addDays(10),
            'product_key' => 'PRIVATE-PRODUCT-KEY',
        ]);
        $assignment = $software->licenseAssignments()->create([
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);
        $software->accounts()->create([
            'account_name' => 'Employee login',
            'username' => 'employee-login@example.test',
            'password' => 'PRIVATE-ACCOUNT-PASSWORD',
        ]);
        $otherAssignedSoftware = Software::factory()->create([
            'name' => 'Unrelated Assigned Tool',
            'license_type' => 'Subscription',
        ]);
        $otherAssignedSoftware->licenseAssignments()->create([
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);
        $perpetualSoftware = Software::factory()->create([
            'name' => 'Perpetual Reference Tool',
            'license_type' => 'Perpetual',
            'renewal_date' => null,
        ]);
        $perpetualSoftware->licenseAssignments()->create([
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);
        $releasedSoftware = Software::factory()->create(['name' => 'Released Software']);
        $releasedSoftware->licenseAssignments()->create([
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'released',
            'released_at' => now(),
        ]);
        $otherSoftware = Software::factory()->create(['name' => 'Other Employee Software']);
        $otherAssignment = $otherSoftware->licenseAssignments()->create([
            'user_id' => $otherEmployee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.software.index', ['license_type' => 'Subscription']))
            ->assertOk()
            ->assertSee('Employee Design Suite')
            ->assertSee('Expiring Soon')
            ->assertSee('employee-login@example.test')
            ->assertDontSee('PRIVATE-PRODUCT-KEY')
            ->assertDontSee('PRIVATE-ACCOUNT-PASSWORD')
            ->assertDontSee('Perpetual Reference Tool')
            ->assertDontSee('Released Software')
            ->assertDontSee('Other Employee Software');

        $this->actingAs($employee)
            ->get(route('employee.software.index', ['search' => 'Employee Design']))
            ->assertOk()
            ->assertSee('Employee Design Suite')
            ->assertDontSee('Unrelated Assigned Tool');

        $this->actingAs($employee)
            ->get(route('employee.software.index'))
            ->assertOk()
            ->assertSee('Perpetual Reference Tool')
            ->assertSee('No expiry')
            ->assertSee('employee-license-status-active');

        $this->actingAs($employee)
            ->get(route('employee.software.show', $assignment))
            ->assertOk()
            ->assertSee('Employee Design Suite')
            ->assertSee('employee-login@example.test')
            ->assertDontSee('PRIVATE-PRODUCT-KEY')
            ->assertDontSee('PRIVATE-ACCOUNT-PASSWORD');

        $this->actingAs($employee)
            ->get(route('employee.software.show', $otherAssignment))
            ->assertNotFound();
    }

    public function test_employee_software_status_filter_matches_license_monitoring_states(): void
    {
        $this->freezeTime();
        $employee = User::factory()->create(['role' => 'employee']);
        $expiredSoftware = Software::factory()->create([
            'name' => 'Expired Employee Software',
            'renewal_date' => today()->subDay(),
        ]);
        $expiringSoftware = Software::factory()->create([
            'name' => 'Expiring Employee Software',
            'renewal_date' => today()->addDays(10),
        ]);
        $activeSoftware = Software::factory()->create([
            'name' => 'Active Employee Software',
            'renewal_date' => today()->addDays(60),
        ]);
        $perpetualSoftware = Software::factory()->create([
            'name' => 'Perpetual Employee Software',
            'license_type' => 'Perpetual',
            'renewal_date' => null,
        ]);

        foreach ([$expiredSoftware, $expiringSoftware, $activeSoftware, $perpetualSoftware] as $software) {
            $software->licenseAssignments()->create([
                'user_id' => $employee->id,
                'seat_number' => 1,
                'status' => 'assigned',
            ]);
        }

        $this->actingAs($employee)
            ->get(route('employee.software.index', ['status' => 'Active']))
            ->assertOk()
            ->assertSee('Active Employee Software')
            ->assertSee('Perpetual Employee Software')
            ->assertDontSee('Expiring Employee Software')
            ->assertDontSee('Expired Employee Software');

        $this->actingAs($employee)
            ->get(route('employee.software.index', ['status' => 'Expiring Soon']))
            ->assertOk()
            ->assertSee('Expiring Employee Software')
            ->assertDontSee('Active Employee Software')
            ->assertDontSee('Expired Employee Software');

        $this->actingAs($employee)
            ->get(route('employee.software.index', ['status' => 'Expired']))
            ->assertOk()
            ->assertSee('Expired Employee Software')
            ->assertDontSee('Expiring Employee Software')
            ->assertDontSee('Active Employee Software')
            ->assertDontSee('Perpetual Employee Software');
    }

    public function test_employee_profile_uses_existing_account_fields_without_inventing_missing_values(): void
    {
        $employee = User::factory()->create([
            'name' => 'Maya Santos',
            'employee_number' => 'EMP0099',
            'email' => 'maya@example.test',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->get(route('employee.profile'))
            ->assertOk()
            ->assertSee('EMP0099')
            ->assertSee('Maya Santos')
            ->assertSee('maya@example.test')
            ->assertSee('Department')
            ->assertSee('Position')
            ->assertSee('Not recorded')
            ->assertSee('Active')
            ->assertSee('Profile Information')
            ->assertSee('data-modal-open="employee-profile-modal"', false)
            ->assertSee('name="department"', false)
            ->assertSee('name="position"', false);
    }

    public function test_employee_can_update_their_profile_and_change_password(): void
    {
        $employee = User::factory()->create([
            'name' => 'Maya Santos',
            'email' => 'maya@example.test',
            'employee_number' => 'EMP0099',
            'password' => 'old-password',
            'role' => 'employee',
        ]);

        $this->actingAs($employee)
            ->patch(route('employee.profile.update'), [
                'name' => 'Maya Rivera',
                'email' => 'maya.rivera@example.test',
                'department' => 'Operations',
                'position' => 'Analyst',
                'employee_number' => 'FORGED-ID',
                'role' => 'admin',
                'current_password' => 'old-password',
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('employee.profile'))
            ->assertSessionHas('status', 'Profile updated successfully.');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'name' => 'Maya Rivera',
            'email' => 'maya.rivera@example.test',
            'employee_number' => 'EMP0099',
            'department' => 'Operations',
            'position' => 'Analyst',
            'role' => 'employee',
        ]);
        $this->assertTrue(Hash::check('new-secure-password', $employee->fresh()->password));
    }

    public function test_employee_can_upload_a_profile_picture_and_replace_the_previous_picture(): void
    {
        Storage::fake('public');
        $previousPicturePath = 'profile-pictures/previous.png';
        Storage::disk('public')->put($previousPicturePath, 'old image');
        $employee = User::factory()->create([
            'profile_picture_path' => $previousPicturePath,
        ]);

        $this->actingAs($employee)
            ->patch(route('employee.profile.update'), [
                'name' => $employee->name,
                'email' => $employee->email,
                'department' => 'Operations',
                'position' => 'Analyst',
                'profile_picture' => UploadedFile::fake()->image('new-profile.png', 100, 100),
            ])
            ->assertRedirect(route('employee.profile'));

        $newPicturePath = $employee->fresh()->profile_picture_path;

        $this->assertNotSame($previousPicturePath, $newPicturePath);
        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'profile_picture_path' => $newPicturePath,
        ]);
        Storage::disk('public')->assertExists($newPicturePath);
        Storage::disk('public')->assertMissing($previousPicturePath);
    }

    public function test_employee_profile_rejects_non_image_profile_picture_uploads(): void
    {
        Storage::fake('public');
        $employee = User::factory()->create();

        $this->actingAs($employee)
            ->from(route('employee.profile'))
            ->patch(route('employee.profile.update'), [
                'name' => $employee->name,
                'email' => $employee->email,
                'profile_picture' => UploadedFile::fake()->create('profile.svg', 10, 'image/svg+xml'),
            ])
            ->assertRedirect(route('employee.profile'))
            ->assertSessionHasErrors('profile_picture');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'profile_picture_path' => null,
        ]);
        Storage::disk('public')->assertEmpty();
    }

    public function test_employee_profile_picture_is_shown_in_the_profile_and_account_header(): void
    {
        Storage::fake('public');
        $picturePath = 'profile-pictures/maya.png';
        Storage::disk('public')->put($picturePath, 'profile image');
        $employee = User::factory()->create([
            'name' => 'Maya Santos',
            'profile_picture_path' => $picturePath,
        ]);

        $this->actingAs($employee)
            ->get(route('employee.profile'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($picturePath), false)
            ->assertSee('Maya Santos profile picture');
    }

    public function test_employee_profile_password_change_requires_the_current_password(): void
    {
        $employee = User::factory()->create([
            'name' => 'Maya Santos',
            'email' => 'maya@example.test',
            'password' => 'old-password',
        ]);

        $this->actingAs($employee)
            ->from(route('employee.profile'))
            ->patch(route('employee.profile.update'), [
                'name' => 'Changed Name',
                'email' => 'changed@example.test',
                'password' => 'new-secure-password',
                'password_confirmation' => 'new-secure-password',
            ])
            ->assertRedirect(route('employee.profile'))
            ->assertSessionHasErrors('current_password');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'name' => 'Maya Santos',
            'email' => 'maya@example.test',
        ]);
        $this->assertTrue(Hash::check('old-password', $employee->fresh()->password));
    }

    public function test_employee_profile_rejects_an_email_used_by_another_account(): void
    {
        $employee = User::factory()->create(['email' => 'maya@example.test']);
        $otherEmployee = User::factory()->create(['email' => 'other@example.test']);

        $this->actingAs($employee)
            ->from(route('employee.profile'))
            ->patch(route('employee.profile.update'), [
                'name' => 'Maya Santos',
                'email' => 'other@example.test',
                'department' => null,
                'position' => null,
            ])
            ->assertRedirect(route('employee.profile'))
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $employee->id,
            'email' => 'maya@example.test',
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $otherEmployee->id,
            'email' => 'other@example.test',
        ]);
    }

    public function test_administrator_cannot_update_an_employee_profile(): void
    {
        $administrator = User::factory()->create(['role' => 'admin']);

        $this->actingAs($administrator)
            ->patch(route('employee.profile.update'), [])
            ->assertForbidden();
    }

    public function test_employee_can_submit_a_request_for_an_owned_computer(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $computer = Computer::factory()->for($employee)->create([
            'asset_id' => 'NIA-EMP-010',
            'serial_number' => 'SERIAL-EMP-010',
            'status' => 'assigned',
        ]);

        $this->actingAs($employee)
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'Keyboard not responding',
                'affected_item' => 'computer:'.$computer->id,
                'category' => 'hardware',
                'description' => 'Several keys do not respond.',
                'priority' => 'medium',
                'ticket_serial_number' => 'FORGED-SERIAL',
                'ticket_equipment_type' => 'Forged equipment',
            ])
            ->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('problem_requests', [
            'user_id' => $employee->id,
            'issue' => 'Keyboard not responding',
            'affected_asset' => $computer->manufacturer.' '.$computer->model.' · NIA-EMP-010',
            'category' => 'hardware',
            'ticket_serial_number' => 'SERIAL-EMP-010',
            'ticket_equipment_type' => 'Computer',
            'status' => 'open',
        ]);
    }

    public function test_employee_can_submit_a_request_for_assigned_software(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $software = Software::factory()->create([
            'name' => 'Assigned Design Tool',
            'version' => '4.1',
            'license_type' => 'Perpetual',
            'renewal_date' => null,
        ]);
        $assignment = $software->licenseAssignments()->create([
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);

        $this->actingAs($employee)
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'Design tool will not launch',
                'affected_item' => 'software:'.$assignment->id,
                'category' => 'software',
                'description' => 'The application closes during startup.',
                'priority' => 'high',
            ])
            ->assertRedirect(route('employee.dashboard'));

        $this->assertDatabaseHas('problem_requests', [
            'user_id' => $employee->id,
            'issue' => 'Design tool will not launch',
            'affected_asset' => 'Assigned Design Tool 4.1',
            'category' => 'software',
            'ticket_equipment_type' => 'Software license',
            'status' => 'open',
        ]);
    }

    public function test_employee_cannot_submit_a_request_for_another_employees_computer(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $otherComputer = Computer::factory()->for($otherEmployee)->create([
            'asset_id' => 'NIA-PRIVATE-010',
            'status' => 'assigned',
        ]);

        $this->actingAs($employee)
            ->from(route('employee.request-assessment.create'))
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'Unauthorized asset request',
                'affected_item' => 'computer:'.$otherComputer->id,
                'category' => 'hardware',
                'description' => 'I should not be able to select this.',
                'priority' => 'medium',
            ])
            ->assertRedirect(route('employee.request-assessment.create'))
            ->assertSessionHasErrors(['affected_item']);

        $this->assertDatabaseMissing('problem_requests', ['issue' => 'Unauthorized asset request']);
    }

    public function test_support_page_lists_only_the_employees_requests_and_assigned_items(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $computer = Computer::factory()->for($employee)->create([
            'asset_id' => 'NIA-SUPPORT-OWN',
            'serial_number' => 'NIA-SUPPORT-SERIAL',
            'status' => 'assigned',
        ]);
        $otherComputer = Computer::factory()->for($otherEmployee)->create([
            'asset_id' => 'NIA-SUPPORT-OTHER',
            'status' => 'assigned',
        ]);
        $software = Software::factory()->create(['name' => 'Support Software']);
        $softwareAssignment = $software->licenseAssignments()->create([
            'user_id' => $employee->id,
            'seat_number' => 1,
            'status' => 'assigned',
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-SUPPORT-OWN',
            'issue' => 'Own request',
            'affected_asset' => 'NIA-SUPPORT-OWN',
            'requester' => $employee->name,
            'category' => 'hardware',
            'description' => 'Own request history.',
            'priority' => 'medium',
            'status' => 'open',
            'reported_at' => today(),
        ]);
        $otherEmployee->problemRequests()->create([
            'request_number' => 'REQ-SUPPORT-OTHER',
            'issue' => 'Private request',
            'affected_asset' => 'NIA-SUPPORT-OTHER',
            'requester' => $otherEmployee->name,
            'category' => 'hardware',
            'description' => 'Another employee request.',
            'priority' => 'low',
            'status' => 'open',
            'reported_at' => today(),
        ]);

        $this->actingAs($employee)
            ->get(route('employee.request-assessment.create'))
            ->assertOk()
            ->assertSee('IT Service Ticket')
            ->assertSee('Client Name')
            ->assertSee('Official Email')
            ->assertSee('Service Details')
            ->assertSee('Ticket ID')
            ->assertSee('REQ-SUPPORT-OWN')
            ->assertSee('aria-label="View ticket REQ-SUPPORT-OWN"', false)
            ->assertSee('id="employee-request-view-modal"', false)
            ->assertSee('computer:'.$computer->id)
            ->assertSee('data-ticket-serial="NIA-SUPPORT-SERIAL"', false)
            ->assertSee('software:'.$softwareAssignment->id)
            ->assertDontSee('REQ-SUPPORT-OTHER')
            ->assertDontSee('NIA-SUPPORT-OTHER');
    }

    public function test_support_filters_search_only_the_employee_tickets_and_summary_counts_remain_unfiltered(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);

        $employee->problemRequests()->create([
            'request_number' => 'REQ-OWN-RESOLVED',
            'issue' => 'VPN access restored',
            'affected_asset' => 'Office VPN',
            'requester' => $employee->name,
            'category' => 'software',
            'description' => 'VPN is working again.',
            'priority' => 'low',
            'status' => 'resolved',
            'reported_at' => today(),
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-OWN-PENDING',
            'issue' => 'Laptop connection problem',
            'affected_asset' => 'NIA-LT-042',
            'requester' => $employee->name,
            'category' => 'hardware',
            'description' => 'The laptop cannot connect.',
            'priority' => 'medium',
            'status' => 'open',
            'reported_at' => today(),
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-OWN-PROGRESS',
            'issue' => 'Monitor display issue',
            'affected_asset' => 'NIA-MON-004',
            'requester' => $employee->name,
            'category' => 'hardware',
            'description' => 'The display is being checked.',
            'priority' => 'medium',
            'status' => 'progress',
            'reported_at' => today(),
        ]);
        $otherEmployee->problemRequests()->create([
            'request_number' => 'REQ-PRIVATE-RESOLVED',
            'issue' => 'VPN access restored',
            'affected_asset' => 'Private VPN',
            'requester' => $otherEmployee->name,
            'category' => 'software',
            'description' => 'Another employee request.',
            'priority' => 'low',
            'status' => 'resolved',
            'reported_at' => today(),
        ]);

        $this->actingAs($employee)
            ->get(route('employee.request-assessment.create', [
                'search' => 'VPN',
                'category' => 'software',
                'status' => 'resolved',
            ]))
            ->assertOk()
            ->assertSee('REQ-OWN-RESOLVED')
            ->assertDontSee('REQ-OWN-PENDING')
            ->assertDontSee('REQ-OWN-PROGRESS')
            ->assertDontSee('REQ-PRIVATE-RESOLVED')
            ->assertSee('aria-label="Total tickets: 3"', false)
            ->assertSee('aria-label="Pending support tickets: 1"', false)
            ->assertSee('aria-label="In-progress support tickets: 1"', false);
    }

    public function test_employee_cannot_submit_an_unassigned_asset_by_posting_its_display_value(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->from(route('employee.request-assessment.create'))
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'Unassigned asset request',
                'affected_asset' => 'NIA-PRIVATE-010',
                'category' => 'hardware',
                'description' => 'This item is not assigned to my account.',
                'priority' => 'medium',
            ])
            ->assertRedirect(route('employee.request-assessment.create'))
            ->assertSessionHasErrors(['affected_item']);

        $this->assertDatabaseMissing('problem_requests', ['issue' => 'Unassigned asset request']);
    }

    public function test_admin_cannot_open_employee_portal_pages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        foreach ([
            route('employee.dashboard'),
            route('employee.computers.index'),
            route('employee.software.index'),
            route('employee.profile'),
            route('employee.request-assessment.create'),
        ] as $route) {
            $this->actingAs($admin)->get($route)->assertForbidden();
        }
    }

    public function test_guest_is_redirected_to_login_from_employee_inventory(): void
    {
        $this->get(route('employee.computers.index'))
            ->assertRedirect(route('login'));
    }
}
