<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\ProblemRequest;
use App\Models\Software;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $computerCount = Computer::query()->count();
        $computerStatusCounts = Computer::query()
            ->select('status')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->map(static fn (mixed $count): int => (int) $count);

        $computerStatuses = collect([
            'assigned' => 'Assigned',
            'available' => 'Available',
            'maintenance' => 'Under maintenance',
            'offline' => 'Offline',
        ])->map(fn (string $label, string $status): array => [
            'key' => $status,
            'label' => $label,
            'count' => (int) $computerStatusCounts->get($status, 0),
        ]);

        $computerStatusStops = [];
        $cumulativeStatusCount = 0;

        foreach ($computerStatuses as $status) {
            $cumulativeStatusCount += $status['count'];
            $computerStatusStops[$status['key']] = $computerCount > 0
                ? $cumulativeStatusCount / $computerCount * 100
                : 0;
        }

        $computerStatusChartLabel = $computerStatuses
            ->map(static fn (array $status): string => "{$status['count']} {$status['label']}")
            ->implode(', ');

        $computersByLocation = Computer::query()
            ->select('location')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('location')
            ->orderByDesc('total')
            ->orderBy('location')
            ->limit(5)
            ->get();
        $highestLocationCount = (int) $computersByLocation->max('total');
        $computersByLocation = $computersByLocation->map(
            fn (Computer $computer): array => [
                'name' => $computer->location,
                'count' => (int) $computer->total,
                'percentage' => $highestLocationCount > 0
                    ? (int) round($computer->total / $highestLocationCount * 100)
                    : 0,
            ],
        );

        $availableComputerCount = $computerStatusCounts->get('available', 0);
        $computersAddedThisMonth = Computer::query()
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();
        $openRequestCount = ProblemRequest::query()
            ->where('status', 'open')
            ->count();
        $urgentOpenRequestCount = ProblemRequest::query()
            ->where('status', 'open')
            ->where('priority', 'high')
            ->count();
        $employeeCount = User::query()
            ->where('role', 'employee')
            ->count();
        $softwareCount = Software::query()->count();
        $softwareInventory = Software::query()
            ->orderBy('name')
            ->limit(5)
            ->get(['id', 'name', 'version', 'publisher']);
        $recentProblemRequests = ProblemRequest::query()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get(['request_number', 'issue', 'requester', 'priority', 'status', 'created_at']);

        return view('admin.dashboard', compact(
            'computerCount',
            'computerStatuses',
            'computerStatusStops',
            'computerStatusChartLabel',
            'computersByLocation',
            'availableComputerCount',
            'computersAddedThisMonth',
            'openRequestCount',
            'urgentOpenRequestCount',
            'employeeCount',
            'softwareCount',
            'softwareInventory',
            'recentProblemRequests',
        ));
    }
}
