@extends('layouts.frontbase')
@section('title', 'Find your booking')
@section('content')

<section class="kp-section bg-smoke">
    <div class="container kp-narrow">
        <form class="kp-form" action="{{ route('booking.lookup') }}" method="POST">
            @csrf
            <h1 class="sec-title">Find your booking</h1>
            <p class="kp-lead">Change your dates, your room or your details, or cancel if you cannot come.</p>
            <label for="email">Email you booked with</label>
            <input type="email" name="email" id="email" autocomplete="email" required value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="error-email" @enderror>
            @error('email')<p class="kp-error" id="error-email">{{ $message }}</p>@enderror
            <label for="reference">Booking reference</label>
            <input type="text" name="reference" id="reference" autocapitalize="characters" autocomplete="off" required maxlength="20" placeholder="KPV-" value="{{ old('reference') }}">
            <p class="kp-hint">It starts with KPV and is in the WhatsApp message you sent us.</p>
            <button type="submit" class="th-btn style3 w-100">Find my booking</button>
            <p class="kp-note">Lost your reference? <a href="https://wa.me/{{ config('booking.whatsapp') }}" target="_blank" rel="noopener">Ask us on WhatsApp</a></p>
        </form>
    </div>
</section>

@endsection
