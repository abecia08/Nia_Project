<?php

namespace Tests\Feature\Employee;

use App\Models\ProblemRequest;
use App\Models\User;
use App\Notifications\RequestStatusUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssessmentRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_dashboard_shows_only_employee_navigation(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Welcome back')
            ->assertSee('aria-label="IT-AIMS home"', false)
            ->assertSee('Dashboard')
            ->assertSee('My Computer')
            ->assertSee('My Software')
            ->assertSee('IT Support / Problem Request')
            ->assertSee('My Profile')
            ->assertSee(route('employee.profile'))
            ->assertDontSee('aria-label="My Profile"', false)
            ->assertSee('Sign out')
            ->assertDontSee('Logout')
            ->assertSee('My requests')
            ->assertSee('No requests yet')
            ->assertSee('Updates about your requests will appear here.')
            ->assertDontSee('Computer management')
            ->assertDontSee('User management')
            ->assertDontSee('Help &amp; resources');
    }

    public function test_employee_dashboard_shows_only_the_current_employees_recent_requests(): void
    {
        $employee = User::factory()->create([
            'name' => 'Alex Rivera',
            'role' => 'employee',
        ]);
        $otherEmployee = User::factory()->create([
            'name' => 'Alex Rivera',
            'role' => 'employee',
        ]);

        $employee->problemRequests()->create([
            'request_number' => 'REQ-EMPLOYEE-OPEN',
            'issue' => 'VPN connection unavailable',
            'affected_asset' => 'NIA-LT-042',
            'requester' => $employee->name,
            'category' => 'network',
            'description' => 'The VPN will not connect.',
            'priority' => 'high',
            'status' => 'open',
            'reported_at' => now()->toDateString(),
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-EMPLOYEE-PROGRESS',
            'issue' => 'Email application not syncing',
            'affected_asset' => 'Outlook',
            'requester' => $employee->name,
            'category' => 'software',
            'description' => 'The inbox is not refreshing.',
            'priority' => 'medium',
            'status' => 'progress',
            'reported_at' => now()->toDateString(),
        ]);
        $employee->problemRequests()->create([
            'request_number' => 'REQ-EMPLOYEE-RESOLVED',
            'issue' => 'Printer driver reinstalled',
            'affected_asset' => 'Office printer',
            'requester' => $employee->name,
            'category' => 'software',
            'description' => 'The printer driver was reinstalled.',
            'priority' => 'low',
            'status' => 'resolved',
            'reported_at' => now()->toDateString(),
        ]);
        $otherEmployee->problemRequests()->create([
            'request_number' => 'REQ-OTHER-EMPLOYEE',
            'issue' => 'Private request from another employee',
            'affected_asset' => 'NIA-LT-099',
            'requester' => $otherEmployee->name,
            'category' => 'hardware',
            'description' => 'Private request details.',
            'priority' => 'low',
            'status' => 'open',
            'reported_at' => now()->toDateString(),
        ]);
        $employee->notify(new RequestStatusUpdated('REQ-EMPLOYEE-PROGRESS', 'progress'));

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('1 pending')
            ->assertSee('aria-label="Total assigned IT assets: 0"', false)
            ->assertSee('aria-label="Total assigned software: 0"', false)
            ->assertSee('aria-label="Pending support requests: 1"', false)
            ->assertSee('aria-label="Completed support requests: 1"', false)
            ->assertSee('REQ-EMPLOYEE-OPEN')
            ->assertSee('REQ-EMPLOYEE-PROGRESS')
            ->assertSee('REQ-EMPLOYEE-RESOLVED')
            ->assertSee('aria-label="View request REQ-EMPLOYEE-OPEN"', false)
            ->assertSee('id="employee-request-view-modal"', false)
            ->assertSee('data-request-issue="VPN connection unavailable"', false)
            ->assertSee('data-employee-request-detail="description"', false)
            ->assertSee('Pending')
            ->assertSee('In progress')
            ->assertSee('Request status updated')
            ->assertSee('Request REQ-EMPLOYEE-PROGRESS is now In progress.')
            ->assertDontSee('REQ-OTHER-EMPLOYEE')
            ->assertDontSee('Private request from another employee');
    }

    public function test_guest_is_redirected_to_login_from_assessment_form(): void
    {
        $this->get(route('employee.request-assessment.create'))
            ->assertRedirect(route('login'));
    }

    public function test_guest_cannot_submit_an_assessment_request(): void
    {
        $this->post(route('employee.request-assessment.store'), [
            'issue' => 'VPN connection problem',
            'affected_asset' => 'NIA-LT-042',
            'category' => 'network',
            'description' => 'The VPN client disconnects whenever I sign in.',
            'priority' => 'medium',
        ])->assertRedirect(route('login'));

        $this->assertDatabaseCount('problem_requests', 0);
    }

    public function test_admin_is_forbidden_from_employee_assessment_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('employee.request-assessment.create'))
            ->assertForbidden();
    }

    public function test_admin_cannot_submit_an_employee_assessment_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'VPN connection problem',
                'affected_asset' => 'NIA-LT-042',
                'category' => 'network',
                'description' => 'The VPN client disconnects whenever I sign in.',
                'priority' => 'medium',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('problem_requests', 0);
    }

    public function test_employee_can_view_assessment_form(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->get(route('employee.request-assessment.create'))
            ->assertOk()
            ->assertSee('IT Support / Problem Request')
            ->assertSee('data-modal-open="employee-it-ticket-modal"', false)
            ->assertSee('Need Help?')
            ->assertSee('Submit an IT Support Request')
            ->assertSee('New IT Service Ticket')
            ->assertSee('id="employee-it-ticket-modal"', false)
            ->assertSee('IT Service Ticket')
            ->assertSee('Client Name')
            ->assertSee('Official Email')
            ->assertSee('Affected computer, software, or service')
            ->assertSee('name="affected_item"', false)
            ->assertSee('name="other_affected_asset"', false)
            ->assertSee('Problem category')
            ->assertSee('Problem / Request')
            ->assertSee('Effect on work')
            ->assertSee('Reported / Request details')
            ->assertSee('Supporting file')
            ->assertSee('Service Details')
            ->assertSee('name="issue"', false)
            ->assertSee('name="description"', false)
            ->assertSee('name="priority"', false)
            ->assertSee('name="attachment"', false);
    }

    public function test_employee_can_submit_an_assessment_request(): void
    {
        $employee = User::factory()->create([
            'name' => 'Maya Santos',
            'role' => 'employee',
        ]);
        $admin = User::factory()->create([
            'name' => 'Admin Reviewer',
            'role' => 'admin',
        ]);
        $disk = config('filesystems.default');
        Storage::fake($disk);

        $response = $this->actingAs($employee)
            ->followingRedirects()
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'Laptop cannot connect to VPN',
                'affected_item' => 'other',
                'other_affected_asset' => 'NIA-LT-042',
                'category' => 'network',
                'description' => 'The VPN client disconnects whenever I sign in.',
                'priority' => 'high',
                'attachment' => UploadedFile::fake()->createWithContent('vpn-log.txt', 'VPN diagnostic log.'),
                'requester' => 'Someone else',
                'status' => 'resolved',
                'assigned_to' => 'Unauthorized technician',
            ]);

        $problemRequest = ProblemRequest::query()->sole();

        $response
            ->assertOk()
            ->assertSee('alert-toast-success', false)
            ->assertSee('role="status"', false)
            ->assertSee("Assessment request {$problemRequest->request_number} was submitted to IT.")
            ->assertSee('Problem request received')
            ->assertSee("Your problem request {$problemRequest->request_number} was received by IT.");

        $this->assertDatabaseHas('problem_requests', [
            'id' => $problemRequest->id,
            'requester' => 'Maya Santos',
            'issue' => 'Laptop cannot connect to VPN',
            'affected_asset' => 'NIA-LT-042',
            'ticket_equipment_type' => 'Other device or service',
            'category' => 'network',
            'priority' => 'high',
            'status' => 'open',
            'assigned_to' => null,
        ]);
        $this->assertNotNull($problemRequest->attachment_path);
        Storage::disk($disk)->assertExists($problemRequest->attachment_path);
        $this->assertMatchesRegularExpression('/^REQ-[0-9A-HJKMNP-TV-Z]{26}$/', $problemRequest->request_number);

        $adminNotification = $admin->notifications()->sole();
        $this->assertSame('New employee request received', $adminNotification->data['title']);
        $this->assertSame($problemRequest->request_number, $adminNotification->data['request_number']);
        $this->assertSame(
            "Maya Santos submitted {$problemRequest->request_number}: Laptop cannot connect to VPN",
            $adminNotification->data['message'],
        );

        $employeeNotification = $employee->notifications()->sole();
        $this->assertSame('Problem request received', $employeeNotification->data['title']);
        $this->assertSame(
            "Your problem request {$problemRequest->request_number} was received by IT.",
            $employeeNotification->data['message'],
        );
        $this->assertSame('problem_request_submitted', $employeeNotification->data['type']);
        $this->assertDatabaseCount('notifications', 2);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee($problemRequest->request_number)
            ->assertSee('Laptop cannot connect to VPN')
            ->assertSee("Maya Santos submitted {$problemRequest->request_number}");
    }

    public function test_invalid_assessment_request_is_not_saved(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->from(route('employee.request-assessment.create'))
            ->followingRedirects()
            ->post(route('employee.request-assessment.store'), [
                'issue' => '',
                'affected_item' => 'other',
                'other_affected_asset' => 'NIA-LT-042',
                'category' => 'invalid',
                'description' => 'A problem description.',
                'priority' => 'urgent',
            ])
            ->assertOk()
            ->assertSee('aria-describedby="issue-help issue-error"', false)
            ->assertSee('aria-describedby="priority-help priority-error"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('The issue field is required.')
            ->assertSee('The selected category is invalid.')
            ->assertSee('The selected priority is invalid.')
            ->assertSee('data-open-on-load="true"', false);

        $this->assertDatabaseCount('problem_requests', 0);
    }

    public function test_other_affected_item_requires_a_description(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->from(route('employee.request-assessment.create'))
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'Shared printer problem',
                'affected_item' => 'other',
                'category' => 'hardware',
                'description' => 'The printer is not responding.',
                'priority' => 'medium',
            ])
            ->assertRedirect(route('employee.request-assessment.create'))
            ->assertSessionHasErrors(['other_affected_asset']);

        $this->assertDatabaseCount('problem_requests', 0);
    }

    public function test_employee_cannot_upload_an_unsupported_attachment_type(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        Storage::fake(config('filesystems.default'));

        $this->actingAs($employee)
            ->from(route('employee.request-assessment.create'))
            ->post(route('employee.request-assessment.store'), [
                'issue' => 'VPN connection problem',
                'affected_item' => 'other',
                'other_affected_asset' => 'NIA-LT-042',
                'category' => 'network',
                'description' => 'The VPN client disconnects whenever I sign in.',
                'priority' => 'medium',
                'attachment' => UploadedFile::fake()->create('unsafe.exe', 10, 'application/x-msdownload'),
            ])
            ->assertRedirect(route('employee.request-assessment.create'))
            ->assertSessionHasErrors(['attachment']);

        $this->assertDatabaseCount('problem_requests', 0);
    }
}
