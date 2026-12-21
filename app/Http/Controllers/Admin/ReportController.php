<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\ProblemRequest;
use App\Models\Software;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    private const PERIODS = [
        30 => 'Last 30 days',
        90 => 'Last 90 days',
        180 => 'Last 6 months',
        365 => 'Last 12 months',
        0 => 'All time',
    ];

    public function index(Request $request): View
    {
        $requestedPeriod = $request->integer('period', 30);
        $period = array_key_exists($requestedPeriod, self::PERIODS) ? $requestedPeriod : 30;
        $periodStart = $period === 0 ? null : today()->subDays($period - 1);

        $computers = Computer::query()->get(['status', 'created_at']);
        $computerCount = $computers->count();
        $assignedComputerCount = $computers->where('status', 'assigned')->count();
        $computerUtilization = $computerCount > 0
            ? (int) round($assignedComputerCount / $computerCount * 100)
            : 0;

        $softwareTitles = Software::query()->get(['license_type', 'license_count', 'seats_used', 'renewal_date']);
        $activeLicensedSoftware = $softwareTitles->filter(
            fn (Software $software): bool => $software->license_type !== 'Freeware'
                && ($software->renewal_date === null || $software->renewal_date->greaterThanOrEqualTo(today())),
        );
        $licenseSeatCount = $activeLicensedSoftware->sum('license_count');
        $assignedLicenseSeatCount = $activeLicensedSoftware->sum('seats_used');
        $licenseUtilization = $licenseSeatCount > 0
            ? (int) round($assignedLicenseSeatCount / $licenseSeatCount * 100)
            : 0;

        $requests = ProblemRequest::query()
            ->when($periodStart !== null, fn ($query) => $query->whereDate('reported_at', '>=', $periodStart))
            ->get(['status', 'priority', 'reported_at']);
        $requestCount = $requests->count();
        $resolvedRequestCount = $requests->where('status', 'resolved')->count();
        $openRequestCount = $requests->where('status', 'open')->count();
        $highPriorityOpenCount = $requests
            ->where('status', 'open')
            ->where('priority', 'high')
            ->count();
        $resolvedPercentage = $requestCount > 0
            ? (int) round($resolvedRequestCount / $requestCount * 100)
            : 0;

        $requestPerformance = collect([
            ['label' => 'Resolved', 'status' => 'resolved', 'class' => 'resolved'],
            ['label' => 'In progress', 'status' => 'progress', 'class' => 'in-progress'],
            ['label' => 'Open', 'status' => 'open', 'class' => 'open'],
        ])->map(function (array $item) use ($requests, $requestCount): array {
            $count = $requests->where('status', $item['status'])->count();

            return [
                'label' => $item['label'],
                'count' => $count,
                'percentage' => $requestCount > 0 ? (int) round($count / $requestCount * 100) : 0,
                'class' => $item['class'],
            ];
        });

        $inventoryTrend = collect(range(0, 5))->map(function (int $offset) use ($computers): array {
            $month = now()->startOfMonth()->subMonths(5 - $offset);
            $monthEnd = $month->copy()->endOfMonth();
            $computerCountAtMonthEnd = $computers
                ->filter(fn (Computer $computer): bool => $computer->created_at !== null
                    && $computer->created_at->lessThanOrEqualTo($monthEnd))
                ->count();

            return [
                'month' => $month->format('M'),
                'count' => $computerCountAtMonthEnd,
            ];
        });
        $maximumInventoryCount = max(1, (int) $inventoryTrend->max('count'));
        $inventoryTrend = $inventoryTrend->map(function (array $item) use ($maximumInventoryCount): array {
            return [
                ...$item,
                'height' => $item['count'] > 0
                    ? max(4, (int) round($item['count'] / $maximumInventoryCount * 100))
                    : 0,
            ];
        });

        $availableReports = [
            ['title' => 'Asset inventory summary', 'description' => 'Complete computer register, assignments and status', 'formats' => 'CSV / PDF'],
            ['title' => 'Software license compliance', 'description' => 'License allocation, utilization and renewal dates', 'formats' => 'XLSX / PDF'],
            ['title' => 'IT service performance', 'description' => 'Request volume, priorities and resolution metrics', 'formats' => 'CSV / PDF'],
        ];
        $periodOptions = self::PERIODS;
        $periodLabel = self::PERIODS[$period];

        return view('admin.reports', compact(
            'computerCount',
            'assignedComputerCount',
            'computerUtilization',
            'licenseSeatCount',
            'assignedLicenseSeatCount',
            'licenseUtilization',
            'requestCount',
            'resolvedRequestCount',
            'resolvedPercentage',
            'openRequestCount',
            'highPriorityOpenCount',
            'requestPerformance',
            'inventoryTrend',
            'availableReports',
            'period',
            'periodOptions',
            'periodLabel',
        ));
    }
}
