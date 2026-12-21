<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $profileUser = $request->user();
        abort_unless($profileUser instanceof User, 403);

        return view('profile', [
            'employee' => $profileUser,
            'profilePictureUrl' => $profileUser->profile_picture_path
                ? Storage::disk('public')->url($profileUser->profile_picture_path)
                : null,
            'updateRoute' => $profileUser->role === 'admin'
                ? 'admin.profile.update'
                : 'employee.profile.update',
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $profileUser = $request->user();
        abort_unless($profileUser instanceof User, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($profileUser)],
            'department' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'current_password' => ['required_with:password', 'current_password'],
            'password' => ['sometimes', 'nullable', 'string', 'min:8', 'max:255', 'confirmed'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $previousProfilePicturePath = $profileUser->profile_picture_path;
        $newProfilePicturePath = null;

        if ($request->hasFile('profile_picture')) {
            $newProfilePicturePath = $request->file('profile_picture')->store('profile-pictures', 'public');

            if ($newProfilePicturePath === false) {
                throw new RuntimeException('Unable to store the profile picture.');
            }
        }

        $profileUser->name = $validated['name'];
        $profileUser->email = $validated['email'];
        $profileUser->department = $validated['department'] ?? null;
        $profileUser->position = $validated['position'] ?? null;
        $profileUser->profile_picture_path = $newProfilePicturePath ?? $previousProfilePicturePath;

        if (! empty($validated['password'])) {
            $profileUser->password = $validated['password'];
        }

        $profileUser->save();

        if ($newProfilePicturePath !== null
            && $previousProfilePicturePath !== null
            && Storage::disk('public')->exists($previousProfilePicturePath)
            && ! Storage::disk('public')->delete($previousProfilePicturePath)) {
            throw new RuntimeException('Unable to remove the previous profile picture.');
        }

        $profileRoute = $profileUser->role === 'admin' ? 'admin.profile' : 'employee.profile';

        return to_route($profileRoute)->with('status', 'Profile updated successfully.');
    }
}
