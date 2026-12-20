<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Setting;
use App\Support\BookingMailer;
use App\Support\SiteTracker;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function __construct(private BookingMailer $mailer)
    {
        Reservation::ensureStorage();
    }

    public function store(Request $request, SiteTracker $tracker): RedirectResponse
    {
        // Hidden field: people never see it, spam bots fill it in.
        if ($request->filled('website')) {
            return redirect()->route('home');
        }

        $emailRule = config('booking.check_email_domain') ? 'email:rfc,dns' : 'email:rfc';

        try {
            $data = $request->validate(
                $this->stayRules() + ['email' => ['required', 'string', 'max:255', $emailRule]],
                $this->messages(),
            );

            $booking = Reservation::storeBooking($this->withNights($data) + [
                'channel' => 'WhatsApp',
                'status' => 'Pending',
            ]);
        } catch (ValidationException $exception) {
            $tracker->bookingFailed($request, $exception->validator->errors()->all());

            throw $exception;
        } catch (QueryException $exception) {
            report($exception);
            $tracker->bookingFailed($request, ['The website could not save the booking.']);

            return back()->withInput()->withErrors([
                'booking' => 'Sorry, we could not save your booking. Please try again, or send it to us on WhatsApp.',
            ]);
        }

        $tracker->bookingSaved($request, $booking);

        $this->grantAccess($booking);

        return $this->done($booking, 'created');
    }

    public function show(Request $request, string $token)
    {
        $booking = $this->findByToken($token);

        return response()
            ->view($this->hasAccess($booking) ? 'frontend.booking.show' : 'frontend.booking.verify', [
                'booking' => $booking->load(['room', 'facility']),
                'setting' => Setting::first(),
                'event' => session('booking_event'),
                'emailed' => session('booking_emailed', false),
            ])
            // The address is private, so keep it out of search, caches and referrers.
            ->header('X-Robots-Tag', 'noindex, nofollow')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('Cache-Control', 'no-store, private');
    }

    public function verify(Request $request, string $token): RedirectResponse
    {
        $booking = $this->findByToken($token);
        $email = $request->validate(['email' => 'required|email|max:255'])['email'];

        if (! $booking->emailMatches($email)) {
            throw ValidationException::withMessages([
                'email' => 'This email does not match the booking. Use the one you booked with.',
            ]);
        }

        $this->grantAccess($booking);

        return redirect()->route('booking.show', $booking->token);
    }

    /** For guests who lost their link. */
    public function find()
    {
        return view('frontend.booking.find', ['setting' => Setting::first()]);
    }

    public function lookup(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => 'required|email|max:255',
            'reference' => 'required|string|max:20',
        ]);

        $booking = Reservation::where('reference', strtoupper(trim($data['reference'])))->first();

        if (! $booking?->token || ! $booking->emailMatches($data['email'])) {
            throw ValidationException::withMessages([
                'email' => 'We could not find a booking with this email and reference.',
            ]);
        }

        $this->grantAccess($booking);

        return redirect()->route('booking.show', $booking->token);
    }

    public function update(Request $request, string $token): RedirectResponse
    {
        $booking = $this->editableBooking($token);

        $booking->fill($this->withNights($request->validate($this->stayRules(), $this->messages())));

        if (! $booking->isDirty()) {
            return redirect()->route('booking.show', $booking->token)->with('success', 'Nothing was changed.');
        }

        // A changed stay needs the hotel's confirmation again.
        if ($booking->isDirty(['room_id', 'facility_id', 'date_in', 'date_out', 'guests'])) {
            $booking->status = 'Pending';
        }

        $booking->save();

        return $this->done($booking, 'updated');
    }

    public function cancel(string $token): RedirectResponse
    {
        $booking = $this->editableBooking($token);
        $booking->update(['status' => 'Cancelled']);

        return $this->done($booking, 'cancelled');
    }

    private function done(Reservation $booking, string $event): RedirectResponse
    {
        $booking->unsetRelations()->load(['room', 'facility']);

        return redirect()->route('booking.show', $booking->token)
            ->with('booking_event', $event)
            ->with('booking_emailed', $this->mailer->notify($booking, $event));
    }

    private function stayRules(): array
    {
        return [
            'names' => 'required|string|max:255',
            'phone' => ['required', 'string', 'regex:/^\+?[0-9][0-9\s().-]{7,20}$/'],
            'room_id' => 'nullable|required_without:facility_id|exists:rooms,id',
            'facility_id' => 'nullable|exists:facilities,id',
            'date_in' => 'required|date_format:Y-m-d|after_or_equal:'.now(config('booking.timezone'))->toDateString(),
            'date_out' => 'nullable|required_with:room_id|date_format:Y-m-d|after:date_in',
            'guests' => 'required|integer|min:1|max:100',
            'message' => 'nullable|string|max:2000',
        ];
    }

    private function messages(): array
    {
        return [
            'names.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email. You need it to change or cancel later.',
            'email.email' => 'This email address does not work. Please check the spelling.',
            'phone.required' => 'Please enter your WhatsApp number.',
            'phone.regex' => 'Please enter a full phone number, for example +250 788 000 000.',
            'room_id.required_without' => 'Please choose a room or a service.',
            'date_in.required' => 'Please choose your check-in date.',
            'date_in.after_or_equal' => 'Check-in cannot be in the past.',
            'date_out.required_with' => 'Please choose your check-out date.',
            'date_out.after' => 'Check-out must be after check-in.',
        ];
    }

    private function withNights(array $data): array
    {
        $data += ['room_id' => null, 'facility_id' => null, 'date_out' => null, 'message' => null];

        return $data + [
            'arrival_date' => $data['date_in'],
            'nights' => (new Reservation($data))->nightCount(),
        ];
    }

    private function findByToken(string $token): Reservation
    {
        return Reservation::where('token', $token)->firstOrFail();
    }

    private function editableBooking(string $token): Reservation
    {
        $booking = $this->findByToken($token);

        abort_unless($this->hasAccess($booking), 403);

        if (! $booking->isEditable()) {
            throw ValidationException::withMessages([
                'booking' => 'This booking can no longer be changed online. Please contact the hotel.',
            ]);
        }

        return $booking;
    }

    private function grantAccess(Reservation $booking): void
    {
        session()->put("booking_access.{$booking->id}", true);
    }

    private function hasAccess(Reservation $booking): bool
    {
        return session()->get("booking_access.{$booking->id}") === true;
    }
}
