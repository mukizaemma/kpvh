@extends('layouts.frontbase')
@section('title', 'Our rooms')
@section('content')

<section class="kp-section bg-smoke">
    <div class="container">
        <div class="kp-intro">
            <h1 class="sec-title">Our rooms</h1>
            <div class="kp-prose">{!! $facility?->description !!}</div>
        </div>
        <div class="kp-grid">
            @forelse ($rooms as $room)
                @include('frontend.partials.room-card')
            @empty
                <p>Rooms will be listed here soon. Please contact us to book.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
