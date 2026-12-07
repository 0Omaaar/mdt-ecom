<nav class="store-checkout-steps" aria-label="Étapes de la commande">
    <ol>
        @foreach ([['cart.index', 'Panier'], ['checkout.page', 'Facturation'], ['order.completed', 'Confirmation']] as [$step, $label])
            <li>
                @if (request()->routeIs($step))
                    <span aria-current="step"><b>{{ $loop->iteration }}</b>{{ $label }}</span>
                @elseif ($step !== 'order.completed' || $orderExists)
                    <a href="{{ route($step) }}"><b>{{ $loop->iteration }}</b>{{ $label }}</a>
                @else
                    <span class="store-muted"><b>{{ $loop->iteration }}</b>{{ $label }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
