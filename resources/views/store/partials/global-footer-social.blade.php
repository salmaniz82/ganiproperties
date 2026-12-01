<div class="socials">
@foreach(($data['items'] ?? []) as $item)
    <a href="{{ url($item['url'] ?? '#') }}" aria-label="{{ $item['label'] ?? '' }}">@if(in_array($item['icon'] ?? '', ['instagram', 'facebook']))<svg><use href="#icon-{{ $item['icon'] }}"/></svg>@else<span>{{ ($item['icon'] ?? '') === 'google' ? 'G' : ($item['label'] ?? '') }}</span>@endif</a>
@endforeach
</div>
