<div class="header-actions">
    @foreach(($data['items'] ?? []) as $item)
        @php($isPhone = str_starts_with($item['url'] ?? '', 'tel:'))
        <a @class(['button button-small' => !$isPhone]) href="{{ $isPhone ? $item['url'] : url($item['url'] ?? '/contact') }}">@if($isPhone)<svg class="icon"><use href="#icon-phone"/></svg>@endif{{ $item['label'] ?? '' }}</a>
    @endforeach
</div>
