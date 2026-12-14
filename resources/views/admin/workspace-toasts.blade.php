<div class="admin-toasts" data-admin-toasts>
    @foreach (['success' => 'status', 'error' => 'alert'] as $type => $role)
        @if (session()->has($type))
            <div class="admin-toast admin-toast-{{ $type }}" role="{{ $role }}">
                <span>{{ session($type) }}</span>
                <button type="button" data-admin-toast-close aria-label="Fermer la notification">&times;</button>
            </div>
        @endif
    @endforeach
</div>
