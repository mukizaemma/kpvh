<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Uses the development database, and rolls every change back.
 */
class BookingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake(['api.resend.com/*' => Http::response(['data' => []])]);
        config(['booking.check_email_domain' => false, 'services.resend.key' => null, 'booking.notify_email' => 'hotel@example.com']);
        if (! Room::exists()) {
            $this->markTestSkipped('Needs at least one room.');
        }
    }

    private function details(array $changes = []): array
    {
        return array_merge([
            'names' => 'Test Guest',
            'email' => 'guest@example.com',
            'phone' => '+250 788 000 000',
            'room_id' => Room::first()->id,
            'date_in' => now()->addDays(10)->toDateString(),
            'date_out' => now()->addDays(13)->toDateString(),
            'guests' => 2,
        ], $changes);
    }

    private function book(array $changes = []): Reservation
    {
        $this->post(route('bookNow'), $this->details($changes))->assertSessionHasNoErrors();

        return Reservation::latest('id')->first();
    }

    public function test_public_pages_load(): void
    {
        $this->withoutExceptionHandling();

        foreach (['/', '/our-rooms', '/our-rooms/'.Room::first()->slug, '/facilities', '/promotions', '/gallery', '/articles', '/about-us', '/connect', '/my-booking', '/terms-and-conditions'] as $page) {
            $this->get($page)->assertOk();
        }
        $this->get('/contact')->assertRedirect('/connect');
    }

    public function test_a_valid_email_is_required(): void
    {
        $count = Reservation::count();

        foreach (['', 'not-an-email', 'guest@'] as $email) {
            $this->post(route('bookNow'), $this->details(['email' => $email]))->assertSessionHasErrors('email');
        }

        config(['booking.check_email_domain' => true]);
        $this->post(route('bookNow'), $this->details(['email' => 'guest@nothing.invalid']))->assertSessionHasErrors('email');

        $this->assertSame($count, Reservation::count());
    }

    public function test_bad_stays_are_rejected(): void
    {
        $this->post(route('bookNow'), $this->details(['date_in' => '2020-01-01']))->assertSessionHasErrors('date_in');
        $this->post(route('bookNow'), $this->details(['date_out' => now()->addDays(10)->toDateString()]))->assertSessionHasErrors('date_out');
        $this->post(route('bookNow'), $this->details(['room_id' => '']))->assertSessionHasErrors('room_id');
    }

    public function test_without_resend_the_booking_goes_only_through_whatsapp_with_its_link(): void
    {
        $booking = $this->book();

        Http::assertNothingSent();
        $this->assertSame(3, $booking->nights);
        $this->assertStringContainsString(rawurlencode($booking->manageUrl()), $booking->hotelWhatsappLink());
        $this->get($booking->manageUrl())->assertOk()
            ->assertSee('Send booking on WhatsApp')->assertSee($booking->reference)->assertDontSee('We also emailed');
    }

    public function test_with_resend_guest_and_hotel_are_emailed(): void
    {
        config(['services.resend.key' => 're_test']);
        $booking = $this->book();

        Http::assertSent(fn ($request) => $request->url() === 'https://api.resend.com/emails/batch'
            && $request[0]['to'] === ['guest@example.com'] && str_contains($request[0]['html'], $booking->manageUrl())
            && $request[1]['to'] === ['hotel@example.com'] && $request[1]['reply_to'] === 'guest@example.com'
            && ! str_contains($request[1]['html'], $booking->token));
        $this->get($booking->manageUrl())->assertSee('We also emailed');
    }

    public function test_a_failed_email_does_not_lose_the_booking(): void
    {
        config(['services.resend.key' => 're_test']);
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(['*' => Http::response([], 500)]);

        $this->get($this->book()->manageUrl())->assertOk()->assertDontSee('We also emailed');
    }

    public function test_the_link_opens_only_with_the_email_on_the_booking(): void
    {
        $booking = $this->book();
        $this->flushSession();

        $this->get($booking->manageUrl())->assertOk()->assertDontSee('Test Guest')->assertDontSee('guest@example.com');
        $this->put(route('booking.update', $booking->token), $this->details())->assertForbidden();
        $this->post(route('booking.cancel', $booking->token))->assertForbidden();
        $this->post(route('booking.verify', $booking->token), ['email' => 'other@example.com'])->assertSessionHasErrors('email');
        $this->post(route('booking.verify', $booking->token), ['email' => 'Guest@Example.com'])->assertSessionHasNoErrors();
        $this->get($booking->manageUrl())->assertSee('Test Guest');
    }

    public function test_lost_link_needs_email_and_reference(): void
    {
        $booking = $this->book();
        $this->flushSession();

        $this->post(route('booking.lookup'), ['email' => 'other@example.com', 'reference' => $booking->reference])->assertSessionHasErrors('email');
        $this->post(route('booking.lookup'), ['email' => 'guest@example.com', 'reference' => strtolower($booking->reference)])->assertRedirect($booking->manageUrl());
    }

    public function test_a_changed_stay_must_be_confirmed_again_and_the_email_stays(): void
    {
        $booking = $this->book();
        $booking->update(['status' => 'Confirmed']);

        $this->put(route('booking.update', $booking->token), $this->details(['phone' => '+250 788 111 111']))->assertSessionHasNoErrors();
        $this->assertSame('Confirmed', $booking->refresh()->status);

        $this->put(route('booking.update', $booking->token), $this->details([
            'date_out' => now()->addDays(15)->toDateString(), 'email' => 'thief@example.com',
        ]))->assertSessionHasNoErrors();
        $booking->refresh();
        $this->assertSame(['Pending', 5, 'guest@example.com'], [$booking->status, $booking->nights, $booking->email]);
        $this->get($booking->manageUrl())->assertSee('Send changes on WhatsApp');
    }

    public function test_a_cancelled_or_started_stay_is_locked(): void
    {
        $booking = $this->book();
        $this->post(route('booking.cancel', $booking->token));
        $this->assertSame('Cancelled', $booking->refresh()->status);
        $this->get($booking->manageUrl())->assertSee('Tell us on WhatsApp')->assertDontSee('Change this booking');
        $this->put(route('booking.update', $booking->token), $this->details())->assertSessionHasErrors('booking');

        $past = $this->book();
        $past->update(['date_in' => now()->subDays(2)->toDateString()]);
        $this->post(route('booking.cancel', $past->token))->assertSessionHasErrors('booking');
        $this->assertSame('Pending', $past->refresh()->status);
    }

    public function test_staff_can_confirm_and_the_guest_is_emailed(): void
    {
        $booking = $this->book();
        $this->post(route('updateReservationStatus', $booking->id), ['status' => 'Confirmed'])->assertRedirect(route('login'));

        config(['services.resend.key' => 're_test']);
        $this->withoutMiddleware(\App\Http\Middleware\Authenticate::class);
        $admin = User::where('role', 1)->first() ?? $this->markTestSkipped('Needs an admin user.');
        $this->actingAs($admin)->post(route('updateReservationStatus', $booking->id), ['status' => 'Confirmed'])->assertSessionHasNoErrors();
        $this->assertSame('Confirmed', $booking->refresh()->status);
        Http::assertSent(fn ($request) => count($request->data()) === 1 && $request[0]['to'] === ['guest@example.com']);
        $this->get(route('getMessages'))->assertOk()->assertSee($booking->reference);
    }
}
