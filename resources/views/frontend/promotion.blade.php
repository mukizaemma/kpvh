@extends('layouts.frontbase')
@section('title', $promotion->title)
@section('content')

<div class="kp-section kp-detail">
    <div class="container">
        <h1 class="sec-title">{{ $promotion->title }}</h1>
        @if ($promotion->image)
            <img class="kp-detail-photo" src="{{ asset('storage/images/promotions/'.$promotion->image) }}" alt="{{ $promotion->title }}" fetchpriority="high">
        @endif

        <div class="kp-detail-cols">
            <div>
                <div class="kp-prose">{!! $promotion->description !!}</div>

            </div>
            <aside class="kp-book">
                <p class="kp-price"><strong>Want this offer?</strong></p>
                <a href="{{ route('connect') }}" class="th-btn style3 w-100">Book now</a>
                <p class="kp-note">You finish on WhatsApp. You can change or cancel later without an account.</p>
            </aside>
        </div>
    </div>
</div>

@if ($rooms->isNotEmpty())
    <section class="kp-section bg-smoke">
        <div class="container">
            <div class="kp-head"><h2 class="sec-title">Our rooms</h2></div>
            <div class="kp-grid">
                @each('frontend.partials.room-card', $rooms->take(3), 'room')
            </div>
        </div>
    </section>
@endif

@endsection
