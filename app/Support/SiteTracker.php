<?php

namespace App\Support;

use App\Models\BookingAttempt;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SiteEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Records visits and booking steps. Keeps no IP address and sets no cookie of
 * its own, and a recording problem never stops a guest.
 */
class SiteTracker
{
    /** Steps the browser may report. */
    public const BROWSER_EVENTS = [
        'page_view', 'booking_click', 'whatsapp_click', 'call_click',
        'booking_started', 'booking_left', 'booking_whatsapp',
    ];

    /** Form fields a guest can stop at. Only the name is kept, never the value. */
    public const FIELDS = [
        'room_id' => 'Room', 'date_in' => 'Check-in', 'date_out' => 'Check-out', 'guests' => 'Guests',
        'facility_id' => 'Other service', 'names' => 'Full name', 'email' => 'Email',
        'phone' => 'WhatsApp number', 'message' => 'Extra request',
    ];

    private const KEEP_EVENT_DAYS = 400;

    private const KEEP_ATTEMPT_DAYS = 90;

    public static function visitId(): string
    {
        if (! session()->has('visit_id')) {
            session()->put('visit_id', Str::random(20));
        }

        return session('visit_id');
    }

    public static function today(): string
    {
        return now(config('booking.timezone'))->toDateString();
    }

    public function record(Request $request, string $type, string $visitId, array $data = []): void
    {
        $agent = (string) $request->userAgent();

        if ($agent === '' || preg_match('/bot|crawl|spider|slurp|headless|lighthouse|preview|facebookexternalhit/i', $agent)) {
            return;
        }

        rescue(fn () => SiteEvent::create($data + [
            'day' => self::today(),
            'type' => $type,
            'visit_id' => $visitId,
            // The date is part of the hash, so people cannot be followed from day to day.
            'visitor' => substr(hash_hmac('sha256', self::today().'|'.$request->ip().'|'.$agent, config('app.key')), 0, 32),
            'device' => match (true) {
                (bool) preg_match('/ipad|tablet|android(?!.*mobile)/i', $agent) => 'Tablet',
                (bool) preg_match('/mobi|iphone|android/i', $agent) => 'Phone',
                default => 'Computer',
            },
        ]));
    }

    /** @param array<int, string> $problems */
    public function bookingFailed(Request $request, array $problems): void
    {
        rescue(function () use ($request, $problems) {
            $text = fn (string $field, int $max = 255) => is_string($request->input($field))
                ? (Str::substr(trim($request->input($field)), 0, $max) ?: null) : null;

            $attempt = BookingAttempt::firstOrNew(['visit_id' => self::visitId(), 'reservation_id' => null]);
            $attempt->fill([
                'names' => $text('names'),
                'email' => $text('email'),
                'phone' => $text('phone'),
                'room' => Room::find($text('room_id'))?->title,
                'date_in' => $text('date_in', 20),
                'date_out' => $text('date_out', 20),
                'problem' => implode(' ', $problems),
                'tries' => $attempt->exists ? $attempt->tries + 1 : 1,
            ])->save();
        });

        $this->record($request, 'booking_failed', self::visitId(), ['path' => '/connect']);
    }

    public function bookingSaved(Request $request, Reservation $booking): void
    {
        rescue(fn () => BookingAttempt::where('visit_id', self::visitId())
            ->whereNull('reservation_id')
            ->update(['reservation_id' => $booking->id]));

        $this->record($request, 'booking_saved', self::visitId(), ['path' => '/connect']);
    }

    /** Old records are removed when staff open the report, so no cron job is needed. */
    public function prune(): void
    {
        SiteEvent::where('day', '<', now()->subDays(self::KEEP_EVENT_DAYS)->toDateString())->delete();
        BookingAttempt::where('created_at', '<', now()->subDays(self::KEEP_ATTEMPT_DAYS))->delete();
    }
}
