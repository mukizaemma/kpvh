@extends('layouts.frontbase')
@section('title', 'Hotel facilities')
@section('content')

<section class="kp-section bg-smoke">
    <div class="container">
        <div class="kp-intro">
            <h1 class="sec-title">Hotel facilities</h1>
        </div>
        <div class="kp-grid">
            @forelse ($facilities as $facility)
                @include('frontend.partials.facility-card')
            @empty
                <p>Facilities will be listed here soon.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
