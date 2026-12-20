@extends('layouts.frontbase')
@section('title', 'Book your stay')
@section('content')

<section class="kp-section bg-smoke">
    <div class="container kp-book-page">
        <form class="kp-form" action="{{ route('bookNow') }}" method="POST" data-booking data-new-booking>
            @csrf
            <h1 class="sec-title">Book your stay</h1>
            <p class="kp-lead">Fill in the details, then send them to us on WhatsApp. We confirm your booking there.</p>

            @error('booking')<p class="kp-error" role="alert">{{ $message }}</p>@enderror

            @include('frontend.booking.fields')

            <div class="kp-trap" aria-hidden="true">
                <label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
            </div>

            <button type="submit" class="th-btn style3 w-100">Continue to WhatsApp</button>
            <p class="kp-note">If your booking does not go through, we may contact you to help finish it.</p>
            <p class="kp-note">Already booked? <a href="{{ route('booking.find') }}">Change or cancel your booking</a></p>
        </form>

        <aside class="kp-contact">
            <h2 class="kp-sub">Talk to us</h2>
            <ul>
                <li><i class="fab fa-whatsapp" aria-hidden="true"></i> <a href="https://wa.me/{{ config('booking.whatsapp') }}" target="_blank" rel="noopener">Chat on WhatsApp</a></li>
                @foreach (array_filter([$setting->phone, $setting->phone1]) as $phone)
                    <li><i class="fas fa-phone" aria-hidden="true"></i> <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
                @endforeach
                <li><i class="fas fa-envelope" aria-hidden="true"></i> <a href="mailto:{{ $setting->email }}">{{ $setting->email }}</a></li>
                <li><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $setting->address }}</li>
            </ul>
            <a href="https://youtube.com/shorts/ks01kSxAmi4" class="popup-video kp-video"><i class="fa-solid fa-play" aria-hidden="true"></i> Watch a short video of the hotel</a>
        </aside>
    </div>
</section>

@endsection
