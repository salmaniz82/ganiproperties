<div class="footer-column">
    <h3>{{ $data['title'] ?? '' }}</h3>
    @foreach(($data['items'] ?? []) as $item)
        @if(($item['url'] ?? '') === '#updates-dialog')
            <button class="footer-action" type="button" data-updates-open aria-haspopup="dialog" aria-controls="updates-dialog">{{ $item['label'] ?? '' }}</button>
        @else
            <a href="{{ url($item['url'] ?? '/') }}">{{ $item['label'] ?? '' }}</a>
        @endif
    @endforeach
</div>
