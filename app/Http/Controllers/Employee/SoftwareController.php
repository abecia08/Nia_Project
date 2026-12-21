<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Software;
use App\Models\SoftwareLicenseAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SoftwareController extends Controller
{
    private const SOFTWARE_RELATIONS = [
        'software:id,name,version,publisher,category,license_type,activation_date,duration_months,renewal_date',
        'software.accounts:id,software_id,account_name,username',
        'computer:id,asset_id,manufacturer,model',
    ];

    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'license_type' => ['nullable', Rule::in(Software::LICENSE_TYPES)],
            'status' => ['nullable', Rule::in(['Active', 'Expiring Soon', 'Expired'])],
        ]);

        $assignedSoftwareCount = $user->softwareLicenseAssignments()->where('status', 'assigned')->count();
        $activeLicenseCount = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->whereHas('software', function (Builder $query): void {
                $this->applyLicenseStatusFilter($query, 'Active');
            })
            ->count();
        $expiringSoonCount = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->whereHas('software', function (Builder $query): void {
                $this->applyLicenseStatusFilter($query, 'Expiring Soon');
            })
            ->count();

        $assignmentsQuery = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->with(self::SOFTWARE_RELATIONS)
            ->whereHas('software', function (Builder $query) use ($filters): void {
                if (! empty($filters['license_type'])) {
                    $query->where('license_type', $filters['license_type']);
                }

                if (! empty($filters['search'])) {
                    $search = '%'.$filters['search'].'%';
                    $query->where(function (Builder $query) use ($search): void {
                        $query->where('name', 'like', $search)
                            ->orWhere('version', 'like', $search)
                            ->orWhere('publisher', 'like', $search);
                    });
                }

                if (! empty($filters['status'])) {
                    $this->applyLicenseStatusFilter($query, $filters['status']);
                }
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        $assignments = $assignmentsQuery->paginate(15)->withQueryString();
        $licenseTypes = Software::LICENSE_TYPES;
        $licenseStatuses = ['Active', 'Expiring Soon', 'Expired'];

        return view('employee.software.index', compact(
            'activeLicenseCount',
            'assignedSoftwareCount',
            'assignments',
            'expiringSoonCount',
            'filters',
            'licenseStatuses',
            'licenseTypes',
        ));
    }

    public function show(Request $request, SoftwareLicenseAssignment $assignment): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $assignment = $user->softwareLicenseAssignments()
            ->where('status', 'assigned')
            ->with(self::SOFTWARE_RELATIONS)
            ->findOrFail($assignment->getKey());

        return view('employee.software.show', compact('assignment'));
    }

    private function applyLicenseStatusFilter(Builder $query, string $status): void
    {
        $today = today()->toDateString();
        $expiringThrough = today()->addDays(30)->toDateString();

        if ($status === 'Active') {
            $query->where(function (Builder $query) use ($expiringThrough): void {
                $query->where('license_type', 'Perpetual')
                    ->orWhereNull('renewal_date')
                    ->orWhereDate('renewal_date', '>', $expiringThrough);
            });

            return;
        }

        $query->where('license_type', '!=', 'Perpetual');

        if ($status === 'Expiring Soon') {
            $query->whereDate('renewal_date', '>=', $today)
                ->whereDate('renewal_date', '<=', $expiringThrough);

            return;
        }

        $query->whereDate('renewal_date', '<', $today);
    }
}
