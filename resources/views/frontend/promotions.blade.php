@extends('layouts.frontbase')
@section('title', 'Promotions')
@section('content')

<section class="kp-section bg-smoke">
    <div class="container">
        <div class="kp-intro">
            <h1 class="sec-title">Promotions</h1>
        </div>
        <div class="kp-grid">
            @forelse ($promotions as $promotion)
                @include('frontend.partials.promotion-card')
            @empty
                <p>No promotions right now. Please check back soon.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
