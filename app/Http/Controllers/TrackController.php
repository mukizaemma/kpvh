<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Support\SiteTracker;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Receives steps reported by public/assets/js/track.js. It runs without a
 * session, so it can never overwrite one that a booking is being saved in.
 */
class TrackController extends Controller
{
    public function __invoke(Request $request, SiteTracker $tracker): Response
    {
        $origin = $request->headers->get('Origin');

        $data = Validator::make($request->all(), [
            'type' => 'required|string|in:'.implode(',', SiteTracker::BROWSER_EVENTS),
            'visit' => 'required|string|alpha_num:ascii|size:20',
            'path' => 'required|string|max:190',
            'source' => 'nullable|string|max:300',
            'field' => 'nullable|string|in:'.implode(',', array_keys(SiteTracker::FIELDS)),
            'booking' => 'nullable|string|max:64',
        ]);

        if ($data->fails() || ($origin && parse_url($origin, PHP_URL_HOST) !== $request->getHost())) {
            return response()->noContent();
        }

        $data = $data->validated();

        $tracker->record($request, $data['type'], $data['visit'], [
            'path' => $data['path'],
            'detail' => $data['field'] ?? null,
            'source' => $this->source($data['source'] ?? null, $request->getHost()),
        ]);

        if ($data['type'] === 'booking_whatsapp' && ! empty($data['booking'])) {
            rescue(fn () => Reservation::where('token', $data['booking'])
                ->whereNull('whatsapp_opened_at')
                ->update(['whatsapp_opened_at' => now()]));
        }

        return response()->noContent();
    }

    /** Keeps only the website name a visitor came from, or the campaign name. */
    private function source(?string $source, string $ownHost): ?string
    {
        if (blank($source)) {
            return null;
        }

        $host = Str::lower(parse_url($source, PHP_URL_HOST) ?: $source);

        return $host === Str::lower($ownHost)
            ? null
            : Str::substr(preg_replace('/^(www|m|l|lm)\./', '', $host), 0, 100);
    }
}
