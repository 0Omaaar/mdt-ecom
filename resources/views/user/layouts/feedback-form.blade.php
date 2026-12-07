<form class="store-form" action="{{ $feedbackRoute }}" method="POST">
    @csrf
    <div class="store-form-grid">
        @foreach (['name' => ['Votre nom', 'text', 'name'], 'email' => ['Votre e-mail', 'email', 'email'], 'subject' => ['Objet', 'text', 'off']] as $field => [$label, $type, $autocomplete])
            <label class="store-field {{ $field === 'subject' ? 'store-field-wide' : '' }}">
                <span>{{ $label }}</span>
                <input type="{{ $type }}" name="{{ $field }}" autocomplete="{{ $autocomplete }}" value="{{ old($field) }}" @error($field) aria-invalid="true" @enderror>
                @error($field)<small class="store-field-error">{{ $message }}</small>@enderror
            </label>
        @endforeach
        <label class="store-field store-field-wide">
            <span>Votre message</span>
            <textarea name="message" rows="5" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
            @error('message')<small class="store-field-error">{{ $message }}</small>@enderror
        </label>
    </div>
    @if ($showRecaptcha)
        <div class="store-captcha g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
        @error('g-recaptcha-response')<p class="store-field-error">{{ $message }}</p>@enderror
    @endif
    <button type="submit" class="store-button">Envoyer <i class="far fa-arrow-right" aria-hidden="true"></i></button>
</form>
