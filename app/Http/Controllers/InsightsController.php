<?php

namespace App\Http\Controllers;

use App\Models\BookingAttempt;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\SiteEvent;
use App\Support\SiteTracker;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class InsightsController extends Controller
{
    public const PERIODS = [7, 30, 90];

    public function index(Request $request, SiteTracker $tracker)
    {
        $tracker->prune();

        $days = in_array((int) $request->query('days'), self::PERIODS, true) ? (int) $request->query('days') : 30;
        $last = CarbonImmutable::parse(SiteTracker::today(), config('booking.timezone'));
        $first = $last->subDays($days - 1);
        // created_at is stored in the app timezone, the report follows the hotel's days.
        $since = $first->setTimezone(config('app.timezone'));

        $events = fn () => SiteEvent::where('day', '>=', $first->toDateString());
        $visits = fn (string $type) => $events()->where('type', $type)->distinct()->count('visit_id');

        $perDay = $events()->where('type', 'page_view')
            ->groupBy('day')->selectRaw('day, COUNT(DISTINCT visit_id) AS total')->pluck('total', 'day');

        return view('admin.insights', [
            'setting' => Setting::first(),
            'days' => $days,
            'visitors' => $events()->where('type', 'page_view')->distinct()->count('visitor'),
            'clicks' => $events()->whereIn('type', ['booking_click', 'whatsapp_click', 'call_click'])
                ->groupBy('type')->selectRaw('type, COUNT(*) AS total')->pluck('total', 'type'),
            'daily' => collect(range(0, $days - 1))->map(fn ($i) => [
                'date' => $first->addDays($i),
                'visits' => (int) ($perDay[$first->addDays($i)->toDateString()] ?? 0),
            ]),
            'steps' => [
                'Visited the website' => $visits('page_view'),
                'Opened the booking form' => $events()->where('type', 'page_view')->where('path', '/connect')->distinct()->count('visit_id'),
                'Started filling it in' => $visits('booking_started'),
                'Saved a booking' => $visits('booking_saved'),
                'Opened WhatsApp to send it' => $visits('booking_whatsapp'),
            ],
            'pages' => $this->top($events()->where('type', 'page_view'), 'path'),
            'clickPages' => $this->top($events()->where('type', 'booking_click'), 'path'),
            'sources' => $this->sources($events()),
            'devices' => $this->top($events()->where('type', 'page_view'), 'device', 'COUNT(DISTINCT visit_id)'),
            'stoppedAt' => $this->top(
                $events()->where('type', 'booking_left')->whereNotNull('detail')
                    ->whereNotIn('visit_id', $events()->where('type', 'booking_saved')->select('visit_id')),
                'detail', 'COUNT(DISTINCT visit_id)'
            )->mapWithKeys(fn ($total, $field) => [SiteTracker::FIELDS[$field] ?? $field => $total]),
            'bookings' => Reservation::where('created_at', '>=', $since)->count(),
            'failed' => BookingAttempt::whereNull('reservation_id')->where('created_at', '>=', $since)
                ->orderByRaw('contacted_at IS NOT NULL')->latest()->paginate(20, ['*'], 'failed')->withQueryString(),
            'recovered' => BookingAttempt::whereNotNull('reservation_id')->where('created_at', '>=', $since)->count(),
            'unsent' => Reservation::with(['room', 'facility'])->whereNotNull('token')->whereNull('whatsapp_opened_at')
                ->where('status', 'Pending')->where('created_at', '>=', $since)->latest()->limit(50)->get(),
        ]);
    }

    public function contacted(BookingAttempt $attempt): RedirectResponse
    {
        $attempt->update(['contacted_at' => $attempt->contacted_at ? null : now()]);

        return back();
    }

    private function top($query, string $column, string $count = 'COUNT(*)'): Collection
    {
        return $query->groupBy($column)->selectRaw("$column AS label, $count AS total")
            ->orderByDesc('total')->limit(8)->pluck('total', 'label');
    }

    /** One source per visit; visits without any came directly. */
    private function sources($query): Collection
    {
        $perVisit = $query->where('type', 'page_view')->groupBy('visit_id')
            ->selectRaw("COALESCE(MAX(source), 'Direct or unknown') AS label");

        return DB::query()->fromSub($perVisit, 'visits')->groupBy('label')
            ->selectRaw('label, COUNT(*) AS total')->orderByDesc('total')->limit(8)->pluck('total', 'label');
    }
}
