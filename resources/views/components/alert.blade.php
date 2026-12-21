@props([
    'message',
    'placement' => 'toast',
    'type' => 'error',
])

@if ($message)
    @if ($placement === 'field')
        <small {{ $attributes->merge(['class' => 'alert-field']) }} role="alert">{{ $message }}</small>
    @else
        <div
            {{ $attributes->merge(['class' => 'alert-toast alert-toast-'.$type]) }}
            role="{{ $type === 'success' ? 'status' : 'alert' }}"
            aria-live="{{ $type === 'success' ? 'polite' : 'assertive' }}"
            data-alert-toast
        >
            <span class="alert-toast-icon" aria-hidden="true">
                @if ($type === 'success')
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="m8 12 2.5 2.5L16.5 9"></path></svg>
                @else
                    <svg viewBox="0 0 24 24"><path d="M12 8v5m0 4h.01M10.3 3.9 2.8 17.1A2 2 0 0 0 4.5 20h15a2 2 0 0 0 1.7-2.9L13.7 3.9a2 2 0 0 0-3.4 0z"></path></svg>
                @endif
            </span>
            <span class="alert-toast-message">{{ $message }}</span>
            <button class="alert-toast-dismiss" type="button" aria-label="Dismiss alert" data-dismiss-alert>
                <svg viewBox="0 0 20 20" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15"></path></svg>
            </button>
        </div>
    @endif
@endif
