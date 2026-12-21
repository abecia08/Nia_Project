<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $assignedComputerCount = $user->computers()->count();
        $assignedSoftwareCount = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->count();
        $recentComputers = $user->computers()
            ->orderByDesc('assigned_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
        $recentSoftwareAssignments = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->with('software:id,name,version,license_type')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
        $recentRequests = $user->problemRequests()
            ->orderByDesc('reported_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();
        $requestCounts = $user->problemRequests()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');
        $pendingRequestCount = (int) ($requestCounts['open'] ?? 0);
        $inProgressRequestCount = (int) ($requestCounts['progress'] ?? 0);
        $resolvedRequestCount = (int) ($requestCounts['resolved'] ?? 0);
        $totalRequestCount = (int) $requestCounts->sum();
        $recentNotifications = $user->notifications()
            ->latest()
            ->limit(3)
            ->get();

        return view('employee.dashboard', compact(
            'recentRequests',
            'recentComputers',
            'recentSoftwareAssignments',
            'assignedComputerCount',
            'assignedSoftwareCount',
            'pendingRequestCount',
            'inProgressRequestCount',
            'resolvedRequestCount',
            'totalRequestCount',
            'recentNotifications',
        ));
    }
}
