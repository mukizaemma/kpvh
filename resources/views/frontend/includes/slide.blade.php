<section class="kp-hero">
    <div class="swiper kp-hero-slides">
        <div class="swiper-wrapper">
            @forelse ($slides as $slide)
                <div class="swiper-slide">
                    <img src="{{ asset('storage/images/slides/'.ltrim($slide->image, '/')) }}" alt="" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                    <div class="container">
                        <p class="kp-hero-title" @if ($loop->first) role="heading" aria-level="1" @endif>{{ $slide->heading }}</p>
                    </div>
                </div>
            @empty
                <div class="swiper-slide">
                    <div class="container">
                        <p class="kp-hero-title" role="heading" aria-level="1">{{ $setting->company ?? 'Kivu Peace View Hotel' }}</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <div class="container">
        <form class="kp-quick" action="{{ route('connect') }}" method="GET" data-booking>
            <label>Check-in <input type="date" name="date_in" data-date-in min="{{ now(config('booking.timezone'))->toDateString() }}"></label>
            <label>Check-out <input type="date" name="date_out" data-date-out></label>
            <label>Room
                <select name="room">
                    <option value="">Any room</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room->slug }}">{{ $room->title }}</option>
                    @endforeach
                </select>
            </label>
            <label>Guests <input type="number" name="guests" min="1" max="100" value="2" inputmode="numeric"></label>
            <button type="submit" class="th-btn style3">Book your stay</button>
        </form>
    </div>
</section>

@push('scripts')
    <script>
        new Swiper('.kp-hero-slides', {
            effect: 'fade',
            loop: {{ $slides->count() > 1 ? 'true' : 'false' }},
            autoplay: matchMedia('(prefers-reduced-motion: reduce)').matches ? false : { delay: 6000, disableOnInteraction: false }
        });
    </script>
@endpush
