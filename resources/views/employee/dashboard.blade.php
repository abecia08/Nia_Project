<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Employee Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="dashboard" />

        <div class="dashboard-main">
            <x-header title="Employee Dashboard" />

            <main class="dashboard-content employee-dashboard-content">
                @if (session('status'))
                    <x-alert :message="session('status')" type="success" />
                @endif

                <section class="page-heading employee-page-heading">
                    <div>
                        <h1>Welcome back, {{ auth()->user()->name }}! <span aria-hidden="true">👋</span></h1>
                        <p>Here’s an overview of your assigned assets and support requests.</p>
                    </div>
                </section>

                <div class="employee-dashboard-layout">
                    <div class="employee-dashboard-primary">
                        <section class="employee-welcome-panel" aria-labelledby="employee-welcome-title">
                            <div class="employee-welcome-copy">
                                <span class="employee-eyebrow">EMPLOYEE IT SUPPORT</span>
                                <h2 id="employee-welcome-title">IT support for your workday</h2>
                                <p>Submit a request for equipment, applications, account access, or network issues. We’re here to help.</p>
                                <a href="{{ route('employee.request-assessment.create') }}">
                                    Submit a request <span aria-hidden="true">→</span>
                                </a>
                            </div>
                            <div class="employee-hero-art" aria-hidden="true">
                                <svg viewBox="0 0 260 170">
                                    <rect x="57" y="12" width="157" height="112" rx="8"></rect>
                                    <path d="M66 22h139v88H66zM43 137h185l-14 14H57z"></path>
                                    <path d="M103 136h64M100 58h70M100 72h46"></path>
                                </svg>
                                <span>
                                    <svg viewBox="0 0 24 24"><path d="M12 8v4l3 2M21 12a9 9 0 1 1-2.64-6.36M21 4v5h-5"></path></svg>
                                </span>
                            </div>
                        </section>

                        <section class="employee-stat-grid" aria-label="Employee account summary">
                            <article class="employee-stat-card employee-stat-pending" aria-label="Total assigned IT assets: {{ $assignedComputerCount }}">
                                <span class="employee-stat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                                </span>
                                <div><strong>{{ $assignedComputerCount }}</strong><span>Total assigned IT assets</span></div>
                                <span class="employee-stat-arrow" aria-hidden="true">→</span>
                            </article>
                            <article class="employee-stat-card employee-stat-progress" aria-label="Total assigned software: {{ $assignedSoftwareCount }}">
                                <span class="employee-stat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                                </span>
                                <div><strong>{{ $assignedSoftwareCount }}</strong><span>Total assigned software</span></div>
                                <span class="employee-stat-arrow" aria-hidden="true">→</span>
                            </article>
                            <article class="employee-stat-card employee-stat-resolved" aria-label="Pending support requests: {{ $pendingRequestCount }}">
                                <span class="employee-stat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 8v4l3 2"></path></svg>
                                </span>
                                <div><strong>{{ $pendingRequestCount }}</strong><span>Pending support requests</span></div>
                                <span class="employee-stat-arrow" aria-hidden="true">→</span>
                            </article>
                            <article class="employee-stat-card employee-stat-total" aria-label="Completed support requests: {{ $resolvedRequestCount }}">
                                <span class="employee-stat-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path><circle cx="12" cy="12" r="9"></circle></svg>
                                </span>
                                <div><strong>{{ $resolvedRequestCount }}</strong><span>Completed support requests</span></div>
                                <span class="employee-stat-arrow" aria-hidden="true">→</span>
                            </article>
                        </section>

                        <section class="panel employee-requests-panel" aria-labelledby="employee-recent-equipment-title">
                            <div class="employee-requests-heading">
                                <div>
                                    <h2 id="employee-recent-equipment-title">Recently assigned IT assets</h2>
                                    <p>IT assets currently assigned to your account.</p>
                                </div>
                                <a class="employee-panel-link" href="{{ route('employee.computers.index') }}">View all</a>
                            </div>
                            @if ($recentComputers->isNotEmpty())
                                <div class="employee-request-table-scroll">
                                    <table class="employee-request-table employee-equipment-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Equipment</th>
                                                <th scope="col">Asset ID</th>
                                                <th scope="col">Date assigned</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentComputers as $computer)
                                                <tr>
                                                    <td><strong>{{ $computer->manufacturer }} {{ $computer->model }}</strong></td>
                                                    <td>{{ $computer->asset_id }}</td>
                                                    <td>{{ $computer->assigned_at?->format('M j, Y') ?? 'Not recorded' }}</td>
                                                    <td><span class="employee-equipment-status">{{ ucfirst($computer->status) }}</span></td>
                                                    <td><a class="employee-request-view-button" href="{{ route('employee.computers.show', $computer) }}">View</a></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="employee-requests-empty">
                                    <h3>No assigned IT assets</h3>
                                    <p>IT assets assigned to your account will appear here.</p>
                                </div>
                            @endif
                        </section>

                        <section id="employee-requests" class="panel employee-requests-panel" aria-labelledby="employee-requests-title">
                            <div class="employee-requests-heading">
                                <div>
                                    <h2 id="employee-requests-title">My requests</h2>
                                    <p>Your latest support requests and their current status.</p>
                                </div>
                                <span class="employee-pending-count">{{ $pendingRequestCount }} pending</span>
                            </div>

                            @if ($recentRequests->isNotEmpty())
                                <div class="employee-request-table-scroll">
                                    <table class="employee-request-table">
                                        <thead>
                                            <tr>
                                                <th scope="col">Request ID</th>
                                                <th scope="col">Subject</th>
                                                <th scope="col">Category</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Date submitted</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($recentRequests as $problemRequest)
                                                <tr>
                                                    <td><span class="employee-request-number">{{ $problemRequest->request_number }}</span></td>
                                                    <td>
                                                        <strong>{{ $problemRequest->issue }}</strong>
                                                        <small>{{ $problemRequest->affected_asset }}</small>
                                                    </td>
                                                    <td>{{ ucfirst(str_replace('_', ' ', $problemRequest->category ?? 'Other')) }}</td>
                                                    <td>
                                                        <span class="request-badge employee-request-status request-{{ $problemRequest->status }}">
                                                            <span aria-hidden="true"></span>
                                                            {{ match ($problemRequest->status) {
                                                                'open' => 'Pending',
                                                                'progress' => 'In progress',
                                                                'resolved' => 'Resolved',
                                                                default => 'Status unavailable',
                                                            } }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <time datetime="{{ $problemRequest->reported_at?->toDateString() ?? $problemRequest->created_at->toDateString() }}">
                                                            {{ $problemRequest->reported_at?->format('M j, Y') ?? $problemRequest->created_at->format('M j, Y') }}
                                                        </time>
                                                    </td>
                                                    <td>
                                                        <button
                                                            class="employee-request-view-button"
                                                            type="button"
                                                            aria-label="View request {{ $problemRequest->request_number }}"
                                                            data-employee-request-view
                                                            data-request-number="{{ $problemRequest->request_number }}"
                                                            data-request-issue="{{ $problemRequest->issue }}"
                                                            data-request-asset="{{ $problemRequest->affected_asset }}"
                                                            data-request-category="{{ ucfirst(str_replace('_', ' ', $problemRequest->category ?? 'Other')) }}"
                                                            data-request-priority="{{ ucfirst($problemRequest->priority) }}"
                                                            data-request-status="{{ $problemRequest->status }}"
                                                            data-request-assigned-to="{{ $problemRequest->assigned_to ?: 'Unassigned' }}"
                                                            data-request-description="{{ $problemRequest->description ?? 'No additional details provided.' }}"
                                                            data-request-attachment="{{ $problemRequest->attachment_path ? 'Attached' : 'None' }}"
                                                            data-request-date="{{ $problemRequest->reported_at?->format('M j, Y') ?? $problemRequest->created_at->format('M j, Y') }}"
                                                        >View</button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="employee-requests-empty">
                                    <h3>No requests yet</h3>
                                    <p>When you submit an IT service request, its status and updates will appear here.</p>
                                    <a class="button button-secondary" href="{{ route('employee.request-assessment.create') }}">Submit a request</a>
                                </div>
                            @endif
                        </section>

                        <x-modal
                            id="employee-request-view-modal"
                            class="app-modal employee-request-view-modal"
                            title="Request details"
                            description="Review your request information and current status."
                        >
                            <div class="employee-request-modal-content">
                                <div class="employee-request-modal-heading">
                                    <span data-employee-request-detail="number"></span>
                                    <span class="request-badge employee-request-modal-status" data-employee-request-detail="status">
                                        <span aria-hidden="true"></span>
                                        <span data-employee-request-detail="status-label"></span>
                                    </span>
                                </div>

                                <dl class="employee-request-detail-grid">
                                    <div class="employee-request-detail employee-request-detail-full">
                                        <dt>Issue summary</dt>
                                        <dd data-employee-request-detail="issue"></dd>
                                    </div>
                                    <div class="employee-request-detail">
                                        <dt>Affected device or service</dt>
                                        <dd data-employee-request-detail="asset"></dd>
                                    </div>
                                    <div class="employee-request-detail">
                                        <dt>Category</dt>
                                        <dd data-employee-request-detail="category"></dd>
                                    </div>
                                    <div class="employee-request-detail">
                                        <dt>Priority</dt>
                                        <dd data-employee-request-detail="priority"></dd>
                                    </div>
                                    <div class="employee-request-detail">
                                        <dt>Assigned to</dt>
                                        <dd data-employee-request-detail="assigned-to"></dd>
                                    </div>
                                    <div class="employee-request-detail">
                                        <dt>Submitted</dt>
                                        <dd data-employee-request-detail="date"></dd>
                                    </div>
                                    <div class="employee-request-detail">
                                        <dt>Attachment</dt>
                                        <dd data-employee-request-detail="attachment"></dd>
                                    </div>
                                    <div class="employee-request-detail employee-request-detail-full">
                                        <dt>Description</dt>
                                        <dd data-employee-request-detail="description"></dd>
                                    </div>
                                </dl>

                                <footer class="employee-request-modal-footer">
                                    <a href="{{ route('employee.request-assessment.create') }}">Need more help? Submit another request</a>
                                    <button class="app-modal-cancel" type="button" data-modal-close>Close</button>
                                </footer>
                            </div>
                        </x-modal>

                        <section id="employee-process" class="panel employee-process-panel" aria-labelledby="employee-process-title">
                            <div class="panel-heading">
                                <div>
                                    <h2 id="employee-process-title">Request process</h2>
                                    <p>Follow your request from submission through resolution.</p>
                                </div>
                            </div>
                            <ol class="employee-process-steps">
                                <li>
                                    <span>1</span>
                                    <div><strong>Submit request</strong><p>Tell us what you need help with.</p></div>
                                </li>
                                <li>
                                    <span>2</span>
                                    <div><strong>Under review</strong><p>IT checks the details and prioritizes the work.</p></div>
                                </li>
                                <li>
                                    <span>3</span>
                                    <div><strong>In progress</strong><p>A technician works on your request.</p></div>
                                </li>
                                <li>
                                    <span>4</span>
                                    <div><strong>Resolved</strong><p>Updates are available in My requests.</p></div>
                                </li>
                            </ol>
                        </section>
                    </div>

                    <aside class="employee-dashboard-aside" aria-label="Employee support">
                        <section class="panel employee-quick-actions" aria-labelledby="employee-quick-actions-title">
                            <h2 id="employee-quick-actions-title">
                                <span aria-hidden="true">✦</span>
                                Quick actions
                            </h2>
                            <a class="employee-action-primary" href="{{ route('employee.request-assessment.create') }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                                Submit a request
                                <span aria-hidden="true">→</span>
                            </a>
                            <a class="employee-action-secondary" href="{{ route('employee.computers.index') }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="1.5"></rect><path d="M8 21h8m-4-4v4M2 17h20"></path></svg>
                                My Computer
                                <span aria-hidden="true">→</span>
                            </a>
                            <a class="employee-action-secondary" href="{{ route('employee.software.index') }}">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                                My Software
                                <span aria-hidden="true">→</span>
                            </a>
                            <a class="employee-action-secondary" href="#employee-requests">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"></path></svg>
                                View my requests
                                <span aria-hidden="true">→</span>
                            </a>
                            <a class="employee-action-secondary" href="#employee-process">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16v14H4zM8 9h8M8 13h5"></path></svg>
                                Request process
                                <span aria-hidden="true">→</span>
                            </a>
                        </section>

                        <section class="panel employee-updates-panel" aria-labelledby="employee-updates-title">
                            <div class="employee-side-panel-heading">
                                <h2 id="employee-updates-title"><span aria-hidden="true">●</span> Support updates</h2>
                                <span>Latest</span>
                            </div>
                            @forelse ($recentNotifications as $notification)
                                <article class="employee-update-item">
                                    <span class="employee-update-dot" aria-hidden="true"></span>
                                    <div>
                                        <strong>{{ data_get($notification->data, 'title', 'IT support update') }}</strong>
                                        <p>{{ data_get($notification->data, 'message', 'Your support team has an update for you.') }}</p>
                                        <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
                                    </div>
                                </article>
                            @empty
                                <p class="employee-updates-empty">Updates about your requests will appear here.</p>
                            @endforelse
                        </section>

                        <section class="employee-help-panel" aria-labelledby="employee-help-title">
                            <span class="employee-help-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H3a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2v-6H4zM20 13h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-2v-6h1zM18 19c-.8 1.3-2.1 2-4 2h-2"></path></svg>
                            </span>
                            <div>
                                <h2 id="employee-help-title">Need help?</h2>
                                <p>Our IT support team is ready to assist you.</p>
                                <a href="{{ route('employee.request-assessment.create') }}">Contact support <span aria-hidden="true">→</span></a>
                            </div>
                        </section>
                    </aside>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
