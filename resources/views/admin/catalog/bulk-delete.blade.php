<div class="modal fade mdt-entity-modal" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalId }}-title" aria-hidden="true" data-bulk-dialog>
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content" method="POST" action="{{ $bulkAction }}">
            @csrf
            <header class="modal-header">
                <h2 class="modal-title" id="{{ $modalId }}-title">Supprimer la sélection ?</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-confirm-record">
                    <span class="mdt-confirm-icon"><i class="ft-trash-2" aria-hidden="true"></i></span>
                    <strong><span data-delete-count></span> {{ $bulkItems }}</strong>
                </div>
                <p class="mdt-confirm-note">{{ $bulkMessage }}</p>
                <p class="admin-field-error mt-1 mb-0" data-bulk-error role="alert" hidden></p>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Supprimer la sélection</button>
            </footer>
        </form>
    </div>
</div>
