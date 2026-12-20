{{-- Stay and guest fields, shared by the new booking form and the change form. --}}
@php
    $booking ??= null;
    $pickedRoom = old('room_id', $booking ? $booking->room_id : $rooms->firstWhere('slug', request('room'))?->id);
    $pickedService = old('facility_id', $booking ? $booking->facility_id : $facilities->firstWhere('slug', request('service'))?->id);
    $value = fn ($field, $default = null) => old($field, $booking ? $booking->$field : request($field, $default));
    $invalid = fn ($field) => $errors->has($field) ? 'aria-invalid=true aria-describedby=error-'.$field : '';
@endphp

<fieldset>
    <legend>Your stay</legend>
    <div class="kp-fields">
        <div class="kp-wide">
            <label for="room_id">Room</label>
            <select name="room_id" id="room_id" {{ $invalid('room_id') }}>
                <option value="">Choose a room, or only a service below</option>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" data-price="{{ $room->price }}" @selected($pickedRoom == $room->id)>{{ $room->title }}@if ($room->price > 0), ${{ number_format($room->price) }} per night @endif</option>
                @endforeach
            </select>
            @error('room_id')<p class="kp-error" id="error-room_id">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="date_in">Check-in</label>
            <input type="date" name="date_in" id="date_in" data-date-in required min="{{ now(config('booking.timezone'))->toDateString() }}" value="{{ $value('date_in') }}" {{ $invalid('date_in') }}>
            @error('date_in')<p class="kp-error" id="error-date_in">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="date_out">Check-out</label>
            <input type="date" name="date_out" id="date_out" data-date-out value="{{ $value('date_out') }}" {{ $invalid('date_out') }}>
            @error('date_out')<p class="kp-error" id="error-date_out">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="guests">Guests</label>
            <input type="number" name="guests" id="guests" min="1" max="100" inputmode="numeric" required value="{{ $value('guests', 1) }}" {{ $invalid('guests') }}>
            @error('guests')<p class="kp-error" id="error-guests">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="facility_id">Other service <span>(optional)</span></label>
            <select name="facility_id" id="facility_id">
                <option value="">None</option>
                @foreach ($facilities as $facility)
                    @continue($facility->title === 'Accommodation' && $pickedService != $facility->id)
                    <option value="{{ $facility->id }}" @selected($pickedService == $facility->id)>{{ $facility->title }}</option>
                @endforeach
            </select>
        </div>
        <p class="kp-total kp-wide" data-total hidden></p>
    </div>
</fieldset>

<fieldset>
    <legend>Your details</legend>
    <div class="kp-fields">
        <div class="kp-wide">
            <label for="names">Full name</label>
            <input type="text" name="names" id="names" autocomplete="name" required maxlength="255" value="{{ $value('names') }}" {{ $invalid('names') }}>
            @error('names')<p class="kp-error" id="error-names">{{ $message }}</p>@enderror
        </div>
        @unless ($booking)
            <div>
                <label for="email">Email</label>
                <input type="email" name="email" id="email" autocomplete="email" required maxlength="255" value="{{ old('email') }}" {{ $invalid('email') }}>
                @error('email')
                    <p class="kp-error" id="error-email">{{ $message }}</p>
                @else
                    <p class="kp-hint">You use it to change or cancel later.</p>
                @enderror
            </div>
        @endunless
        <div>
            <label for="phone">WhatsApp number</label>
            <input type="tel" name="phone" id="phone" autocomplete="tel" required placeholder="+250 788 000 000" value="{{ $value('phone') }}" {{ $invalid('phone') }}>
            @error('phone')<p class="kp-error" id="error-phone">{{ $message }}</p>@enderror
        </div>
        <div class="kp-wide">
            <label for="message">Anything we should know? <span>(optional)</span></label>
            <textarea name="message" id="message" rows="3" maxlength="2000">{{ $value('message') }}</textarea>
        </div>
    </div>
</fieldset>
