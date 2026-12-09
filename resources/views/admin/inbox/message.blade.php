<div class="modal fade mdt-entity-modal" id="read-entry-{{ $entry->id }}" tabindex="-1" role="dialog" aria-labelledby="read-entry-{{ $entry->id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <form action="{{ route('admin.' . $group . '.answer', $entry->id) }}" class="modal-content form" method="POST">
            @csrf
            <header class="modal-header">
                <div>
                    <h2 class="modal-title" id="read-entry-{{ $entry->id }}-title">{{ $entry->subject ?: 'Message de ' . $entry->name }}</h2>
                    <p class="admin-table-meta mb-0">{{ $entry->name }} · {{ $entry->email }}</p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-inbox-content">{{ $entry->message }}</div>
                @if ($reviewsInbox && $entry->product)
                    <a class="admin-panel-link mt-1" href="{{ route('admin.products.show', $entry->product->id) }}">Fiche produit <i class="ft-arrow-right" aria-hidden="true"></i></a>
                @endif
                <div class="form-group mb-0 mt-2">
                    <label for="message-reply-{{ $entry->id }}">Réponse</label>
                    <textarea id="message-reply-{{ $entry->id }}" name="response" class="form-control" rows="5" aria-describedby="message-reply-help-{{ $entry->id }}"></textarea>
                    <small class="form-text text-muted" id="message-reply-help-{{ $entry->id }}">Laissez ce champ vide pour envoyer seulement l’accusé de réception.</small>
                </div>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Fermer</button>
                <button type="submit" class="btn btn-primary"><i class="ft-send" aria-hidden="true"></i> Envoyer par e-mail</button>
            </footer>
        </form>
    </div>
</div>

<div class="modal fade mdt-entity-modal" id="delete-entry-{{ $entry->id }}" tabindex="-1" role="dialog" aria-labelledby="delete-entry-{{ $entry->id }}-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form action="{{ route('admin.' . $group . '.destroy', $entry->id) }}" class="modal-content" method="POST">
            @csrf
            @method('DELETE')
            <header class="modal-header">
                <h2 class="modal-title" id="delete-entry-{{ $entry->id }}-title">{{ $reviewsInbox ? 'Supprimer cet avis ?' : 'Supprimer ce message ?' }}</h2>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="mdt-confirm-record">
                    <span class="mdt-confirm-icon"><i class="ft-trash-2" aria-hidden="true"></i></span>
                    <div><strong>{{ $entry->subject }}</strong><small class="admin-table-meta">{{ $entry->name }}</small></div>
                </div>
                <p class="mdt-confirm-note">Cette action est irréversible.</p>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-danger">Confirmer la suppression</button>
            </footer>
        </form>
    </div>
</div>
