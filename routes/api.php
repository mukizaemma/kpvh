<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Visits and booking steps sent by public/assets/js/track.js
Route::post('/track', App\Http\Controllers\TrackController::class)
    ->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class.':api')
    ->middleware('throttle:240,1')
    ->name('track');
