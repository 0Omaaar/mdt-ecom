@props(['id', 'title', 'drawer' => false])

<dialog id="{{ $id }}" {{ $attributes->class(['admin-dialog', 'admin-dialog-drawer' => $drawer]) }} aria-labelledby="{{ $id }}-title">
    <div class="admin-dialog-frame">
        <header class="admin-dialog-heading">
            <div>
                <h2 id="{{ $id }}-title">{{ $title }}</h2>
                {{ $meta ?? '' }}
            </div>
            <button class="admin-topbar-button" type="button" data-admin-dialog-close aria-label="Fermer"><i class="ft-x" aria-hidden="true"></i></button>
        </header>
        <div class="admin-dialog-body">{{ $slot }}</div>
    </div>
</dialog>
