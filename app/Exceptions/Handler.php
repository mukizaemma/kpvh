<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use App\Support\SiteTracker;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // A booking form left open too long: keep what the guest typed and let them resend it.
        $this->renderable(function (HttpException $e, Request $request) {
            if ($e->getStatusCode() !== 419 || ! $request->routeIs('bookNow')) {
                return null;
            }

            app(SiteTracker::class)->bookingFailed($request, ['The page was open too long and expired.']);

            return redirect()->route('connect')->withInput($request->except('_token'))->withErrors([
                'booking' => 'The page was open for a long time. Please check your details and send them again.',
            ]);
        });
    }
}
