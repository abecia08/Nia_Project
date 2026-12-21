<?php

namespace Tests\Feature\Admin;

use App\Models\Computer;
use App\Models\ProblemRequest;
use App\Models\Software;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArchiveControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_archived_records_from_all_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $archivedUser = User::factory()->create(['name' => 'Archived Employee']);
        $activeUser = User::factory()->create(['name' => 'Active Employee']);
        $archivedComputer = Computer::factory()->create(['asset_id' => 'IT-ARCHIVED-1']);
        $activeComputer = Computer::factory()->create(['asset_id' => 'IT-ACTIVE-1']);
        $archivedSoftware = Software::factory()->create(['name' => 'Archived Software']);
        $activeSoftware = Software::factory()->create(['name' => 'Active Software']);
        $archivedRequest = ProblemRequest::factory()->create(['request_number' => 'REQ-ARCHIVED-1']);
        $activeRequest = ProblemRequest::factory()->create(['request_number' => 'REQ-ACTIVE-1']);

        $archivedUser->delete();
        $archivedComputer->delete();
        $archivedSoftware->delete();
        $archivedRequest->delete();

        $this->actingAs($admin)
            ->get(route('admin.archive'))
            ->assertOk()
            ->assertSee('Archive')
            ->assertSee('Archived Employee')
            ->assertSee('IT-ARCHIVED-1')
            ->assertSee('Archived Software')
            ->assertSee('REQ-ARCHIVED-1')
            ->assertSee(route('admin.users.restore', $archivedUser))
            ->assertSee(route('admin.computers.restore', $archivedComputer))
            ->assertSee(route('admin.software.restore', $archivedSoftware))
            ->assertSee(route('admin.problem-requests.restore', $archivedRequest))
            ->assertSee(route('admin.archive.users.destroy', $archivedUser))
            ->assertSee(route('admin.archive.computers.destroy', $archivedComputer))
            ->assertSee(route('admin.archive.software.destroy', $archivedSoftware))
            ->assertSee(route('admin.archive.problem-requests.destroy', $archivedRequest))
            ->assertSee('aria-label="Permanently delete user Archived Employee"', false)
            ->assertSee('href="'.route('admin.archive').'"', false)
            ->assertDontSee('Active Employee')
            ->assertDontSee('IT-ACTIVE-1')
            ->assertDontSee('Active Software')
            ->assertDontSee('REQ-ACTIVE-1');

        $this->get(route('admin.users'))
            ->assertOk()
            ->assertSee('Active Employee')
            ->assertDontSee('Archived Employee');
        $this->get(route('admin.computers'))
            ->assertOk()
            ->assertSee('IT-ACTIVE-1')
            ->assertDontSee('IT-ARCHIVED-1');
        $this->get(route('admin.software'))
            ->assertOk()
            ->assertSee('Active Software')
            ->assertDontSee('Archived Software');
        $this->get(route('admin.problem-requests'))
            ->assertOk()
            ->assertSee('REQ-ACTIVE-1')
            ->assertDontSee('REQ-ARCHIVED-1');
    }

    public function test_admin_can_restore_archived_records_from_all_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $computer = Computer::factory()->create();
        $software = Software::factory()->create();
        $problemRequest = ProblemRequest::factory()->create();
        $user->delete();
        $computer->delete();
        $software->delete();
        $problemRequest->delete();

        $this->actingAs($admin)
            ->patch(route('admin.users.restore', $user))
            ->assertRedirect(route('admin.archive'));
        $this->patch(route('admin.computers.restore', $computer))
            ->assertRedirect(route('admin.archive'));
        $this->patch(route('admin.software.restore', $software))
            ->assertRedirect(route('admin.archive'));
        $this->patch(route('admin.problem-requests.restore', $problemRequest))
            ->assertRedirect(route('admin.archive'));

        $this->assertFalse($user->fresh()->trashed());
        $this->assertFalse($computer->fresh()->trashed());
        $this->assertFalse($software->fresh()->trashed());
        $this->assertFalse($problemRequest->fresh()->trashed());
    }

    public function test_admin_can_permanently_delete_archived_records_from_all_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $computer = Computer::factory()->create();
        $software = Software::factory()->create();
        $disk = config('filesystems.default');
        Storage::fake($disk);
        $attachmentPath = 'problem-requests/request-to-delete.txt';
        Storage::disk($disk)->put($attachmentPath, 'Attachment contents.');
        $problemRequest = ProblemRequest::factory()->create(['attachment_path' => $attachmentPath]);
        $user->delete();
        $computer->delete();
        $software->delete();
        $problemRequest->delete();

        $this->actingAs($admin)
            ->delete(route('admin.archive.users.destroy', $user))
            ->assertRedirect(route('admin.archive'));
        $this->delete(route('admin.archive.computers.destroy', $computer))
            ->assertRedirect(route('admin.archive'));
        $this->delete(route('admin.archive.software.destroy', $software))
            ->assertRedirect(route('admin.archive'));
        $this->delete(route('admin.archive.problem-requests.destroy', $problemRequest))
            ->assertRedirect(route('admin.archive'));

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('computers', ['id' => $computer->id]);
        $this->assertDatabaseMissing('software', ['id' => $software->id]);
        $this->assertDatabaseMissing('problem_requests', ['id' => $problemRequest->id]);
        $this->assertFalse(Storage::disk($disk)->exists($attachmentPath));
    }

    public function test_admin_cannot_permanently_delete_active_records(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $computer = Computer::factory()->create();
        $software = Software::factory()->create();
        $problemRequest = ProblemRequest::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.archive.users.destroy', $user))
            ->assertNotFound();
        $this->delete(route('admin.archive.computers.destroy', $computer))
            ->assertNotFound();
        $this->delete(route('admin.archive.software.destroy', $software))
            ->assertNotFound();
        $this->delete(route('admin.archive.problem-requests.destroy', $problemRequest))
            ->assertNotFound();

        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertDatabaseHas('computers', ['id' => $computer->id]);
        $this->assertDatabaseHas('software', ['id' => $software->id]);
        $this->assertDatabaseHas('problem_requests', ['id' => $problemRequest->id]);
    }

    public function test_employee_cannot_permanently_delete_archived_records(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $user = User::factory()->create();
        $computer = Computer::factory()->create();
        $software = Software::factory()->create();
        $problemRequest = ProblemRequest::factory()->create();
        $user->delete();
        $computer->delete();
        $software->delete();
        $problemRequest->delete();

        $this->actingAs($employee)
            ->delete(route('admin.archive.users.destroy', $user))
            ->assertForbidden();
        $this->delete(route('admin.archive.computers.destroy', $computer))
            ->assertForbidden();
        $this->delete(route('admin.archive.software.destroy', $software))
            ->assertForbidden();
        $this->delete(route('admin.archive.problem-requests.destroy', $problemRequest))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->assertDatabaseHas('computers', ['id' => $computer->id]);
        $this->assertDatabaseHas('software', ['id' => $software->id]);
        $this->assertDatabaseHas('problem_requests', ['id' => $problemRequest->id]);
    }

    public function test_employee_cannot_view_the_archive(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);

        $this->actingAs($employee)
            ->get(route('admin.archive'))
            ->assertForbidden();
    }

    public function test_employee_cannot_restore_archived_records(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $user = User::factory()->create();
        $computer = Computer::factory()->create();
        $software = Software::factory()->create();
        $problemRequest = ProblemRequest::factory()->create();
        $user->delete();
        $computer->delete();
        $software->delete();
        $problemRequest->delete();

        $this->actingAs($employee)
            ->patch(route('admin.users.restore', $user))
            ->assertForbidden();
        $this->patch(route('admin.computers.restore', $computer))
            ->assertForbidden();
        $this->patch(route('admin.software.restore', $software))
            ->assertForbidden();
        $this->patch(route('admin.problem-requests.restore', $problemRequest))
            ->assertForbidden();

        $this->assertTrue($user->fresh()->trashed());
        $this->assertTrue($computer->fresh()->trashed());
        $this->assertTrue($software->fresh()->trashed());
        $this->assertTrue($problemRequest->fresh()->trashed());
    }
}
