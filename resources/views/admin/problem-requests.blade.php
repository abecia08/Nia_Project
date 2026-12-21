@php
    $statusLabels = [
        'open' => 'Open',
        'progress' => 'In progress',
        'resolved' => 'Resolved',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS Problem Requests</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="problem-requests" />

        <div class="dashboard-main">
            <x-header title="{{ $showArchived ? 'Archived requests' : 'Problem Requests' }}" />

            <main class="dashboard-content problem-request-content">
                <section class="page-heading problem-request-page-heading">
                    <div>
                        <h1>{{ $showArchived ? 'Archived requests' : 'Problem Requests' }}</h1>
                        <p>{{ $showArchived ? 'Archived requests are retained here and can be restored.' : 'Requests submitted by employees appear here for admin review and assignment.' }}</p>
                    </div>
                    <div class="page-actions">
                        @if ($showArchived)
                            <a class="button button-secondary" href="{{ route('admin.problem-requests') }}">Back to active requests</a>
                        @endif
                        <button class="button button-secondary" type="button" data-export-requests>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M7 10l5 5 5-5M5 21h14"></path></svg>
                            Export
                        </button>
                        <button class="button button-primary request-add-button" type="button" data-modal-open="admin-message-modal">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            Send message
                        </button>
                    </div>
                </section>

                @if (session('status'))
                    <p class="request-update-success" role="status">{{ session('status') }}</p>
                @endif

                <section class="request-stats-grid" aria-label="Request statistics">
                    <article class="request-stat-card metric-card-green">
                        <p>Total requests</p>
                        <strong>{{ $totalCount }}</strong>
                        <small>{{ $showArchived ? 'Archived' : 'Active' }}</small>
                    </article>
                    <article class="request-stat-card metric-card-blue">
                        <p>Open</p>
                        <strong>{{ $openCount }}</strong>
                        <small>{{ $highPriorityOpenCount }} high priority</small>
                    </article>
                    <article class="request-stat-card metric-card-gold">
                        <p>In progress</p>
                        <strong>{{ $progressCount }}</strong>
                        <small>Assigned to technicians</small>
                    </article>
                    <article class="request-stat-card metric-card-slate">
                        <p>Resolved</p>
                        <strong>{{ $resolvedCount }}</strong>
                        <small>{{ $resolutionRate }}% resolution rate</small>
                    </article>
                </section>

                <section class="panel problem-request-directory" data-problem-request-directory aria-label="Employee service requests">
                    <div class="problem-request-heading">
                        <h2>{{ $showArchived ? 'Archived requests' : 'Service requests' }} <span>{{ $totalCount }} requests</span></h2>
                    </div>

                    <div class="problem-request-tabs" role="tablist" aria-label="Filter requests by status">
                        <button class="active" type="button" role="tab" aria-selected="true" data-request-tab="all">All requests ({{ $totalCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-request-tab="open">Open ({{ $openCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-request-tab="progress">In progress ({{ $progressCount }})</button>
                        <button type="button" role="tab" aria-selected="false" data-request-tab="resolved">Resolved ({{ $resolvedCount }})</button>
                    </div>

                    <div class="problem-request-toolbar">
                        <label class="request-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <input type="search" placeholder="Search requests..." aria-label="Search requests" data-request-search>
                        </label>
                        <label class="request-filter-label">
                            <span class="sr-only">Filter by priority</span>
                            <select aria-label="Filter by priority" data-request-priority>
                                <option value="">All priorities</option>
                                <option value="high">High</option>
                                <option value="medium">Medium</option>
                                <option value="low">Low</option>
                            </select>
                        </label>
                        <label class="request-filter-label">
                            <span class="sr-only">Filter by technician</span>
                            <select aria-label="Filter by technician" data-request-technician>
                                <option value="">All technicians</option>
                                @foreach ($technicians as $technician)
                                    <option>{{ $technician }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div class="table-scroll problem-request-table-scroll">
                        <table class="problem-table problem-request-table">
                            <thead>
                                <tr>
                                    <th scope="col">Request / issue</th>
                                    <th scope="col">Requested by</th>
                                    <th scope="col">Priority</th>
                                    <th scope="col">Assigned to</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Created</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $request)
                                    <tr
                                        data-request-row
                                        data-request-number="{{ $request->request_number }}"
                                        data-request-issue="{{ $request->issue }}"
                                        data-request-asset="{{ $request->affected_asset }}"
                                        data-request-requester="{{ $request->requester }}"
                                        data-request-category="{{ $request->category ?? '' }}"
                                        data-request-description="{{ $request->description ?? '' }}"
                                        data-request-attachment="{{ $request->attachment_path ? basename($request->attachment_path) : '' }}"
                                        data-request-attachment-url="{{ $request->attachment_path ? route('admin.problem-requests.attachment', $request) : '' }}"
                                        data-request-priority-label="{{ ucfirst($request->priority) }}"
                                        data-request-status="{{ $request->status }}"
                                        data-request-status-label="{{ $statusLabels[$request->status] }}"
                                        data-request-technician="{{ $request->assigned_to ?? '' }}"
                                        data-request-created="{{ $request->reported_at?->format('d M') ?? 'Not provided' }}"
                                        data-request-priority="{{ $request->priority }}"
                                        data-request-update-url="{{ route('admin.problem-requests.update', $request) }}"
                                        data-request-ticket-url="{{ route('admin.problem-requests.ticket', $request) }}"
                                        data-request-archive-url="{{ route('admin.problem-requests.archive', $request) }}"
                                    >
                                        <td>
                                            <strong>{{ $request->request_number }}</strong>
                                            <small>{{ $request->affected_asset }}</small>
                                        </td>
                                        <td>{{ $request->requester }}</td>
                                        <td><span class="request-badge priority-{{ $request->priority }}"><span aria-hidden="true"></span>{{ ucfirst($request->priority) }}</span></td>
                                        <td>{{ $request->assigned_to ?: 'Unassigned' }}</td>
                                        <td><span class="request-badge request-{{ $request->status }}"><span aria-hidden="true"></span>{{ $statusLabels[$request->status] }}</span></td>
                                        <td>{{ $request->reported_at?->format('d M') ?? 'Not provided' }}</td>
                                        <td class="request-action-cell">
                                            <button class="request-view-button" type="button" data-request-view aria-label="View request {{ $request->request_number }}" title="View request">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"></path><circle cx="12" cy="12" r="2.5"></circle></svg>
                                            </button>
                                            @if ($showArchived)
                                                <form class="request-restore-form" method="POST" action="{{ route('admin.problem-requests.restore', $request) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="request-restore-button" type="submit" aria-label="Restore request {{ $request->request_number }}" title="Restore request">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 11a8 8 0 1 1 2.4 6M4 5v6h6"></path></svg>
                                                    </button>
                                                </form>
                                            @else
                                                <form
                                                    class="request-archive-form"
                                                    method="POST"
                                                    action="{{ route('admin.problem-requests.archive', $request) }}"
                                                    data-delete-confirmation
                                                    data-delete-name="request {{ $request->request_number }}"
                                                    data-delete-action="Archive"
                                                    data-delete-message="Archive this request? You can restore it later from Archived requests."
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="request-archive-button" type="submit" aria-label="Archive request {{ $request->request_number }}" title="Archive request">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h18v5H3zM5 9v11h14V9M9 13h6"></path></svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                <tr class="problem-request-empty-row" data-request-empty hidden>
                                    <td colspan="7">No requests match the selected filters.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="problem-request-footer">
                        <span data-request-summary aria-live="polite">Showing {{ $totalCount > 0 ? '1–'.$totalCount : 0 }} of {{ $totalCount }} requests</span>
                        <nav class="request-pagination" aria-label="Problem request pages">
                            <button type="button" disabled>Previous</button>
                            <button class="active" type="button" aria-current="page" aria-label="Page 1">1</button>
                            <button type="button" disabled>Next</button>
                        </nav>
                    </div>
                </section>
            </main>

            <x-modal
                id="admin-message-modal"
                title="Send message"
                description="Send an in-app notification to an employee."
                data-open-on-load="{{ $errors->has('recipient_id') || $errors->has('subject') || $errors->has('message') ? 'true' : 'false' }}"
            >
                <form
                    class="app-modal-form"
                    method="POST"
                    action="{{ route('admin.problem-requests.message') }}"
                    data-modal-form
                    data-server-submit
                >
                    @csrf

                    @if ($errors->has('recipient_id') || $errors->has('subject') || $errors->has('message'))
                        <div class="user-form-errors" role="alert">
                            <p>Please correct the following errors:</p>
                            <ul>
                                @foreach (['recipient_id', 'subject', 'message'] as $field)
                                    @error($field)
                                        <li>{{ $message }}</li>
                                    @enderror
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="admin-message-fields">
                        <label class="app-modal-field">
                            <span>Send to employee *</span>
                            <select name="recipient_id" required>
                                <option value="">Choose an employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}" @selected((string) old('recipient_id') === (string) $employee->id)>
                                        {{ $employee->name }} · {{ $employee->email }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <label class="app-modal-field">
                            <span>Subject *</span>
                            <input name="subject" type="text" maxlength="120" value="{{ old('subject') }}" required>
                        </label>
                        <label class="app-modal-field admin-message-body-field">
                            <span>Message *</span>
                            <textarea name="message" rows="5" maxlength="2000" required>{{ old('message') }}</textarea>
                        </label>
                    </div>

                    <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>

                    <footer class="app-modal-footer">
                        <span>* Required fields</span>
                        <div>
                            <button class="app-modal-cancel" type="button" data-modal-close>Cancel</button>
                            <button class="app-modal-save" type="submit">Send message</button>
                        </div>
                    </footer>
                </form>
            </x-modal>

            <dialog
                class="app-modal request-view-modal"
                id="request-view-modal"
                aria-labelledby="request-view-title"
                aria-describedby="request-view-description"
                data-reopen-request="{{ $errors->any() ? old('reopen_request_number', '') : '' }}"
            >
                <div class="app-modal-shell">
                    <header class="request-view-brand">
                        <img src="{{ asset('images/Seal_of_the_Office_of_the_President_of_the_Philippines.svg') }}" alt="">
                        <img src="{{ asset('images/nia-logo.png') }}" alt="">
                        <div class="request-view-office-name">
                            <span>Republic of the Philippines</span>
                            <strong>OFFICE OF THE PRESIDENT</strong>
                            <strong>NATIONAL IRRIGATION ADMINISTRATION</strong>
                            <strong>CENTRAL OFFICE</strong>
                        </div>
                        <img class="request-view-bagong-logo" src="{{ asset('images/Bagong_Pilipinas_logo.png') }}" alt="Bagong Pilipinas">
                        <button class="app-modal-close" type="button" aria-label="Close request management" data-request-view-close>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
                        </button>
                    </header>

                    <form class="request-view-content" id="request-update-form" method="POST" action="">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="reopen_request_number" value="{{ old('reopen_request_number') }}">

                        <div class="request-view-heading">
                            <div>
                                <span class="request-view-number" data-request-detail="number"></span>
                                <h2 id="request-view-title">Manage problem request</h2>
                                <p id="request-view-description">Review request details and save admin updates.</p>
                            </div>
                            <span class="request-view-status" data-request-detail="status"></span>
                        </div>

                        <div class="request-view-fields">
                            <div class="request-view-field">
                                <span>Requested for *</span>
                                <div class="request-view-value" data-request-detail="requester"></div>
                            </div>
                            <div class="request-view-field">
                                <span>Affected computer / asset *</span>
                                <div class="request-view-value" data-request-detail="asset"></div>
                            </div>
                            <div class="request-view-field">
                                <span>Issue category *</span>
                                <div class="request-view-value" data-request-detail="category"></div>
                            </div>
                            <div class="request-view-field">
                                <span>Priority *</span>
                                <div class="request-view-value" data-request-detail="priority"></div>
                            </div>
                            <div class="request-view-field request-view-field-full">
                                <span>Problem</span>
                                <div class="request-view-value" data-request-detail="issue"></div>
                            </div>
                            <div class="request-view-field request-view-field-full">
                                <span>Describe the problem *</span>
                                <div class="request-view-value request-view-description" data-request-detail="description"></div>
                            </div>
                            <div class="request-view-field request-view-field-full">
                                <span>Attachment</span>
                                <div class="request-view-value" data-request-detail="attachment"></div>
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="request-update-errors" role="alert">
                                <p>We could not save this request. Review the fields below.</p>
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <section class="request-admin-controls" aria-labelledby="request-admin-controls-title">
                            <h3 id="request-admin-controls-title">Admin controls</h3>
                            <div class="request-admin-fields">
                                <label class="request-view-field">
                                    <span>Priority</span>
                                    <select name="priority" required>
                                        <option value="low" @selected(old('priority') === 'low')>Low</option>
                                        <option value="medium" @selected(old('priority') === 'medium')>Medium</option>
                                        <option value="high" @selected(old('priority') === 'high')>High</option>
                                    </select>
                                    @error('priority')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field">
                                    <span>Status</span>
                                    <select name="status" required>
                                        <option value="open" @selected(old('status') === 'open')>Open</option>
                                        <option value="progress" @selected(old('status') === 'progress')>In progress</option>
                                        <option value="resolved" @selected(old('status') === 'resolved')>Resolved</option>
                                    </select>
                                    @error('status')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field request-view-field-full">
                                    <span>Assigned technician</span>
                                    <input type="text" name="assigned_to" maxlength="120" value="{{ old('assigned_to') }}" placeholder="Enter technician name or leave blank">
                                    @error('assigned_to')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                            </div>
                        </section>

                        <section class="request-service-ticket" aria-labelledby="request-service-ticket-title" data-service-ticket>
                            <div class="request-ticket-toolbar">
                                <div>
                                    <h3 id="request-service-ticket-title">IT Service Ticket</h3>
                                    <p>Complete this ticket and choose an electronic or printed pen signature.</p>
                                </div>
                                <button class="request-ticket-print-button" type="button" data-ticket-print disabled>Print ticket</button>
                            </div>
                            <p class="request-ticket-feedback" role="status" aria-live="polite" data-ticket-feedback>Loading ticket details...</p>

                            <div class="request-ticket-fields">
                                <label class="request-view-field">
                                    <span>Serial no. / Asset ID</span>
                                    <input type="text" name="ticket_serial_number" maxlength="120" value="{{ old('ticket_serial_number') }}" placeholder="Enter serial number or asset ID">
                                    @error('ticket_serial_number')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field">
                                    <span>Type of equipment</span>
                                    <input type="text" name="ticket_equipment_type" maxlength="160" value="{{ old('ticket_equipment_type') }}" placeholder="Computer, printer, network device...">
                                    @error('ticket_equipment_type')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field request-view-field-full">
                                    <span>Defects found upon inspection</span>
                                    <textarea name="ticket_inspection_defects" maxlength="4000" rows="3" placeholder="Describe the findings">{{ old('ticket_inspection_defects') }}</textarea>
                                    @error('ticket_inspection_defects')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field request-view-field-full">
                                    <span>Service rendered</span>
                                    <textarea name="ticket_service_rendered" maxlength="4000" rows="3" placeholder="Describe the work completed">{{ old('ticket_service_rendered') }}</textarea>
                                    @error('ticket_service_rendered')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field request-view-field-full">
                                    <span>Remarks</span>
                                    <textarea name="ticket_remarks" maxlength="4000" rows="2" placeholder="Additional remarks">{{ old('ticket_remarks') }}</textarea>
                                    @error('ticket_remarks')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field">
                                    <span>Service technician</span>
                                    <input type="text" name="ticket_service_technician" maxlength="120" value="{{ old('ticket_service_technician') }}" placeholder="Technician name">
                                    @error('ticket_service_technician')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field">
                                    <span>Signature method</span>
                                    <select name="ticket_signature_mode" data-ticket-signature-mode>
                                        <option value="pen" @selected(old('ticket_signature_mode', 'pen') === 'pen')>Print and sign with pen</option>
                                        <option value="electronic" @selected(old('ticket_signature_mode', 'pen') === 'electronic')>Sign electronically</option>
                                    </select>
                                    @error('ticket_signature_mode')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <div class="request-ticket-signature request-view-field request-view-field-full" data-ticket-electronic-signature hidden>
                                    <span>Service technician signature</span>
                                    <canvas width="720" height="160" aria-label="Draw the service technician's signature" data-ticket-signature-canvas></canvas>
                                    <input type="hidden" name="ticket_signature_data" value="{{ old('ticket_signature_data') }}" data-ticket-signature-data>
                                    <div class="request-ticket-signature-actions">
                                        <small>Sign using a mouse, stylus, or touchscreen.</small>
                                        <button type="button" data-ticket-signature-clear>Clear signature</button>
                                    </div>
                                    @error('ticket_signature_data')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </div>
                                <p class="request-ticket-pen-guidance request-view-field-full" data-ticket-pen-guidance hidden>Print this ticket to sign the technician line by hand.</p>
                                <div class="request-ticket-print-signature" data-ticket-pen-line hidden></div>
                                <label class="request-view-field">
                                    <span>Noted by</span>
                                    <input type="text" name="ticket_noted_by" maxlength="120" value="{{ old('ticket_noted_by') }}" placeholder="Name">
                                    <div class="request-ticket-print-line"><span></span><small>Signature</small></div>
                                    @error('ticket_noted_by')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                                <label class="request-view-field">
                                    <span>Acknowledge by</span>
                                    <input type="text" name="ticket_acknowledged_by" maxlength="120" value="{{ old('ticket_acknowledged_by') }}" placeholder="Name">
                                    <div class="request-ticket-print-line"><span></span><small>Signature</small></div>
                                    @error('ticket_acknowledged_by')
                                        <small class="request-field-error">{{ $message }}</small>
                                    @enderror
                                </label>
                            </div>
                        </section>

                        <footer class="request-view-footer">
                            <span>Created: <strong data-request-detail="created"></strong></span>
                            <div>
                                <button class="app-modal-cancel" type="button" data-request-view-close>Cancel</button>
                                <button class="app-modal-save" type="submit">Save changes</button>
                            </div>
                        </footer>
                    </form>
                </div>
            </dialog>

            <x-delete-confirmation-modal />
        </div>
    </div>
</body>
</html>
