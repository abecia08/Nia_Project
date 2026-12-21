<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS User Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="users" />

        <div class="dashboard-main">
            <x-header title="User Management" />

            <main class="dashboard-content user-management-content">
                @if (session('status'))
                    <x-alert :message="session('status')" type="success" />
                @endif

                <section class="page-heading user-page-heading">
                    <div>
                        <h1>User Management</h1>
                        <p>Manage workspace accounts and access roles.</p>
                    </div>
                    <div class="page-actions">
                        <button class="button button-secondary" type="button" data-export-users>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                            Export
                        </button>
                        <button class="button button-primary user-add-button" type="button" data-modal-open="user-modal">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            Add user
                        </button>
                    </div>
                </section>

                <section class="user-stats-grid" aria-label="User statistics">
                    <article class="user-stat-card metric-card-green">
                        <p>Total users</p>
                        <strong>{{ $totalUserCount }}</strong>
                        <small>Workspace accounts</small>
                    </article>
                    <article class="user-stat-card metric-card-blue">
                        <p>Active users</p>
                        <strong>{{ $totalUserCount }}</strong>
                        <small>Accounts with access</small>
                    </article>
                    <article class="user-stat-card metric-card-gold">
                        <p>Administrators</p>
                        <strong>{{ $administratorCount }}</strong>
                        <small>Full workspace access</small>
                    </article>
                    <article class="user-stat-card metric-card-slate">
                        <p>Employees</p>
                        <strong>{{ $employeeCount }}</strong>
                        <small>Standard workspace access</small>
                    </article>
                </section>

                <section class="panel user-directory" data-user-directory aria-label="Workspace users">
                    <div class="user-directory-heading">
                        <h2>Workspace users <span>{{ $totalUserCount }} users</span></h2>
                    </div>

                    <div class="user-directory-tabs" role="tablist" aria-label="Filter users by status">
                        <button class="active" type="button" role="tab" aria-selected="true" data-user-tab="all">All users ({{ $totalUserCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-user-tab="active">Active ({{ $totalUserCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-user-tab="administrator">Administrators ({{ $administratorCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-user-tab="employee">Employees ({{ $employeeCount }})</button>
                    </div>

                    <form
                        id="bulk-archive-users-form"
                        method="POST"
                        action="{{ route('admin.users.bulk-archive') }}"
                        data-delete-confirmation
                        data-delete-name="selected users"
                        data-delete-action="Archive"
                        data-delete-message="Archive the selected users? They will no longer be able to sign in and can be restored from Archive."
                        data-delete-carry-fields
                    >
                        @csrf
                        @method('DELETE')
                    </form>

                    <div class="user-directory-toolbar">
                        <label class="user-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <input type="search" placeholder="Search users..." aria-label="Search users" data-user-search>
                        </label>
                        <label class="user-filter-label">
                            <span class="sr-only">Filter by role</span>
                            <select aria-label="Filter by role" data-user-role>
                                <option value="">All roles</option>
                                <option>Administrator</option>
                                <option>Employee</option>
                            </select>
                        </label>
                        <div class="user-bulk-actions">
                            <button class="button user-select-toggle-button" type="button" data-user-selection-toggle aria-pressed="false">
                                Select users
                            </button>
                            <div class="user-selection-actions" data-user-selection-actions hidden>
                                <span data-user-selected-count aria-live="polite">0 selected</span>
                                <button class="button user-bulk-archive-button" type="submit" form="bulk-archive-users-form" data-user-bulk-archive disabled>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v5H3zM5 9v11h14V9M9 13h6"></path></svg>
                                    Archive selected
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-scroll user-table-scroll">
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th class="user-select-column" scope="col" hidden>
                                        <input type="checkbox" data-user-select-all aria-label="Select all eligible users on this page">
                                    </th>
                                    <th scope="col">User</th>
                                    <th scope="col">Employee ID</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Account created</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    @php($roleLabel = $user->role === 'admin' ? 'Administrator' : 'Employee')
                                    <tr
                                        data-user-row
                                        data-user-status="active"
                                        data-user-role="{{ $roleLabel }}"
                                        data-user-name="{{ $user->name }}"
                                        data-user-employee-number="{{ $user->employee_number }}"
                                        data-user-created-at="{{ $user->created_at?->format('d M Y') ?? '—' }}"
                                    >
                                        <td class="user-select-column" hidden>
                                            <input
                                                class="user-row-checkbox"
                                                type="checkbox"
                                                name="users[]"
                                                value="{{ $user->id }}"
                                                form="bulk-archive-users-form"
                                                data-user-select
                                                aria-label="Select {{ $user->name }}"
                                                @if (auth()->user()->is($user)) disabled title="You cannot select your own account" @endif
                                            >
                                        </td>
                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                        </td>
                                        <td>{{ $user->employee_number }}</td>
                                        <td>{{ $roleLabel }}</td>
                                        <td>{{ $user->created_at?->format('d M Y') ?? '—' }}</td>
                                        <td><span class="user-status user-status-active">Active</span></td>
                                        <td class="user-action-cell">
                                            <button
                                                class="user-icon-button"
                                                type="button"
                                                data-user-view
                                                data-user-password-url="{{ route('admin.users.password.update', $user) }}?password_user={{ $user->id }}"
                                                aria-label="View details for {{ $user->name }}"
                                                title="View details"
                                            >
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                                            </button>
                                            @if (! auth()->user()->is($user))
                                                <form method="POST" action="{{ route('admin.users.archive', $user) }}" data-delete-user-form data-delete-confirmation data-delete-name="{{ $user->name }}" data-delete-action="Archive" data-delete-message="Archive this user? They will no longer be able to sign in and can be restored from Archive.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button
                                                        class="user-icon-button"
                                                        type="submit"
                                                        aria-label="Archive {{ $user->name }}"
                                                        title="Archive user"
                                                        data-archive-user="{{ $user->name }}"
                                                    >
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v5H3zM5 9v11h14V9M9 13h6"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="user-empty-row" data-user-empty hidden>
                                    <td colspan="7">No users match the selected filters.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="user-directory-footer">
                        <span data-user-summary aria-live="polite">Showing 0 users</span>
                        <nav class="user-pagination" aria-label="User list pages">
                            <button type="button" disabled>Previous</button>
                            <button class="active" type="button" aria-current="page">1</button>
                            <button type="button" disabled>2</button>
                            <button type="button" disabled>3</button>
                            <span aria-hidden="true">…</span>
                            <button type="button" disabled>Next</button>
                        </nav>
                    </div>
                </section>
            </main>

            <x-modal
                id="user-modal"
                title="Add user"
                description="Enter the account details and choose the user's access role."
                data-open-on-load="{{ $errors->any() && ! request()->query('password_user') ? 'true' : 'false' }}"
            >
                <form
                    class="app-modal-form user-modal-form"
                    data-modal-form
                    data-server-submit
                    method="POST"
                    action="{{ route('admin.users.store') }}"
                >
                    @csrf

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

                    <div class="user-registration-fields">
                        <label class="app-modal-field">
                            <span>Full name *</span>
                            <input name="name" type="text" value="{{ old('name') }}" autocomplete="name" required>
                            @error('name') <small class="alert-field">{{ $message }}</small> @enderror
                        </label>
                        <label class="app-modal-field">
                            <span>Employee number *</span>
                            <input
                                name="employee_number"
                                type="text"
                                inputmode="numeric"
                                pattern="[0-9]{1,6}"
                                maxlength="6"
                                minlength="1"
                                title="Enter up to 6 digits."
                                autocomplete="off"
                                data-employee-number
                                value="{{ old('employee_number') }}"
                                required
                            >
                            <small class="user-field-hint">This is the ID the user will use to sign in.</small>
                            @error('employee_number') <small class="alert-field">{{ $message }}</small> @enderror
                        </label>
                        <label class="app-modal-field">
                            <span>Email address *</span>
                            <input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>
                            @error('email') <small class="alert-field">{{ $message }}</small> @enderror
                        </label>
                        <label class="app-modal-field">
                            <span>Role *</span>
                            <select name="role" required>
                                <option value="employee" @selected(old('role', 'employee') === 'employee')>Employee</option>
                                <option value="admin" @selected(old('role') === 'admin')>Administrator</option>
                            </select>
                            @error('role') <small class="alert-field">{{ $message }}</small> @enderror
                        </label>
                        <div class="app-modal-field user-password-field">
                            <label for="user-password">Temporary password *</label>
                            <div class="user-password-control">
                                <input id="user-password" name="password" type="password" value="NIA-10{{ now()->year }}" autocomplete="new-password" data-user-password required>
                                <button
                                    class="user-password-toggle"
                                    type="button"
                                    data-toggle-user-password
                                    aria-controls="user-password"
                                    aria-label="Show temporary password"
                                    aria-pressed="false"
                                >Show</button>
                            </div>
                            @error('password') <small class="alert-field">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <section class="user-credential-preview" data-user-credential-preview aria-labelledby="user-credential-preview-title">
                        <div class="user-credential-preview-heading">
                            <div>
                                <span>ACCOUNT PREVIEW</span>
                                <h3 id="user-credential-preview-title">Sign-in credentials</h3>
                            </div>
                            <p>Email is for contact; sign-in uses the employee ID and password.</p>
                        </div>
                        <dl class="user-credential-preview-values">
                            <div>
                                <dt>Employee ID (login)</dt>
                                <dd data-credential-employee-id aria-live="polite">Enter employee number</dd>
                            </div>
                            <div>
                                <dt>Temporary password</dt>
                                <dd data-credential-password>Not entered yet</dd>
                            </div>
                            <div>
                                <dt>Access role</dt>
                                <dd data-credential-role>Employee</dd>
                            </div>
                        </dl>
                    </section>

                    <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>

                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div>
                            <button class="app-modal-cancel" type="button" data-modal-close>Cancel</button>
                            <button class="app-modal-save" type="submit">Save user</button>
                        </div>
                    </footer>
                </form>
            </x-modal>

            <x-modal
                id="user-details-modal"
                title="User details"
                description="Account information for this workspace user."
                data-user-details-modal
            >
                <x-user-details-card />
                <footer class="app-modal-footer user-details-footer">
                    <span></span>
                    <div>
                        <button class="app-modal-cancel" type="button" data-user-edit-password>Change password</button>
                        <button class="app-modal-cancel" type="button" data-modal-close>Close</button>
                    </div>
                </footer>
            </x-modal>

            <x-modal
                id="user-password-modal"
                title="Edit user password"
                description="Set a new sign-in password for this user."
                data-open-on-load="{{ $errors->has('password') && request()->query('password_user') ? 'true' : 'false' }}"
            >
                <form
                    class="app-modal-form"
                    method="POST"
                    action="#"
                    data-modal-form
                    data-server-submit
                >
                    @csrf
                    @method('PATCH')

                    @if ($errors->has('password') && request()->query('password_user'))
                        <div class="user-form-errors" role="alert">
                            <p>Please correct the following error:</p>
                            <ul><li>{{ $errors->first('password') }}</li></ul>
                        </div>
                    @endif

                    <div class="user-registration-fields user-password-edit-fields">
                        <label class="app-modal-field">
                            <span>New password *</span>
                            <input name="password" type="password" autocomplete="new-password" required minlength="8">
                        </label>
                        <label class="app-modal-field">
                            <span>Confirm new password *</span>
                            <input name="password_confirmation" type="password" autocomplete="new-password" required minlength="8">
                        </label>
                    </div>

                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div>
                            <button class="app-modal-cancel" type="button" data-modal-close>Cancel</button>
                            <button class="app-modal-save" type="submit">Save password</button>
                        </div>
                    </footer>
                </form>
            </x-modal>

            <x-delete-confirmation-modal />
        </div>
    </div>
</body>
</html>
