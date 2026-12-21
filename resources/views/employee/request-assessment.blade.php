<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NIA-X CIMS IT Support</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar active-page="request-assessment" />

        <div class="dashboard-main">
            <x-header title="IT Support / Problem Request" />

            <main class="dashboard-content employee-dashboard-content employee-inventory-page employee-support-page">
                <section class="employee-inventory-hero employee-support-hero" aria-labelledby="employee-support-title">
                    <span class="employee-inventory-hero-icon employee-support-hero-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M3 13v-2a9 9 0 0 1 18 0v2M3 13v4a2 2 0 0 0 2 2h2v-8H5a2 2 0 0 0-2 2Zm18 0v4a2 2 0 0 1-2 2h-2v-8h2a2 2 0 0 1 2 2Zm-5 6a5 5 0 0 1-5 3" /></svg>
                    </span>
                    <div class="employee-inventory-hero-copy">
                        <h1 id="employee-support-title">IT Support</h1>
                        <p>Submit IT service tickets and track help requests for your assigned computers and software.</p>
                    </div>
                    <div class="employee-inventory-hero-art employee-support-hero-art" aria-hidden="true">
                        <svg viewBox="0 0 260 170">
                            <path d="M46 96V78a48 48 0 0 1 96 0v18m-96 0v24a12 12 0 0 0 12 12h8V86h-8a12 12 0 0 0-12 12Zm96 0v24a12 12 0 0 1-12 12h-8V86h8a12 12 0 0 1 12 12Zm-24 34a24 24 0 0 1-23 17H80" />
                            <path d="M153 43h53a15 15 0 0 1 15 15v31a15 15 0 0 1-15 15h-17l-16 13v-13h-20a15 15 0 0 1-15-15V57" />
                            <circle cx="170" cy="74" r="3" /><circle cx="185" cy="74" r="3" /><circle cx="200" cy="74" r="3" />
                        </svg>
                    </div>
                </section>

                <section class="employee-inventory-stat-grid employee-support-stat-grid" aria-label="Support ticket summary">
                    <article class="employee-inventory-stat employee-inventory-stat-green">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"></rect><path d="M8 7h8M8 11h8M8 15h5"></path></svg>
                        </span>
                        <div><strong aria-label="Total tickets: {{ $totalTickets }}">{{ $totalTickets }}</strong><span>Total Tickets</span></div>
                    </article>
                    <article class="employee-inventory-stat employee-inventory-stat-warning">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                        </span>
                        <div><strong aria-label="Pending support tickets: {{ $pendingTickets }}">{{ $pendingTickets }}</strong><span>Pending Requests</span></div>
                    </article>
                    <article class="employee-inventory-stat employee-inventory-stat-blue">
                        <span class="employee-inventory-stat-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><path d="M12 7v5l4 2"></path><circle cx="12" cy="12" r="9"></circle></svg>
                        </span>
                        <div><strong aria-label="In-progress support tickets: {{ $inProgressTickets }}">{{ $inProgressTickets }}</strong><span>In Progress</span></div>
                    </article>
                    <button class="employee-inventory-help-card employee-support-create-button" type="button" data-modal-open="employee-it-ticket-modal" aria-haspopup="dialog">
                        <span class="employee-inventory-help-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M9.8 9a2.3 2.3 0 1 1 3.9 1.7c-1.1 1-1.7 1.2-1.7 2.8m0 3h.01"></path></svg>
                        </span>
                        <span><strong>Need Help?</strong><small>Submit an IT Support Request <span aria-hidden="true">→</span></small></span>
                    </button>
                </section>

                <dialog
                    id="employee-it-ticket-modal"
                    class="app-modal employee-it-ticket-modal"
                    aria-labelledby="employee-ticket-title"
                    data-reusable-modal
                    @if ($errors->any()) data-open-on-load="true" @endif
                >
                    <div class="app-modal-shell">
                        <section class="employee-it-ticket">
                            <header class="employee-ticket-brand">
                                <img src="{{ asset('images/Seal_of_the_Office_of_the_President_of_the_Philippines.svg') }}" alt="">
                                <img src="{{ asset('images/nia-logo.png') }}" alt="">
                                <div class="employee-ticket-office-name">
                                    <span>Republic of the Philippines</span>
                                    <strong>OFFICE OF THE PRESIDENT</strong>
                                    <strong>NATIONAL IRRIGATION ADMINISTRATION</strong>
                                    <small>Regional Office No. X (Northern Mindanao)</small>
                                </div>
                                <img class="employee-ticket-bagong-logo" src="{{ asset('images/Bagong_Pilipinas_logo.png') }}" alt="Bagong Pilipinas">
                                <button class="app-modal-close" type="button" aria-label="Close IT service ticket form" data-modal-close>
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
                                </button>
                            </header>

                            <form class="employee-ticket-form" method="POST" enctype="multipart/form-data" action="{{ route('employee.request-assessment.store') }}">
                                @csrf

                                @if ($errors->any())
                                    <div class="request-update-errors assessment-errors employee-ticket-errors" role="alert">
                                        <p>We could not submit your request. Review the fields below.</p>
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="employee-ticket-title">
                                    <div>
                                        <span class="assessment-form-eyebrow">EMPLOYEE IT SUPPORT</span>
                                        <h1 id="employee-ticket-title">IT Service Ticket</h1>
                                        <p>Complete the request section. IT staff will document inspection and service details after review.</p>
                                    </div>
                                    <span class="assessment-required-note">* Required</span>
                                </div>

                                <section class="employee-ticket-meta" aria-label="Ticket and client information">
                                    <div><span>ITST No.</span><strong>Generated after submission</strong></div>
                                    <div><span>Date</span><strong>{{ now()->format('M j, Y') }}</strong></div>
                                    <div><span>Time</span><strong>{{ now()->format('g:i A') }}</strong></div>
                                    <div><span>Client Name</span><strong>{{ auth()->user()->name }}</strong></div>
                                    <div><span>Employee ID</span><strong>{{ auth()->user()->employee_number ?: 'Not recorded' }}</strong></div>
                                    <div><span>Official Email</span><strong>{{ auth()->user()->email }}</strong></div>
                                    <div><span>Designation</span><strong>Not recorded</strong></div>
                                    <div><span>Division / Section</span><strong>Not recorded</strong></div>
                                </section>

                                <section class="employee-ticket-section" aria-labelledby="employee-ticket-request-title">
                                    <header class="employee-ticket-section-heading">
                                        <span>01</span>
                                        <h2 id="employee-ticket-request-title">Nature of Problem / Request</h2>
                                    </header>
                                    <div class="employee-ticket-section-body employee-ticket-request-fields">
                                        <label class="assessment-field">
                                            <span>Problem category *</span>
                                            <select id="category" name="category" required aria-describedby="category-help{{ $errors->has('category') ? ' category-error' : '' }}" @if ($errors->has('category')) aria-invalid="true" @endif>
                                                <option value="">Choose a category</option>
                                                @foreach ($categories as $value => $label)
                                                    <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                                                @endforeach
                                            </select>
                                            <small id="category-help">Select the closest match for this request.</small>
                                            @error('category')
                                                <small class="assessment-field-error" id="category-error">{{ $message }}</small>
                                            @enderror
                                        </label>

                                        <label class="assessment-field">
                                            <span>Affected computer, software, or service *</span>
                                            <select id="affected_item" name="affected_item" required data-ticket-affected-item aria-describedby="affected-item-help{{ $errors->has('affected_item') ? ' affected-item-error' : '' }}" @if ($errors->has('affected_item')) aria-invalid="true" @endif>
                                                <option value="">Choose an assigned item</option>
                                                @foreach ($affectedItems as $value => $item)
                                                    <option
                                                        value="{{ $value }}"
                                                        data-ticket-serial="{{ $item['serial_number'] ?? '' }}"
                                                        data-ticket-equipment-type="{{ $item['equipment_type'] }}"
                                                        @selected(old('affected_item') === $value)
                                                    >{{ $item['label'] }}</option>
                                                @endforeach
                                            </select>
                                            <small id="affected-item-help">Only items assigned to your employee account are listed.</small>
                                            @error('affected_item')
                                                <small class="assessment-field-error" id="affected-item-error">{{ $message }}</small>
                                            @enderror
                                        </label>

                                        <label class="assessment-field employee-ticket-problem-field">
                                            <span>Problem / Request *</span>
                                            <input id="issue" name="issue" type="text" maxlength="255" value="{{ old('issue') }}" required aria-describedby="issue-help{{ $errors->has('issue') ? ' issue-error' : '' }}" @if ($errors->has('issue')) aria-invalid="true" @endif placeholder="Briefly state the problem or request">
                                            <small id="issue-help">This short summary will appear on your ticket.</small>
                                            @error('issue')
                                                <small class="assessment-field-error" id="issue-error">{{ $message }}</small>
                                            @enderror
                                        </label>

                                        <label class="assessment-field employee-ticket-description-field">
                                            <span>Reported / Request details *</span>
                                            <textarea id="description" name="description" rows="4" maxlength="4000" required aria-describedby="description-help{{ $errors->has('description') ? ' description-error' : '' }}" @if ($errors->has('description')) aria-invalid="true" @endif placeholder="Describe what happened, when it started, and what you have already tried.">{{ old('description') }}</textarea>
                                            <small id="description-help">Do not include passwords or confidential account credentials.</small>
                                            @error('description')
                                                <small class="assessment-field-error" id="description-error">{{ $message }}</small>
                                            @enderror
                                        </label>

                                        <fieldset class="assessment-priority assessment-field employee-ticket-priority" aria-describedby="priority-help{{ $errors->has('priority') ? ' priority-error' : '' }}" @if ($errors->has('priority')) aria-invalid="true" @endif>
                                            <legend>Effect on work *</legend>
                                            <p id="priority-help">IT staff will confirm the urgency.</p>
                                            <div class="assessment-priority-options">
                                                <label class="assessment-priority-option">
                                                    <input type="radio" name="priority" value="low" @checked(old('priority', 'medium') === 'low') required>
                                                    <span><strong>Low</strong><small>I can continue working</small></span>
                                                </label>
                                                <label class="assessment-priority-option">
                                                    <input type="radio" name="priority" value="medium" @checked(old('priority', 'medium') === 'medium') required>
                                                    <span><strong>Medium</strong><small>Work is partly affected</small></span>
                                                </label>
                                                <label class="assessment-priority-option">
                                                    <input type="radio" name="priority" value="high" @checked(old('priority', 'medium') === 'high') required>
                                                    <span><strong>High</strong><small>I’m blocked from working</small></span>
                                                </label>
                                            </div>
                                            @error('priority')
                                                <small class="assessment-field-error" id="priority-error">{{ $message }}</small>
                                            @enderror
                                        </fieldset>
                                    </div>
                                </section>

                                <section class="employee-ticket-section" aria-labelledby="employee-ticket-equipment-title">
                                    <header class="employee-ticket-section-heading">
                                        <span>02</span>
                                        <h2 id="employee-ticket-equipment-title">Equipment Details</h2>
                                    </header>
                                    <div class="employee-ticket-section-body employee-ticket-equipment-fields">
                                        <div class="employee-ticket-readonly-field">
                                            <span>Serial No. / Asset ID</span>
                                            <output data-ticket-serial-number>Select an assigned item</output>
                                        </div>
                                        <div class="employee-ticket-readonly-field">
                                            <span>Equipment Type</span>
                                            <output data-ticket-equipment-type>Select an assigned item</output>
                                        </div>
                                        <label class="assessment-field employee-ticket-other-asset" @if (old('affected_item') !== 'other') hidden @endif>
                                            <span>Other affected device or service</span>
                                            <input id="other_affected_asset" name="other_affected_asset" type="text" maxlength="255" value="{{ old('other_affected_asset') }}" data-other-affected-asset aria-describedby="other-asset-help{{ $errors->has('other_affected_asset') ? ' other-asset-error' : '' }}" @if ($errors->has('other_affected_asset')) aria-invalid="true" @endif placeholder="Describe the other device or service">
                                            <small id="other-asset-help">Complete this only when “Other device or service” is selected.</small>
                                            @error('other_affected_asset')
                                                <small class="assessment-field-error" id="other-asset-error">{{ $message }}</small>
                                            @enderror
                                        </label>
                                        <label class="assessment-field employee-ticket-attachment">
                                            <span>Supporting file <span class="assessment-optional-label">Optional</span></span>
                                            <input id="attachment" name="attachment" type="file" accept=".pdf,.png,.jpg,.jpeg,.doc,.docx,.txt" aria-describedby="attachment-help{{ $errors->has('attachment') ? ' attachment-error' : '' }}" @if ($errors->has('attachment')) aria-invalid="true" @endif>
                                            <small id="attachment-help">PDF, PNG, JPG, DOC, DOCX, or TXT · 5 MB max.</small>
                                            @error('attachment')
                                                <small class="assessment-field-error" id="attachment-error">{{ $message }}</small>
                                            @enderror
                                        </label>
                                    </div>
                                </section>

                                <section class="employee-ticket-section employee-ticket-service-section" aria-labelledby="employee-ticket-service-title">
                                    <header class="employee-ticket-section-heading">
                                        <span>03</span>
                                        <h2 id="employee-ticket-service-title">Service Details</h2>
                                        <span class="employee-ticket-staff-badge">For IT staff</span>
                                    </header>
                                    <div class="employee-ticket-section-body">
                                        <p class="employee-ticket-staff-note">Inspection findings, service rendered, remarks, technician details, and signatures are completed by IT staff after your request is reviewed.</p>
                                        <div class="employee-ticket-service-fields">
                                            <div><span>Defects found on inspection</span><strong>To be completed by IT staff</strong></div>
                                            <div><span>Service rendered</span><strong>To be completed by IT staff</strong></div>
                                            <div><span>Remarks</span><strong>To be completed by IT staff</strong></div>
                                        </div>
                                        <div class="employee-ticket-signatures">
                                            <div><span>Service Technician</span><small>Assigned by IT</small></div>
                                            <div><span>Noted by</span><small>IT staff sign-off</small></div>
                                            <div><span>Acknowledged by</span><small>Client acknowledgment after service</small></div>
                                        </div>
                                        <p class="employee-ticket-feedback-note">Client satisfaction feedback is requested after the service is completed.</p>
                                    </div>
                                </section>

                                <footer class="employee-ticket-footer">
                                    <p>Submitting this ticket sends your request to IT. You can follow updates in your support request history below.</p>
                                    <div>
                                        <button class="button button-secondary" type="button" data-modal-close>Cancel</button>
                                        <button class="button button-primary" type="submit">Submit IT Service Ticket</button>
                                    </div>
                                </footer>
                            </form>
                        </section>
                    </div>
                </dialog>

                <section class="panel employee-portal-panel employee-inventory-panel employee-support-history" aria-labelledby="employee-support-history-title">
                    <div class="employee-portal-panel-heading employee-support-history-heading">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M8 8h8M8 12h8m-8 4h5" /></svg>
                        <div>
                            <h2 id="employee-support-history-title">My IT Service Tickets</h2>
                            <p>Track the current status of your tickets submitted from your account.</p>
                        </div>
                        <button class="button button-primary employee-support-new-ticket" type="button" data-modal-open="employee-it-ticket-modal" aria-haspopup="dialog">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"></path></svg>
                            New IT Service Ticket
                        </button>
                    </div>
                    <form class="employee-inventory-toolbar employee-support-toolbar" method="GET" action="{{ route('employee.request-assessment.create') }}">
                        <label class="employee-inventory-search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
                            <span class="sr-only">Search support tickets</span>
                            <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Search tickets by ID, issue, or affected item...">
                        </label>
                        <label class="employee-inventory-select">
                            <span class="sr-only">Ticket category</span>
                            <select name="category">
                                <option value="">All Categories</option>
                                @foreach ($categories as $category => $categoryLabel)
                                    <option value="{{ $category }}" @selected(($filters['category'] ?? '') === $category)>{{ $categoryLabel }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="employee-inventory-select">
                            <span class="sr-only">Ticket status</span>
                            <select name="status">
                                <option value="">All Status</option>
                                @foreach ($statusLabels as $status => $statusLabel)
                                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $statusLabel }}</option>
                                @endforeach
                            </select>
                        </label>
                        <div class="employee-inventory-toolbar-actions">
                            <a class="employee-inventory-clear" href="{{ route('employee.request-assessment.create') }}">Clear</a>
                            <button class="employee-inventory-refresh" type="submit">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 7v5h-5M4 17v-5h5"></path><path d="M5.6 9A7 7 0 0 1 18 6l2 2M4 16l2 2a7 7 0 0 0 12.4-3"></path></svg>
                                Refresh
                            </button>
                        </div>
                    </form>
                    @if ($requests->isNotEmpty())
                        <div class="employee-portal-table-scroll employee-inventory-table-scroll">
                            <table class="employee-portal-table employee-inventory-table employee-support-ticket-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Ticket ID</th>
                                        <th scope="col">Problem / Request</th>
                                        <th scope="col">Affected item</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Date / Time</th>
                                        <th scope="col"><span class="sr-only">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($requests as $problemRequest)
                                        <tr>
                                            <td>{{ $problemRequest->request_number }}</td>
                                            <td>{{ $problemRequest->issue }}</td>
                                            <td>{{ $problemRequest->affected_asset }}</td>
                                            <td>{{ ucfirst(str_replace('_', ' ', $problemRequest->category ?? 'Other')) }}</td>
                                            <td>
                                                <span class="request-badge employee-request-status request-{{ $problemRequest->status }}">
                                                    <span aria-hidden="true"></span>
                                                    {{ match ($problemRequest->status) {
                                                        'open' => 'Pending',
                                                        'progress' => 'In Progress',
                                                        'resolved' => 'Resolved',
                                                        default => 'Status unavailable',
                                                    } }}
                                                </span>
                                            </td>
                                            <td>
                                                <time class="employee-ticket-date" datetime="{{ $problemRequest->created_at->toIso8601String() }}">
                                                    <span>{{ $problemRequest->created_at->format('M j, Y') }}</span>
                                                    <small>{{ $problemRequest->created_at->format('g:i A') }}</small>
                                                </time>
                                            </td>
                                            <td>
                                                <button
                                                    class="employee-ticket-action"
                                                    type="button"
                                                    aria-label="View ticket {{ $problemRequest->request_number }}"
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
                                                    data-request-date="{{ $problemRequest->created_at->format('M j, Y g:i A') }}"
                                                >
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="1" /><circle cx="12" cy="12" r="1" /><circle cx="12" cy="19" r="1" /></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="employee-portal-pagination employee-inventory-pagination">
                            <span>Showing {{ $requests->firstItem() }}–{{ $requests->lastItem() }} of {{ $requests->total() }} tickets</span>
                            {{ $requests->links() }}
                        </div>
                    @else
                        <div class="employee-portal-empty employee-inventory-empty">
                            <h2>No support tickets found</h2>
                            <p>Submitted IT service requests will appear here. Adjust your search or filters, or submit a new request.</p>
                        </div>
                    @endif
                </section>

                <x-modal
                    id="employee-request-view-modal"
                    class="app-modal employee-request-view-modal"
                    title="Ticket details"
                    description="Review your IT service ticket and its current status."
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
                                <dt>Problem / Request</dt>
                                <dd data-employee-request-detail="issue"></dd>
                            </div>
                            <div class="employee-request-detail">
                                <dt>Affected item</dt>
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
                            <button class="app-modal-cancel" type="button" data-modal-close>Close</button>
                        </footer>
                    </div>
                </x-modal>
            </main>
        </div>
    </div>
</body>
</html>
