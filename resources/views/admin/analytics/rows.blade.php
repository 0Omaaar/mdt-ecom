@if ($feed === 'top_pages')
    @foreach ($rows as $page)
        <tr data-analytics-row>
            <th scope="row" class="admin-url">
                @if (in_array(parse_url($page->url, PHP_URL_SCHEME), ['http', 'https'], true))
                    <a href="{{ $page->url }}" target="_blank" rel="noopener">{{ $page->page_title ?: $page->url }}</a>
                @else
                    {{ $page->page_title ?: $page->url }}
                @endif
                <small>{{ $page->url }}</small>
            </th>
            <td>{{ number_format($page->views, 0, ',', ' ') }}</td>
        </tr>
    @endforeach
@else
    @foreach ($rows as $visitor)
        <tr data-analytics-row>
            <th scope="row">{{ $visitor->country ?: '—' }} @if($visitor->city && $visitor->city !== 'Unknown')<small class="admin-table-meta">{{ $visitor->city }}</small>@endif</th>
            <td><span class="admin-visitor-ip">{{ $visitor->ip_address ?: '—' }}</span></td>
            <td>@if ($visitor->created_at)<time datetime="{{ $visitor->created_at->toIso8601String() }}" title="{{ $visitor->created_at->format('d/m/Y H:i') }}">{{ $visitor->created_at->locale('fr')->diffForHumans() }}</time>@else — @endif</td>
            <td>{{ number_format($visitor->page_views_count, 0, ',', ' ') }}</td>
        </tr>
    @endforeach
@endif
