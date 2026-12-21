<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Archive</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="archive" />

        <div class="dashboard-main">
            <x-header title="Archive" />

            <main class="dashboard-content user-management-content">
                @if (session('status'))
                    <x-alert :message="session('status')" type="success" />
                @endif

                <section class="page-heading user-page-heading">
                    <div>
                        <h1>Archive</h1>
                        <p>Review and restore archived workspace records.</p>
                    </div>
                </section>

                <section class="user-stats-grid" aria-label="Archived record statistics">
                    <article class="user-stat-card metric-card-green">
                        <p>Archived users</p>
                        <strong>{{ $users->count() }}</strong>
                        <small>Workspace accounts</small>
                    </article>
                    <article class="user-stat-card metric-card-blue">
                        <p>Archived computers</p>
                        <strong>{{ $computers->count() }}</strong>
                        <small>Equipment records</small>
                    </article>
                    <article class="user-stat-card metric-card-gold">
                        <p>Archived software</p>
                        <strong>{{ $softwareTitles->count() }}</strong>
                        <small>Software titles</small>
                    </article>
                    <article class="user-stat-card metric-card-slate">
                        <p>Archived requests</p>
                        <strong>{{ $problemRequests->count() }}</strong>
                        <small>Problem requests</small>
                    </article>
                </section>

                @php($archivedTotal = $users->count() + $computers->count() + $softwareTitles->count() + $problemRequests->count())

                <section class="panel user-directory" data-archive-directory aria-label="Archived records">
                    <div class="user-directory-heading">
                        <h2>Archived records <span>{{ $archivedTotal }} items</span></h2>
                    </div>

                    <div class="user-directory-tabs" role="tablist" aria-label="Filter archived records by type">
                        <button class="active" type="button" role="tab" id="archive-users-tab" aria-controls="archive-users-panel" aria-selected="true" data-archive-tab="users">
                            Users ({{ $users->count() }})
                        </button>
                        <button type="button" role="tab" id="archive-computers-tab" aria-controls="archive-computers-panel" aria-selected="false" data-archive-tab="computers">
                            Computers ({{ $computers->count() }})
                        </button>
                        <button type="button" role="tab" id="archive-software-tab" aria-controls="archive-software-panel" aria-selected="false" data-archive-tab="software">
                            Software ({{ $softwareTitles->count() }})
                        </button>
                        <button type="button" role="tab" id="archive-requests-tab" aria-controls="archive-requests-panel" aria-selected="false" data-archive-tab="requests">
                            Problem requests ({{ $problemRequests->count() }})
                        </button>
                    </div>

                    <div class="user-directory-toolbar">
                        <label class="user-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <input type="search" placeholder="Search archived records..." aria-label="Search archived records" data-archive-search>
                        </label>
                    </div>

                    <div class="table-scroll user-table-scroll" id="archive-users-panel" role="tabpanel" aria-labelledby="archive-users-tab" data-archive-panel="users" data-archive-label="users">
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th scope="col">User</th>
                                    <th scope="col">Employee ID</th>
                                    <th scope="col">Role</th>
                                    <th scope="col">Archived on</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($users as $user)
                                    <tr data-archive-row>
                                        <td><strong>{{ $user->name }}</strong></td>
                                        <td>{{ $user->employee_number }}</td>
                                        <td>{{ ucfirst($user->role) }}</td>
                                        <td>{{ $user->archived_at?->format('d M Y H:i') }}</td>
                                        <td><span class="user-status user-status-disabled">Archived</span></td>
                                        <td class="user-action-cell">
                                            <form method="POST" action="{{ route('admin.users.restore', $user) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="user-icon-button" type="submit" aria-label="Restore user {{ $user->name }}" title="Restore user">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"></path><path d="M4 9h10a6 6 0 0 1 0 12h-2"></path></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.archive.users.destroy', $user) }}" data-delete-confirmation data-delete-name="user {{ $user->name }}" data-delete-action="Permanently delete" data-delete-message="This permanently deletes this user account and cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="user-icon-button user-icon-button-danger" type="submit" aria-label="Permanently delete user {{ $user->name }}" title="Permanently delete user">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v7m6-7v7"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-archive-empty><td colspan="6">No archived users.</td></tr>
                                @endforelse
                                <tr data-archive-no-results hidden><td colspan="6">No archived users match your search.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-scroll user-table-scroll" id="archive-computers-panel" role="tabpanel" aria-labelledby="archive-computers-tab" data-archive-panel="computers" data-archive-label="computers" hidden>
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th scope="col">Computer</th>
                                    <th scope="col">Asset ID</th>
                                    <th scope="col">Serial number</th>
                                    <th scope="col">Archived on</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($computers as $computer)
                                    <tr data-archive-row>
                                        <td><strong>{{ $computer->manufacturer }} {{ $computer->model }}</strong></td>
                                        <td>{{ $computer->asset_id }}</td>
                                        <td>{{ $computer->serial_number ?: '—' }}</td>
                                        <td>{{ $computer->archived_at?->format('d M Y H:i') }}</td>
                                        <td><span class="user-status user-status-disabled">Archived</span></td>
                                        <td class="user-action-cell">
                                            <form method="POST" action="{{ route('admin.computers.restore', $computer) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="user-icon-button" type="submit" aria-label="Restore computer {{ $computer->asset_id }}" title="Restore computer">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"></path><path d="M4 9h10a6 6 0 0 1 0 12h-2"></path></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.archive.computers.destroy', $computer) }}" data-delete-confirmation data-delete-name="computer {{ $computer->asset_id }}" data-delete-action="Permanently delete" data-delete-message="This permanently deletes this computer record and cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="user-icon-button user-icon-button-danger" type="submit" aria-label="Permanently delete computer {{ $computer->asset_id }}" title="Permanently delete computer">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v7m6-7v7"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-archive-empty><td colspan="6">No archived computers.</td></tr>
                                @endforelse
                                <tr data-archive-no-results hidden><td colspan="6">No archived computers match your search.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-scroll user-table-scroll" id="archive-software-panel" role="tabpanel" aria-labelledby="archive-software-tab" data-archive-panel="software" data-archive-label="software" hidden>
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th scope="col">Software</th>
                                    <th scope="col">Version</th>
                                    <th scope="col">Publisher</th>
                                    <th scope="col">Archived on</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($softwareTitles as $software)
                                    <tr data-archive-row>
                                        <td><strong>{{ $software->name }}</strong></td>
                                        <td>{{ $software->version ?: '—' }}</td>
                                        <td>{{ $software->publisher ?: '—' }}</td>
                                        <td>{{ $software->archived_at?->format('d M Y H:i') }}</td>
                                        <td><span class="user-status user-status-disabled">Archived</span></td>
                                        <td class="user-action-cell">
                                            <form method="POST" action="{{ route('admin.software.restore', $software) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="user-icon-button" type="submit" aria-label="Restore software {{ $software->name }}" title="Restore software">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"></path><path d="M4 9h10a6 6 0 0 1 0 12h-2"></path></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.archive.software.destroy', $software) }}" data-delete-confirmation data-delete-name="software {{ $software->name }}" data-delete-action="Permanently delete" data-delete-message="This permanently deletes this software title and its related license assignments and accounts. This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="user-icon-button user-icon-button-danger" type="submit" aria-label="Permanently delete software {{ $software->name }}" title="Permanently delete software">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v7m6-7v7"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-archive-empty><td colspan="6">No archived software.</td></tr>
                                @endforelse
                                <tr data-archive-no-results hidden><td colspan="6">No archived software matches your search.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-scroll user-table-scroll" id="archive-requests-panel" role="tabpanel" aria-labelledby="archive-requests-tab" data-archive-panel="requests" data-archive-label="problem requests" hidden>
                        <table class="user-table">
                            <thead>
                                <tr>
                                    <th scope="col">Request</th>
                                    <th scope="col">Issue</th>
                                    <th scope="col">Requested by</th>
                                    <th scope="col">Archived on</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($problemRequests as $problemRequest)
                                    <tr data-archive-row>
                                        <td><strong>{{ $problemRequest->request_number }}</strong></td>
                                        <td>{{ $problemRequest->issue }}</td>
                                        <td>{{ $problemRequest->requester }}</td>
                                        <td>{{ $problemRequest->archived_at?->format('d M Y H:i') }}</td>
                                        <td><span class="user-status user-status-disabled">Archived</span></td>
                                        <td class="user-action-cell">
                                            <form method="POST" action="{{ route('admin.problem-requests.restore', $problemRequest) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button class="user-icon-button" type="submit" aria-label="Restore request {{ $problemRequest->request_number }}" title="Restore request">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 14 4 9l5-5"></path><path d="M4 9h10a6 6 0 0 1 0 12h-2"></path></svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.archive.problem-requests.destroy', $problemRequest) }}" data-delete-confirmation data-delete-name="request {{ $problemRequest->request_number }}" data-delete-action="Permanently delete" data-delete-message="This permanently deletes this problem request and its attachment, if any. This cannot be undone.">
                                                @csrf
                                                @method('DELETE')
                                                <button class="user-icon-button user-icon-button-danger" type="submit" aria-label="Permanently delete request {{ $problemRequest->request_number }}" title="Permanently delete request">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v7m6-7v7"></path></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr data-archive-empty><td colspan="6">No archived problem requests.</td></tr>
                                @endforelse
                                <tr data-archive-no-results hidden><td colspan="6">No archived requests match your search.</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="user-directory-footer">
                        <span data-archive-summary aria-live="polite"></span>
                    </div>
                </section>
            </main>
        </div>
    </div>
    <x-delete-confirmation-modal />
</body>
</html>
