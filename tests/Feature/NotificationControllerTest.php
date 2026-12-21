<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\RequestStatusUpdated;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_can_view_and_mark_their_notification_as_read(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $employee->notify(new RequestStatusUpdated('REQ-2001', 'progress'));
        $otherEmployee->notify(new RequestStatusUpdated('REQ-2002', 'resolved'));
        $notification = $employee->notifications()->firstOrFail();

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Notifications, 1 unread')
            ->assertSee('Request REQ-2001 is now In progress.')
            ->assertDontSee('Request REQ-2002 is now Resolved.')
            ->assertSee('href="'.route('notifications.index').'"', false);

        $this->actingAs($employee)
            ->from(route('employee.dashboard'))
            ->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('employee.dashboard'));

        $this->assertNotNull($employee->notifications()->findOrFail($notification->id)->read_at);

        $this->get(route('employee.dashboard'))
            ->assertOk()
            ->assertDontSee('Notifications, 1 unread');
    }

    public function test_notification_item_contains_its_details_and_modal_trigger(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $employee->notify(new RequestStatusUpdated('REQ-2005', 'progress'));

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('data-notification-open', false)
            ->assertSee('data-notification-title="Request status updated"', false)
            ->assertSee('data-notification-message="Request REQ-2005 is now In progress."', false)
            ->assertSee('id="notification-detail-modal"', false)
            ->assertSee('notification-detail-identity', false)
            ->assertSee('IT-AIMS update')
            ->assertSee('data-notification-detail-title', false)
            ->assertSee('data-notification-detail-message', false)
            ->assertSee('data-notification-detail-date', false);
    }

    public function test_notifications_page_only_lists_the_authenticated_users_notifications(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $employee->notify(new RequestStatusUpdated('REQ-2006', 'progress'));
        $otherEmployee->notify(new RequestStatusUpdated('REQ-2007', 'resolved'));

        $this->actingAs($employee)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Request REQ-2006 is now In progress.')
            ->assertDontSee('Request REQ-2007 is now Resolved.');
    }

    public function test_employee_cannot_mark_another_users_notification_as_read(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $otherEmployee->notify(new RequestStatusUpdated('REQ-2002', 'resolved'));
        $notification = $otherEmployee->notifications()->firstOrFail();

        $this->actingAs($employee)
            ->post(route('notifications.read', $notification->id))
            ->assertNotFound();

        $this->assertNull($otherEmployee->notifications()->findOrFail($notification->id)->read_at);
    }

    public function test_marking_all_notifications_as_read_only_updates_the_authenticated_users(): void
    {
        $employee = User::factory()->create(['role' => 'employee']);
        $otherEmployee = User::factory()->create(['role' => 'employee']);
        $employee->notify(new RequestStatusUpdated('REQ-2003', 'open'));
        $otherEmployee->notify(new RequestStatusUpdated('REQ-2004', 'open'));
        $employeeNotification = $employee->notifications()->firstOrFail();
        $otherNotification = $otherEmployee->notifications()->firstOrFail();

        $this->actingAs($employee)
            ->from(route('employee.dashboard'))
            ->post(route('notifications.read-all'))
            ->assertRedirect(route('employee.dashboard'));

        $this->assertNotNull($employee->notifications()->findOrFail($employeeNotification->id)->read_at);
        $this->assertNull($otherEmployee->notifications()->findOrFail($otherNotification->id)->read_at);
    }

    public function test_guest_is_redirected_to_login_when_marking_notifications_as_read(): void
    {
        $this->post(route('notifications.read-all'))
            ->assertRedirect(route('login'));

        $this->get(route('notifications.index'))
            ->assertRedirect(route('login'));
    }
}
