<article class="kp-card">
    <a class="kp-card-img" href="{{ route('promotion', ['slug' => $promotion->slug]) }}" tabindex="-1" aria-hidden="true">
        @if ($promotion->image)
            <img loading="lazy" src="{{ asset('storage/images/promotions/'.$promotion->image) }}" alt="">
        @endif
    </a>
    <div class="kp-card-body">
        <h3><a href="{{ route('promotion', ['slug' => $promotion->slug]) }}">{{ $promotion->title }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit(html_entity_decode(strip_tags($promotion->description)), 130) }}</p>
        <div class="kp-card-actions">
            <a class="th-btn style4" href="{{ route('promotion', ['slug' => $promotion->slug]) }}">View details</a>
        </div>
    </div>
</article>
