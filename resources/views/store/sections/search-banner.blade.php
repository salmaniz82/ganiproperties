    <section class="hero" style="background-image:url('{{ $data['background_image'] ?? '' }}')">
        <div class="hero-shade"></div>
        <div class="hero-content">
            <p class="eyebrow eyebrow-light">{{ $data['eyebrow'] ?? '' }}</p>
            <h1>{!! nl2br(e($data['heading'] ?? '')) !!}</h1>
            <p class="hero-copy">@foreach(explode("\n", $data['tagline'] ?? '') as $line)@unless($loop->first)<br class="desktop-only"> @endunless{{ $line }}@endforeach</p>
            <div class="hero-buttons">
                @foreach(($data['buttons'] ?? []) as $button)
                    <a @class(['button', 'button-outline' => ($button['style'] ?? '') === 'outline']) href="{{ $button['url'] ?? '' }}">{{ $button['label'] ?? '' }}</a>
                @endforeach
            </div>
        </div>
    </section>
