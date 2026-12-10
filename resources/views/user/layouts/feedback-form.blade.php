@php
    $feedbackId = $showRecaptcha ? 'contact' : 'review';
    $messageValue = is_string(old('message')) ? old('message') : '';
@endphp
<form class="store-form" action="{{ $feedbackRoute }}" method="POST" @if($showRecaptcha) data-contact-form @endif>
    @csrf
    @if ($showRecaptcha)
        <fieldset class="store-contact-topics" data-contact-topics hidden>
            <legend>Choisir un sujet</legend>
            <div>
                @foreach (['Conseil produit' => 'fa-box', 'Commande' => 'fa-receipt', 'Livraison' => 'fa-truck', 'Assistance' => 'fa-headset'] as $topic => $icon)
                    <button type="button" class="store-contact-topic" data-contact-topic="{{ $topic }}" aria-pressed="false">
                        <i class="far {{ $icon }}" aria-hidden="true"></i> {{ $topic }}
                    </button>
                @endforeach
            </div>
        </fieldset>
    @endif
    <div class="store-form-grid">
        @foreach (['name' => ['Votre nom', 'text', 'name'], 'email' => ['Votre e-mail', 'email', 'email'], 'subject' => ['Objet', 'text', 'off']] as $field => [$label, $type, $autocomplete])
            <label class="store-field {{ $field === 'subject' ? 'store-field-wide' : '' }}" for="{{ $feedbackId }}-{{ $field }}">
                <span>{{ $label }}</span>
                <input id="{{ $feedbackId }}-{{ $field }}" type="{{ $type }}" name="{{ $field }}" autocomplete="{{ $autocomplete }}"
                    value="{{ is_string(old($field)) ? old($field) : '' }}"
                    @if($showRecaptcha) required maxlength="255" @endif
                    @error($field) aria-invalid="true" aria-describedby="{{ $feedbackId }}-{{ $field }}-error" @enderror>
                @error($field)<small id="{{ $feedbackId }}-{{ $field }}-error" class="store-field-error">{{ $message }}</small>@enderror
            </label>
        @endforeach
        <label class="store-field store-field-wide" for="{{ $feedbackId }}-message">
            <span>Votre message</span>
            <textarea id="{{ $feedbackId }}-message" name="message" rows="5"
                @if($showRecaptcha) required maxlength="1000" @endif
                @error('message') aria-invalid="true" aria-describedby="{{ $feedbackId }}-message-error" @enderror>{{ $messageValue }}</textarea>
            @if ($showRecaptcha)
                <small class="store-contact-counter" aria-hidden="true" data-contact-counter>{{ mb_strlen($messageValue) }} / 1000</small>
            @endif
            @error('message')<small id="{{ $feedbackId }}-message-error" class="store-field-error">{{ $message }}</small>@enderror
        </label>
    </div>
    @if ($showRecaptcha)
        <div class="store-contact-verification">
            <div class="store-captcha g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
            @error('g-recaptcha-response')<p class="store-field-error mb-0" role="alert">{{ $message }}</p>@enderror
            <p class="store-table-help mb-0">Si la vérification ne s’affiche pas, <a href="mailto:{{ config('storefront.email') }}">écrivez-nous par e-mail</a>.</p>
        </div>
    @endif
    <button type="submit" class="store-button">Envoyer <i class="far fa-arrow-right" aria-hidden="true"></i></button>
</form>
