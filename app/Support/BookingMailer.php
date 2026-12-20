<?php

namespace App\Support;

use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\Http;

/**
 * Sends booking emails through Resend. Without a key it does nothing, and a
 * failed email never blocks a booking: callers only learn whether it was sent.
 */
class BookingMailer
{
    private const GUEST = [
        'created' => ['We received your booking request', 'Thank you for choosing us. The hotel will confirm your booking soon.'],
        'updated' => ['Your booking was changed', 'We saved your new details. The hotel will confirm them soon.'],
        'cancelled' => ['Your booking is cancelled', 'Your booking is cancelled. We hope to welcome you another time.'],
        'confirmed' => ['Your booking is confirmed', 'Good news: your booking is confirmed. We look forward to welcoming you.'],
        'declined' => ['Your booking is cancelled', 'The hotel has cancelled this booking. Please reply to this email if you have a question.'],
    ];

    private const HOTEL = [
        'created' => ['New booking', 'A guest sent a booking request from the website.'],
        'updated' => ['Booking changed', 'The guest changed this booking. Please confirm the new details.'],
        'cancelled' => ['Booking cancelled', 'The guest cancelled this booking.'],
    ];

    public function enabled(): bool
    {
        return filled(config('services.resend.key'));
    }

    /** Tells both the guest and the hotel. Returns true when Resend accepted the emails. */
    public function notify(Reservation $booking, string $event): bool
    {
        return $this->send(array_filter([
            $this->guestEmail($booking, $event),
            $this->hotelEmail($booking, $event),
        ]));
    }

    public function toGuest(Reservation $booking, string $event): bool
    {
        return $this->send(array_filter([$this->guestEmail($booking, $event)]));
    }

    private function guestEmail(Reservation $booking, string $event): ?array
    {
        if (blank($booking->email)) {
            return null;
        }

        [$title, $intro] = self::GUEST[$event];
        $canManage = filled($booking->token) && $booking->isEditable();

        return $this->email($booking->email, $this->hotelAddress(), $title, $intro, $booking,
            $canManage ? ['Change or cancel your booking', $booking->manageUrl()] : null);
    }

    private function hotelEmail(Reservation $booking, string $event): ?array
    {
        if (! $hotel = $this->hotelAddress()) {
            return null;
        }

        [$title, $intro] = self::HOTEL[$event];

        return $this->email($hotel, $booking->email, "$title: {$booking->names}", $intro, $booking,
            ['Open reservations', route('getMessages')]);
    }

    private function email(string $to, ?string $replyTo, string $title, string $intro, Reservation $booking, ?array $button): array
    {
        return array_filter([
            'from' => config('services.resend.from'),
            'to' => [$to],
            'reply_to' => $replyTo,
            'subject' => "$title ({$booking->reference})",
            'html' => view('emails.booking', compact('title', 'intro', 'booking', 'button'))->render(),
        ]);
    }

    private function hotelAddress(): ?string
    {
        return config('booking.notify_email') ?: Setting::first()?->email;
    }

    private function send(array $emails): bool
    {
        if (! $this->enabled() || ! $emails) {
            return false;
        }

        try {
            Http::withToken(config('services.resend.key'))
                ->acceptJson()
                ->connectTimeout(4)
                ->timeout(8)
                ->post('https://api.resend.com/emails/batch', array_values($emails))
                ->throw();

            return true;
        } catch (\Throwable $exception) {
            report($exception);

            return false;
        }
    }
}
