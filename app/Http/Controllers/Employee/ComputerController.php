<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Computer;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ComputerController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', Rule::in(['computer'])],
            'status' => ['nullable', Rule::in(Computer::STATUSES)],
        ]);

        $assignedComputerCount = $user->computers()->count();
        $activeComputerCount = $user->computers()->where('status', 'assigned')->count();
        $computersQuery = $user->computers()->orderBy('asset_id');

        if (! empty($filters['search'])) {
            $search = '%'.$filters['search'].'%';
            $computersQuery->where(function (Builder $query) use ($search): void {
                $query->where('asset_id', 'like', $search)
                    ->orWhere('manufacturer', 'like', $search)
                    ->orWhere('model', 'like', $search)
                    ->orWhere('serial_number', 'like', $search)
                    ->orWhere('location', 'like', $search)
                    ->orWhere('status', 'like', $search);
            });
        }

        if (! empty($filters['status'])) {
            $computersQuery->where('status', $filters['status']);
        }

        $computers = $computersQuery->paginate(15)->withQueryString();
        $computerStatuses = Computer::STATUSES;

        return view('employee.computers.index', compact(
            'activeComputerCount',
            'assignedComputerCount',
            'computerStatuses',
            'computers',
            'filters',
        ));
    }

    public function show(Request $request, Computer $computer): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $computer = $user->computers()->findOrFail($computer->getKey());

        return view('employee.computers.show', compact('computer'));
    }
}
