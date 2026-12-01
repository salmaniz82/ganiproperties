<section class="reviews section" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif>
    <div class="section-heading"><h2>{{ $data['title'] ?? '' }}</h2>@if(!empty($data['button']))<a href="{{ $data['button_url'] ?? '' }}">{{ $data['button'] }}</a>@endif</div>
    <div class="review-grid">
        @foreach(($data['items'] ?? []) as $item)<blockquote><span>&ldquo;</span><p>{{ $item['review'] ?? '' }}</p><footer><strong>{{ $item['name'] ?? '' }}</strong><small>{{ $item['designation'] ?? '' }}</small></footer></blockquote>@endforeach
    </div>
</section>
