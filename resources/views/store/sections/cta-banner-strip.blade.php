<section class="valuation" @if(!empty($data['anchor'])) id="{{ $data['anchor'] }}" @endif>
    <div><h2>{{ $data['title'] ?? '' }}</h2><p>{{ $data['body'] ?? '' }}</p></div>
    @if(!empty($data['button']))<a class="button button-white" href="{{ $data['button_url'] ?? '' }}">{{ $data['button'] }}</a>@endif
    @if(!empty($data['phone']))<a class="phone" href="tel:{{ preg_replace('/\D+/', '', $data['phone']) }}"><svg class="icon"><use href="#icon-phone"/></svg>{{ $data['phone'] }}</a>@endif
</section>
