<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Computer Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="computers" />

        <div class="dashboard-main">
            <x-header title="Computer Details" />

            <main class="dashboard-content employee-dashboard-content">
                <section class="page-heading employee-page-heading">
                    <div>
                        <h1>Computer details</h1>
                        <p>Information about equipment assigned to your account.</p>
                    </div>
                    <a class="button button-secondary" href="{{ route('employee.computers.index') }}">Back to My Computer</a>
                </section>

                <section class="panel employee-portal-panel employee-portal-details">
                    <dl class="employee-portal-detail-grid">
                        <div><dt>Equipment name</dt><dd>Computer</dd></div>
                        <div><dt>Asset ID</dt><dd>{{ $computer->asset_id }}</dd></div>
                        <div><dt>Brand</dt><dd>{{ $computer->manufacturer }}</dd></div>
                        <div><dt>Model</dt><dd>{{ $computer->model }}</dd></div>
                        <div><dt>Serial number</dt><dd>{{ $computer->serial_number }}</dd></div>
                        <div><dt>Equipment category</dt><dd>Computer</dd></div>
                        <div><dt>Date assigned</dt><dd>{{ $computer->assigned_at?->format('M j, Y') ?? 'Not recorded' }}</dd></div>
                        <div><dt>Equipment status</dt><dd><span class="employee-equipment-status">{{ ucfirst($computer->status) }}</span></dd></div>
                        <div><dt>Operating system</dt><dd>{{ $computer->operating_system ?: 'Not recorded' }}</dd></div>
                        <div><dt>Location</dt><dd>{{ $computer->location }}</dd></div>
                        <div><dt>Processor</dt><dd>{{ $computer->processor ?: 'Not recorded' }}</dd></div>
                        <div><dt>Memory</dt><dd>{{ $computer->memory ?: 'Not recorded' }}</dd></div>
                        <div><dt>Storage</dt><dd>{{ $computer->storage ?: 'Not recorded' }}</dd></div>
                        <div><dt>Warranty expires</dt><dd>{{ $computer->warranty_expires?->format('M j, Y') ?? 'Not recorded' }}</dd></div>
                    </dl>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
