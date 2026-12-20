@extends('layouts.frontbase')
@section('title', $room->title)
@section('content')

<div class="kp-section kp-detail">
    <div class="container">
        <h1 class="sec-title">{{ $room->title }}</h1>
        @if ($room->image)
            <img class="kp-detail-photo" src="{{ asset('storage/images/rooms/'.$room->image) }}" alt="{{ $room->title }}" fetchpriority="high">
        @endif

        <div class="kp-detail-cols">
            <div>
                <div class="kp-prose">{!! $room->description !!}</div>

                @if ($amenities->isNotEmpty())
                    <h2 class="kp-sub">In this room</h2>
                    <ul class="kp-amenities">
                        @foreach ($amenities as $amenity)
                            <li><i class="{{ $amenity->icon }}" aria-hidden="true"></i> {{ $amenity->title }}</li>
                        @endforeach
                    </ul>
                @endif
                @if ($images->isNotEmpty())
                    <h2 class="kp-sub">Photos</h2>
                    <div class="kp-photos">
                        @foreach ($images as $image)
                            <a href="{{ asset('storage/images/rooms/'.$image->image) }}" class="popup-image">
                                <img loading="lazy" src="{{ asset('storage/images/rooms/'.$image->image) }}" alt="{{ $room->title }}, photo {{ $loop->iteration }}">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="kp-book">
                @if ($room->price > 0)
                    <p class="kp-price"><strong>${{ number_format($room->price) }}</strong> per night</p>
                @endif
                <form action="{{ route('connect') }}" method="GET" data-booking>
                    <input type="hidden" name="room" value="{{ $room->slug }}" data-price="{{ $room->price }}">
                    <div class="kp-two">
                        <label>Check-in <input type="date" name="date_in" data-date-in min="{{ now(config('booking.timezone'))->toDateString() }}"></label>
                        <label>Check-out <input type="date" name="date_out" data-date-out></label>
                    </div>
                    <p class="kp-total" data-total hidden></p>
                    <button type="submit" class="th-btn style3 w-100">Book this room</button>
                </form>
                <p class="kp-note">You finish on WhatsApp. You can change or cancel later without an account.</p>
            </aside>
        </div>
    </div>
</div>

@if ($allRooms->isNotEmpty())
    <section class="kp-section bg-smoke">
        <div class="container">
            <div class="kp-head"><h2 class="sec-title">Other rooms</h2></div>
            <div class="kp-grid">
                @each('frontend.partials.room-card', $allRooms->take(3), 'room')
            </div>
        </div>
    </section>
@endif

@endsection
