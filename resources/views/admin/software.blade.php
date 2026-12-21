<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Software Inventory</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="software" />

        <div class="dashboard-main">
            <x-header title="Software Inventory" />

            <main class="dashboard-content software-management-content">
                @if (session('status'))
                    <x-alert :message="session('status')" type="success" />
                @endif

                <section class="page-heading software-page-heading">
                    <div>
                        <h1>Software Inventory</h1>
                        <p>Manage software installations, licenses and compliance in one place.</p>
                    </div>
                    <div class="page-actions">
                        <button class="button button-secondary" type="button" data-export-software>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                            Export
                        </button>
                        <button class="button button-primary software-add-button" type="button" data-modal-open="software-modal">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            Add software
                        </button>
                    </div>
                </section>

                <section class="software-stats-grid" aria-label="Software statistics">
                    <article class="software-stat-card metric-card-green">
                        <p>Total Software</p>
                        <strong>{{ $titleCount }}</strong>
                        <small>{{ $publisherCount }} publishers</small>
                    </article>
                    <article class="software-stat-card metric-card-blue">
                        <p>Active licenses</p>
                        <strong>{{ $activeLicenseCount }}</strong>
                        <small>Across all departments</small>
                    </article>
                    <article class="software-stat-card metric-card-gold">
                        <p>Expired Licenses</p>
                        <strong>{{ $softwareTitles->where('renewal_date', '<', today())->count() }}</strong>
                        <small>License titles expired</small>
                    </article>
                    <article class="software-stat-card metric-card-slate">
                        <p>Expiring Soon</p>
                        <strong>{{ $expiringCount }}</strong>
                        <small>Within the next 30 days</small>
                    </article>
                </section>

                <section class="panel software-catalog" data-software-catalog aria-label="Software catalog">
                    <div class="software-catalog-heading">
                        <h2>Software catalog <span>{{ $titleCount }} software titles</span></h2>
                    </div>

                    <div class="software-catalog-tabs" role="tablist" aria-label="Filter software titles">
                        <button class="active" type="button" role="tab" aria-selected="true" data-software-tab="all">All software ({{ $titleCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-software-tab="licensed">Licensed ({{ $licensedTitleCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-software-tab="freeware">Freeware ({{ $freewareTitleCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-software-tab="expiring">Expiring soon ({{ $expiringCount }})</button>
                    </div>

                    <div class="software-catalog-toolbar">
                        <label class="software-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <input type="search" placeholder="Search software..." aria-label="Search software" data-software-search>
                        </label>
                        <label class="software-filter-label">
                            <span class="sr-only">Filter by publisher</span>
                            <select aria-label="Filter by publisher" data-software-publisher>
                                <option value="">All publishers</option>
                                @foreach ($softwareTitles->pluck('publisher')->unique()->sort() as $publisher)
                                    <option>{{ $publisher }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="software-filter-label">
                            <span class="sr-only">Filter by license type</span>
                            <select aria-label="Filter by license type" data-software-license-type>
                                <option value="">All license types</option>
                                <option>Freeware</option>
                                <option>Perpetual</option>
                                <option>Subscription</option>
                                <option>Volume License</option>
                            </select>
                        </label>
                        <label class="software-filter-label">
                            <span class="sr-only">Filter by status</span>
                            <select aria-label="Filter by status" data-software-status>
                                <option value="">All statuses</option>
                                <option>Active</option>
                                <option>Expiring Soon</option>
                                <option>Expired</option>
                            </select>
                        </label>
                    </div>

                    <div class="table-scroll software-table-scroll">
                        <table class="software-table">
                            <thead>
                                <tr>
                                    <th scope="col">Software</th>
                                    <th scope="col">Installed on</th>
                                    <th scope="col">Publisher</th>
                                    <th scope="col">License type</th>
                                    <th scope="col">Seats</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($softwareTitles as $software)
                                    @php
                                        $licenseCategory = $software->license_type === 'Freeware' ? 'freeware' : 'licensed';
                                        $isExpiring = $software->renewal_date !== null
                                            && $software->renewal_date->between(today(), today()->addDays(30));
                                        $isExpired = $software->renewal_date !== null
                                            && $software->renewal_date->lt(today());
                                    @endphp
                                    <tr
                                        data-software-row
                                        data-software-category="{{ $licenseCategory }}"
                                        data-software-publisher="{{ $software->publisher }}"
                                        data-software-license-type="{{ $software->license_type }}"
                                        data-software-expiring="{{ $isExpiring ? 'true' : 'false' }}"
                                        data-software-name="{{ $software->name }}"
                                        data-software-version="{{ $software->version }}"
                                        data-software-category-name="{{ str_replace('_', ' ', ucfirst($software->category)) }}"
                                        data-software-license-count="{{ $software->license_count }}"
                                        data-software-seats-used="{{ $software->seats_used }}"
                                        data-software-renewal="{{ $software->renewal_date?->format('d M Y') }}"
                                        data-software-computer="{{ $software->targetComputer ? $software->targetComputer->manufacturer.' '.$software->targetComputer->model : 'Not applicable' }}"
                                        data-software-status="{{ $isExpired ? 'Expired' : ($isExpiring ? 'Expiring soon' : 'Active') }}"
                                        data-software-product-key="••••••••••••"
                                        data-software-activation="{{ $software->activation_date?->format('d M Y') ?? 'Not provided' }}"
                                        data-software-duration="{{ $software->duration_months ? $software->durationLabel() : 'Perpetual / N/A' }}"
                                        data-software-available="{{ $software->license_type === 'Freeware' ? 'N/A' : $software->availableSeatCount() }}"
                                        data-software-id="{{ $software->id }}"
                                        data-software-account-url="{{ route('admin.software.accounts.store', $software) }}"
                                        data-software-accounts="{{ json_encode($software->accounts->map(fn ($account) => [
                                            'name' => $account->account_name,
                                        ])) }}"
                                        data-software-assignments="{{ json_encode($software->licenseAssignments->map(fn ($assignment) => [
                                            'seat' => $assignment->seat_number,
                                            'employee' => $assignment->user?->name ?? 'Unassigned',
                                            'email' => $assignment->user?->email ?? '—',
                                            'license_email' => $assignment->license_email ?? '—',
                                            'has_password' => $assignment->license_password !== null && $assignment->license_password !== '',
                                            'status' => ucfirst($assignment->status),
                                            'release_url' => $assignment->status === 'assigned'
                                                ? route('admin.software.assignments.release', [$software, $assignment])
                                                : null,
                                        ])) }}"
                                    >
                                        <td class="software-name-cell">
                                            <span class="software-name-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                                            </span>
                                            <strong>{{ $software->name }}</strong>
                                        </td>
                                        <td>
                                            @if ($software->targetComputer)
                                                <strong>{{ $software->targetComputer->manufacturer }} {{ $software->targetComputer->model }}</strong>
                                            @else
                                                Not applicable
                                            @endif
                                        </td>
                                        <td>{{ $software->publisher }}</td>
                                        <td>{{ $software->license_type }}</td>
                                        <td>
                                            @if ($software->license_type === 'Freeware')
                                                Freeware
                                            @else
                                                {{ $software->seats_used }} / {{ $software->license_count }}
                                            @endif
                                        </td>
                                        <td><span class="software-status-pill {{ $isExpired ? 'software-status-expired' : ($isExpiring ? 'software-status-expiring' : '') }}">{{ $isExpired ? 'Expired' : ($isExpiring ? 'Expiring soon' : 'Active') }}</span></td>
                                        <td class="software-action-cell">
                                            <div class="software-action-buttons">
                                                <button class="software-icon-button" type="button" data-software-view aria-label="View {{ $software->name }} details" title="View details">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                                                </button>
                                                <button class="software-icon-button" type="button" data-software-edit aria-label="Edit {{ $software->name }}" title="Edit software"
                                                    data-edit-url="{{ route('admin.software.update', $software) }}"
                                                    data-name="{{ $software->name }}"
                                                    data-version="{{ $software->version }}"
                                                    data-publisher="{{ $software->publisher }}"
                                                    data-category="{{ $software->category }}"
                                                    data-license-type="{{ $software->license_type }}"
                                                    data-license-count="{{ $software->license_count }}"
                                                    data-activation-date="{{ $software->activation_date?->toDateString() }}"
                                                    data-duration-months="{{ $software->duration_months }}"
                                                    data-renewal-date="{{ $software->renewal_date?->toDateString() }}"
                                                    data-target-computer="{{ $software->target_computer_id }}">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 20h4l11-11-4-4L4 16v4Zm10-14 4 4"></path></svg>
                                                </button>
                                                <form method="POST" action="{{ route('admin.software.archive', $software) }}" data-delete-software-form data-delete-confirmation data-delete-name="{{ $software->name }}" data-delete-action="Archive" data-delete-message="Archive this software title? It will be removed from active inventory and can be restored from Archive.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="software-icon-button" type="submit" data-archive-software="{{ $software->name }}" aria-label="Archive {{ $software->name }}" title="Archive software">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v5H3zM5 9v11h14V9M9 13h6"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="software-empty-row" data-software-empty hidden>
                                    <td colspan="7">No software titles match the selected filters.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="software-catalog-footer">
                        <span data-software-summary aria-live="polite">Showing 0 software titles</span>
                        <nav class="software-pagination" aria-label="Software catalog pages">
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
                id="software-details-modal"
                title="Software details"
                description="Complete license and installation details for this software title."
                data-software-details-modal
            >
                <dl class="software-detail-list">
                    <div><dt>Software</dt><dd data-software-detail="name"></dd></div>
                    <div><dt>Version</dt><dd data-software-detail="version"></dd></div>
                    <div><dt>Category</dt><dd data-software-detail="category"></dd></div>
                    <div><dt>Installed on</dt><dd data-software-detail="computer"></dd></div>
                    <div><dt>Publisher</dt><dd data-software-detail="publisher"></dd></div>
                    <div><dt>License type</dt><dd data-software-detail="license-type"></dd></div>
                    <div><dt>License seats</dt><dd data-software-detail="license-count"></dd></div>
                    <div><dt>Assigned seats</dt><dd data-software-detail="seats-used"></dd></div>
                    <div><dt>Available seats</dt><dd data-software-detail="available"></dd></div>
                    <div><dt>Product key</dt><dd data-software-detail="product-key"></dd></div>
                    <div><dt>Activation date</dt><dd data-software-detail="activation"></dd></div>
                    <div><dt>Duration</dt><dd data-software-detail="duration"></dd></div>
                    <div><dt>Renewal date</dt><dd data-software-detail="renewal"></dd></div>
                    <div><dt>Status</dt><dd data-software-detail="status"></dd></div>
                </dl>
                <div class="software-seat-details">
                    <h3>Seat Assignments</h3>
                    <div class="table-scroll">
                        <table class="software-table">
                            <thead><tr><th>Seat</th><th>Employee</th><th>Employee Email</th><th>License Email</th><th>Password</th><th>Status</th><th>Action</th></tr></thead>
                            <tbody data-software-detail-assignments></tbody>
                        </table>
                    </div>
                </div>
                <div class="software-seat-details">
                    <div class="software-account-heading">
                        <h3>Software Login Accounts</h3>
                        <button class="button button-secondary" type="button" data-software-add-account>Add account</button>
                    </div>
                    <div class="table-scroll">
                        <table class="software-table">
                            <thead><tr><th>Account</th><th>Username</th><th>Password</th></tr></thead>
                            <tbody data-software-detail-accounts></tbody>
                        </table>
                    </div>
                </div>
                <footer class="app-modal-footer software-details-footer">
                    <span>Software inventory</span>
                    <div><button class="app-modal-cancel" type="button" data-modal-close>Close</button></div>
                </footer>
            </x-modal>

            <x-modal
                id="software-account-modal"
                title="Add software account"
                description="Store an additional login account for this software."
                data-open-on-load="{{ $errors->softwareAccount->any() ? 'true' : 'false' }}"
            >
                <form
                    class="app-modal-form software-account-form"
                    method="POST"
                    action="{{ old('account_software_id') ? route('admin.software.accounts.store', old('account_software_id')) : '#' }}"
                    data-modal-form
                    data-server-submit
                >
                    @csrf
                    <input type="hidden" name="account_software_id" value="{{ old('account_software_id') }}">
                    @if ($errors->softwareAccount->any())
                        <div class="user-form-errors" role="alert">
                            <p>Please correct the account details:</p>
                            <ul>
                                @foreach ($errors->softwareAccount->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="software-account-fields">
                        <label class="app-modal-field">
                            <span>Account name *</span>
                            <input name="account_name" type="text" value="{{ old('account_name') }}" maxlength="100" required>
                        </label>
                        <label class="app-modal-field">
                            <span>Username / Email *</span>
                            <input name="username" type="text" value="{{ old('username') }}" maxlength="255" autocomplete="off" required>
                        </label>
                        <label class="app-modal-field">
                            <span>Password *</span>
                            <input name="password" type="password" maxlength="1024" autocomplete="new-password" required>
                        </label>
                        <label class="app-modal-field">
                            <span>Confirm password *</span>
                            <input name="password_confirmation" type="password" maxlength="1024" autocomplete="new-password" required>
                        </label>
                    </div>
                    <p class="user-field-hint software-account-security-note">Login credentials are encrypted before storage and masked in the software details.</p>
                    <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>
                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div>
                            <button class="app-modal-cancel" type="button" data-modal-close>Cancel</button>
                            <button class="app-modal-save" type="submit">Save account</button>
                        </div>
                    </footer>
                </form>
            </x-modal>

            <x-modal
                id="software-modal"
                title="Add Software"
                description="Add a software title and track its license allocation."
                data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
            >
                <form
                    class="app-modal-form software-modal-form"
                    method="POST"
                    action="{{ route('admin.software.store') }}"
                    data-modal-form
                    data-server-submit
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
                    <div class="software-wizard-progress" data-software-wizard-progress aria-label="Add software progress">
                        <div class="active" data-software-progress-step><span>1</span><small>Software Information</small></div>
                        <div data-software-progress-step><span>2</span><small>License &amp; Assignment</small></div>
                    </div>

                    <section class="software-wizard-step" data-software-wizard-step>
                        <section class="software-modal-section">
                            <h3 class="software-modal-section-heading">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="14" height="11" rx="1.5"></rect><path d="M7 19h6m-3-4v4m9-7h2v8h-6v-8h2m1-3v3"></path></svg>
                                <span>Software Information</span>
                            </h3>
                            <div class="software-modal-fields software-information-fields">
                                <label class="app-modal-field">
                                    <span>Software name <span class="software-required-marker">*</span></span>
                                    <input name="name" type="text" value="{{ old('name') }}" placeholder="Enter software name" required maxlength="160">
                                </label>
                                <label class="app-modal-field">
                                    <span>Version</span>
                                    <input name="version" type="text" value="{{ old('version') }}" placeholder="Enter version" maxlength="80">
                                </label>
                                <label class="app-modal-field">
                                    <span>Publisher <span class="software-required-marker">*</span></span>
                                    <input name="publisher" type="text" value="{{ old('publisher') }}" placeholder="Enter publisher" required maxlength="120">
                                </label>
                                <label class="app-modal-field">
                                    <span>Category <span class="software-required-marker">*</span></span>
                                    <select name="category" required>
                                        <option value="">Select category</option>
                                        <option value="productivity" @selected(old('category') === 'productivity')>Productivity</option>
                                        <option value="design" @selected(old('category') === 'design')>Design</option>
                                        <option value="operating_system" @selected(old('category') === 'operating_system')>Operating system</option>
                                        <option value="engineering" @selected(old('category') === 'engineering')>Engineering</option>
                                        <option value="communication" @selected(old('category') === 'communication')>Communication</option>
                                        <option value="utility" @selected(old('category') === 'utility')>Utility</option>
                                        <option value="other" @selected(old('category') === 'other')>Other</option>
                                    </select>
                                </label>
                                <label class="app-modal-field software-product-key-field">
                                    <span>Product key <span class="software-required-marker" data-software-product-key-required hidden>*</span></span>
                                    <input name="product_key" type="password" value="{{ old('product_key') }}" placeholder="Enter product key (if applicable)" maxlength="255" autocomplete="off" data-software-product-key>
                                    <small class="user-field-hint">Stored securely and masked in the details view.</small>
                                </label>
                            </div>
                        </section>

                        <section class="software-modal-section">
                            <h3 class="software-modal-section-heading">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4 6v5c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V6l-8-3Z"></path><path d="m9 12 2 2 4-4"></path></svg>
                                <span>License Information</span>
                            </h3>
                            <div class="software-modal-fields software-license-fields">
                                <label class="app-modal-field">
                                    <span>License type <span class="software-required-marker">*</span></span>
                                    <select name="license_type" required data-software-license-type-input>
                                        <option value="Subscription" @selected(old('license_type', 'Subscription') === 'Subscription')>Subscription</option>
                                        <option value="Perpetual" @selected(old('license_type') === 'Perpetual')>Perpetual</option>
                                        <option value="Volume License" @selected(old('license_type') === 'Volume License')>Volume License</option>
                                        <option value="Freeware" @selected(old('license_type') === 'Freeware')>Freeware</option>
                                    </select>
                                </label>
                                <label class="app-modal-field">
                                    <span>Total number of seats <span class="software-required-marker">*</span></span>
                                    <input name="license_count" type="number" min="1" max="100000" value="{{ old('license_count', 1) }}" data-software-license-count>
                                </label>
                                <label class="app-modal-field">
                                    <span>Activation date <span class="software-required-marker" data-software-activation-required>*</span></span>
                                    <input name="activation_date" type="date" value="{{ old('activation_date') }}" data-software-activation-date>
                                </label>
                                <div class="app-modal-field software-duration-field">
                                    <label for="software-duration-input">
                                        Duration <span class="software-required-marker" data-software-duration-required>*</span>
                                    </label>
                                    <div class="software-duration-control">
                                        <input id="software-duration-input" name="duration" type="number" min="1" max="120" value="{{ old('duration') }}" placeholder="Enter duration" data-software-duration>
                                        <select name="duration_unit" aria-label="Duration unit" data-software-duration-unit>
                                            <option value="months" @selected(old('duration_unit', 'months') === 'months')>Months</option>
                                            <option value="years" @selected(old('duration_unit') === 'years')>Years</option>
                                        </select>
                                    </div>
                                </div>
                                <label class="app-modal-field software-renewal-field">
                                    <span>Expiration / renewal date <span class="software-required-marker" data-software-renewal-required>*</span></span>
                                    <input name="renewal_date" type="date" value="{{ old('renewal_date') }}" data-software-renewal-date readonly>
                                </label>
                                <input name="seats_used" type="hidden" value="{{ old('seats_used', 0) }}" data-software-seats-used>
                            </div>
                        </section>
                    </section>

                    <section class="software-wizard-step" data-software-wizard-step hidden>
                        <section class="software-modal-section software-assignment-section">
                            <div class="software-modal-section-heading software-assignment-section-heading">
                                <h3>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"></circle><path d="M3 20c.5-4 2.5-6 6-6s5.5 2 6 6m2-10h5m-2.5-2.5v5"></path></svg>
                                    <span>Assignment Details</span>
                                </h3>
                                <button class="software-assignment-add" type="button" data-add-software-assignment>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                                    Add Assignment
                                </button>
                            </div>
                            <div class="software-assignment-content">
                                <div class="software-assignment-list" data-software-assignment-list>
                                    <div class="software-assignment-row" data-software-assignment-row>
                                        <label class="app-modal-field">
                                            <span>Employee <span class="software-required-marker">*</span></span>
                                            <select name="assignments[0][user_id]" data-assignment-user>
                                                <option value="">Select employee</option>
                                                @foreach ($employees as $employee)
                                                    <option value="{{ $employee->id }}" data-email="{{ $employee->email }}">
                                                        {{ $employee->name }} · {{ $employee->employee_number }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <label class="app-modal-field">
                                            <span>Email / Account</span>
                                            <input type="email" value="" placeholder="Employee email" readonly data-assignment-email>
                                        </label>
                                        <label class="app-modal-field">
                                            <span>License Email <span class="software-required-marker">*</span></span>
                                            <input name="assignments[0][license_email]" type="email" placeholder="License email" autocomplete="off" data-assignment-license-email>
                                        </label>
                                        <label class="app-modal-field">
                                            <span>License Password <span class="software-required-marker">*</span></span>
                                            <input name="assignments[0][license_password]" type="password" maxlength="1024" placeholder="License password" autocomplete="new-password" data-assignment-license-password>
                                        </label>
                                        <label class="app-modal-field">
                                            <span>Seat No. <span class="software-required-marker">*</span></span>
                                            <input name="assignments[0][seat_number]" type="number" min="1" value="1" data-assignment-seat>
                                        </label>
                                        <button class="software-assignment-remove" type="button" aria-label="Remove assignment" data-remove-software-assignment>
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3"></path></svg>
                                        </button>
                                    </div>
                                </div>
                                <p class="software-assignment-note">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="M12 11v5m0-8h.01"></path></svg>
                                    Each assigned seat needs an employee and its license email and password. Assigned seats cannot exceed the total seats.
                                </p>
                                <p class="software-seat-summary" data-software-seat-summary>Total 1 · Assigned 0 · Available 1</p>
                            </div>
                        </section>
                    </section>

                    <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>

                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div>
                            <button class="app-modal-cancel" type="button" data-software-wizard-cancel data-modal-close>Cancel</button>
                            <button class="app-modal-cancel" type="button" data-software-wizard-back hidden>Back</button>
                            <button class="app-modal-save" type="button" data-software-wizard-next>Next</button>
                            <button class="app-modal-save" type="submit" data-software-wizard-save hidden>Save software</button>
                        </div>
                    </footer>
                </form>
            </x-modal>

            <x-modal id="software-edit-modal" title="Edit software" description="Update software and license information.">
                <form class="app-modal-form software-modal-form" method="POST" data-software-edit-form data-server-submit>
                    @csrf
                    @method('PATCH')
                    <div class="computer-registration-fields">
                        <label class="app-modal-field"><span>Software name *</span><input name="name" type="text" required data-edit-name></label>
                        <label class="app-modal-field"><span>Version</span><input name="version" type="text" data-edit-version></label>
                        <label class="app-modal-field"><span>Publisher *</span><input name="publisher" type="text" required data-edit-publisher></label>
                        <label class="app-modal-field"><span>Category *</span>
                            <select name="category" required data-edit-category>
                                @foreach (['productivity','design','operating_system','engineering','communication','utility','other'] as $category)
                                    <option value="{{ $category }}">{{ str_replace('_', ' ', ucfirst($category)) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="app-modal-field"><span>License type *</span>
                            <select name="license_type" required data-edit-license-type>
                                <option>Subscription</option><option>Perpetual</option><option>Volume License</option><option>Freeware</option>
                            </select>
                        </label>
                        <label class="app-modal-field"><span>Product key</span><input name="product_key" type="password" maxlength="255" autocomplete="off"></label>
                        <label class="app-modal-field"><span>Activation date</span><input name="activation_date" type="date" data-edit-activation></label>
                        <div class="app-modal-field software-duration-field">
                            <label for="software-edit-duration-input">Duration</label>
                            <div class="software-duration-control">
                                <input id="software-edit-duration-input" name="duration" type="number" min="1" max="120" data-edit-duration>
                                <select name="duration_unit" aria-label="Duration unit" data-edit-duration-unit>
                                    <option value="months">Months</option>
                                    <option value="years">Years</option>
                                </select>
                            </div>
                        </div>
                        <label class="app-modal-field"><span>Total seats *</span><input name="license_count" type="number" min="1" max="100000" required data-edit-license-count></label>
                        <label class="app-modal-field"><span>Renewal date</span><input name="renewal_date" type="date" readonly data-edit-renewal></label>
                        <label class="app-modal-field"><span>IT Equipment</span>
                            <select name="target_computer_id" data-edit-computer>
                                <option value="">Choose a computer</option>
                                @foreach ($computers as $computer)
                                    <option value="{{ $computer->id }}">{{ $computer->asset_id }} · {{ $computer->manufacturer }} {{ $computer->model }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                    <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>
                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div><button class="app-modal-cancel" type="button" data-modal-close>Cancel</button><button class="app-modal-save" type="submit">Save changes</button></div>
                    </footer>
                </form>
            </x-modal>

            <x-delete-confirmation-modal />
        </div>
    </div>
</body>
</html>
