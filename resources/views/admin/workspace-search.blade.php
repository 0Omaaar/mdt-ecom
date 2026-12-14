<x-admin.dialog id="admin-search" title="Rechercher une page">
    <form class="admin-search-form" data-admin-search-form role="search" autocomplete="off">
        <label for="admin-search-query" class="sr-only">Nom de la page</label>
        <input class="form-control" id="admin-search-query" type="search" placeholder="Commandes, produits, assistance…" autofocus>
        <nav aria-label="Résultats de recherche" class="admin-search-results" data-admin-search-results></nav>
        <p class="admin-empty" data-admin-search-empty role="status" hidden>Aucune page ne correspond à cette recherche.</p>
    </form>
</x-admin.dialog>
