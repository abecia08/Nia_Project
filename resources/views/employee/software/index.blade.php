<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS My Software</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="software" />

        <div class="dashboard-main">
            <x-header title="My Software" />

            <main class="dashboard-content employee-dashboard-content employee-inventory-page">
                <section class="employee-inventory-hero employee-software-hero">
                    <span class="employee-inventory-hero-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                    </span>
                    <div class="employee-inventory-hero-copy">
                        <h1>My Software</h1>
                        <p>View software licenses assigned to your account. Product keys and passwords are never shown.</p>
                    </div>
                    <div class="employee-inventory-hero-art employee-software-hero-art" aria-hidden="true">
                        <svg viewBox="0 0 260 170">
                            <rect x="73" y="14" width="112" height="142" rx="11"></rect>
                            <path d="M94 45h70M94 66h70M94 87h70M94 108h48"></path>
                            <circle cx="129" cy="137" r="4"></circle>
                        </svg>
                    </div>
                </section>

                <section class="employee-inventory-stat-grid" aria-label="Assigned software summary">
                    <article class="employee-inventory-stat employee-inventory-stat-green">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                        </span>
                        <div><strong>{{ $assignedSoftwareCount }}</strong><span>Assigned Software</span></div>
                    </article>
                    <article class="employee-inventory-stat employee-inventory-stat-active">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path><circle cx="12" cy="12" r="9"></circle></svg>
                        </span>
                        <div><strong>{{ $activeLicenseCount }}</strong><span>Active Licenses</span></div>
                    </article>
                    <article class="employee-inventory-stat employee-inventory-stat-warning">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                        </span>
                        <div><strong>{{ $expiringSoonCount }}</strong><span>Expiring Soon</span></div>
                    </article>
                    <a class="employee-inventory-help-card" href="{{ route('employee.request-assessment.create') }}">
                        <span class="employee-inventory-help-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M9.8 9a2.3 2.3 0 1 1 3.9 1.7c-1.1 1-1.7 1.2-1.7 2.8m0 3h.01"></path></svg>
                        </span>
                        <span><strong>Need Help?</strong><small>Submit an IT Support Request <span aria-hidden="true">→</span></small></span>
                    </a>
                </section>

                <section class="panel employee-portal-panel employee-inventory-panel">
                    <form class="employee-inventory-toolbar employee-software-toolbar" method="GET" action="{{ route('employee.software.index') }}">
                        <label class="employee-inventory-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <span class="sr-only">Search assigned software</span>
                            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search your assigned software...">
                        </label>
                        <label class="employee-inventory-select">
                            <span class="sr-only">License type</span>
                            <select name="license_type">
                                <option value="">All License Types</option>
                                @foreach ($licenseTypes as $licenseType)
                                    <option value="{{ $licenseType }}" @selected(($filters['license_type'] ?? '') === $licenseType)>{{ $licenseType }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="employee-inventory-select">
                            <span class="sr-only">License status</span>
                            <select name="status">
                                <option value="">All Status</option>
                                @foreach ($licenseStatuses as $licenseStatus)
                                    <option value="{{ $licenseStatus }}" @selected(($filters['status'] ?? '') === $licenseStatus)>{{ $licenseStatus }}</option>
                                @endforeach
                            </select>
                        </label>
                        <div class="employee-inventory-toolbar-actions">
                            <a class="employee-inventory-clear" href="{{ route('employee.software.index') }}">Clear</a>
                            <button class="employee-inventory-refresh" type="submit">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"></path><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"></path></svg>
                                Refresh
                            </button>
                        </div>
                    </form>

                    @if ($assignments->isNotEmpty())
                        <div class="employee-portal-table-scroll employee-inventory-table-scroll">
                            <table class="employee-portal-table employee-inventory-table employee-software-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Software Name</th>
                                        <th scope="col">Version</th>
                                        <th scope="col">Publisher</th>
                                        <th scope="col">License Type</th>
                                        <th scope="col">Account Email / Username</th>
                                        <th scope="col">Date Activated</th>
                                        <th scope="col">Duration</th>
                                        <th scope="col">Expiration Date</th>
                                        <th scope="col">License Status</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($assignments as $assignment)
                                        @php
                                            $software = $assignment->software;
                                            $licenseStatus = $software->licenseStatus();
                                            $licenseStatusClass = match ($licenseStatus) {
                                                'Expiring Soon' => 'expiring',
                                                'Expired' => 'expired',
                                                default => 'active',
                                            };
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="employee-inventory-name">
                                                    <span class="employee-inventory-item-icon employee-software-item-icon" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                                                    </span>
                                                    <span><strong>{{ $software->name }}</strong><small>Seat {{ $assignment->seat_number }}</small></span>
                                                </div>
                                            </td>
                                            <td>{{ $software->version ?: '—' }}</td>
                                            <td>{{ $software->publisher }}</td>
                                            <td><span class="employee-inventory-category">{{ $software->license_type }}</span></td>
                                            <td>
                                                @forelse ($software->accounts as $account)
                                                    <span class="employee-account-identifier">{{ $account->username }}</span>
                                                @empty
                                                    <span>Not provided</span>
                                                @endforelse
                                            </td>
                                            <td>{{ $software->activation_date?->format('M j, Y') ?? 'Not recorded' }}</td>
                                            <td>{{ $software->durationLabel() }}</td>
                                            <td>{{ $software->renewal_date?->format('M j, Y') ?? ($software->license_type === 'Perpetual' ? 'No expiry' : 'Not recorded') }}</td>
                                            <td><span class="employee-license-status employee-license-status-{{ $licenseStatusClass }}">{{ $licenseStatus }}</span></td>
                                            <td><a class="employee-inventory-view" href="{{ route('employee.software.show', $assignment) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>View</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="employee-portal-pagination employee-inventory-pagination">
                            <span>Showing {{ $assignments->firstItem() }}–{{ $assignments->lastItem() }} of {{ $assignments->total() }} records</span>
                            {{ $assignments->links() }}
                        </div>
                    @else
                        <div class="employee-portal-empty employee-inventory-empty">
                            <h2>No assigned software found</h2>
                            <p>Software licenses assigned to your account will appear here. Adjust your search or license filter if needed.</p>
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>
</html>
