@php
    $feedbackId = $showRecaptcha ? 'contact' : 'review';
    $messageValue = is_string(old('message')) ? old('message') : '';
    $recaptchaConfigured = filled(config('services.recaptcha.key')) && filled(config('services.recaptcha.secret'));
    $defaultName = is_string(old('name')) ? old('name') : (auth()->user()?->name ?? '');
    $defaultEmail = is_string(old('email')) ? old('email') : (auth()->user()?->email ?? '');
    $defaultSubject = is_string(old('subject')) ? old('subject') : '';
@endphp
<form class="store-form" action="{{ $feedbackRoute }}" method="POST" @if($showRecaptcha) data-contact-form @endif>
    @csrf
    @if ($showRecaptcha && !$recaptchaConfigured)
        <div class="store-honeypot" aria-hidden="true">
            <label for="{{ $feedbackId }}-hp">Ne pas remplir</label>
            <input id="{{ $feedbackId }}-hp" type="text" name="hp_field" value="" tabindex="-1" autocomplete="off">
        </div>
    @endif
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
        @foreach ([
            'name' => ['Votre nom', 'text', 'name', $defaultName, 'Nom complet'],
            'email' => ['Votre e-mail', 'email', 'email', $defaultEmail, 'vous@exemple.com'],
            'subject' => ['Objet', 'text', 'off', $defaultSubject, 'Ex. Conseil sur un PC portable, suivi #12…'],
        ] as $field => [$label, $type, $autocomplete, $value, $placeholder])
            <label class="store-field {{ $field === 'subject' ? 'store-field-wide' : '' }}" for="{{ $feedbackId }}-{{ $field }}">
                <span>{{ $label }}</span>
                <input id="{{ $feedbackId }}-{{ $field }}" type="{{ $type }}" name="{{ $field }}" autocomplete="{{ $autocomplete }}"
                    placeholder="{{ $placeholder }}"
                    value="{{ $value }}"
                    @if($showRecaptcha) required maxlength="255" @endif
                    @error($field) aria-invalid="true" aria-describedby="{{ $feedbackId }}-{{ $field }}-error" @enderror>
                @error($field)<small id="{{ $feedbackId }}-{{ $field }}-error" class="store-field-error">{{ $message }}</small>@enderror
            </label>
        @endforeach
        <label class="store-field store-field-wide" for="{{ $feedbackId }}-message">
            <span class="store-field-head">
                <span>Votre message</span>
                @if ($showRecaptcha)
                    <small class="store-contact-counter" aria-hidden="true" data-contact-counter>{{ mb_strlen($messageValue) }} / 1000</small>
                @endif
            </span>
            <textarea id="{{ $feedbackId }}-message" name="message" rows="5"
                placeholder="Décrivez votre besoin ou votre question…"
                @if($showRecaptcha) required maxlength="1000" @endif
                @error('message') aria-invalid="true" aria-describedby="{{ $feedbackId }}-message-error" @enderror>{{ $messageValue }}</textarea>
            @error('message')<small id="{{ $feedbackId }}-message-error" class="store-field-error">{{ $message }}</small>@enderror
        </label>
    </div>
    @if ($showRecaptcha)
        @if ($recaptchaConfigured)
            <div class="store-contact-verification">
                <div class="store-captcha g-recaptcha" data-sitekey="{{ config('services.recaptcha.key') }}"></div>
                @error('g-recaptcha-response')<p class="store-field-error mb-0" role="alert">{{ $message }}</p>@enderror
                <p class="store-table-help mb-0">Si la vérification ne s’affiche pas, <a href="mailto:{{ config('storefront.email') }}">écrivez-nous par e-mail</a>.</p>
            </div>
        @else
            <p class="store-contact-trust mb-0">
                <i class="far fa-shield-alt" aria-hidden="true"></i>
                <span>Envoi sécurisé · Vos informations restent confidentielles.</span>
            </p>
        @endif
    @endif
    <button type="submit" class="store-button store-contact-submit">
        <span data-submit-label>{{ $showRecaptcha ? 'Envoyer le message' : 'Envoyer' }}</span>
        <i class="far fa-arrow-right" aria-hidden="true"></i>
    </button>
</form>
