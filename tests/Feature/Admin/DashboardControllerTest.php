<?php

namespace Tests\Feature\Admin;

use App\Models\Computer;
use App\Models\ProblemRequest;
use App\Models\Software;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_reflects_saved_inventory_and_requests(): void
    {
        $this->travelTo(now()->startOfMonth()->addDays(2));

        $admin = User::factory()->create(['role' => 'admin']);
        $employee = User::factory()->create(['role' => 'employee']);
        User::factory()->create(['role' => 'employee']);

        Computer::factory()->create([
            'status' => 'assigned',
            'location' => 'Head office',
            'user_id' => $employee->id,
        ]);
        $this->actingAs($admin)
            ->post(route('admin.computers.store'), [
                'asset_id' => 'IT-DASH-NEW',
                'serial_number' => 'SN-DASH-NEW',
                'manufacturer' => 'Dell',
                'model' => 'Dashboard test device',
                'location' => 'Head office',
                'status' => 'available',
            ])
            ->assertRedirect(route('admin.computers'));
        Computer::factory()->create([
            'status' => 'maintenance',
            'location' => 'HQ · IT storage',
            'created_at' => now()->subMonth(),
        ]);
        Computer::factory()->create([
            'status' => 'offline',
            'location' => 'Branch office',
        ]);
        Software::factory()->create([
            'name' => 'Google Chrome',
            'version' => '138.0',
            'publisher' => 'Google',
        ]);

        ProblemRequest::factory()->create([
            'request_number' => 'REQ-DASH-OPEN',
            'issue' => 'Printer needs repair',
            'requester' => 'Jamie Employee',
            'priority' => 'high',
            'status' => 'open',
            'created_at' => now(),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-DASH-PROGRESS',
            'priority' => 'high',
            'status' => 'progress',
            'created_at' => now()->subMinutes(1),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-DASH-RESOLVED',
            'status' => 'resolved',
            'created_at' => now()->subMinutes(2),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-DASH-OPEN-2',
            'status' => 'open',
            'created_at' => now()->subMinutes(3),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-DASH-PROGRESS-2',
            'status' => 'progress',
            'created_at' => now()->subMinutes(4),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-DASH-OLD',
            'status' => 'resolved',
            'created_at' => now()->subDays(10),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk()
            ->assertViewHas('computerCount', 4)
            ->assertViewHas('availableComputerCount', 1)
            ->assertViewHas('computersAddedThisMonth', 3)
            ->assertViewHas('openRequestCount', 2)
            ->assertViewHas('urgentOpenRequestCount', 1)
            ->assertViewHas('employeeCount', 2)
            ->assertViewHas('softwareCount', 1)
            ->assertSee('4 computers: 1 Assigned, 1 Available, 1 Under maintenance, 1 Offline', false)
            ->assertSee('Computers by location')
            ->assertSee('<span>Head office</span><strong>2</strong>', false)
            ->assertSee('Google Chrome')
            ->assertSee('138.0')
            ->assertSee('REQ-DASH-OPEN · Printer needs repair')
            ->assertDontSee('REQ-DASH-OLD');
    }

    public function test_admin_dashboard_handles_empty_inventory_and_requests(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('computerCount', 0)
            ->assertViewHas('softwareCount', 0)
            ->assertSee('status-donut is-empty', false)
            ->assertSee('No computers have been added yet.')
            ->assertSee('No software titles have been added yet.')
            ->assertSee('No problem requests have been recorded yet.');
    }
}
