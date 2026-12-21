<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('name')->get();
        $totalUserCount = $users->count();
        $administratorCount = $users->where('role', 'admin')->count();
        $employeeCount = $users->where('role', 'employee')->count();

        return view('admin.users', compact(
            'users',
            'totalUserCount',
            'administratorCount',
            'employeeCount',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'employee_number' => ['required', 'string', 'regex:/^[0-9]{1,6}$/', Rule::unique('users', 'employee_number')],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(['employee', 'admin'])],
            'password' => ['required', 'string', 'min:8', 'max:255'],
        ]);

        User::create($validated);

        return to_route('admin.users')->with('status', 'User created successfully.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user instanceof User, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => ['sometimes', 'nullable', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (! empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return to_route('admin.dashboard')
            ->with('status', 'Settings updated successfully.')
            ->with('settings_updated', true);
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:255', 'confirmed'],
        ]);

        $user->update(['password' => $validated['password']]);

        return to_route('admin.users')->with('status', "Password updated for {$user->name}.");
    }

    public function archive(Request $request, User $user): RedirectResponse
    {
        abort_if($request->user()?->is($user), 403);

        $user->delete();

        return to_route('admin.users')->with('status', "{$user->name} was archived.");
    }

    public function restore(User $user): RedirectResponse
    {
        abort_unless($user->trashed(), 404);

        $user->restore();

        return to_route('admin.archive')->with('status', "{$user->name} was restored.");
    }

    public function bulkArchive(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'users' => ['required', 'array', 'min:1'],
            'users.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('users', 'id')->whereNull('archived_at'),
            ],
        ]);
        $administrator = $request->user();
        abort_unless($administrator instanceof User, 403);

        $selectedUserIds = array_map('intval', $validated['users']);
        abort_if(in_array((int) $administrator->getKey(), $selectedUserIds, true), 403);

        $archivedCount = DB::transaction(function () use ($selectedUserIds): int {
            $users = User::query()
                ->whereKey($selectedUserIds)
                ->lockForUpdate()
                ->get();

            abort_unless($users->count() === count($selectedUserIds), 404);

            foreach ($users as $user) {
                $user->delete();
            }

            return $users->count();
        });

        $status = $archivedCount === 1
            ? '1 user was archived.'
            : "{$archivedCount} users were archived.";

        return to_route('admin.users')->with('status', $status);
    }
}
