<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS My Profile</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="profile" />

        <div class="dashboard-main">
            <x-header title="My Profile" />

            <main class="dashboard-content employee-profile-content">
                @if (session('status'))
                    <x-alert :message="session('status')" type="success" />
                @endif

                <section class="employee-profile-hero">
                    <span class="employee-profile-hero-icon">
                        @if ($profilePictureUrl)
                            <img src="{{ $profilePictureUrl }}" alt="{{ $employee->name }} profile picture">
                        @else
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c.7-4 3.2-6 7.5-6s6.8 2 7.5 6"></path></svg>
                        @endif
                    </span>
                    <div>
                        <h1>My Profile</h1>
                        <p>Manage your IT-AIMS account information and profile picture.</p>
                    </div>
                </section>

                <section class="panel employee-profile-panel" aria-labelledby="employee-profile-information">
                    <header class="employee-profile-panel-heading">
                        <div>
                            <span class="employee-profile-panel-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c.7-4 3.2-6 7.5-6s6.8 2 7.5 6"></path></svg>
                            </span>
                            <h2 id="employee-profile-information">Profile Information</h2>
                        </div>
                        <button class="button button-primary employee-profile-edit-button" type="button" data-modal-open="employee-profile-modal">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"></path></svg>
                            Edit profile
                        </button>
                    </header>

                    <dl class="employee-profile-detail-grid">
                        <div class="employee-profile-detail">
                            <span class="employee-profile-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><circle cx="9" cy="11" r="2"></circle><path d="M6 16c.4-1.6 1.4-2.5 3-2.5s2.6.9 3 2.5m2-6h4m-4 4h4"></path></svg>
                            </span>
                            <div><dt>Employee ID</dt><dd>{{ $employee->employee_number ?: 'Not recorded' }}</dd></div>
                        </div>
                        <div class="employee-profile-detail">
                            <span class="employee-profile-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c.7-4 3.2-6 7.5-6s6.8 2 7.5 6"></path></svg>
                            </span>
                            <div><dt>Full name</dt><dd>{{ $employee->name }}</dd></div>
                        </div>
                        <div class="employee-profile-detail">
                            <span class="employee-profile-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><rect x="3" y="7" width="18" height="13" rx="2"></rect><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 12h18m-11 0v2h4v-2"></path></svg>
                            </span>
                            <div><dt>Department</dt><dd>{{ $employee->department ?: 'Not recorded' }}</dd></div>
                        </div>
                        <div class="employee-profile-detail">
                            <span class="employee-profile-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M12 3 20 6v5c0 5-3.4 8.5-8 10-4.6-1.5-8-5-8-10V6l8-3Z"></path><path d="m9 12 2 2 4-4"></path></svg>
                            </span>
                            <div><dt>Position</dt><dd>{{ $employee->position ?: 'Not recorded' }}</dd></div>
                        </div>
                        <div class="employee-profile-detail">
                            <span class="employee-profile-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m4 7 8 6 8-6"></path></svg>
                            </span>
                            <div><dt>Official email</dt><dd>{{ $employee->email }}</dd></div>
                        </div>
                        <div class="employee-profile-detail">
                            <span class="employee-profile-detail-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M2 12h3m14 0h3M5 8a10 10 0 0 0 0 8m14-8a10 10 0 0 1 0 8M8 10a5 5 0 0 0 0 4m8-4a5 5 0 0 1 0 4"></path><circle cx="12" cy="12" r="2"></circle></svg>
                            </span>
                            <div><dt>Account status</dt><dd><span class="employee-account-status">Active</span></dd></div>
                        </div>
                    </dl>

                    <p class="employee-profile-note">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5m0-8h.01"></path></svg>
                        Employee ID and account role can only be changed by an administrator.
                    </p>
                </section>
            </main>
        </div>
    </div>

    <x-modal
        id="employee-profile-modal"
        title="Edit my profile"
        description="Update your contact and employment information. Password changes require your current password."
        data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
    >
        <form class="app-modal-form employee-profile-form" method="POST" action="{{ route($updateRoute) }}" enctype="multipart/form-data" data-modal-form data-server-submit>
            @csrf
            @method('PATCH')

            @if ($errors->any())
                <div class="user-form-errors" role="alert">
                    <p>Please correct the following errors:</p>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="user-registration-fields employee-profile-edit-fields">
                <label class="app-modal-field">
                    <span>Full name *</span>
                    <input name="name" type="text" value="{{ old('name', $employee->name) }}" autocomplete="name" maxlength="255" required>
                    @error('name') <small class="alert-field">{{ $message }}</small> @enderror
                </label>
                <label class="app-modal-field">
                    <span>Official email *</span>
                    <input name="email" type="email" value="{{ old('email', $employee->email) }}" autocomplete="email" maxlength="255" required>
                    @error('email') <small class="alert-field">{{ $message }}</small> @enderror
                </label>
                <label class="app-modal-field">
                    <span>Department</span>
                    <input name="department" type="text" value="{{ old('department', $employee->department) }}" maxlength="255">
                    @error('department') <small class="alert-field">{{ $message }}</small> @enderror
                </label>
                <label class="app-modal-field">
                    <span>Position</span>
                    <input name="position" type="text" value="{{ old('position', $employee->position) }}" maxlength="255">
                    @error('position') <small class="alert-field">{{ $message }}</small> @enderror
                </label>
                <label class="app-modal-field employee-profile-picture-field">
                    <span>Profile picture</span>
                    <input id="profile-picture" name="profile_picture" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="profile-picture-hint">
                    <small class="user-field-hint" id="profile-picture-hint">Upload a JPG, PNG, or WebP image up to 2 MB. Leave empty to keep your current picture.</small>
                    @error('profile_picture') <small class="alert-field">{{ $message }}</small> @enderror
                </label>
            </div>

            <details class="employee-profile-password-settings" @if ($errors->hasAny(['current_password', 'password'])) open @endif>
                <summary>Change password (optional)</summary>
                <div class="employee-profile-password-fields">
                    <label class="app-modal-field">
                        <span>Current password</span>
                        <input name="current_password" type="password" autocomplete="current-password">
                        @error('current_password') <small class="alert-field">{{ $message }}</small> @enderror
                    </label>
                    <label class="app-modal-field">
                        <span>New password</span>
                        <input name="password" type="password" autocomplete="new-password" minlength="8">
                        @error('password') <small class="alert-field">{{ $message }}</small> @enderror
                    </label>
                    <label class="app-modal-field">
                        <span>Confirm new password</span>
                        <input name="password_confirmation" type="password" autocomplete="new-password" minlength="8">
                    </label>
                </div>
            </details>

            <footer class="app-modal-footer">
                <span>Employee ID and role are read-only.</span>
                <div>
                    <button class="app-modal-cancel" type="button" data-modal-close>Cancel</button>
                    <button class="app-modal-save" type="submit">Save profile</button>
                </div>
            </footer>
        </form>
    </x-modal>
</body>
</html>
