<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\Software;
use App\Models\SoftwareLicenseAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SoftwareController extends Controller
{
    public function index(): View
    {
        $softwareTitles = Software::query()
            ->with(['targetComputer', 'licenseAssignments.user', 'licenseAssignments.computer', 'accounts'])
            ->orderBy('name')
            ->get();
        $computers = Computer::query()
            ->orderBy('asset_id')
            ->get(['id', 'asset_id', 'manufacturer', 'model']);
        $employees = User::query()
            ->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'employee_number']);
        $titleCount = $softwareTitles->count();
        $licensedTitleCount = $softwareTitles->where('license_type', '!=', 'Freeware')->count();
        $freewareTitleCount = $softwareTitles->where('license_type', 'Freeware')->count();
        $activeSoftware = $softwareTitles->filter(
            fn (Software $software): bool => $software->renewal_date === null
                || $software->renewal_date->greaterThanOrEqualTo(today()),
        );
        $activeLicenseCount = $activeSoftware->sum('license_count');
        $assignedLicenseCount = $softwareTitles->sum(fn (Software $software): int => $software->assignedSeatCount());
        $expiringCount = $softwareTitles->filter(
            fn (Software $software): bool => $software->renewal_date !== null
                && $software->renewal_date->between(today(), today()->addDays(30)),
        )->count();
        $publisherCount = $softwareTitles->pluck('publisher')->unique()->count();

        return view('admin.software', compact(
            'softwareTitles',
            'computers',
            'titleCount',
            'licensedTitleCount',
            'freewareTitleCount',
            'activeLicenseCount',
            'assignedLicenseCount',
            'expiringCount',
            'publisherCount',
            'employees',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'version' => ['nullable', 'string', 'max:80'],
            'publisher' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(Software::CATEGORIES)],
            'license_type' => ['required', Rule::in(Software::LICENSE_TYPES)],
            'product_key' => [
                Rule::requiredIf(in_array($request->input('license_type'), ['Subscription', 'Perpetual', 'Volume License'], true)),
                'nullable',
                'string',
                'max:255',
            ],
            'activation_date' => [
                Rule::requiredIf(in_array($request->input('license_type'), ['Subscription', 'Volume License'], true)),
                'nullable',
                'date',
            ],
            'duration' => [
                Rule::requiredIf(in_array($request->input('license_type'), ['Subscription', 'Volume License'], true)),
                'nullable',
                'integer',
                'min:1',
                Rule::when($request->input('duration_unit') === 'years', ['max:10'], ['max:120']),
            ],
            'duration_unit' => [
                Rule::requiredIf(in_array($request->input('license_type'), ['Subscription', 'Volume License'], true)),
                'nullable',
                Rule::in(['months', 'years']),
            ],
            'license_count' => [
                Rule::requiredIf($request->input('license_type') !== 'Freeware'),
                'nullable',
                'integer',
                'min:1',
                'max:100000',
            ],
            'seats_used' => [
                'nullable',
                'integer',
                'min:0',
                Rule::when($request->input('license_type') !== 'Freeware', ['lte:license_count']),
            ],
            'renewal_date' => [
                'nullable',
                'date',
            ],
            'target_computer_id' => [
                'nullable',
                'integer',
                Rule::exists('computers', 'id')->whereNull('archived_at'),
            ],
            'assignments' => ['nullable', 'array'],
            'assignments.*' => ['array:seat_number,user_id,license_email,license_password'],
            'assignments.*.seat_number' => ['required', 'integer', 'min:1'],
            'assignments.*.user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->whereNull('archived_at'),
            ],
            'assignments.*.license_email' => ['required', 'email', 'max:255'],
            'assignments.*.license_password' => ['required', 'string', 'max:1024'],
        ]);

        $validated['duration_months'] = $this->durationInMonths(
            $validated['duration'] ?? null,
            $validated['duration_unit'] ?? null,
        );
        unset($validated['duration'], $validated['duration_unit']);

        $renewalDate = null;
        if ($validated['license_type'] === 'Freeware') {
            $validated['license_count'] = null;
            $validated['seats_used'] = 0;
            $validated['renewal_date'] = null;
            $validated['activation_date'] = null;
            $validated['duration_months'] = null;
        } elseif ($validated['license_type'] === 'Perpetual') {
            $validated['renewal_date'] = null;
            $validated['duration_months'] = null;
        } else {
            $renewalDate = Carbon::parse($validated['activation_date'])->addMonths((int) $validated['duration_months']);
            $validated['renewal_date'] = $renewalDate->toDateString();
        }

        $assignments = $validated['assignments'] ?? [];
        unset($validated['assignments']);

        if (count($assignments) > (int) ($validated['license_count'] ?? 0) && $validated['license_type'] !== 'Freeware') {
            return back()->withInput()->withErrors(['assignments' => 'Assigned seats cannot exceed the total license capacity.']);
        }

        $seatNumbers = array_column($assignments, 'seat_number');
        if (count($seatNumbers) !== count(array_unique($seatNumbers))) {
            return back()->withInput()->withErrors(['assignments' => 'Each seat number can only be assigned once.']);
        }

        foreach ($seatNumbers as $seatNumber) {
            if ($seatNumber > (int) ($validated['license_count'] ?? 0)) {
                return back()->withInput()->withErrors(['assignments' => 'A seat number exceeds the total license capacity.']);
            }
        }

        DB::transaction(function () use ($validated, $assignments): void {
            $software = Software::create($validated);

            foreach ($assignments as $assignment) {
                $software->licenseAssignments()->create([
                    'user_id' => $assignment['user_id'],
                    'license_email' => $assignment['license_email'],
                    'license_password' => $assignment['license_password'],
                    'seat_number' => $assignment['seat_number'],
                    'status' => 'assigned',
                ]);
            }

            $software->update(['seats_used' => $software->assignedSeatCount()]);
        });

        return to_route('admin.software')->with('status', 'Software title added successfully.');
    }

    public function update(Request $request, Software $software): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'version' => ['nullable', 'string', 'max:80'],
            'publisher' => ['required', 'string', 'max:120'],
            'category' => ['required', Rule::in(Software::CATEGORIES)],
            'license_type' => ['required', Rule::in(Software::LICENSE_TYPES)],
            'product_key' => ['nullable', 'string', 'max:255'],
            'activation_date' => ['nullable', 'date'],
            'duration' => [
                Rule::requiredIf(in_array($request->input('license_type'), ['Subscription', 'Volume License'], true)),
                'nullable',
                'integer',
                'min:1',
                Rule::when($request->input('duration_unit') === 'years', ['max:10'], ['max:120']),
            ],
            'duration_unit' => [
                Rule::requiredIf(in_array($request->input('license_type'), ['Subscription', 'Volume License'], true)),
                'nullable',
                Rule::in(['months', 'years']),
            ],
            'license_count' => ['required', 'integer', 'min:1', 'max:100000'],
            'renewal_date' => ['nullable', 'date'],
            'target_computer_id' => [
                'nullable',
                'integer',
                Rule::exists('computers', 'id')->whereNull('archived_at'),
            ],
        ]);

        $validated['duration_months'] = $this->durationInMonths(
            $validated['duration'] ?? null,
            $validated['duration_unit'] ?? null,
        );
        unset($validated['duration'], $validated['duration_unit']);

        if ($validated['license_type'] === 'Perpetual') {
            $validated['renewal_date'] = null;
            $validated['duration_months'] = null;
        } elseif ($validated['license_type'] !== 'Freeware' && ! empty($validated['activation_date'])) {
            $duration = (int) ($validated['duration_months'] ?? 0);
            $validated['renewal_date'] = $duration > 0
                ? Carbon::parse($validated['activation_date'])->addMonths($duration)->toDateString()
                : null;
        }

        $activeSeatCount = $software->assignedSeatCount();
        if ((int) $validated['license_count'] < $activeSeatCount) {
            return back()->withInput()->withErrors(['license_count' => 'The total seats cannot be lower than the currently assigned seats.']);
        }

        DB::transaction(function () use ($software, $validated): void {
            $software->update($validated);
            $software->update(['seats_used' => $software->assignedSeatCount()]);
        });

        return to_route('admin.software')->with('status', 'Software title updated successfully.');
    }

    public function releaseAssignment(Software $software, SoftwareLicenseAssignment $assignment): RedirectResponse
    {
        abort_unless($assignment->software_id === $software->id, 404);

        DB::transaction(function () use ($software, $assignment): void {
            $assignment->update([
                'status' => 'released',
                'released_at' => now(),
            ]);
            $software->update(['seats_used' => $software->assignedSeatCount()]);
        });

        return to_route('admin.software')->with('status', 'License seat released successfully.');
    }

    public function storeAccount(Request $request, Software $software): RedirectResponse
    {
        $validated = $request->validateWithBag('softwareAccount', [
            'account_name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:1024', 'confirmed'],
        ]);

        $software->accounts()->create($validated);

        return to_route('admin.software')->with('status', 'Software account added successfully.');
    }

    public function archive(Software $software): RedirectResponse
    {
        $software->delete();

        return to_route('admin.software')->with('status', 'Software title archived successfully.');
    }

    public function restore(Software $software): RedirectResponse
    {
        abort_unless($software->trashed(), 404);

        $software->restore();

        return to_route('admin.archive')->with('status', 'Software title restored successfully.');
    }

    private function durationInMonths(int|string|null $duration, ?string $unit): ?int
    {
        if ($duration === null) {
            return null;
        }

        return (int) $duration * ($unit === 'years' ? 12 : 1);
    }
}
