@php
    $editing = isset($record);
    $modalId = $editing ? 'edit-' . $group . '-' . $record->id : 'add-' . $group;
    $title = ($editing ? 'Modifier ' : 'Ajouter ') . $entityName;
@endphp
<div class="modal fade mdt-entity-modal" id="{{ $modalId }}" tabindex="-1" role="dialog" aria-labelledby="{{ $modalId }}-title" aria-hidden="true" data-entity-dialog>
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form class="modal-content form" method="POST" enctype="multipart/form-data" data-entity-form
            action="{{ $editing ? route('admin.' . $group . '.update', $record->id) : route('admin.' . $group . '.store') }}">
            @csrf
            @if ($editing) @method('PUT') @endif
            <header class="modal-header">
                <div><h2 class="modal-title" id="{{ $modalId }}-title">{{ $title }}</h2>
                    @if ($editing)<p class="admin-table-meta mb-0">{{ $record->name }}</p>@endif
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Fermer"><span aria-hidden="true">&times;</span></button>
            </header>
            <div class="modal-body">
                <div class="form-group">
                    <label for="{{ $modalId }}-name">Nom</label>
                    <input id="{{ $modalId }}-name" class="form-control" name="name" value="{{ $record->name ?? '' }}" data-entity-name required>
                </div>
                @if ($group === 'categories')
                    <div class="form-group">
                        <label for="{{ $modalId }}-slug">Identifiant dans le catalogue</label>
                        <input id="{{ $modalId }}-slug" class="form-control" name="slug" value="{{ $record->slug ?? '' }}" aria-describedby="{{ $modalId }}-slug-help"
                            @unless ($editing) data-auto-slug @endunless required>
                        <small id="{{ $modalId }}-slug-help" class="form-text text-muted">Exemple <code>ordinateurs-portables</code></small>
                    </div>
                @elseif ($group === 'subCategories')
                    <div class="form-group">
                        <label for="{{ $modalId }}-parent">Catégorie parente</label>
                        <select id="{{ $modalId }}-parent" name="category_id" class="form-control" required>
                            <option value="">Choisir une catégorie</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(($record->category_id ?? null) == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="form-group mb-0">
                    <label for="{{ $modalId }}-photo">{{ $group === 'brands' ? 'Logo de la marque' : 'Visuel du rayon' }}</label>
                    <div class="mdt-entity-image">
                        <div class="mdt-entity-preview">
                            <i class="ft-image" data-photo-empty aria-hidden="true" @if(!empty($record->image)) hidden @endif></i>
                            <img alt="Aperçu du visuel" data-entity-preview
                                @if(!empty($record->image)) src="{{ \App\Support\CatalogImages::library($group, $record->image) }}" @else hidden @endif>
                        </div>
                        <div>
                            <input type="file" id="{{ $modalId }}-photo" class="form-control-file mdt-file-input" name="image" accept="image/*"
                                aria-describedby="{{ $modalId }}-photo-help" data-entity-file>
                            <small id="{{ $modalId }}-photo-help" class="form-text text-muted">{{ $editing ? 'Ajouter un fichier pour remplacer le visuel' : 'Image facultative' }} · 3 Mo maximum</small>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-dismiss="modal">Annuler</button>
                <button type="submit" class="btn btn-primary"><i class="ft-check" aria-hidden="true"></i> {{ $editing ? 'Enregistrer les modifications' : 'Ajouter au catalogue' }}</button>
            </footer>
        </form>
    </div>
</div>
