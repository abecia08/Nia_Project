@props(['activePage' => 'dashboard'])

@php
    $isEmployee = auth()->user()?->role === 'employee';
@endphp

<aside class="dashboard-sidebar" id="dashboard-sidebar">
    <a class="sidebar-brand" href="{{ $isEmployee ? route('employee.dashboard') : route('admin.dashboard') }}" aria-label="IT-AIMS home" title="IT-AIMS">
        <span class="sidebar-brand-icon" aria-hidden="true">
            <img src="{{ asset('images/nia-x-cims-mark.png') }}" alt="">
        </span>
        <span>IT-AIMS</span>
    </a>
    <button class="sidebar-close-button" type="button" data-sidebar-close aria-label="Close navigation">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
    </button>

    <div class="workspace-selector">
        <span class="workspace-label">{{ $isEmployee ? 'Employee workspace' : 'Active operations' }}</span>
        <button type="button" aria-label="{{ $isEmployee ? 'Employee workspace' : 'Select workspace' }}">
            <span>
                <span class="workspace-crown" aria-hidden="true">♛</span>
                {{ $isEmployee ? 'My workspace' : 'IT workspace' }}
            </span>
        </button>
    </div>

    <nav class="sidebar-nav" aria-label="Primary navigation">
        <span class="nav-section-title">Workspace</span>
        @if ($isEmployee)
            <a class="nav-item {{ $activePage === 'dashboard' ? 'active' : '' }}" href="{{ route('employee.dashboard') }}" aria-label="Dashboard" title="Dashboard" @if ($activePage === 'dashboard') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect></svg>
                <span>Dashboard</span>
            </a>
            <a class="nav-item {{ $activePage === 'computers' ? 'active' : '' }}" href="{{ route('employee.computers.index') }}" aria-label="My Computer" title="My Computer" @if ($activePage === 'computers') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                <span>My Computer</span>
            </a>
            <a class="nav-item {{ $activePage === 'software' ? 'active' : '' }}" href="{{ route('employee.software.index') }}" aria-label="My Software" title="My Software" @if ($activePage === 'software') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                <span>My Software</span>
            </a>
            <a class="nav-item {{ $activePage === 'request-assessment' ? 'active' : '' }}" href="{{ route('employee.request-assessment.create') }}" aria-label="IT Support / Problem Request" title="IT Support / Problem Request" @if ($activePage === 'request-assessment') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h14v16H5zM8 8h8M8 12h5M8 16h4"></path><path d="M16 15v5M13.5 17.5h5"></path></svg>
                <span>IT Support / Problem Request</span>
            </a>
        @else
            <a class="nav-item {{ $activePage === 'dashboard' ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" aria-label="Dashboard" title="Dashboard" @if ($activePage === 'dashboard') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect></svg>
                <span>Dashboard</span>
            </a>
            <a class="nav-item {{ $activePage === 'users' ? 'active' : '' }}" href="{{ route('admin.users') }}" aria-label="User management" title="User management" @if ($activePage === 'users') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"></circle><path d="M3 19c.5-4 2.5-6 6-6s5.5 2 6 6M17 8.5a2.5 2.5 0 0 1 0 5M16.5 15c2.8.3 4.2 1.7 4.5 4"></path></svg>
                <span>User management</span>
            </a>
            <a class="nav-item {{ $activePage === 'computers' ? 'active' : '' }}" href="{{ route('admin.computers') }}" aria-label="Computer management" title="Computer management" @if ($activePage === 'computers') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M8 8h8M8 12h8M8 16h5"></path></svg>
                <span>Computer management</span>
            </a>
            <a class="nav-item {{ $activePage === 'software' ? 'active' : '' }}" href="{{ route('admin.software') }}" aria-label="Software inventory" title="Software inventory" @if ($activePage === 'software') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                <span>Software inventory</span>
            </a>
            <a class="nav-item {{ $activePage === 'problem-requests' ? 'active' : '' }}" href="{{ route('admin.problem-requests') }}" aria-label="Problem request" title="Problem request" @if ($activePage === 'problem-requests') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5"></path><path d="M7 19v2M17 19v2"></path></svg>
                <span>Problem request</span>
            </a>
            <a class="nav-item {{ $activePage === 'archive' ? 'active' : '' }}" href="{{ route('admin.archive') }}" aria-label="Archive" title="Archive" @if ($activePage === 'archive') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v5H3zM5 9v11h14V9M9 13h6"></path></svg>
                <span>Archive</span>
            </a>
            <a class="nav-item {{ $activePage === 'reports' ? 'active' : '' }}" href="{{ route('admin.reports') }}" aria-label="Reports" title="Reports" @if ($activePage === 'reports') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20V4h16v16zM8 16v-4M12 16V8M16 16v-6"></path></svg>
                <span>Reports</span>
            </a>
        @endif
    </nav>

    @unless ($isEmployee)
        <div class="sidebar-footer">
        <button class="nav-item sidebar-footer-action" type="button" data-modal-open="settings-modal" aria-label="Settings" title="Settings">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.14 12.94a7.49 7.49 0 0 0 0-1.88l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.61-.22l-2.39.96a7.28 7.28 0 0 0-1.63-.95l-.36-2.54A.5.5 0 0 0 13.89 2h-3.78a.5.5 0 0 0-.49.41l-.36 2.54c-.59.23-1.13.55-1.63.95l-2.39-.96a.5.5 0 0 0-.61.22L2.71 8.48a.5.5 0 0 0 .12.64l2.03 1.58a7.49 7.49 0 0 0 0 1.88l-2.03 1.58a.5.5 0 0 0-.12.64l1.92 3.32a.5.5 0 0 0 .61.22l2.39-.96c.5.4 1.04.72 1.63.95l.36 2.54a.5.5 0 0 0 .49.41h3.78a.5.5 0 0 0 .49-.41l.36-2.54c.59-.23 1.13-.55 1.63-.95l2.39.96a.5.5 0 0 0 .61-.22l1.92-3.32a.5.5 0 0 0-.12-.64z"></path><circle cx="12" cy="12" r="3.5"></circle></svg>
            <span>Settings</span>
        </button>
        <div class="sidebar-divider"></div>
        <small>Invite and Enterprise</small>
        </div>
    @endunless
