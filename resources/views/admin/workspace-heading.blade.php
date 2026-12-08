<header class="admin-page-heading">
    <div>
        <nav class="admin-breadcrumb" aria-label="Fil d’Ariane">
            <a href="{{ route('admin.index') }}">Administration</a>
            @foreach ($parents ?? [] as $label => $url)
                <i class="ft-chevron-right" aria-hidden="true"></i><a href="{{ $url }}">{{ $label }}</a>
            @endforeach
        </nav>
        <h1>{{ $title }}</h1>
        @if (!empty($description))
            <p>{{ $description }}</p>
        @endif
    </div>
    @if (!empty($action))
        <a class="btn btn-primary" href="{{ $action['url'] }}"><i class="{{ $action['icon'] }}" aria-hidden="true"></i> {{ $action['label'] }}</a>
    @endif
</header>
