    <section class="section listings" id="listings">
        <div class="section-heading"><h2>{{ $data['title'] ?? '' }}</h2><a href="{{ $data['button_url'] ?? '' }}">{{ $data['button'] ?? '' }}</a></div>
        <div class="property-grid">
            @forelse($featuredProperties as $property)
                <article class="property-card">
                    <a class="property-image" href="{{ route('property.show', $property['slug']) }}">
                        <img src="{{ $property['image'] }}" alt="{{ $property['title'] }} property" loading="lazy">
                        <span class="property-status">{{ strtoupper($property['status']) }}</span>
                    </a>
                    <div class="property-info">
                        <h3><a href="{{ route('property.show', $property['slug']) }}">{{ $property['title'] }}</a></h3>
                        <p>{{ $property['area'] }}, {{ $property['postcode'] }}</p>
                        <div class="details">
                            @if($property['bedrooms'] > 0)<span><svg><use href="#icon-bed"/></svg>{{ $property['bedrooms'] }}</span>@endif
                            <span><svg><use href="#icon-bath"/></svg>{{ $property['bathrooms'] }}</span>
                            @if($property['receptions'] > 0)<span><svg><use href="#icon-sofa"/></svg>{{ $property['receptions'] }}</span>@endif
                        </div>
                        <div class="price"><strong>{!! $property['price_label'] !!}</strong><a class="card-arrow" href="{{ route('property.show', $property['slug']) }}" aria-label="View {{ $property['title'] }}">{{ $data['arrow_label'] ?? '' }}</a></div>
                    </div>
                </article>
            @empty
                <p>{{ $data['empty_message'] ?? '' }}</p>
            @endforelse
        </div>
    </section>
