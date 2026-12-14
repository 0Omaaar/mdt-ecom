<label for="support-body">Message</label>
<textarea id="support-body" name="body" rows="{{ $new ? 5 : 3 }}" maxlength="3000">{{ is_string(old('body')) ? old('body') : '' }}</textarea>
@error('body')<p class="mdt-support-error">{{ $message }}</p>@enderror
@if ($staff)
    <div class="admin-support-upload" data-support-preview hidden>
        <img alt="Aperçu de l’image jointe">
        <span data-support-filename></span>
        <button class="btn btn-outline-primary" type="button" data-support-remove-image aria-label="Retirer l’image"><i class="ft-x" aria-hidden="true"></i></button>
    </div>
@endif
<div class="mdt-support-controls">
    <div>
        <input id="support-image" @class(['sr-only' => $staff]) type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Joindre une image" aria-describedby="support-image-help">
        @if ($staff)
            <label class="btn btn-outline-primary admin-support-attachment" for="support-image"><i class="ft-paperclip" aria-hidden="true"></i> Joindre une image</label>
        @endif
        <small id="support-image-help">JPG, PNG ou WebP · 4 Mo max.</small>
        @error('image')<p class="mdt-support-error">{{ $message }}</p>@enderror
    </div>
    <button class="{{ $staff ? 'btn btn-primary' : 'store-button' }}" type="submit">Envoyer</button>
</div>
