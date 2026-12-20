<article class="kp-card">
    <a class="kp-card-img" href="{{ route('facility', ['slug' => $facility->slug]) }}" tabindex="-1" aria-hidden="true">
        @if ($facility->image)
            <img loading="lazy" src="{{ asset('storage/images/facilities/'.$facility->image) }}" alt="">
        @endif
    </a>
    <div class="kp-card-body">
        <h3><a href="{{ route('facility', ['slug' => $facility->slug]) }}">{{ $facility->title }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($facility->description)), 130) }}</p>
        <div class="kp-card-actions">
            <a class="th-btn style4" href="{{ route('facility', ['slug' => $facility->slug]) }}">View details</a>
        </div>
    </div>
</article>
