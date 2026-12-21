<dialog
    class="app-modal delete-confirmation-modal"
    id="delete-confirmation-modal"
    aria-labelledby="delete-confirmation-title"
    aria-describedby="delete-confirmation-description"
    data-reusable-modal
    data-delete-confirmation-modal
>
    <form class="delete-confirmation-form" method="POST" action="#" data-modal-form data-server-submit data-confirm-delete-form>
        @csrf
        @method('DELETE')

        <div data-delete-confirmation-payload></div>
        <div class="delete-confirmation-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path d="M12 7.5v5.5m0 3.5h.01"></path></svg>
        </div>
        <h2 id="delete-confirmation-title"><span data-delete-confirmation-action>Delete</span> <span data-delete-confirmation-name>this item</span></h2>
        <p class="delete-confirmation-message" id="delete-confirmation-description" data-delete-confirmation-description>Are you sure you want to delete this item? This action cannot be undone.</p>
        <p class="app-modal-feedback" data-modal-feedback role="alert" hidden></p>

        <footer class="delete-confirmation-actions">
            <button class="delete-confirmation-cancel" type="button" data-modal-close>Cancel</button>
            <button class="delete-confirmation-submit" type="submit" data-delete-confirmation-submit>Delete</button>
        </footer>
    </form>
</dialog>