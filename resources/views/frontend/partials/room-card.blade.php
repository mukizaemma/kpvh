<article class="kp-card">
    <a class="kp-card-img" href="{{ route('room', ['slug' => $room->slug]) }}" tabindex="-1" aria-hidden="true">
        @if ($room->image)
            <img loading="lazy" src="{{ asset('storage/images/rooms/'.$room->image) }}" alt="">
        @endif
    </a>
    <div class="kp-card-body">
        <h3><a href="{{ route('room', ['slug' => $room->slug]) }}">{{ $room->title }}</a></h3>
        @if ($room->price > 0)
            <p class="kp-price"><strong>${{ number_format($room->price) }}</strong> per night</p>
        @endif
        <div class="kp-card-actions">
            <a class="th-btn style3" href="{{ route('connect', ['room' => $room->slug]) }}">Book</a>
            <a class="th-btn style4" href="{{ route('room', ['slug' => $room->slug]) }}">View details</a>
        </div>
    </div>
</article>
