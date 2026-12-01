<section class="reasons section">
    <h2>{{ $data['title'] ?? '' }}</h2>
    <div class="reason-grid">
    @foreach(($data['cards'] ?? []) as $card)
        <article><span class="reason-icon">@if(!empty($card['image']))<img src="{{ $card['image'] }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:contain">@endif</span><h3>{{ $card['title'] ?? '' }}</h3><p>{{ $card['text'] ?? '' }}</p></article>
    @endforeach
    </div>
</section>
