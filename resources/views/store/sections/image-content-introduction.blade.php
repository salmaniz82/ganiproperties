<section class="about section">
    <div class="about-image" style="min-height:0"><img src="{{ $data['image'] ?? '' }}" alt="{{ $data['image_alt'] ?? '' }}" loading="lazy" style="position:static;display:block;width:100%;height:auto;object-fit:contain"></div>
    <div class="about-copy">
        <p class="eyebrow">{{ $data['eyebrow'] ?? '' }}</p>
        <h2>{!! nl2br(e($data['title'] ?? '')) !!}</h2>
        @foreach(explode("\n", $data['body'] ?? '') as $paragraph)<p>{{ $paragraph }}</p>@endforeach
        <ul>@foreach(($data['items'] ?? []) as $item)<li><svg><use href="#icon-check"/></svg><span>{{ $item['title'] ?? '' }}@if(!empty($item['text'])) — {{ $item['text'] }}@endif</span></li>@endforeach</ul>
    </div>
</section>
