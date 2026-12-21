<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar />

        <div class="dashboard-main">
            <x-header />

            <main class="dashboard-content">
                <section class="page-heading">
                    <div>
                        <h1>Dashboard</h1>
                        <p>Know every computer, who uses it, and where it belongs.</p>
                    </div>
                    <div class="page-actions">
                        <button class="button button-secondary" type="button">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                            Export report
                        </button>
                        <button class="button button-primary" type="button">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            Add computer
                        </button>
                    </div>
                </section>

                <section class="metric-grid" aria-label="Computer statistics">
                    <article class="metric-card">
                        <div><p>Total computers</p><strong>248</strong><small>All installed computers</small></div>
                        <span class="metric-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="2"></rect><path d="M8 21h8M12 17v4"></path></svg></span>
                    </article>
                    <article class="metric-card">
                        <div><p>Assigned to users</p><strong>212</strong><small>86.2% of the computer fleet</small></div>
                        <span class="metric-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"></circle><path d="M3 19c.5-4 2.5-6 6-6s5.5 2 6 6M17 9a2.5 2.5 0 0 1 0 5M17 16c2.4.3 3.7 1.3 4 3"></path></svg></span>
                    </article>
                    <article class="metric-card">
                        <div><p>Available computers</p><strong>24</strong><small>Ready for a new assignment</small></div>
                        <span class="metric-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16 9"></path></svg></span>
                    </article>
                    <article class="metric-card">
                        <div><p>Under maintenance</p><strong>12</strong><small>Repair or diagnostics in progress</small></div>
                        <span class="metric-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.5 6.5a4 4 0 0 0-5 5L3 18l3 3 6.5-6.5a4 4 0 0 0 5-5l-3 3-3-3z"></path></svg></span>
                    </article>
                </section>

                <section class="insights-grid">
                    <article class="panel department-panel">
                        <div class="panel-heading">
                            <div>
                                <h2>Computers by department</h2>
                                <p>212 assigned computers across 5 departments</p>
                            </div>
                            <small>86.6% fleet utilization</small>
                        </div>
                        @php
                            $departments = [
                                ['Engineering', 72, '34%', 100],
                                ['Sales', 58, '27%', 81],
                                ['Operations', 38, '18%', 53],
                                ['Design', 26, '12%', 36],
                                ['Finance', 18, '9%', 25],
                            ];
                        @endphp
                        <div class="department-bars">
                            @foreach ($departments as [$name, $count, $percent, $width])
                                <div class="department-row">
                                    <span>{{ $name }}</span>
                                    <div class="bar-track"><div class="bar-fill" style="width: {{ $width }}%"></div></div>
                                    <strong>{{ $count }}</strong>
                                    <small>{{ $percent }}</small>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <article class="panel assignments-panel">
                        <div class="panel-heading">
                            <h2>Recent assignments</h2>
                            <a href="#">View all <span>›</span></a>
                        </div>
                        <div class="assignment-list">
                            <div class="assignment-item">
                                <span class="computer-icon"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="1"></rect><path d="M8 21h8M12 17v4"></path></svg></span>
                                <div><strong>Sarah Chen</strong><small>MacBook Pro 16 · IT-0142</small></div>
                                <time>10 min ago</time>
                            </div>
                            <div class="assignment-item">
                                <span class="computer-icon"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="1"></rect><path d="M8 21h8M12 17v4"></path></svg></span>
                                <div><strong>James Wilson</strong><small>Dell Latitude 5420 · IT-0155</small></div>
                                <time>1 hour ago</time>
                            </div>
                            <div class="assignment-item">
                                <span class="computer-icon"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="12" rx="1"></rect><path d="M8 21h8M12 17v4"></path></svg></span>
                                <div><strong>Priya Patel</strong><small>Lenovo ThinkPad T14 · IT-0081</small></div>
                                <time>3 hours ago</time>
                            </div>
                        </div>
                    </article>
                </section>

                <section class="panel computer-table-panel">
                    <div class="table-heading">
                        <div>
                            <h2>Computers &amp; assigned users <span>248</span></h2>
                            <p>Track ownership, department, location, and device availability.</p>
                        </div>
                    </div>
                    <div class="table-toolbar">
                        <div class="table-tabs">
                            <button class="active" type="button">All computers</button>
                            <button type="button">Assigned</button>
                            <button type="button">Available</button>
                            <button type="button">Maintenance</button>
                        </div>
                        <div class="table-tools">
                            <label class="table-search">
                                <svg viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                                <input type="search" placeholder="Search device, asset ID, or user">
                            </label>
                            <button class="filter-button" type="button">
                                <svg viewBox="0 0 24 24"><path d="M3 5h18l-7 8v5l-4 2v-7z"></path></svg>
                                Filters
                            </button>
                            <button class="sort-button" type="button">Sort: newest</button>
                        </div>
                    </div>
                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr><th>Computer / Asset ID</th><th>Assigned user</th><th>Department</th><th>Location</th><th>Status</th><th>Last check-in</th><th scope="col">Action</th></tr>
                            </thead>
                            <tbody>
                                <tr><td><strong>MacBook Pro 14</strong><small>Asset: Mac-0142-522</small></td><td><strong>Sarah Chen</strong><small>chen.sarah@automation.com</small></td><td>Engineering</td><td><strong>HQ - Floor 3</strong></td><td><span class="status assigned">Assigned</span></td><td>Today, 09:42</td><td><button class="row-action-button" type="button" data-computer-detail-open aria-label="View MacBook Pro 14 details" title="View details"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg></button></td></tr>
                                <tr><td><strong>MacBook Pro 14</strong><small>Product by: Dell 7629</small></td><td><strong>James Wilson</strong><small>james.wilson@automation.com</small></td><td>Sales</td><td><strong>HQ - Floor 2</strong></td><td><span class="status assigned">Assigned</span></td><td>Today, 09:36</td><td><button class="row-action-button" type="button" data-computer-detail-open aria-label="View MacBook Pro 14 details for James Wilson" title="View details"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg></button></td></tr>
                                <tr><td><strong>Lenovo ThinkPad T14</strong><small>Product by: Lenovo 7824</small></td><td><strong>Priya Patel</strong><small>priya.patel@automation.com</small></td><td>Operations</td><td><strong>Branch office</strong></td><td><span class="status assigned">Assigned</span></td><td>Today, 09:30</td><td><button class="row-action-button" type="button" data-computer-detail-open aria-label="View Lenovo ThinkPad T14 details" title="View details"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg></button></td></tr>
                                <tr><td><strong>HP EliteBook 840 G8</strong><small>IT-2278 - SN: 0C0E58A</small></td><td><strong>Unassigned</strong></td><td><span>—</span></td><td><strong>IT storage</strong></td><td><span class="status available">Available</span></td><td>Today, 08:55</td><td><button class="row-action-button" type="button" data-computer-detail-open aria-label="View HP EliteBook 840 G8 details" title="View details"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg></button></td></tr>
                                <tr><td><strong>Dell OptiPlex 7090</strong><small>IT-0781 - SN: 0C0E58A</small></td><td><strong>Unassigned</strong></td><td><span>—</span></td><td><strong>IT service desk</strong></td><td><span class="status maintenance">Maintenance</span></td><td>Nov 22, 15:26</td><td><button class="row-action-button" type="button" data-computer-detail-open aria-label="View Dell OptiPlex 7090 details" title="View details"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg></button></td></tr>
                            </tbody>
                        </table>
                    </div>
                    <nav class="table-pagination" aria-label="Computer inventory pages" data-page-size="3">
                        <button type="button" aria-label="Previous page">‹</button>
                        <button class="active" type="button">1</button>
                        <button type="button">2</button>
                        <button type="button">3</button>
                        <button type="button" aria-label="Next page">›</button>
                    </nav>
                </section>
            </main>

            <dialog class="app-modal welcome-computer-details-modal" data-welcome-computer-details aria-labelledby="welcome-computer-details-title">
                <div class="app-modal-shell">
                    <header class="app-modal-header">
                        <div>
                            <h2 id="welcome-computer-details-title">Computer details</h2>
                            <p>Inventory record</p>
                        </div>
                        <button class="app-modal-close" type="button" data-computer-details-close aria-label="Close computer details">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
                        </button>
                    </header>
                    <div class="welcome-computer-details">
                        <div class="welcome-computer-detail">
                            <span>Computer</span>
                            <strong data-computer-detail="name"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>Asset ID / serial</span>
                            <strong data-computer-detail="asset"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>Assigned user</span>
                            <strong data-computer-detail="user"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>User details</span>
                            <strong data-computer-detail="contact"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>Department</span>
                            <strong data-computer-detail="department"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>Location</span>
                            <strong data-computer-detail="location"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>Status</span>
                            <strong data-computer-detail="status"></strong>
                        </div>
                        <div class="welcome-computer-detail">
                            <span>Last check-in</span>
                            <strong data-computer-detail="check-in"></strong>
                        </div>
                    </div>
                    <footer class="app-modal-footer welcome-computer-details-footer">
                        <span>Computer inventory</span>
                        <button class="app-modal-cancel" type="button" data-computer-details-close>Close</button>
                    </footer>
                </div>
            </dialog>
        </div>
    </div>
</body>
</html>
