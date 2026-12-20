@extends('layouts.frontbase')
@section('title', $facility->title)
@section('content')

<div class="kp-section kp-detail">
    <div class="container">
        <h1 class="sec-title">{{ $facility->title }}</h1>
        @if ($facility->image)
            <img class="kp-detail-photo" src="{{ asset('storage/images/facilities/'.$facility->image) }}" alt="{{ $facility->title }}" fetchpriority="high">
        @endif

        <div class="kp-detail-cols">
            <div>
                <div class="kp-prose">{!! $facility->description !!}</div>

                @if ($images->isNotEmpty())
                    <h2 class="kp-sub">Photos</h2>
                    <div class="kp-photos">
                        @foreach ($images as $image)
                            <a href="{{ asset('storage/images/facilities/'.$image->image) }}" class="popup-image">
                                <img loading="lazy" src="{{ asset('storage/images/facilities/'.$image->image) }}" alt="{{ $facility->title }}, photo {{ $loop->iteration }}">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
            <aside class="kp-book">
                <p class="kp-price"><strong>Interested?</strong></p>
                <a href="{{ route('connect', ['service' => $facility->slug]) }}" class="th-btn style3 w-100">Book now</a>
                <p class="kp-note">You finish on WhatsApp. You can change or cancel later without an account.</p>
            </aside>
        </div>
    </div>
</div>

@if ($allFacilities->isNotEmpty())
    <section class="kp-section bg-smoke">
        <div class="container">
            <div class="kp-head"><h2 class="sec-title">Other facilities</h2></div>
            <div class="kp-grid">
                @each('frontend.partials.facility-card', $allFacilities->take(3), 'facility')
            </div>
        </div>
    </section>
@endif

@endsection
