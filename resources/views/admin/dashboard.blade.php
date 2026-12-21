<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar />

        <div class="dashboard-main">
            <x-header />
    
            <main class="dashboard-content admin-dashboard-content">
                <section class="page-heading">
                    <div>
                        <h1>Welcome back, {{ auth()->user()->name }}! <span aria-hidden="true">👋</span></h1>
                        <p>Here’s an overview of your system’s activity and resources.</p>
                    </div>
                    <span class="admin-dashboard-live"><span aria-hidden="true"></span> Live inventory data</span>
                </section>

                <section class="metric-grid admin-metric-grid" aria-label="System statistics">
                    <article class="metric-card metric-card-green admin-metric-card">
                        <span class="admin-metric-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="13" rx="2"></rect><path d="M8 21h8M12 17v4M8 9h8M8 13h5"></path></svg>
                        </span>
                        <div>
                            <p>Total computers</p>
                            <strong>{{ $computerCount }}</strong>
                            <small class="metric-note">+{{ $computersAddedThisMonth }} added this month</small>
                        </div>
                    </article>
                    <article class="metric-card metric-card-blue admin-metric-card">
                        <span class="admin-metric-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                        </span>
                        <div>
                            <p>Available computers</p>
                            <strong>{{ $availableComputerCount }}</strong>
                            <small class="metric-note">Ready for deployment</small>
                        </div>
                    </article>
                    <article class="metric-card metric-card-gold admin-metric-card">
                        <span class="admin-metric-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="m10.3 4.3-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-2.7l-8-14a2 2 0 0 0-3.4 0Z"></path><path d="M12 9v4M12 17h.01"></path></svg>
                        </span>
                        <div>
                            <p>Open requests</p>
                            <strong>{{ $openRequestCount }}</strong>
                            <small class="metric-note metric-note-urgent">{{ $urgentOpenRequestCount }} require urgent attention</small>
                        </div>
                    </article>
                    <article class="metric-card metric-card-slate admin-metric-card">
                        <span class="admin-metric-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"></circle><path d="M3 20c.5-4 2.5-6 6-6s5.5 2 6 6M17 8.5a2.5 2.5 0 0 1 0 5M16.5 15c2.8.3 4.2 1.7 4.5 4"></path></svg>
                        </span>
                        <div>
                            <p>Employees</p>
                            <strong>{{ $employeeCount }}</strong>
                            <small class="metric-note">Registered employee accounts</small>
                        </div>
                    </article>
                </section>

                <div class="admin-dashboard-grid">
                    <div class="admin-dashboard-main">
                        <section class="panel admin-system-overview" aria-labelledby="admin-system-overview-title">
                            <div class="admin-section-heading">
                                <div>
                                    <h2 id="admin-system-overview-title"><span aria-hidden="true">▥</span> System overview</h2>
                                    <p>Current computer status and deployment locations.</p>
                                </div>
                                <a href="{{ route('admin.computers') }}">View inventory <span aria-hidden="true">→</span></a>
                            </div>
                            <div class="admin-overview-content">
                                <section class="admin-overview-status" aria-labelledby="admin-computer-status-title">
                                    <h3 id="admin-computer-status-title">Computer status</h3>
                                    <div class="admin-status-overview">
                                        <div
                                            class="status-donut{{ $computerCount === 0 ? ' is-empty' : '' }}"
                                            role="img"
                                            aria-label="{{ $computerCount }} computers: {{ $computerStatusChartLabel }}"
                                            style="--assigned-stop: {{ $computerStatusStops['assigned'] }}%; --available-stop: {{ $computerStatusStops['available'] }}%; --maintenance-stop: {{ $computerStatusStops['maintenance'] }}%;"
                                        >
                                            <div class="status-donut-center">
                                                <strong>{{ $computerCount }}</strong>
                                                <span>Total computers</span>
                                            </div>
                                        </div>
                                        <ul class="status-legend" aria-label="Computer status totals">
                                            @foreach ($computerStatuses as $status)
                                                <li>
                                                    <span class="legend-dot legend-{{ $status['key'] }}"></span>
                                                    <span>{{ $status['label'] }}</span>
                                                    <strong>{{ $status['count'] }}</strong>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </section>
                                <section class="admin-overview-locations" aria-labelledby="admin-location-title">
                                    <div class="admin-overview-subheading">
                                        <h3 id="admin-location-title">Computers by location</h3>
                                        <span>{{ $computerCount }} total</span>
                                    </div>
                                    <div class="location-list">
                                        @forelse ($computersByLocation as $location)
                                            <div class="location-stat">
                                                <div class="location-label"><span>{{ $location['name'] }}</span><strong>{{ $location['count'] }}</strong></div>
                                                <div class="location-progress"><span style="width: {{ $location['percentage'] }}%"></span></div>
                                            </div>
                                        @empty
                                            <p class="dashboard-empty-state">No computers have been added yet.</p>
                                        @endforelse
                                    </div>
                                </section>
                            </div>
                        </section>

                        <section class="panel admin-software-panel" aria-labelledby="admin-software-title">
                            <div class="admin-section-heading">
                                <div>
                                    <h2 id="admin-software-title"><span aria-hidden="true">▣</span> Software inventory</h2>
                                    <p>{{ $softwareCount }} software {{ $softwareCount === 1 ? 'title' : 'titles' }} in the catalog.</p>
                                </div>
                                <a href="{{ route('admin.software') }}">View details <span aria-hidden="true">→</span></a>
                            </div>
                            @if ($softwareInventory->isNotEmpty())
                                <div class="admin-software-grid">
                                    @foreach ($softwareInventory as $software)
                                        <article class="admin-software-item">
                                            <span class="admin-software-icon" aria-hidden="true">{{ strtoupper(substr($software->name, 0, 1)) }}</span>
                                            <strong>{{ $software->name }}</strong>
                                            <small>{{ $software->version ?: $software->publisher }}</small>
                                        </article>
                                    @endforeach
                                </div>
                            @else
                                <p class="admin-software-empty">No software titles have been added yet.</p>
                            @endif
                        </section>
                    </div>

                    <aside class="admin-dashboard-aside">
                        <section class="panel admin-activity-panel" aria-labelledby="admin-activity-title">
                            <div class="admin-section-heading">
                                <div>
                                    <h2 id="admin-activity-title"><span aria-hidden="true">◷</span> Recent activities</h2>
                                    <p>Latest employee support requests.</p>
                                </div>
                                <a href="{{ route('admin.problem-requests') }}">View all <span aria-hidden="true">→</span></a>
                            </div>
                            @forelse ($recentProblemRequests as $problemRequest)
                                <article class="admin-activity-item">
                                    <span class="admin-activity-icon admin-activity-{{ $problemRequest->status }}" aria-hidden="true">
                                        @if ($problemRequest->status === 'resolved')
                                            <svg viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"></path></svg>
                                        @elseif ($problemRequest->status === 'progress')
                                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"></circle><path d="M12 7v5l3 2"></path></svg>
                                        @else
                                            <svg viewBox="0 0 24 24"><path d="M12 8v4M12 16h.01"></path><path d="m10.3 4.3-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.7-2.7l-8-14a2 2 0 0 0-3.4 0Z"></path></svg>
                                        @endif
                                    </span>
                                    <div class="admin-activity-copy">
                                        <strong>{{ match ($problemRequest->status) {
                                            'open' => 'Problem request submitted',
                                            'progress' => 'Request in progress',
                                            'resolved' => 'Request resolved',
                                            default => 'Request updated',
                                        } }}</strong>
                                        <p>{{ $problemRequest->request_number }} · {{ $problemRequest->issue }}</p>
                                        <small>By {{ $problemRequest->requester }}</small>
                                    </div>
                                    <time datetime="{{ $problemRequest->created_at->toIso8601String() }}">{{ $problemRequest->created_at->diffForHumans() }}</time>
                                </article>
                            @empty
                                <p class="admin-activity-empty">No problem requests have been recorded yet.</p>
                            @endforelse
                        </section>

                        <section class="admin-help-panel" aria-labelledby="admin-help-title">
                            <span class="admin-help-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M4 13v-2a8 8 0 0 1 16 0v2M4 13H3a2 2 0 0 0-2 2v2a2 2 0 0 0 2 2h2v-6H4zM20 13h1a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-2v-6h1zM18 19c-.8 1.3-2.1 2-4 2h-2"></path></svg>
                            </span>
                            <div>
                                <h2 id="admin-help-title">Need help?</h2>
                                <p>Find guidance for managing inventory, requests, and reports.</p>
                                <button type="button" data-modal-open="help-modal">Help &amp; resources <span aria-hidden="true">→</span></button>
                            </div>
                        </section>
                    </aside>
                </div>

                <footer class="dashboard-footer admin-dashboard-footer">
                    <span>Summary of current inventory, users, and requests.</span>
                    <span>Updated {{ now()->format('M j, Y g:i A') }}</span>
                </footer>
            </main>
        </div>
    </div>
</body>
</html>
