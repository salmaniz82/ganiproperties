<div class="header-mobile-menu">
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-navigation" aria-label="{{ $data['toggle_label'] ?? 'Open navigation' }}">&#9776;</button>
    <nav class="mobile-nav" id="mobile-navigation" aria-label="{{ $data['label'] ?? 'Mobile navigation' }}">
    @foreach(($data['items'] ?? []) as $item)
        <a href="{{ url($item['url'] ?? '/') }}" @class(['is-active' => rtrim(parse_url(url($item['url'] ?? '/'), PHP_URL_PATH) ?? '/', '/') === rtrim(request()->getPathInfo(), '/')])>{{ $item['label'] ?? '' }}</a>
    @endforeach
    </nav>
</div>
