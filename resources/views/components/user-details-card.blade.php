@props([
    'name' => '',
    'employeeNumber' => '',
    'role' => '',
    'createdAt' => '',
    'status' => 'Active',
])

<section {{ $attributes->merge(['class' => 'user-details-card']) }} aria-label="User account details">
    <header class="user-details-identity">
        <span class="user-details-avatar" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c.7-4 3.2-6 7.5-6s6.8 2 7.5 6"></path></svg>
        </span>
        <div class="user-details-identity-copy">
            <h3 data-user-detail="name">{{ $name ?: '—' }}</h3>
            <span class="user-details-role" data-user-detail="role">{{ $role ?: '—' }}</span>
        </div>
    </header>

    <dl class="user-details-grid">
        <div>
            <dt>Employee ID</dt>
            <dd data-user-detail="employee-number">{{ $employeeNumber ?: '—' }}</dd>
        </div>
        <div>
            <dt>Account created</dt>
            <dd data-user-detail="created-at">{{ $createdAt ?: '—' }}</dd>
        </div>
        <div>
            <dt>Status</dt>
            <dd>
                <span class="user-details-status {{ strtolower((string) $status) === 'active' ? 'is-active' : 'is-neutral' }}" data-user-detail="status">
                    {{ $status ?: '—' }}
                </span>
            </dd>
        </div>
    </dl>
</section>
