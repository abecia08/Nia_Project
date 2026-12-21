<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Software Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="software" />

        <div class="dashboard-main">
            <x-header title="Software Details" />

            <main class="dashboard-content employee-dashboard-content">
                @php
                    $software = $assignment->software;
                    $licenseStatus = $software->licenseStatus();
                    $licenseStatusClass = match ($licenseStatus) {
                        'Expiring Soon' => 'expiring',
                        'Expired' => 'expired',
                        default => 'active',
                    };
                @endphp

                <section class="page-heading employee-page-heading">
                    <div>
                        <h1>{{ $software->name }}</h1>
                        <p>License seat {{ $assignment->seat_number }} · Assigned software information.</p>
                    </div>
                    <a class="button button-secondary" href="{{ route('employee.software.index') }}">Back to My Software</a>
                </section>

                <section class="panel employee-portal-panel employee-portal-details">
                    <dl class="employee-portal-detail-grid">
                        <div><dt>Software name</dt><dd>{{ $software->name }}</dd></div>
                        <div><dt>Version</dt><dd>{{ $software->version ?: 'Not recorded' }}</dd></div>
                        <div><dt>Publisher</dt><dd>{{ $software->publisher }}</dd></div>
                        <div><dt>License type</dt><dd>{{ $software->license_type }}</dd></div>
                        <div><dt>Software account email / username</dt><dd>
                            @forelse ($software->accounts as $account)
                                <span class="employee-account-identifier">{{ $account->username }}</span>
                            @empty
                                Not provided
                            @endforelse
                        </dd></div>
                        <div><dt>Date activated</dt><dd>{{ $software->activation_date?->format('M j, Y') ?? 'Not recorded' }}</dd></div>
                        <div><dt>Duration</dt><dd>{{ $software->durationLabel() }}</dd></div>
                        <div><dt>Expiration date</dt><dd>{{ $software->renewal_date?->format('M j, Y') ?? ($software->license_type === 'Perpetual' ? 'No expiry' : 'Not recorded') }}</dd></div>
                        <div><dt>License status</dt><dd><span class="employee-license-status employee-license-status-{{ $licenseStatusClass }}">{{ $licenseStatus }}</span></dd></div>
                        <div><dt>Assignment status</dt><dd>{{ ucfirst($assignment->status) }}</dd></div>
                        <div><dt>Assigned seat</dt><dd>{{ $assignment->seat_number }}</dd></div>
                        <div><dt>Assigned computer</dt><dd>{{ $assignment->computer ? $assignment->computer->manufacturer.' '.$assignment->computer->model.' · '.$assignment->computer->asset_id : 'Not recorded' }}</dd></div>
                    </dl>
                    <p class="employee-portal-security-note">Product keys and passwords are protected and are not displayed in the employee portal.</p>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
