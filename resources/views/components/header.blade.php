@props(['title' => 'Dashboard'])

<header class="dashboard-header">
    <button class="mobile-menu-button" type="button" id="mobile-menu-button" aria-label="Open navigation" aria-controls="dashboard-sidebar" aria-expanded="false">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"></path></svg>
    </button>

    <div class="breadcrumbs" aria-label="Breadcrumb">
        <span>IT assets</span>
        <svg viewBox="0 0 16 16" aria-hidden="true"><path d="m6 3 5 5-5 5"></path></svg>
        <strong>{{ $title }}</strong>
    </div>

    <div class="header-actions">
        <label class="global-search">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="5.5"></circle><path d="m15 15 4 4"></path></svg>
            <input type="search" placeholder="Search devices or people...">
            <kbd>⌘ K</kbd>
        </label>
        <details class="notification-menu" data-notification-menu>
            <summary
                class="notification-button"
                aria-label="Notifications{{ $unreadNotificationCount > 0 ? ', '.$unreadNotificationCount.' unread' : '' }}"
                aria-haspopup="true"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg>
                @if ($unreadNotificationCount > 0)
                    <span class="notification-unread-count">{{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}</span>
                @endif
            </summary>
            <section class="notification-dropdown" aria-label="Notifications">
                <div class="notification-dropdown-heading">
                    <strong>Notifications</strong>
                    <details class="notification-more-menu">
                        <summary aria-label="More notification options">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="5" cy="12" r="1"></circle><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle></svg>
                        </summary>
                        @if ($unreadNotificationCount > 0)
                            <form action="{{ route('notifications.read-all') }}" method="post">
                                @csrf
                                <button type="submit">Mark all as read</button>
                            </form>
                        @else
                            <span>You're all caught up</span>
                        @endif
                    </details>
                </div>
                <div class="notification-filters" role="tablist" aria-label="Filter notifications">
                    <button class="is-active" type="button" role="tab" aria-selected="true" data-notification-filter="all">All</button>
                    <button type="button" role="tab" aria-selected="false" data-notification-filter="unread">Unread</button>
                </div>
                <div class="notification-new-heading">
                    <strong>New</strong>
                    <a href="{{ route('notifications.index') }}">See all</a>
                </div>
                <div class="notification-list">
                    @forelse ($headerNotifications as $notification)
                        <article
                            class="notification-item{{ $notification->read_at === null ? ' is-unread' : '' }}"
                            data-notification-item
                            data-notification-read="{{ $notification->read_at === null ? 'false' : 'true' }}"
                        >
                            <span class="notification-avatar" aria-hidden="true">
                                <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg>
                            </span>
                            <button
                                class="notification-item-open"
                                type="button"
                                data-notification-open
                                data-notification-title="{{ data_get($notification->data, 'title', 'Notification') }}"
                                data-notification-message="{{ data_get($notification->data, 'message', '') }}"
                                data-notification-date="{{ $notification->created_at->format('M j, Y g:i A') }}"
                                data-notification-datetime="{{ $notification->created_at->toIso8601String() }}"
                                aria-label="View notification: {{ data_get($notification->data, 'title', 'Notification') }}"
                            >
                                <strong>{{ data_get($notification->data, 'title', 'Notification') }}</strong>
                                <span class="notification-item-message">{{ data_get($notification->data, 'message', '') }}</span>
                                <time datetime="{{ $notification->created_at->toIso8601String() }}">{{ $notification->created_at->diffForHumans() }}</time>
                            </button>
                            @if ($notification->read_at === null)
                                <form action="{{ route('notifications.read', $notification->id) }}" method="post">
                                    @csrf
                                    <button class="notification-mark-read" type="submit" aria-label="Mark notification as read" title="Mark as read"></button>
                                </form>
                            @endif
                        </article>
                    @empty
                        <p class="notification-empty">You're all caught up.</p>
                    @endforelse
                    <p class="notification-empty notification-filter-empty" data-notification-filter-empty hidden>No unread notifications.</p>
                </div>
            </section>
        </details>
        <x-modal
            id="notification-detail-modal"
            class="app-modal notification-detail-modal"
            title="Notification"
            description="Details and delivery time for this update."
        >
            <div class="notification-detail-content">
                <div class="notification-detail-identity">
                    <span class="notification-detail-avatar" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4"></path></svg>
                    </span>
                    <div>
                        <span class="notification-detail-eyebrow">IT-AIMS update</span>
                        <h3 data-notification-detail-title></h3>
                    </div>
                </div>
                <p class="notification-detail-message" data-notification-detail-message></p>
                <div class="notification-detail-meta">
                    <span>Received</span>
                    <time data-notification-detail-date></time>
                </div>
            </div>
            <footer class="app-modal-footer notification-detail-footer">
                <div>
                    <button class="app-modal-cancel" type="button" data-modal-close>Close</button>
                </div>
            </footer>
        </x-modal>
        <details class="profile-menu" data-profile-menu>
            <summary class="profile-button" aria-label="Open account menu">
                <span class="profile-avatar">
                    @if (auth()->user()->profile_picture_path)
                        <img src="{{ Storage::disk('public')->url(auth()->user()->profile_picture_path) }}" alt="">
                    @else
                        AM
                    @endif
                </span>
                <span class="profile-copy">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </span>
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 8 5 5 5-5"></path></svg>
            </summary>
            <div class="profile-dropdown">
                <div class="profile-dropdown-details">
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ ucfirst(auth()->user()->role) }}</small>
                </div>
                <a
                    class="profile-dropdown-link"
                    href="{{ auth()->user()->role === 'admin' ? route('admin.profile') : route('employee.profile') }}"
                    @if (request()->routeIs('admin.profile', 'employee.profile')) aria-current="page" @endif
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"></circle><path d="M4.5 20c.7-4 3.2-6 7.5-6s6.8 2 7.5 6"></path></svg>
                    My Profile
                </a>
                <form action="{{ route('logout') }}" method="post">
                    @csrf
                    <button class="profile-logout-button" type="submit">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path></svg>
                        Sign out
                    </button>
                </form>
            </div>
        </details>
    </div>
</header>
