<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Computer Management</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="computers" />

        <div class="dashboard-main">
            <x-header title="Computer Management" />

            <main class="dashboard-content computer-management-content">
                @if (session('status'))
                    <x-alert :message="session('status')" type="success" />
                @endif

                <section class="page-heading computer-page-heading">
                    <div>
                        <h1>Computer Management</h1>
                        <p>Track, assign and maintain every computer in your organization.</p>
                    </div>
                    <div class="page-actions">
                        <button class="button button-secondary" type="button" data-export-computers>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                            Export
                        </button>
                        <button class="button button-primary computer-add-button" type="button" data-modal-open="computer-modal">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            Add computer
                        </button>
                    </div>
                </section>

                <section class="computer-stats-grid" aria-label="Computer statistics">
                    <article class="computer-stat-card metric-card-green">
                        <p>Total computers</p>
                        <strong>{{ $computerCount }}</strong>
                        <small>Registered inventory</small>
                    </article>
                    <article class="computer-stat-card metric-card-blue">
                        <p>Assigned</p>
                        <strong>{{ $assignedCount }}</strong>
                        <small>Assigned to a user</small>
                    </article>
                    <article class="computer-stat-card metric-card-gold">
                        <p>Available</p>
                        <strong>{{ $availableCount }}</strong>
                        <small>Ready for deployment</small>
                    </article>
                    <article class="computer-stat-card metric-card-slate">
                        <p>Under maintenance</p>
                        <strong>{{ $maintenanceCount }}</strong>
                        <small>Being serviced</small>
                    </article>
                </section>

                <section class="panel computer-inventory" data-computer-directory aria-label="IT assets inventory">
                    <div class="computer-inventory-heading">
                        <h2>IT assets inventory <span>{{ $computerCount }} IT assets</span></h2>
                    </div>

                    <div class="computer-inventory-tabs" role="tablist" aria-label="Filter computers by status">
                        <button class="active" type="button" role="tab" aria-selected="true" data-computer-tab="all">All computers ({{ $computerCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-computer-tab="assigned">Assigned ({{ $assignedCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-computer-tab="available">Available ({{ $availableCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-computer-tab="maintenance">Maintenance ({{ $maintenanceCount }})</button>
                    </div>

                    <div class="computer-inventory-toolbar">
                        <label class="computer-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <input type="search" placeholder="Search IT assets..." aria-label="Search IT assets" data-computer-search>
                        </label>
                        <label class="computer-filter-label">
                            <span class="sr-only">Filter by department</span>
                            <select aria-label="Filter by location" data-computer-department>
                                <option value="">All locations</option>
                                <option>HQ · IT storage</option>
                                <option>Head office</option>
                                <option>Branch office</option>
                                <option>Warehouse</option>
                            </select>
                        </label>
                        <label class="computer-filter-label">
                            <span class="sr-only">Filter by status</span>
                            <select aria-label="Filter by status" data-computer-status-filter>
                                <option value="">All statuses</option>
                                <option value="assigned">Assigned</option>
                                <option value="available">Available</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="offline">Offline</option>
                            </select>
                        </label>
                    </div>

                    <div class="table-scroll computer-table-scroll">
                        <table class="computer-inventory-table">
                            <thead>
                                <tr>
                                    <th scope="col">IT Asset / Asset ID</th>
                                    <th scope="col">Assigned to</th>
                                    <th scope="col">Location</th>
                                    <th scope="col">Serial number</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($computers as $computer)
                                    <tr
                                        data-computer-row
                                        data-computer-status="{{ $computer->status }}"
                                        data-computer-department="{{ $computer->location }}"
                                        data-computer-name="{{ $computer->manufacturer }} {{ $computer->model }}"
                                        data-computer-device-type="{{ $computer->device_type }}"
                                        data-computer-asset-id="{{ $computer->asset_id }}"
                                        data-computer-serial-number="{{ $computer->serial_number }}"
                                        data-computer-manufacturer="{{ $computer->manufacturer }}"
                                        data-computer-model="{{ $computer->model }}"
                                        data-computer-processor="{{ $computer->processor }}"
                                        data-computer-memory="{{ $computer->memory }}"
                                        data-computer-storage="{{ $computer->storage }}"
                                        data-computer-storage-type="{{ $computer->storage_type }}"
                                        data-computer-storage-capacity="{{ $computer->storage_capacity }}"
                                        data-computer-operating-system="{{ $computer->operating_system }}"
                                        data-computer-screen-size="{{ $computer->screen_size }}"
                                        data-computer-graphics="{{ $computer->graphics }}"
                                        data-computer-monitor-asset-id="{{ $computer->monitor_asset_id }}"
                                        data-computer-monitor-serial-number="{{ $computer->monitor_serial_number }}"
                                        data-computer-monitor-manufacturer="{{ $computer->monitor_manufacturer }}"
                                        data-computer-monitor-model="{{ $computer->monitor_model }}"
                                        data-computer-monitor-screen-size="{{ $computer->monitor_screen_size }}"
                                        data-computer-monitor-resolution="{{ $computer->monitor_resolution }}"
                                        data-computer-peripherals="{{ is_array($computer->peripherals) ? implode(', ', $computer->peripherals) : '' }}"
                                        data-computer-location="{{ $computer->location }}"
                                        data-computer-user="{{ $computer->user?->name }}"
                                        data-computer-user-email="{{ $computer->user?->email }}"
                                        data-computer-assigned-at="{{ $computer->assigned_at?->format('d M Y') }}"
                                        data-computer-warranty="{{ $computer->warranty_expires?->format('d M Y') }}"
                                        data-computer-archive-url="{{ route('admin.computers.archive', $computer) }}"
                                    >
                                        <td class="computer-device-cell">
                                            <span class="computer-device-icon" aria-hidden="true">
                                                <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                                            </span>
                                            <span class="computer-device-copy">
                                                <strong>{{ $computer->manufacturer }} {{ $computer->model }}</strong>
                                                <small>{{ $computer->asset_id }}</small>
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $computer->user?->name ?? 'Not assigned' }}</strong>
                                            <small>{{ $computer->user?->email ?? 'Ready for deployment' }}</small>
                                        </td>
                                        <td>{{ $computer->location }}</td>
                                        <td>{{ $computer->serial_number }}</td>
                                        <td><span class="computer-status-pill computer-status-{{ $computer->status }}">{{ ucfirst($computer->status) }}</span></td>
                                        <td class="computer-action-cell">
                                            <div class="computer-action-buttons">
                                                <button class="computer-icon-button" type="button" data-computer-view aria-label="View {{ $computer->manufacturer }} {{ $computer->model }} details" title="View details">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                                                </button>
                                                <form method="POST" action="{{ route('admin.computers.archive', $computer) }}" data-delete-computer-form data-delete-confirmation data-delete-name="{{ $computer->manufacturer }} {{ $computer->model }}" data-delete-action="Archive" data-delete-message="Archive this computer? It will be removed from active inventory and can be restored from Archive.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="computer-icon-button" type="submit" data-archive-computer="{{ $computer->manufacturer }} {{ $computer->model }}" aria-label="Archive {{ $computer->manufacturer }} {{ $computer->model }}" title="Archive computer">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v5H3zM5 9v11h14V9M9 13h6"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="computer-empty-row" data-computer-empty hidden>
                                    <td colspan="6">No IT assets match the selected filters.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="computer-inventory-footer">
                        <span data-computer-summary aria-live="polite">Showing 0 IT assets</span>
                        <nav class="computer-pagination" aria-label="IT assets inventory pages">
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
                id="computer-modal"
                title="Register a computer"
                description="Choose a device type to show the matching hardware and assignment fields."
                data-open-on-load="{{ $errors->any() ? 'true' : 'false' }}"
            >
                <form
                    class="app-modal-form computer-modal-form"
                    data-modal-form
                    data-server-submit
                    data-computer-initial-step="{{ $errors->hasAny(['location', 'user_id', 'status', 'assigned_at', 'warranty_expires']) ? 1 : 0 }}"
                    method="POST"
                    action="{{ route('admin.computers.store') }}"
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

                    @php($selectedEmployee = $users->firstWhere('id', old('user_id')))

                    <div class="software-wizard-progress" data-computer-wizard-progress aria-label="Register a computer progress">
                        <div class="active" data-computer-progress-step><span>1</span><small>Device Information</small></div>
                        <div data-computer-progress-step><span>2</span><small>Assignment Information</small></div>
                    </div>

                    <section class="software-wizard-step" data-computer-wizard-step>
                        <section class="software-modal-section computer-device-type-card">
                            <h3 class="software-modal-section-heading">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4"></path></svg>
                                <span>Device Type</span>
                            </h3>
                            <div class="computer-registration-fields computer-device-type-fields">
                                <label class="app-modal-field computer-device-selector">
                                    <span>Device Type *</span>
                                    <select name="device_type" required data-computer-device-type>
                                        <option value="">Select Desktop or Laptop</option>
                                        @foreach (\App\Models\Computer::DEVICE_TYPES as $deviceType)
                                            <option value="{{ $deviceType }}" @selected(old('device_type', 'Desktop') === $deviceType)>{{ $deviceType }}</option>
                                        @endforeach
                                    </select>
                                </label>
                            </div>
                        </section>

                    <fieldset class="computer-device-section software-modal-section" data-device-section="Desktop" aria-labelledby="computer-system-unit-heading" hidden disabled>
                        <h3 class="software-modal-section-heading" id="computer-system-unit-heading">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M9 7h6m-6 4h6m-6 4h2"></path></svg>
                            <span>System Unit Information</span>
                        </h3>
                        <div class="computer-registration-fields">
                            <label class="app-modal-field">
                                <span>Asset ID *</span>
                                <input name="asset_id" type="text" value="{{ old('asset_id') }}" maxlength="80" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Serial Number *</span>
                                <input name="serial_number" type="text" value="{{ old('serial_number') }}" maxlength="120" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Manufacturer *</span>
                                <select name="manufacturer" required>
                                    <option value="">Select manufacturer</option>
                                    @foreach (\App\Models\Computer::MANUFACTURERS as $manufacturer)
                                        <option value="{{ $manufacturer }}" @selected(old('manufacturer') === $manufacturer)>{{ $manufacturer }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Model *</span>
                                <input name="model" type="text" value="{{ old('model') }}" maxlength="160" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Processor *</span>
                                <select name="processor" required>
                                    <option value="">Select processor</option>
                                    @foreach (\App\Models\Computer::PROCESSORS as $processor)
                                        <option value="{{ $processor }}" @selected(old('processor') === $processor)>{{ $processor }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>RAM *</span>
                                <select name="memory" required>
                                    <option value="">Select RAM</option>
                                    @foreach (\App\Models\Computer::MEMORY_OPTIONS as $memory)
                                        <option value="{{ $memory }}" @selected(old('memory') === $memory)>{{ $memory }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Storage Type *</span>
                                <select name="storage_type" required>
                                    <option value="">Select storage type</option>
                                    @foreach (\App\Models\Computer::STORAGE_TYPES as $storageType)
                                        <option value="{{ $storageType }}" @selected(old('storage_type') === $storageType)>{{ $storageType }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Storage Capacity *</span>
                                <select name="storage_capacity" required>
                                    <option value="">Select storage capacity</option>
                                    @foreach (\App\Models\Computer::STORAGE_CAPACITIES as $storageCapacity)
                                        <option value="{{ $storageCapacity }}" @selected(old('storage_capacity') === $storageCapacity)>{{ $storageCapacity }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Operating System *</span>
                                <select name="operating_system" required>
                                    <option value="">Select operating system</option>
                                    @foreach (\App\Models\Computer::OPERATING_SYSTEMS as $operatingSystem)
                                        <option value="{{ $operatingSystem }}" @selected(old('operating_system') === $operatingSystem)>{{ $operatingSystem }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </fieldset>

                    <fieldset class="computer-device-section software-modal-section" data-device-section="Desktop" aria-labelledby="computer-monitor-heading" hidden disabled>
                        <h3 class="software-modal-section-heading" id="computer-monitor-heading">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4"></path></svg>
                            <span>Monitor Information</span>
                        </h3>
                        <div class="computer-registration-fields">
                            <label class="app-modal-field">
                                <span>Monitor Asset ID *</span>
                                <input name="monitor_asset_id" type="text" value="{{ old('monitor_asset_id') }}" maxlength="80" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Monitor Serial Number *</span>
                                <input name="monitor_serial_number" type="text" value="{{ old('monitor_serial_number') }}" maxlength="120" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Manufacturer *</span>
                                <select name="monitor_manufacturer" required>
                                    <option value="">Select manufacturer</option>
                                    @foreach (\App\Models\Computer::MANUFACTURERS as $manufacturer)
                                        <option value="{{ $manufacturer }}" @selected(old('monitor_manufacturer') === $manufacturer)>{{ $manufacturer }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Model *</span>
                                <input name="monitor_model" type="text" value="{{ old('monitor_model') }}" maxlength="160" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Screen Size *</span>
                                <select name="monitor_screen_size" required>
                                    <option value="">Select screen size</option>
                                    @foreach (\App\Models\Computer::MONITOR_SCREEN_SIZES as $screenSize)
                                        <option value="{{ $screenSize }}" @selected(old('monitor_screen_size') === $screenSize)>{{ $screenSize }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Resolution *</span>
                                <select name="monitor_resolution" required>
                                    <option value="">Select resolution</option>
                                    @foreach (\App\Models\Computer::MONITOR_RESOLUTIONS as $resolution)
                                        <option value="{{ $resolution }}" @selected(old('monitor_resolution') === $resolution)>{{ $resolution }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </fieldset>

                    <section class="computer-device-section software-modal-section computer-peripherals-section" data-device-section="Desktop" hidden aria-labelledby="computer-peripherals-heading">
                        <div class="software-modal-section-heading computer-peripherals-heading" id="computer-peripherals-heading">
                            <h3>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="12" rx="2"></rect><path d="M7 9h.01M10 9h.01m3 0h.01m3 0h.01M7 12h.01m3 0h.01m3 0h.01m3 0h.01M9 17v2m6-2v2m-5 0h4"></path></svg>
                                <span>Additional Peripherals</span>
                            </h3>
                            <button class="computer-peripheral-add" type="button" data-add-peripheral>Add Peripheral</button>
                        </div>
                        <div class="computer-peripheral-list" data-computer-peripheral-list>
                            @foreach (is_array(old('peripherals')) ? old('peripherals') : [] as $peripheral)
                                <div class="computer-peripheral-row">
                                    <label class="app-modal-field">
                                        <span>Peripheral name or model *</span>
                                        <input name="peripherals[]" type="text" value="{{ $peripheral }}" maxlength="120" required>
                                    </label>
                                    <button class="computer-peripheral-remove" type="button" data-remove-peripheral aria-label="Remove peripheral">Remove</button>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <fieldset class="computer-device-section software-modal-section" data-device-section="Laptop" aria-labelledby="computer-laptop-heading" hidden disabled>
                        <h3 class="software-modal-section-heading" id="computer-laptop-heading">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="3" width="14" height="15" rx="1.5"></rect><path d="M2 21h20l-2-3H4l-2 3Z"></path></svg>
                            <span>Laptop Information</span>
                        </h3>
                        <div class="computer-registration-fields">
                            <label class="app-modal-field">
                                <span>Asset ID *</span>
                                <input name="asset_id" type="text" value="{{ old('asset_id') }}" maxlength="80" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Serial Number *</span>
                                <input name="serial_number" type="text" value="{{ old('serial_number') }}" maxlength="120" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Manufacturer *</span>
                                <select name="manufacturer" required>
                                    <option value="">Select manufacturer</option>
                                    @foreach (\App\Models\Computer::MANUFACTURERS as $manufacturer)
                                        <option value="{{ $manufacturer }}" @selected(old('manufacturer') === $manufacturer)>{{ $manufacturer }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Model *</span>
                                <input name="model" type="text" value="{{ old('model') }}" maxlength="160" required>
                            </label>
                            <label class="app-modal-field">
                                <span>Processor *</span>
                                <select name="processor" required>
                                    <option value="">Select processor</option>
                                    @foreach (\App\Models\Computer::PROCESSORS as $processor)
                                        <option value="{{ $processor }}" @selected(old('processor') === $processor)>{{ $processor }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>RAM *</span>
                                <select name="memory" required>
                                    <option value="">Select RAM</option>
                                    @foreach (\App\Models\Computer::MEMORY_OPTIONS as $memory)
                                        <option value="{{ $memory }}" @selected(old('memory') === $memory)>{{ $memory }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Storage Type *</span>
                                <select name="storage_type" required>
                                    <option value="">Select storage type</option>
                                    @foreach (\App\Models\Computer::STORAGE_TYPES as $storageType)
                                        <option value="{{ $storageType }}" @selected(old('storage_type') === $storageType)>{{ $storageType }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Storage Capacity *</span>
                                <select name="storage_capacity" required>
                                    <option value="">Select storage capacity</option>
                                    @foreach (\App\Models\Computer::STORAGE_CAPACITIES as $storageCapacity)
                                        <option value="{{ $storageCapacity }}" @selected(old('storage_capacity') === $storageCapacity)>{{ $storageCapacity }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Operating System *</span>
                                <select name="operating_system" required>
                                    <option value="">Select operating system</option>
                                    @foreach (\App\Models\Computer::OPERATING_SYSTEMS as $operatingSystem)
                                        <option value="{{ $operatingSystem }}" @selected(old('operating_system') === $operatingSystem)>{{ $operatingSystem }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Screen Size *</span>
                                <select name="screen_size" required>
                                    <option value="">Select screen size</option>
                                    @foreach (\App\Models\Computer::LAPTOP_SCREEN_SIZES as $screenSize)
                                        <option value="{{ $screenSize }}" @selected(old('screen_size') === $screenSize)>{{ $screenSize }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Graphics *</span>
                                <select name="graphics" required>
                                    <option value="">Select graphics</option>
                                    @foreach (\App\Models\Computer::GRAPHICS_OPTIONS as $graphics)
                                        <option value="{{ $graphics }}" @selected(old('graphics') === $graphics)>{{ $graphics }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>
                    </fieldset>

                    </section>

                    <section class="software-wizard-step" data-computer-wizard-step hidden>
                    <fieldset class="computer-device-section software-modal-section computer-assignment-section" data-device-section="shared" aria-labelledby="computer-assignment-heading" hidden disabled>
                        <h3 class="software-modal-section-heading" id="computer-assignment-heading">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"></circle><path d="M3 20c.5-4 2.5-6 6-6s5.5 2 6 6m2-10h5m-2.5-2.5v5"></path></svg>
                            <span>Assignment Information</span>
                        </h3>
                        <div class="computer-registration-fields">
                            <label class="app-modal-field">
                                <span>Location *</span>
                                <input name="location" type="search" list="computer-location-options" value="{{ old('location') }}" required autocomplete="off">
                                <datalist id="computer-location-options">
                                    @foreach (\App\Models\Computer::LOCATIONS as $location)
                                        <option value="{{ $location }}"></option>
                                    @endforeach
                                </datalist>
                            </label>
                            <div class="computer-employee-picker">
                                <label class="app-modal-field" for="computer-employee-search">
                                    <span>Search employees</span>
                                    <input
                                        id="computer-employee-search"
                                        type="search"
                                        data-computer-employee-search
                                        value="{{ $selectedEmployee ? $selectedEmployee->name.' · '.$selectedEmployee->employee_number.' · '.$selectedEmployee->email : '' }}"
                                        placeholder="Search name, ID, or email"
                                        autocomplete="off"
                                    >
                                </label>
                                <label class="app-modal-field assigned-user-field">
                                    <span>Assigned Employee</span>
                                    <select id="assigned-user" name="user_id" aria-label="Assigned employee" data-computer-user>
                                        <option value="">Unassigned</option>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>{{ $user->name }} · {{ $user->employee_number }} · {{ $user->email }}</option>
                                        @endforeach
                                    </select>
                                    <small class="user-field-hint">Required when device status is Assigned.</small>
                                </label>
                            </div>
                            <label class="app-modal-field">
                                <span>Device Status *</span>
                                <select name="status" required data-computer-status>
                                    <option value="">Select device status</option>
                                    @foreach (\App\Models\Computer::STATUSES as $status)
                                        <option value="{{ $status }}" @selected(old('status', 'available') === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="app-modal-field">
                                <span>Assignment Date</span>
                                <input name="assigned_at" type="date" value="{{ old('assigned_at') }}" data-computer-assigned-date>
                                <small class="user-field-hint">Required when device status is Assigned.</small>
                            </label>
                            <label class="app-modal-field">
                                <span>Warranty Expiration</span>
                                <input name="warranty_expires" type="date" value="{{ old('warranty_expires') }}">
                            </label>
                        </div>
                    </fieldset>
                    </section>

                    <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>

                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div>
                            <button class="app-modal-cancel" type="button" data-computer-wizard-cancel data-modal-close>Cancel</button>
                            <button class="app-modal-cancel" type="button" data-computer-wizard-back hidden>Back</button>
                            <button class="app-modal-save" type="button" data-computer-wizard-next>Next</button>
                            <button class="app-modal-save" type="submit" data-computer-wizard-save hidden>Save computer</button>
                        </div>
                    </footer>
                </form>
            </x-modal>

            <x-modal
                id="computer-details-modal"
                title="Computer details"
                description="Complete inventory information for this computer."
                data-computer-details-modal
            >
                <dl class="computer-detail-list">
                    <div><dt>Computer</dt><dd data-computer-detail="name"></dd></div>
                    <div><dt>Device type</dt><dd data-computer-detail="device-type"></dd></div>
                    <div><dt>Asset ID</dt><dd data-computer-detail="asset-id"></dd></div>
                    <div><dt>Serial number</dt><dd data-computer-detail="serial-number"></dd></div>
                    <div><dt>Manufacturer</dt><dd data-computer-detail="manufacturer"></dd></div>
                    <div><dt>Model</dt><dd data-computer-detail="model"></dd></div>
                    <div><dt>Processor</dt><dd data-computer-detail="processor"></dd></div>
                    <div><dt>Memory</dt><dd data-computer-detail="memory"></dd></div>
                    <div><dt>Storage</dt><dd data-computer-detail="storage"></dd></div>
                    <div><dt>Storage type</dt><dd data-computer-detail="storage-type"></dd></div>
                    <div><dt>Storage capacity</dt><dd data-computer-detail="storage-capacity"></dd></div>
                    <div><dt>Operating system</dt><dd data-computer-detail="operating-system"></dd></div>
                    <div><dt>Screen size</dt><dd data-computer-detail="screen-size"></dd></div>
                    <div><dt>Graphics</dt><dd data-computer-detail="graphics"></dd></div>
                    <div><dt>Monitor asset ID</dt><dd data-computer-detail="monitor-asset-id"></dd></div>
                    <div><dt>Monitor serial number</dt><dd data-computer-detail="monitor-serial-number"></dd></div>
                    <div><dt>Monitor manufacturer</dt><dd data-computer-detail="monitor-manufacturer"></dd></div>
                    <div><dt>Monitor model</dt><dd data-computer-detail="monitor-model"></dd></div>
                    <div><dt>Monitor screen size</dt><dd data-computer-detail="monitor-screen-size"></dd></div>
                    <div><dt>Monitor resolution</dt><dd data-computer-detail="monitor-resolution"></dd></div>
                    <div><dt>Additional peripherals</dt><dd data-computer-detail="peripherals"></dd></div>
                    <div><dt>Location</dt><dd data-computer-detail="location"></dd></div>
                    <div><dt>Assigned user</dt><dd data-computer-detail="user"></dd></div>
                    <div><dt>User email</dt><dd data-computer-detail="user-email"></dd></div>
                    <div><dt>Status</dt><dd data-computer-detail="status"></dd></div>
                    <div><dt>Assignment date</dt><dd data-computer-detail="assigned-at"></dd></div>
                    <div><dt>Warranty expires</dt><dd data-computer-detail="warranty"></dd></div>
                </dl>
                <footer class="app-modal-footer computer-details-footer">
                    <span>IT assets inventory</span>
                    <div><button class="app-modal-cancel" type="button" data-modal-close>Close</button></div>
                </footer>
            </x-modal>

            <x-delete-confirmation-modal />
        </div>
    </div>
</body>
</html>
