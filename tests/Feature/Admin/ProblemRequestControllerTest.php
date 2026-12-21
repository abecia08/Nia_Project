<?php

namespace Tests\Feature\Admin;

use App\Models\ProblemRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProblemRequestControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_updates_request_priority_status_and_technician(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);
        $problemRequest = ProblemRequest::factory()->create([
            'request_number' => 'REQ-1001',
            'requester' => 'Priya Patel',
            'user_id' => $employee->id,
            'priority' => 'low',
            'assigned_to' => 'Alex Morgan',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.problem-requests.update', $problemRequest), [
                'priority' => 'high',
                'status' => 'progress',
                'assigned_to' => 'Morgan Rivera',
                'requester' => 'Unexpected change',
                'reopen_request_number' => $problemRequest->request_number,
            ])
            ->assertRedirect(route('admin.problem-requests'))
            ->assertSessionHas('status', 'Problem request updated successfully.');

        $this->assertDatabaseHas('problem_requests', [
            'id' => $problemRequest->id,
            'priority' => 'high',
            'status' => 'progress',
            'assigned_to' => 'Morgan Rivera',
            'requester' => 'Priya Patel',
        ]);

        $notification = $employee->notifications()->first();

        $this->assertNotNull($notification);
        $this->assertSame('REQ-1001', $notification->data['request_number']);
        $this->assertSame('progress', $notification->data['status']);
        $this->assertSame('Request REQ-1001 is now In progress.', $notification->data['message']);
        $this->assertNull($notification->read_at);
    }

    public function test_admin_does_not_notify_when_request_status_is_unchanged(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);
        $problemRequest = ProblemRequest::factory()->create([
            'user_id' => $employee->id,
            'priority' => 'low',
            'status' => 'open',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.problem-requests.update', $problemRequest), [
                'priority' => 'high',
                'status' => 'open',
                'assigned_to' => 'Alex Morgan',
            ])
            ->assertRedirect(route('admin.problem-requests'));

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_guest_is_redirected_to_login_when_updating_a_request(): void
    {
        $problemRequest = ProblemRequest::factory()->create();

        $this->patch(route('admin.problem-requests.update', $problemRequest), [
            'priority' => 'high',
            'status' => 'open',
            'assigned_to' => 'Alex Morgan',
        ])->assertRedirect(route('login'));
    }

    public function test_employee_is_forbidden_from_updating_a_request(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $problemRequest = ProblemRequest::factory()->create();

        $this->actingAs($employee)
            ->patch(route('admin.problem-requests.update', $problemRequest), [
                'priority' => 'high',
                'status' => 'open',
                'assigned_to' => 'Alex Morgan',
            ])
            ->assertForbidden();
    }

    public function test_admin_can_archive_a_problem_request_without_deleting_it_or_its_attachment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $attachmentPath = 'problem-requests/request-to-archive.txt';
        Storage::disk($disk)->put($attachmentPath, 'Attachment contents.');
        $problemRequest = ProblemRequest::factory()->create([
            'request_number' => 'REQ-ARCHIVE-1001',
            'attachment_path' => $attachmentPath,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.problem-requests.archive', $problemRequest))
            ->assertRedirect(route('admin.problem-requests'))
            ->assertSessionHas('status', 'Problem request archived successfully.');

        $this->assertModelExists($problemRequest);
        $this->assertNotNull($problemRequest->fresh()->archived_at);
        Storage::disk($disk)->assertExists($attachmentPath);
    }

    public function test_admin_can_restore_an_archived_problem_request(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $problemRequest = ProblemRequest::factory()->create();
        $problemRequest->delete();

        $this->actingAs($admin)
            ->patch(route('admin.problem-requests.restore', $problemRequest))
            ->assertRedirect(route('admin.archive'))
            ->assertSessionHas('status', 'Problem request restored successfully.');

        $this->assertNull($problemRequest->fresh()->archived_at);
        $this->assertModelExists($problemRequest);
    }

    public function test_archived_requests_are_hidden_from_the_active_list_and_visible_in_the_archive(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        ProblemRequest::factory()->create(['request_number' => 'REQ-ACTIVE-1001']);
        $archivedRequest = ProblemRequest::factory()->create(['request_number' => 'REQ-ARCHIVED-1001']);
        $archivedRequest->delete();

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee('REQ-ACTIVE-1001')
            ->assertDontSee('REQ-ARCHIVED-1001');

        $this->actingAs($admin)
            ->get(route('admin.problem-requests', ['archived' => 1]))
            ->assertOk()
            ->assertSee('Archived requests')
            ->assertSee('Back to active requests')
            ->assertSee('REQ-ARCHIVED-1001')
            ->assertDontSee('REQ-ACTIVE-1001');
    }

    public function test_employee_cannot_archive_or_restore_problem_requests(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $activeRequest = ProblemRequest::factory()->create();
        $archivedRequest = ProblemRequest::factory()->create();
        $archivedRequest->delete();

        $this->actingAs($employee)
            ->delete(route('admin.problem-requests.archive', $activeRequest))
            ->assertForbidden();

        $this->actingAs($employee)
            ->patch(route('admin.problem-requests.restore', $archivedRequest))
            ->assertForbidden();

        $this->assertModelExists($activeRequest);
        $this->assertNull($activeRequest->fresh()->archived_at);
        $this->assertModelExists($archivedRequest);
        $this->assertNotNull($archivedRequest->fresh()->archived_at);
    }

    public function test_admin_sees_archive_action_without_a_redundant_archive_link(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-ACTIONS-1001',
            'issue' => 'Cannot connect to VPN',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee('View request REQ-ACTIONS-1001')
            ->assertSee('Archive request REQ-ACTIONS-1001')
            ->assertDontSee('Archived requests (0)')
            ->assertSee('id="delete-confirmation-modal"', false)
            ->assertSee('this item')
            ->assertSee('Archive this request? You can restore it later from Archived requests.')
            ->assertDontSee('Manage</span>', false);
    }

    public function test_admin_sees_correct_initial_request_count_and_page_controls(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        ProblemRequest::factory()->count(5)->create();

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee('Showing 1–5 of 5 requests')
            ->assertSee('<button class="active" type="button" aria-current="page" aria-label="Page 1">1</button>', false)
            ->assertDontSee('<button type="button" disabled>2</button>', false)
            ->assertDontSee('<button type="button" disabled>3</button>', false);
    }

    public function test_admin_problem_request_page_has_feedback_for_reusable_settings_modal(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSeeInOrder([
                'id="settings-modal"',
                'data-modal-form',
                'data-modal-feedback',
                'Employee ID and role can’t be changed here.',
            ], false);
    }

    public function test_admin_can_send_an_in_app_message_to_an_employee(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create([
            'name' => 'Maya Santos',
            'role' => 'employee',
        ]);
        $otherEmployee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($admin)
            ->post(route('admin.problem-requests.message'), [
                'recipient_id' => $employee->id,
                'subject' => 'Scheduled maintenance',
                'message' => 'Please save your work before 5 PM.',
            ])
            ->assertRedirect(route('admin.problem-requests'))
            ->assertSessionHas('status', 'Message sent to Maya Santos.');

        $notification = $employee->notifications()->sole();
        $this->assertSame('Scheduled maintenance', $notification->data['title']);
        $this->assertSame('Please save your work before 5 PM.', $notification->data['message']);
        $this->assertSame('admin_message', $notification->data['type']);
        $this->assertDatabaseCount('notifications', 1);
        $this->assertSame(0, $otherEmployee->notifications()->count());

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Scheduled maintenance')
            ->assertSee('Please save your work before 5 PM.');
    }

    public function test_admin_message_form_lists_employees_and_has_send_message_button(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        User::factory()->create([
            'name' => 'Maya Santos',
            'email' => 'maya@example.test',
            'role' => 'employee',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee('Send message')
            ->assertSee('id="admin-message-modal"', false)
            ->assertSee('name="recipient_id"', false)
            ->assertSee('Maya Santos · maya@example.test');
    }

    public function test_admin_cannot_send_a_message_to_another_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $otherAdmin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->from(route('admin.problem-requests'))
            ->post(route('admin.problem-requests.message'), [
                'recipient_id' => $otherAdmin->id,
                'subject' => 'Notice',
                'message' => 'Admin-only message.',
            ])
            ->assertRedirect(route('admin.problem-requests'))
            ->assertSessionHasErrors('recipient_id');

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_employee_cannot_send_admin_messages(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $recipient = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->post(route('admin.problem-requests.message'), [
                'recipient_id' => $recipient->id,
                'subject' => 'Notice',
                'message' => 'This should be forbidden.',
            ])
            ->assertForbidden();

        $this->assertDatabaseCount('notifications', 0);
    }

    public function test_invalid_priority_and_status_leave_request_unchanged(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $problemRequest = ProblemRequest::factory()->create([
            'priority' => 'low',
            'status' => 'open',
            'assigned_to' => 'Alex Morgan',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.problem-requests'))
            ->patch(route('admin.problem-requests.update', $problemRequest), [
                'priority' => 'urgent',
                'status' => 'finished',
                'assigned_to' => 'Alex Morgan',
            ])
            ->assertRedirect(route('admin.problem-requests'))
            ->assertSessionHasErrors([
                'priority' => 'The selected priority is invalid.',
                'status' => 'The selected status is invalid.',
            ]);

        $this->assertDatabaseHas('problem_requests', [
            'id' => $problemRequest->id,
            'priority' => 'low',
            'status' => 'open',
            'assigned_to' => 'Alex Morgan',
        ]);
    }

    public function test_admin_sees_escaped_request_details(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $problemRequest = ProblemRequest::factory()->create([
            'issue' => '<script>alert("x")</script>',
            'attachment_path' => 'problem-requests/request-attachment.pdf',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertDontSee('<script>', false)
            ->assertSee('&lt;script&gt;', false)
            ->assertSee('data-request-attachment="request-attachment.pdf"', false)
            ->assertSee('data-request-attachment-url="'.route('admin.problem-requests.attachment', $problemRequest).'"', false);
    }

    public function test_admin_can_download_a_request_attachment(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $attachmentPath = 'problem-requests/request-attachment.txt';
        Storage::disk($disk)->put($attachmentPath, 'VPN diagnostic log.');
        $problemRequest = ProblemRequest::factory()->create([
            'attachment_path' => $attachmentPath,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.problem-requests.attachment', $problemRequest))
            ->assertDownload('request-attachment.txt');
    }

    public function test_employee_cannot_download_a_request_attachment(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $problemRequest = ProblemRequest::factory()->create([
            'attachment_path' => 'problem-requests/private-attachment.pdf',
        ]);

        $this->actingAs($employee)
            ->get(route('admin.problem-requests.attachment', $problemRequest))
            ->assertForbidden();
    }
}
