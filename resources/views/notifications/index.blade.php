<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Notifications | NIA-X CIMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-body">
    <div class="dashboard-shell">
        <x-sidebar />

        <div class="dashboard-main">
            <x-header title="Notifications" />

            <main class="dashboard-content notifications-page">
                <section class="page-heading">
                    <div>
                        <h1>Notifications</h1>
                        <p>Review updates about your account and IT support requests.</p>
                    </div>
                    @if (auth()->user()->unreadNotifications()->exists())
                        <form action="{{ route('notifications.read-all') }}" method="post">
                            @csrf
                            <button class="button button-secondary" type="submit">Mark all as read</button>
                        </form>
                    @endif
                </section>

                <section class="panel notifications-full-list" aria-label="All notifications">
                    @forelse ($notifications as $notification)
                        <article class="notification-item{{ $notification->read_at === null ? ' is-unread' : '' }}">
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
                </section>

                {{ $notifications->links() }}
            </main>
        </div>
    </div>
</body>
</html>
