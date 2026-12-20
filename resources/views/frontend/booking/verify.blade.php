@extends('layouts.frontbase')
@section('title', 'Your booking')
@section('robots', 'noindex, nofollow')
@section('content')

<section class="kp-section bg-smoke">
    <div class="container kp-narrow">
        <form class="kp-form" action="{{ route('booking.verify', $booking->token) }}" method="POST">
            @csrf
            <h1 class="sec-title">Open your booking</h1>
            <p class="kp-lead">Enter the email you booked with. You do not need an account.</p>
            <label for="email">Email</label>
            <input type="email" name="email" id="email" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>
            @error('email')<p class="kp-error" id="error-email">{{ $message }}</p>@enderror
            <button type="submit" class="th-btn style3 w-100">Open my booking</button>
        </form>
    </div>
</section>

@endsection
