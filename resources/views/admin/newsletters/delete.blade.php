<x-admin.dialog id="delete-newsletter" title="Retirer cet abonné ?">
    <form method="POST" class="admin-newsletter-form" data-unsubscribe-form>
        @csrf
        @method('DELETE')
        <p class="admin-newsletter-address" data-unsubscribe-email></p>
        <p>Cette adresse sera retirée de la liste de diffusion.</p>
        <p class="admin-newsletter-error" data-newsletter-error role="alert" hidden></p>
        <footer class="admin-newsletter-dialog-actions">
            <button type="button" class="btn btn-outline-primary" data-admin-dialog-close autofocus>Annuler</button>
            <button type="submit" class="btn btn-danger" disabled data-unsubscribe-submit>Retirer l’abonné</button>
        </footer>
    </form>
</x-admin.dialog>
