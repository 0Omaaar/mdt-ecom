<div class="modal fade mdt-entity-modal" id="sendEmail" tabindex="-1" role="dialog" aria-labelledby="newsletter-send-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
        <form method="POST" action="{{ route('admin.newsletter.mail') }}" class="modal-content" data-newsletter-form>
            @csrf
            <header class="modal-header">
                <div>
                    <h2 class="modal-title" id="newsletter-send-title">Préparer un e-mail produit</h2>
                    <p class="admin-table-meta mb-0" data-recipient-count></p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="form-group">
                    <label for="newsletter-recipients">Destinataires</label>
                    <textarea class="form-control" id="newsletter-recipients" rows="2" readonly name="emails"></textarea>
                </div>
                <div class="form-group">
                    <label for="newsletter-product">Produit à présenter</label>
                    <select name="product_id" class="form-control" id="newsletter-product" required>
                        <option value="">Choisir un produit</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" data-image="{{ \App\Support\CatalogImages::thumbnail($product) }}" data-price="{{ number_format($product->price, 2, ',', ' ') }} DH"
                                data-name="{{ $product->name }}">
                                {{ $product->name }} · {{ $product->sku }}
                            </option>
                        @endforeach
                    </select>
                    <div class="mdt-confirm-record mt-1 admin-newsletter-preview" data-newsletter-preview hidden>
                        <span class="mdt-record-image"><img alt="" data-newsletter-image></span>
                        <div><strong data-newsletter-product-name></strong><small class="admin-table-meta" data-newsletter-price></small></div>
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label for="newsletter-message">Message <small class="text-muted">(facultatif)</small></label>
                    <textarea class="form-control" id="newsletter-message" name="message" rows="4"></textarea>
                </div>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary" disabled data-newsletter-submit><i class="ft-send" aria-hidden="true"></i> Envoyer</button>
            </footer>
        </form>
    </div>
</div>
