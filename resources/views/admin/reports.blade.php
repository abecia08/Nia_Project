<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Reports</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="reports" />

        <div class="dashboard-main">
            <x-header title="Reports" />

            <main class="dashboard-content reports-content">
                <section class="page-heading reports-page-heading">
                    <div>
                        <h1>Reports</h1>
                        <p>Turn inventory data into clear, actionable insights.</p>
                    </div>
                    <div class="page-actions">
                        <button class="button button-secondary" type="button">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                            Export report
                        </button>
                    </div>
                </section>

                <form class="report-filter-panel" action="{{ route('admin.reports') }}" method="get">
                    <label class="report-filter">
                        <span>Request period</span>
                        <select name="period">
                            @foreach ($periodOptions as $days => $label)
                                <option value="{{ $days }}" @selected($period === $days)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="button button-primary report-generate-button" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                        Generate report
                    </button>
                </form>

                <section class="report-stats-grid" aria-label="Report summary">
                    <article class="report-stat-card metric-card-green">
                        <p>Computer utilization</p>
                        <strong>{{ $computerUtilization }}%</strong>
                        <small>{{ $assignedComputerCount }} of {{ $computerCount }} assigned</small>
                    </article>
                    <article class="report-stat-card metric-card-blue">
                        <p>License utilization</p>
                        <strong>{{ $licenseUtilization }}%</strong>
                        <small>{{ $assignedLicenseSeatCount }} of {{ $licenseSeatCount }} seats used</small>
                    </article>
                    <article class="report-stat-card metric-card-gold">
                        <p>Requests resolved</p>
                        <strong>{{ $resolvedPercentage }}%</strong>
                        <small>{{ $resolvedRequestCount }} of {{ $requestCount }} {{ strtolower($periodLabel) }}</small>
                    </article>
                    <article class="report-stat-card metric-card-slate">
                        <p>Open requests</p>
                        <strong>{{ $openRequestCount }}</strong>
                        <small>{{ $highPriorityOpenCount }} high priority · {{ strtolower($periodLabel) }}</small>
                    </article>
                </section>

                <section class="report-visualizations" aria-label="Report charts">
                    <article class="panel inventory-trend-panel">
                        <div class="report-panel-heading">
                            <h2>Computer inventory trend</h2>
                            <span>Last 6 months</span>
                        </div>
                        <div class="inventory-trend-chart" role="img" aria-label="Computer inventory by month for the last six months">
                            @foreach ($inventoryTrend as $item)
                                <div class="inventory-trend-column">
                                    <strong>{{ $item['count'] }}</strong>
                                    <span class="inventory-trend-bar {{ $loop->last ? 'current' : '' }}" style="height: {{ $item['height'] }}%"></span>
                                    <small>{{ $item['month'] }}</small>
                                </div>
                            @endforeach
                        </div>
                    </article>

                    <article class="panel request-performance-panel">
                        <div class="report-panel-heading">
                            <h2>Request performance</h2>
                            <span>{{ $periodLabel }}</span>
                        </div>
                        <div class="request-performance-list">
                            @foreach ($requestPerformance as $item)
                                <div class="request-performance-item">
                                    <div class="request-performance-label">
                                        <span>{{ $item['label'] }}</span>
                                        <strong>{{ $item['count'] }}</strong>
                                    </div>
                                    <div class="request-performance-track">
                                        <span class="{{ $item['class'] }}" style="width: {{ $item['percentage'] }}%"></span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <p class="request-performance-note">{{ $requestCount }} requests in {{ strtolower($periodLabel) }}</p>
                    </article>
                </section>

                <section class="panel available-reports-panel">
                    <div class="available-reports-heading">
                        <h2>Available reports</h2>
                        <a href="#">Scheduled reports <span aria-hidden="true">→</span></a>
                    </div>
                    <div class="available-reports-list">
                        @foreach ($availableReports as $report)
                            <article class="available-report-item">
                                <div>
                                    <h3>{{ $report['title'] }}</h3>
                                    <p>{{ $report['description'] }}</p>
                                </div>
                                <span class="available-report-formats">{{ $report['formats'] }}</span>
                                <button class="button button-secondary" type="button">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                                    Download
                                </button>
                            </article>
                        @endforeach
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
