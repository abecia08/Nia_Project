<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComputerController extends Controller
{
    public function index(): View
    {
        $computers = Computer::query()->with('user')->orderBy('asset_id')->get();
        $users = User::query()
            ->where('role', 'employee')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'employee_number']);
        $computerCount = $computers->count();
        $assignedCount = $computers->where('status', 'assigned')->count();
        $availableCount = $computers->where('status', 'available')->count();
        $maintenanceCount = $computers->where('status', 'maintenance')->count();

        return view('admin.computers', compact(
            'computers',
            'users',
            'computerCount',
            'assignedCount',
            'availableCount',
            'maintenanceCount',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_type' => ['required', Rule::in(Computer::DEVICE_TYPES)],
            'asset_id' => ['required', 'string', 'max:80', Rule::unique('computers', 'asset_id')],
            'serial_number' => ['required', 'string', 'max:120', Rule::unique('computers', 'serial_number')],
            'manufacturer' => ['required', Rule::in(Computer::MANUFACTURERS)],
            'model' => ['required', 'string', 'max:160'],
            'processor' => ['required', Rule::in(Computer::PROCESSORS)],
            'memory' => ['required', Rule::in(Computer::MEMORY_OPTIONS)],
            'storage_type' => ['required', Rule::in(Computer::STORAGE_TYPES)],
            'storage_capacity' => ['required', Rule::in(Computer::STORAGE_CAPACITIES)],
            'operating_system' => ['required', Rule::in(Computer::OPERATING_SYSTEMS)],
            'screen_size' => ['exclude_unless:device_type,Laptop', 'required', Rule::in(Computer::LAPTOP_SCREEN_SIZES)],
            'graphics' => ['exclude_unless:device_type,Laptop', 'required', Rule::in(Computer::GRAPHICS_OPTIONS)],
            'monitor_asset_id' => [
                'exclude_unless:device_type,Desktop',
                'required',
                'string',
                'max:80',
                Rule::unique('computers', 'monitor_asset_id'),
            ],
            'monitor_serial_number' => [
                'exclude_unless:device_type,Desktop',
                'required',
                'string',
                'max:120',
                Rule::unique('computers', 'monitor_serial_number'),
            ],
            'monitor_manufacturer' => ['exclude_unless:device_type,Desktop', 'required', Rule::in(Computer::MANUFACTURERS)],
            'monitor_model' => ['exclude_unless:device_type,Desktop', 'required', 'string', 'max:160'],
            'monitor_screen_size' => ['exclude_unless:device_type,Desktop', 'required', Rule::in(Computer::MONITOR_SCREEN_SIZES)],
            'monitor_resolution' => ['exclude_unless:device_type,Desktop', 'required', Rule::in(Computer::MONITOR_RESOLUTIONS)],
            'peripherals' => ['exclude_unless:device_type,Desktop', 'nullable', 'array', 'max:20'],
            'peripherals.*' => ['exclude_unless:device_type,Desktop', 'required', 'string', 'max:120', 'distinct'],
            'location' => ['required', Rule::in(Computer::LOCATIONS)],
            'status' => ['required', Rule::in(Computer::STATUSES)],
            'user_id' => [
                Rule::requiredIf($request->input('status') === 'assigned'),
                'nullable',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', 'employee')
                    ->whereNull('archived_at'),
            ],
            'assigned_at' => [Rule::requiredIf($request->input('status') === 'assigned'), 'nullable', 'date'],
            'warranty_expires' => ['nullable', 'date'],
        ]);

        $validated['storage'] = $validated['storage_capacity'].' '.$validated['storage_type'];

        if ($validated['status'] !== 'assigned') {
            $validated['user_id'] = null;
            $validated['assigned_at'] = null;
        }

        Computer::create($validated);

        return to_route('admin.computers')->with('status', 'Computer registered successfully.');
    }

    public function archive(Computer $computer): RedirectResponse
    {
        $computer->delete();

        return to_route('admin.computers')->with('status', 'Computer archived successfully.');
    }

    public function restore(Computer $computer): RedirectResponse
    {
        abort_unless($computer->trashed(), 404);

        $computer->restore();

        return to_route('admin.archive')->with('status', 'Computer restored successfully.');
    }
}
