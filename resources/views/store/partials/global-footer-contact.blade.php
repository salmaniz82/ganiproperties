<div class="footer-column">
    <h3>{{ $data['title'] ?? '' }}</h3>
    @foreach(($data['items'] ?? []) as $item)
        @if(!empty($item['url']))<a href="{{ url($item['url']) }}">{{ $item['label'] ?? '' }}</a>
        @else<p>{!! nl2br(e($item['label'] ?? '')) !!}</p>@endif
    @endforeach
</div>
