<div class="modal fade mdt-entity-modal" id="delete-newsletter" tabindex="-1" role="dialog" aria-labelledby="newsletter-delete-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form method="POST" class="modal-content" data-unsubscribe-form>
            @csrf
            @method('DELETE')
            <header class="modal-header">
                <h2 class="modal-title" id="newsletter-delete-title">Retirer cet abonné ?</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-confirm-record">
                    <span class="mdt-confirm-icon"><i class="ft-mail" aria-hidden="true"></i></span>
                    <div><strong data-unsubscribe-email></strong></div>
                </div>
                <p class="mdt-confirm-note">Cette adresse sera retirée de la liste de diffusion.</p>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger" disabled data-unsubscribe-submit>Retirer l’abonné</button>
            </footer>
        </form>
    </div>
</div>
