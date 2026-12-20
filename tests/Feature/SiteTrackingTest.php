<?php

namespace Tests\Feature;

use App\Models\BookingAttempt;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SiteEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

/**
 * Uses the development database, and rolls every change back.
 */
class SiteTrackingTest extends TestCase
{
    use DatabaseTransactions;

    private const PHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) Mobile/15E148';

    protected function setUp(): void
    {
        parent::setUp();
        config(['booking.check_email_domain' => false, 'services.resend.key' => null]);
        $this->withHeader('User-Agent', self::PHONE);
        if (! Room::exists()) {
            $this->markTestSkipped('Needs at least one room.');
        }
    }

    private function details(array $changes = []): array
    {
        return array_merge([
            'names' => 'Track Guest', 'email' => 'track@example.com', 'phone' => '0788 000 000',
            'room_id' => Room::first()->id, 'guests' => 2,
            'date_in' => now()->addDays(10)->toDateString(), 'date_out' => now()->addDays(12)->toDateString(),
        ], $changes);
    }

    private function track(array $data): void
    {
        $this->post('/api/track', $data + ['visit' => str_repeat('a', 20), 'path' => '/'])->assertNoContent();
    }

    public function test_a_visit_is_recorded_without_personal_data(): void
    {
        $this->track(['type' => 'page_view', 'source' => 'https://l.facebook.com/some/private?id=1']);

        $event = SiteEvent::latest('id')->first();
        $this->assertSame(['page_view', 'facebook.com', 'Phone'], [$event->type, $event->source, $event->device]);
        $this->assertStringNotContainsString('127.0.0.1', $event->toJson());
    }

    public function test_bots_other_sites_and_made_up_data_are_ignored(): void
    {
        $count = SiteEvent::count();
        $this->track(['type' => 'booking_saved']);
        $this->track(['type' => 'page_view', 'visit' => 'x']);
        $this->track(['type' => 'booking_left', 'field' => 'typed secret']);
        $this->withHeader('Origin', 'https://elsewhere.example')->track(['type' => 'page_view']);
        $this->flushHeaders()->withHeader('User-Agent', 'Googlebot/2.1')->track(['type' => 'page_view']);

        $this->assertSame($count, SiteEvent::count());
    }

    public function test_a_failed_booking_is_kept_once_and_closed_when_the_guest_succeeds(): void
    {
        $before = BookingAttempt::count();
        $this->post(route('bookNow'), $this->details(['email' => 'wrong']))->assertSessionHasErrors('email');
        $this->post(route('bookNow'), $this->details(['email' => '']))->assertSessionHasErrors('email');

        $this->assertSame($before + 1, BookingAttempt::count());
        $attempt = BookingAttempt::latest('id')->first();
        $this->assertSame(['Track Guest', 2, null], [$attempt->names, $attempt->tries, $attempt->reservation_id]);
        $this->assertStringStartsWith('https://wa.me/250788000000?', $attempt->followUpLink());

        $this->post(route('bookNow'), $this->details())->assertSessionHasNoErrors();
        $this->assertSame(Reservation::latest('id')->first()->id, $attempt->refresh()->reservation_id);
        $this->assertSame(1, SiteEvent::where('visit_id', $attempt->visit_id)->where('type', 'booking_saved')->count());
    }

    public function test_odd_input_does_not_break_recording(): void
    {
        $this->post(route('bookNow'), ['names' => ['x'], 'phone' => str_repeat('9', 900), 'room_id' => 'abc'])->assertSessionHasErrors('email');
        $this->assertSame(255, strlen(BookingAttempt::latest('id')->first()->phone));
    }

    public function test_opening_whatsapp_is_marked_on_the_booking(): void
    {
        $this->post(route('bookNow'), $this->details());
        $booking = Reservation::latest('id')->first();
        $this->assertNull($booking->whatsapp_opened_at);

        $this->track(['type' => 'booking_whatsapp', 'booking' => $booking->token]);
        $this->assertNotNull($booking->refresh()->whatsapp_opened_at);
    }

    public function test_pages_never_expose_the_private_link_to_tracking(): void
    {
        $this->post(route('bookNow'), $this->details());
        $this->get(Reservation::latest('id')->first()->manageUrl())->assertOk()->assertSee('data-path="/booking"', false);
    }

    public function test_only_staff_see_the_report(): void
    {
        $this->get(route('insights'))->assertRedirect(route('login'));

        $this->post(route('bookNow'), $this->details(['email' => 'wrong']));
        $attempt = BookingAttempt::latest('id')->first();
        $admin = User::where('role', 1)->first() ?? $this->markTestSkipped('Needs an admin user.');

        foreach ([7, 30, 90, 999] as $days) {
            $this->actingAs($admin)->get(route('insights', ['days' => $days]))->assertOk()->assertSee('Track Guest');
        }
        $this->post(route('attemptContacted', $attempt))->assertRedirect();
        $this->assertNotNull($attempt->refresh()->contacted_at);
        $this->get('/')->assertDontSee('track.js');
    }
}
