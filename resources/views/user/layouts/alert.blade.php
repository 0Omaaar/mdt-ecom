@foreach (['success' => 'status', 'error' => 'alert'] as $type => $role)
    @if (session()->has($type))
        <div class="store-width">
            <div class="store-notice store-notice-{{ $type }}" role="{{ $role }}">
                <i class="far {{ $type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' }}" aria-hidden="true"></i>
                <span>{{ session($type) }}</span>
            </div>
        </div>
    @endif
@endforeach
