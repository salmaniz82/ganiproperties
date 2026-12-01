<nav class="desktop-nav" aria-label="{{ $data['label'] ?? 'Main navigation' }}">
@foreach(($data['items'] ?? []) as $item)
    <a href="{{ url($item['url'] ?? '/') }}" @class(['is-active' => rtrim(parse_url(url($item['url'] ?? '/'), PHP_URL_PATH) ?? '/', '/') === rtrim(request()->getPathInfo(), '/')])>{{ $item['label'] ?? '' }}</a>
@endforeach
</nav>
