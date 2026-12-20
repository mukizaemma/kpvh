@extends('layouts.frontbase')
@section('title', 'Your booking')
@section('robots', 'noindex, nofollow')
@section('content')

@php
    $editable = $booking->isEditable();
    [$heading, $lead, $action] = match ($event) {
        'created' => ['One last step', 'Your booking is saved. Send it to us on WhatsApp so we can confirm it.', 'Send booking on WhatsApp'],
        'updated' => ['Your changes are saved', 'Send the new details on WhatsApp so we can confirm them.', 'Send changes on WhatsApp'],
        'cancelled' => ['Your booking is cancelled', 'Please let us know on WhatsApp too. We hope to welcome you another time.', 'Tell us on WhatsApp'],
        default => $editable && ! $booking->whatsapp_opened_at
            ? ['Your booking', 'You have not sent this booking to us on WhatsApp yet.', 'Send booking on WhatsApp']
            : ['Your booking', null, null],
    };
@endphp

<section class="kp-section bg-smoke">
    <div class="container kp-narrow">
        <div class="kp-form">
            <p class="kp-status kp-status-{{ \Illuminate\Support\Str::slug($booking->status) }}">{{ $booking->status === 'Pending' ? 'Waiting for confirmation' : $booking->status }}</p>
            <h1 class="sec-title">{{ $heading }}</h1>
            @if ($lead)<p class="kp-lead" role="status">{{ $lead }}</p>@endif
            @error('booking')<p class="kp-error">{{ $message }}</p>@enderror

            @if ($action)
                <a href="{{ $booking->hotelWhatsappLink($event ?? 'created') }}" data-booking="{{ $booking->token }}" target="_blank" rel="noopener" class="th-btn kp-wa w-100"><i class="fab fa-whatsapp" aria-hidden="true"></i> {{ $action }}</a>
            @endif
            @if ($emailed)
                <p class="kp-note">We also emailed the details to {{ $booking->email }}.</p>
            @endif

            <dl class="kp-summary">
                @foreach ($booking->summary() as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                @endforeach
            </dl>

            @if ($event === 'created')
                <p class="kp-note">Keep your reference. You need it, or the link in your WhatsApp message, to change or cancel.</p>
            @endif

            @unless ($action)
                <a href="https://wa.me/{{ config('booking.whatsapp') }}?text={{ rawurlencode('Hello, I have a question about booking '.$booking->reference.'.') }}" target="_blank" rel="noopener" class="th-btn kp-wa w-100"><i class="fab fa-whatsapp" aria-hidden="true"></i> Ask about this booking</a>
            @endunless
        </div>

        @if ($editable)
            <details class="kp-form kp-fold" @if ($errors->any()) open @endif>
                <summary>Change this booking</summary>
                <form action="{{ route('booking.update', $booking->token) }}" method="POST" data-booking>
                    @csrf
                    @method('PUT')
                    @include('frontend.booking.fields')
                    <button type="submit" class="th-btn style3 w-100">Save changes</button>
                </form>
            </details>

            <details class="kp-form kp-fold">
                <summary>Not coming? Cancel this booking</summary>
                <p>Your booking will be cancelled straight away. To come after all, you will need to book again.</p>
                <form action="{{ route('booking.cancel', $booking->token) }}" method="POST">
                    @csrf
                    <button type="submit" class="th-btn kp-danger w-100">Cancel my booking</button>
                </form>
            </details>
        @elseif ($booking->isCancelled())
            <p class="kp-note text-center"><a href="{{ route('connect') }}">Make a new booking</a></p>
        @else
            <p class="kp-note text-center">This booking can no longer be changed online. Please contact us.</p>
        @endif
    </div>
</section>

@endsection
