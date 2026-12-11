@extends('base')

@section('seo_title', 'Facturation et livraison | Mobidigitech')

@section('content')
<main class="store-width store-page">
    @php
        $orderExists = \App\Models\Order::where('session_id', session()->getId())->exists();
    @endphp
    @include('user.cart.steps')
    <header class="store-page-heading"><h1>Facturation et livraison</h1></header>
    @if ($cart && $cart->items->isNotEmpty())
        @guest
            <p class="store-checkout-login">Vous avez déjà un compte ? <a class="store-text-link" href="{{ route('login') }}">Se connecter</a></p>
        @endguest
        @php
            $isCompany = old('client_type') === 'societe';
            $oldText = fn ($field) => is_string(old($field)) ? old($field) : '';
            $freeShipping = $cart->total_price >= config('storefront.free_shipping_minimum');
            $shippingFee = config('storefront.shipping_fee');
            $shippingMethod = old('shipping_method', $freeShipping ? 'gratuite' : null);
        @endphp
        <form class="store-checkout-layout" action="{{ route('order.create') }}" method="POST">
            @csrf
            <input type="hidden" name="cart_subtotal" value="{{ $cart->total_price }}">
            <section class="store-panel store-form" aria-labelledby="billing-title">
                <h2 id="billing-title">Coordonnées de facturation</h2>
                <fieldset class="store-choice-fieldset">
                    <legend>Vous commandez en tant que</legend>
                    <div class="store-form-grid store-client-options">
                        <label class="store-radio-card" id="card_particulier">
                            <input type="radio" name="client_type" id="type_particulier" value="particulier" @checked(!$isCompany) onchange="selectClientType(this.value)">
                            <i class="far fa-user" aria-hidden="true"></i> Particulier
                        </label>
                        <label class="store-radio-card" id="card_societe">
                            <input type="radio" name="client_type" id="type_societe" value="societe" @checked($isCompany) onchange="selectClientType(this.value)">
                            <i class="far fa-building" aria-hidden="true"></i> Société
                        </label>
                    </div>
                </fieldset>
                <div id="company_fields" @if(!$isCompany) hidden @endif>
                    <div class="store-form-grid">
                        <label class="store-field">
                            <span>Raison sociale</span>
                            <input type="text" name="company_name" id="company_name_input" autocomplete="organization" value="{{ $oldText('company_name') }}" placeholder="Nom de la société" @if($isCompany) required @endif>
                            @error('company_name')<small class="store-field-error">{{ $message }}</small>@enderror
                        </label>
                        <label class="store-field">
                            <span>Identifiant commun de l’entreprise (ICE)</span>
                            <input type="text" name="ice" id="ice_input" inputmode="numeric" placeholder="Ex. 001234567000089" value="{{ $oldText('ice') }}" @if($isCompany) required @endif>
                            @error('ice')<small class="store-field-error">{{ $message }}</small>@enderror
                        </label>
                    </div>
                </div>
                <div class="store-form-grid">
                    @foreach ([
                        'prenom' => ['Prénom', 'text', 'given-name'],
                        'nom' => ['Nom', 'text', 'family-name'],
                        'adresse' => ['Adresse de livraison', 'text', 'street-address'],
                        'ville' => ['Ville', 'text', 'address-level2'],
                        'phone' => ['Téléphone', 'tel', 'tel'],
                        'email' => ['Adresse e-mail', 'email', 'email'],
                    ] as $field => [$label, $type, $autocomplete])
                        <label class="store-field {{ $field === 'adresse' ? 'store-field-wide' : '' }}">
                            <span>{{ $label }}</span>
                            <input type="{{ $type }}" name="{{ $field }}" autocomplete="{{ $autocomplete }}" value="{{ $oldText($field) }}" required>
                            @error($field)<small class="store-field-error">{{ $message }}</small>@enderror
                        </label>
                    @endforeach
                    <label class="store-field store-field-wide">
                        <span>Notes de commande <small>(facultatif)</small></span>
                        <textarea name="note" rows="3" placeholder="Ex. Instructions pour le livreur">{{ $oldText('note') }}</textarea>
                        @error('note')<small class="store-field-error">{{ $message }}</small>@enderror
                    </label>
                </div>
            </section>

            <section class="store-panel store-summary" aria-labelledby="checkout-summary">
                <h2 id="checkout-summary">Votre commande</h2>
                <ul class="store-drawer-items">
                    @foreach ($cart->items as $item)
                        <li>
                            @include('user.layouts.product-image', ['itemProduct' => $item->product])
                            <div>{{ $item->product->name }}<small>{{ $item->quantity }} × {{ $item->price }} DH</small></div>
                            <strong>{{ number_format($item->quantity * $item->price, 2, '.', '') }} DH</strong>
                        </li>
                    @endforeach
                </ul>
                <div class="store-summary-row"><span>Sous-total</span><strong>{{ $cart->total_price }} DH</strong></div>
                <fieldset class="store-choice-fieldset">
                    <legend>Livraison</legend>
                    @if ($freeShipping)
                        <label class="store-radio-card" for="shipping_radio"><input id="shipping_radio" name="shipping_method" type="radio" value="gratuite" @checked($shippingMethod === 'gratuite') onchange="updateTotalPrice(0)"> Livraison gratuite</label>
                    @else
                        <label class="store-radio-card" for="flatrate_radio"><input id="flatrate_radio" name="shipping_method" type="radio" value="transport" @checked($shippingMethod === 'transport') onchange="updateTotalPrice({{ $shippingFee }})"> Livraison <strong>{{ $shippingFee }} DH</strong></label>
                    @endif
                    <label class="store-radio-card" for="localpickup_radio"><input id="localpickup_radio" name="shipping_method" type="radio" value="local" @checked($shippingMethod === 'local') onchange="updateTotalPrice(0)"> Retrait en boutique</label>
                    @error('shipping_method')<p class="store-field-error">{{ $message }}</p>@enderror
                </fieldset>
                <fieldset class="store-choice-fieldset">
                    <legend>Paiement</legend>
                    <label class="store-radio-card" for="cash_delivery"><input id="cash_delivery" name="payment_method" value="cod" type="radio" @checked(old('payment_method') === 'cod')> Paiement à la livraison</label>
                    @error('payment_method')<p class="store-field-error">{{ $message }}</p>@enderror
                </fieldset>
                <div class="store-summary-row store-grand-total"><span>Total</span><strong id="total_price" aria-live="polite">{{ number_format($cart->total_price + ($shippingMethod === 'transport' ? $shippingFee : 0), 2, '.', '') }} DH</strong></div>
                <button type="submit" class="store-button">Commander <i class="far fa-arrow-right" aria-hidden="true"></i></button>
            </section>
        </form>
    @else
        <div class="store-empty"><i class="far fa-shopping-bag" aria-hidden="true"></i><h2>Votre panier est vide</h2><a href="{{ route('products') }}" class="store-button">Parcourir le catalogue</a></div>
    @endif
</main>
@endsection

@section('script')
<script>
    function selectClientType(type) {
        const isCompany = type === 'societe';
        document.getElementById('company_fields').hidden = !isCompany;

        for (const id of ['company_name_input', 'ice_input']) {
            const input = document.getElementById(id);
            input.required = isCompany;
            if (!isCompany) input.value = '';
        }
    }

    @if ($cart)
        function updateTotalPrice(additionalCost) {
            const originalPrice = parseFloat(@json($cart->total_price));
            const newTotal = originalPrice + additionalCost;
            document.querySelector('#total_price').textContent = newTotal.toFixed(2) + ' DH';
        }
    @endif
</script>
@endsection
