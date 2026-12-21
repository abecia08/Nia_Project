<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user instanceof User) {
            return $this->redirectForRole($user);
        }

        return view('login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'employee_number' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['password' => 'Employee number or password is incorrect.'])
                ->onlyInput('employee_number');
        }

        $request->session()->regenerate();

        $user = $request->user();

        abort_unless($user instanceof User, 403);

        return $this->redirectForRole($user);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('login');
    }

    private function redirectForRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            'admin' => to_route('admin.dashboard'),
            'employee' => to_route('employee.dashboard'),
            default => abort(403),
        };
    }
}