</aside>

@unless ($isEmployee)
    <x-modal
        id="help-modal"
        title="Help & resources"
        description="Guidance for using the NIA-X computer inventory system."
    >
        <div class="sidebar-info-modal-content">
            <ol class="sidebar-help-steps">
                <li><strong>Review requests</strong><span>Open Problem Requests to review employee submissions, assign a technician, update status, and complete service tickets.</span></li>
                <li><strong>Register computers</strong><span>In Computer Management, select Add computer and enter the asset, device, location, and assignment details.</span></li>
                <li><strong>Track software</strong><span>In Software Inventory, select Add software, choose its license details, and select the target computer.</span></li>
                <li><strong>Check reports</strong><span>Open Reports to review current utilization and service-request metrics. Use the period filter to change the request reporting window.</span></li>
                <li><strong>Send an employee message</strong><span>In Problem Requests, select Send message, choose an employee, enter a subject and message, then send the notification.</span></li>
            </ol>
            <p class="sidebar-settings-note">For account or access assistance, contact your system administrator.</p>
            <footer class="app-modal-footer sidebar-info-modal-footer">
                <span></span>
                <div><button class="app-modal-cancel" type="button" data-modal-close>Close</button></div>
            </footer>
        </div>
    </x-modal>

    <x-modal
        id="settings-modal"
        title="Settings"
        description="Manage your account and security details."
        data-open-on-load="{{ $errors->hasAny(['name', 'email', 'current_password', 'password']) || session('settings_updated') ? 'true' : 'false' }}"
    >
        <form class="app-modal-form sidebar-settings-form" method="POST" action="{{ route('admin.settings.update') }}" data-modal-form data-server-submit>
            @csrf
            @method('PATCH')

            @if (session('status'))
                <p class="settings-success-message" role="status">{{ session('status') }}</p>
            @endif

            @if ($errors->hasAny(['name', 'email', 'current_password', 'password']))
                <div class="user-form-errors" role="alert">
                    <p>Please correct the following errors:</p>
                    <ul>
                        @foreach (['name', 'email', 'current_password', 'password'] as $field)
                            @error($field)
                                <li>{{ $message }}</li>
                            @enderror
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="sidebar-settings-section" aria-labelledby="settings-account-title">
                <h3 class="sidebar-settings-section-title" id="settings-account-title">Account</h3>
                <div class="sidebar-settings-list">
                    <label class="sidebar-settings-row">
                        <span class="sidebar-settings-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3"></circle><path d="M5 20a7 7 0 0 1 14 0"></path></svg>
                        </span>
                        <span class="sidebar-settings-field">
                            <span>Full name *</span>
                            <input name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required maxlength="255">
                        </span>
                    </label>
                    <label class="sidebar-settings-row">
                        <span class="sidebar-settings-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>
                        </span>
                        <span class="sidebar-settings-field">
                            <span>Email address *</span>
                            <input name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255">
                        </span>
                    </label>
                    <div class="sidebar-settings-row">
                        <span class="sidebar-settings-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="4" y="4" width="16" height="16" rx="2"></rect><path d="M8 9h8M8 13h5"></path></svg>
                        </span>
                        <div class="sidebar-settings-value">
                            <span>Employee ID</span>
                            <strong>{{ auth()->user()->employee_number ?: 'Not provided' }}</strong>
                        </div>
                    </div>
                    <div class="sidebar-settings-row">
                        <span class="sidebar-settings-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 3 19 6v5c0 4.5-2.9 7.7-7 10-4.1-2.3-7-5.5-7-10V6z"></path><path d="m9 12 2 2 4-4"></path></svg>
                        </span>
                        <div class="sidebar-settings-value">
                            <span>Role</span>
                            <strong>{{ ucfirst(auth()->user()->role) }}</strong>
                        </div>
                    </div>
                </div>
            </section>

            <section class="sidebar-settings-section" aria-labelledby="settings-security-title">
                <h3 class="sidebar-settings-section-title" id="settings-security-title">Security</h3>
                <details class="sidebar-password-settings" @if ($errors->hasAny(['current_password', 'password'])) open @endif>
                    <summary class="sidebar-password-summary">
                        <span class="sidebar-settings-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="4" y="10" width="16" height="11" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"></path></svg>
                        </span>
                        <span class="sidebar-password-summary-text">
                            <strong>Password</strong>
                            <span>Change your account password</span>
                        </span>
                        <svg class="sidebar-password-chevron" viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"></path></svg>
                    </summary>
                    <div class="sidebar-password-fields">
                        <label class="app-modal-field">
                            <span>Current password</span>
                            <input name="current_password" type="password" autocomplete="current-password">
                        </label>
                        <label class="app-modal-field">
                            <span>New password</span>
                            <input name="password" type="password" autocomplete="new-password" minlength="8">
                        </label>
                        <label class="app-modal-field">
                            <span>Confirm new password</span>
                            <input name="password_confirmation" type="password" autocomplete="new-password" minlength="8">
                        </label>
                    </div>
                </details>
            </section>

            <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>

            <footer class="app-modal-footer sidebar-info-modal-footer">
                <span>Employee ID and role can’t be changed here.</span>
                <div>
                    <button class="app-modal-cancel" type="button" data-modal-close>Close</button>
                    <button class="app-modal-save" type="submit">Save settings</button>
                </div>
            </footer>
        </form>
    </x-modal>
@endunless
