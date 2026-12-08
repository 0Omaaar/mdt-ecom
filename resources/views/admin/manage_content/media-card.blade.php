<section class="card">
    <header class="card-header"><h2 class="card-title">Visuel actuel</h2></header>
    <div class="card-body">
        <img class="admin-media-preview mb-2" src="{{ asset($imagePath) }}" alt="{{ $imageLabel }}">
        <div class="form-group mb-0">
            <label for="{{ $uploadField }}">Remplacer le visuel</label>
            <input type="file" id="{{ $uploadField }}" name="{{ $uploadField }}" class="form-control-file"
                accept="image/*" data-admin-media-upload data-process-url="{{ route($uploadField . '.upload') }}"
                data-revert-url="{{ route($uploadField . '.delete') }}" aria-describedby="{{ $uploadField }}-size">
            <small id="{{ $uploadField }}-size" class="form-text text-muted">{{ $imageSize }} px</small>
        </div>
    </div>
</section>
