<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS My Computer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="computers" />

        <div class="dashboard-main">
            <x-header title="My Computer" />

            <main class="dashboard-content employee-dashboard-content employee-inventory-page">
                <section class="employee-inventory-hero employee-computer-hero">
                    <span class="employee-inventory-hero-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                    </span>
                    <div class="employee-inventory-hero-copy">
                        <h1>My Computer</h1>
                        <p>View all computers and IT equipment assigned to your account.</p>
                    </div>
                    <div class="employee-inventory-hero-art" aria-hidden="true">
                        <svg viewBox="0 0 260 170">
                            <rect x="57" y="12" width="157" height="112" rx="8"></rect>
                            <path d="M66 22h139v88H66zM43 137h185l-14 14H57z"></path>
                            <path d="M103 136h64"></path>
                        </svg>
                    </div>
                </section>

                <section class="employee-inventory-stat-grid" aria-label="Assigned computer summary">
                    <article class="employee-inventory-stat employee-inventory-stat-green">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                        </span>
                        <div><strong>{{ $assignedComputerCount }}</strong><span>Assigned Computers</span></div>
                    </article>
                    <article class="employee-inventory-stat employee-inventory-stat-blue">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                        </span>
                        <div><strong>0</strong><span>Other IT Equipment</span><small>Other categories are not tracked</small></div>
                    </article>
                    <article class="employee-inventory-stat employee-inventory-stat-active">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path><circle cx="12" cy="12" r="9"></circle></svg>
                        </span>
                        <div><strong>Active</strong><span>{{ $activeComputerCount }} {{ $activeComputerCount === 1 ? 'device' : 'devices' }}</span></div>
                    </article>
                    <a class="employee-inventory-help-card" href="{{ route('employee.request-assessment.create') }}">
                        <span class="employee-inventory-help-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M9.8 9a2.3 2.3 0 1 1 3.9 1.7c-1.1 1-1.7 1.2-1.7 2.8m0 3h.01"></path></svg>
                        </span>
                        <span><strong>Need Help?</strong><small>Submit an IT Support Request <span aria-hidden="true">→</span></small></span>
                    </a>
                </section>

                <section class="panel employee-portal-panel employee-inventory-panel">
                    <form class="employee-inventory-toolbar" method="GET" action="{{ route('employee.computers.index') }}">
                        <label class="employee-inventory-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <span class="sr-only">Search assigned computers</span>
                            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search your assigned computers...">
                        </label>
                        <label class="employee-inventory-select">
                            <span class="sr-only">Equipment category</span>
                            <select name="category">
                                <option value="">All Categories</option>
                                <option value="computer" @selected(($filters['category'] ?? '') === 'computer')>Computer</option>
                            </select>
                        </label>
                        <label class="employee-inventory-select">
                            <span class="sr-only">Equipment status</span>
                            <select name="status">
                                <option value="">All Status</option>
                                @foreach ($computerStatuses as $status)
                                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </label>
                        <div class="employee-inventory-toolbar-actions">
                            <a class="employee-inventory-clear" href="{{ route('employee.computers.index') }}">Clear</a>
                            <button class="employee-inventory-refresh" type="submit">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"></path><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"></path></svg>
                                Refresh
                            </button>
                        </div>
                    </form>

                    @if ($computers->isNotEmpty())
                        <div class="employee-portal-table-scroll employee-inventory-table-scroll">
                            <table class="employee-portal-table employee-inventory-table employee-computer-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Equipment Name</th>
                                        <th scope="col">Asset ID</th>
                                        <th scope="col">Brand</th>
                                        <th scope="col">Model</th>
                                        <th scope="col">Serial Number</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Date Assigned</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($computers as $computer)
                                        <tr>
                                            <td>
                                                <div class="employee-inventory-name">
                                                    <span class="employee-inventory-item-icon" aria-hidden="true">
                                                        <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                                                    </span>
                                                    <span><strong>{{ $computer->manufacturer }} {{ $computer->model }}</strong><small>Computer</small></span>
                                                </div>
                                            </td>
                                            <td>{{ $computer->asset_id }}</td>
                                            <td>{{ $computer->manufacturer }}</td>
                                            <td>{{ $computer->model }}</td>
                                            <td>{{ $computer->serial_number }}</td>
                                            <td><span class="employee-inventory-category"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4"></path></svg>Computer</span></td>
                                            <td>{{ $computer->assigned_at?->format('M j, Y') ?? 'Not recorded' }}</td>
                                            <td><span class="employee-inventory-status employee-inventory-status-{{ $computer->status }}">{{ ucfirst($computer->status) }}</span></td>
                                            <td><a class="employee-inventory-view" href="{{ route('employee.computers.show', $computer) }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>View</a></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="employee-portal-pagination employee-inventory-pagination">
                            <span>Showing {{ $computers->firstItem() }}–{{ $computers->lastItem() }} of {{ $computers->total() }} records</span>
                            {{ $computers->links() }}
                        </div>
                    @else
                        <div class="employee-portal-empty employee-inventory-empty">
                            <h2>No assigned equipment found</h2>
                            <p>Equipment assigned to your account will appear here. Adjust your search or category filter if needed.</p>
                        </div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</body>
</html>
