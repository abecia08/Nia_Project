@props(['id', 'title', 'description'])

<dialog {{ $attributes->merge(['class' => 'app-modal']) }} id="{{ $id }}" aria-labelledby="{{ $id }}-title" aria-describedby="{{ $id }}-description" data-reusable-modal>
    <div class="app-modal-shell">
        <header class="app-modal-header">
            <div>
                <h2 id="{{ $id }}-title">{{ $title }}</h2>
                <p id="{{ $id }}-description">{{ $description }}</p>
            </div>
            <button class="app-modal-close" type="button" aria-label="Close dialog" data-modal-close>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"></path></svg>
            </button>
        </header>

        {{ $slot }}
    </div>
</dialog>
