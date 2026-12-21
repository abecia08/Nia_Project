<?php

namespace Tests\Feature\Admin;

use App\Models\Computer;
use App\Models\ProblemRequest;
use App\Models\Software;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_metrics_are_calculated_from_saved_records(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-REPORT-1',
            'role' => 'admin',
        ]);
        Computer::factory()->create([
            'asset_id' => 'IT-REPORT-1',
            'status' => 'assigned',
        ]);
        Computer::factory()->create([
            'asset_id' => 'IT-REPORT-2',
            'status' => 'available',
        ]);
        Software::factory()->create([
            'name' => 'Licensed App',
            'license_type' => 'Perpetual',
            'license_count' => 8,
            'seats_used' => 4,
            'renewal_date' => null,
        ]);
        Software::factory()->create([
            'name' => 'Free Tool',
            'license_type' => 'Freeware',
            'license_count' => null,
            'seats_used' => 0,
            'renewal_date' => null,
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-REPORT-1',
            'status' => 'resolved',
            'reported_at' => today()->toDateString(),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-REPORT-2',
            'status' => 'open',
            'priority' => 'high',
            'reported_at' => today()->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports'))
            ->assertOk()
            ->assertSee('50%')
            ->assertSee('1 of 2 assigned')
            ->assertSee('4 of 8 seats used')
            ->assertSee('1 of 2 last 30 days')
            ->assertSee('2 requests in last 30 days')
            ->assertSee('1 high priority');
    }

    public function test_request_report_period_filters_saved_requests(): void
    {
        $admin = User::factory()->create([
            'employee_number' => 'ADMIN-REPORT-2',
            'role' => 'admin',
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-REPORT-RECENT',
            'status' => 'open',
            'reported_at' => today()->subDays(5)->toDateString(),
        ]);
        ProblemRequest::factory()->create([
            'request_number' => 'REQ-REPORT-OLD',
            'status' => 'resolved',
            'reported_at' => today()->subDays(45)->toDateString(),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => 30]))
            ->assertOk()
            ->assertSee('1 requests in last 30 days')
            ->assertSee('value="30" selected', false);

        $this->get(route('admin.reports', ['period' => 0]))
            ->assertOk()
            ->assertSee('2 requests in all time');
    }
}
