<label for="support-body">Message</label>
<textarea id="support-body" name="body" rows="{{ $new ? 5 : 3 }}" maxlength="3000">{{ is_string(old('body')) ? old('body') : '' }}</textarea>
@error('body')<p class="mdt-support-error">{{ $message }}</p>@enderror
<div class="mdt-support-controls">
    <div>
        <input id="support-image" type="file" name="image" accept="image/jpeg,image/png,image/webp" aria-label="Joindre une image" aria-describedby="support-image-help">
        <small id="support-image-help">JPG, PNG ou WebP · 4 Mo max.</small>
        @error('image')<p class="mdt-support-error">{{ $message }}</p>@enderror
    </div>
    <button class="{{ $staff ? 'btn btn-primary' : 'store-button' }}" type="submit">Envoyer</button>
</div>
