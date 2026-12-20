@extends('layouts.adminBase')

@section('content')

@include('admin.includes.sidebar')

<style>
    .in { --in-ink: #1c2b36; --in-soft: #5b6b77; --in-line: #dbe3e9; --in-mark: #2868a5; color: var(--in-ink); }
    .in h1 { font-size: 26px; margin: 0; }
    .in h2 { font-size: 18px; margin: 0 0 14px; }
    .in section, .in .in-card { background: #fff; border: 1px solid var(--in-line); border-radius: 8px; padding: 20px; }
    .in section { margin-top: 20px; }
    .in p { color: var(--in-soft); margin: 0 0 12px; }
    .in-top { display: flex; flex-wrap: wrap; gap: 12px; justify-content: space-between; align-items: center; }
    .in-period { display: flex; gap: 4px; white-space: nowrap; }
    .in-period a { display: inline-block; padding: 8px 14px; border: 1px solid var(--in-line); border-radius: 6px; color: var(--in-ink); background: #fff; }
    .in-period a[aria-current] { background: var(--in-mark); border-color: var(--in-mark); color: #fff; }
    .in-tiles { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin-top: 20px; }
    .in-card strong { display: block; font-size: 28px; line-height: 1.2; }
    .in-card span { color: var(--in-soft); }
    .in-chart { display: flex; align-items: flex-end; gap: 2px; height: 180px; border-bottom: 1px solid var(--in-line); }
    .in-chart div { position: relative; flex: 1; height: 100%; display: flex; align-items: flex-end; justify-content: center; }
    .in-chart i { display: block; width: 100%; max-width: 24px; background: var(--in-mark); border-radius: 4px 4px 0 0; }
    .in-chart div:hover i, .in-chart div:focus i { background: #17456f; }
    .in-chart b { display: none; position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); padding: 5px 9px; border-radius: 5px; background: var(--in-ink); color: #fff; font-size: 13px; font-weight: 400; white-space: nowrap; z-index: 2; }
    .in-chart div:hover b, .in-chart div:focus b { display: block; }
    .in-chart div:nth-child(-n+3) b { left: 0; transform: none; }
    .in-chart div:nth-last-child(-n+3) b { left: auto; right: 0; transform: none; }
    .in-axis { display: flex; justify-content: space-between; margin-top: 6px; color: var(--in-soft); font-size: 13px; }
    .in-rows { display: grid; grid-template-columns: minmax(0, max-content) minmax(60px, 1fr) auto; gap: 10px 14px; align-items: center; margin: 0; }
    .in-rows dt { font-weight: 400; overflow-wrap: anywhere; }
    .in-rows dd { margin: 0; }
    .in-rows i { display: block; height: 14px; min-width: 2px; background: var(--in-mark); border-radius: 0 4px 4px 0; }
    .in-rows dd:last-of-type, .in-rows .in-num { text-align: right; font-variant-numeric: tabular-nums; }
    .in-two { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
    .in-two section { min-width: 0; }
    .in table { margin: 0; }
    .in td { vertical-align: top; }
    .in td small { color: var(--in-soft); }
    .in summary { margin-top: 12px; color: var(--in-mark); cursor: pointer; }
</style>

<div class="content">
    @include('admin.includes.navbar')

    <div class="container-fluid pt-4 px-4 pb-5 in">
        <div class="in-top">
            <h1>Visitors and bookings</h1>
            <nav class="in-period" aria-label="Period">
                @foreach (\App\Http\Controllers\InsightsController::PERIODS as $period)
                    <a href="{{ route('insights', ['days' => $period]) }}" @if ($period === $days) aria-current="page" @endif>{{ $period }} days</a>
                @endforeach
            </nav>
        </div>

        <div class="in-tiles">
            <div class="in-card"><strong>{{ number_format($visitors) }}</strong><span>Visitors, counted once a day</span></div>
            <div class="in-card"><strong>{{ number_format($clicks['booking_click'] ?? 0) }}</strong><span>Clicks on Book</span></div>
            <div class="in-card"><strong>{{ number_format(($clicks['whatsapp_click'] ?? 0) + ($clicks['call_click'] ?? 0)) }}</strong><span>Clicks on WhatsApp or Call</span></div>
            <div class="in-card"><strong>{{ number_format($bookings) }}</strong><span><a href="{{ route('getMessages') }}">Bookings saved</a></span></div>
            <div class="in-card"><strong>{{ number_format($failed->total()) }}</strong><span><a href="{{ request()->fullUrl() }}#failed">Failed bookings</a></span></div>
        </div>

        <section id="failed">
            <h2>Failed bookings to follow up</h2>
            <p>These guests pressed the button, but the booking was not accepted and they did not get through later. @if ($recovered){{ $recovered }} {{ \Illuminate\Support\Str::plural('other', $recovered) }} tried again and succeeded.@endif Records are deleted after 90 days.</p>
            @if ($failed->isEmpty())
                <p class="mb-0">No failed bookings in this period.</p>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>When</th><th>Guest</th><th>Wanted</th><th>What went wrong</th><th>Follow up</th></tr></thead>
                        <tbody>
                            @foreach ($failed as $attempt)
                                <tr>
                                    <td>{{ $attempt->created_at->timezone(config('booking.timezone'))->format('j M, H:i') }}<br><small>{{ $attempt->tries }} {{ \Illuminate\Support\Str::plural('try', $attempt->tries) }}</small></td>
                                    <td>{{ $attempt->names ?: 'No name' }}<br><small>{{ $attempt->phone ?: 'No phone' }}<br>{{ $attempt->email ?: 'No email' }}</small></td>
                                    <td>{{ $attempt->room ?: 'No room chosen' }}<br><small>{{ $attempt->date_in ?: 'no date' }} to {{ $attempt->date_out ?: 'no date' }}</small></td>
                                    <td>{{ $attempt->problem }}</td>
                                    <td>
                                        @if ($attempt->followUpLink())
                                            <a href="{{ $attempt->followUpLink() }}" target="_blank" rel="noopener" class="btn btn-success btn-sm mb-1">WhatsApp</a>
                                        @endif
                                        <form action="{{ route('attemptContacted', $attempt) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-outline-secondary btn-sm">{{ $attempt->contacted_at ? 'Contacted, undo' : 'Mark as contacted' }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $failed->links('pagination::bootstrap-4') }}
            @endif
        </section>

        <section>
            <h2>Saved, but WhatsApp was never opened</h2>
            <p>The booking is in your system, but the guest did not press the WhatsApp button. Write to them first.</p>
            @if ($unsent->isEmpty())
                <p class="mb-0">None in this period.</p>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead><tr><th>When</th><th>Guest</th><th>Booking</th><th>Follow up</th></tr></thead>
                        <tbody>
                            @foreach ($unsent as $booking)
                                <tr>
                                    <td>{{ $booking->created_at->timezone(config('booking.timezone'))->format('j M, H:i') }}</td>
                                    <td>{{ $booking->names }}<br><small>{{ $booking->phone }}<br>{{ $booking->email }}</small></td>
                                    <td>{{ $booking->room?->title ?? $booking->facility?->title }}<br><small>{{ $booking->date_in }} {{ $booking->date_out ? 'to '.$booking->date_out : '' }}, {{ $booking->reference }}</small></td>
                                    <td>@if ($booking->guestWhatsappLink())<a href="{{ $booking->guestWhatsappLink() }}" target="_blank" rel="noopener" class="btn btn-success btn-sm">WhatsApp</a>@endif</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section>
            <h2>From visit to booking</h2>
            <p>Number of visits that reached each step.</p>
            @php($all = max(1, $steps['Visited the website']))
            <dl class="in-rows">
                @foreach ($steps as $label => $total)
                    <dt>{{ $label }}</dt>
                    <dd aria-hidden="true"><i style="width: {{ min(100, round($total / $all * 100, 1)) }}%"></i></dd>
                    <dd class="in-num">{{ number_format($total) }}@if (! $loop->first) ({{ round($total / $all * 100) }}%)@endif</dd>
                @endforeach
            </dl>
        </section>

        <section>
            <h2>Visits per day</h2>
            @php($peak = max(1, $daily->max('visits')))
            <p>Busiest day: {{ number_format($daily->max('visits')) }} visits</p>
            <div class="in-chart">
                @foreach ($daily as $day)
                    <div tabindex="0" aria-label="{{ $day['date']->format('D j M') }}: {{ $day['visits'] }} visits">
                        <i style="height: {{ round($day['visits'] / $peak * 100, 1) }}%"></i>
                        <b>{{ $day['date']->format('D j M') }}: {{ $day['visits'] }}</b>
                    </div>
                @endforeach
            </div>
            <div class="in-axis" aria-hidden="true"><span>{{ $daily->first()['date']->format('j M') }}</span><span>{{ $daily->last()['date']->format('j M') }}</span></div>
            <details>
                <summary>Show as a table</summary>
                <table class="table table-sm mt-2">
                    <thead><tr><th>Day</th><th>Visits</th></tr></thead>
                    <tbody>
                        @foreach ($daily->reverse() as $day)
                            <tr><td>{{ $day['date']->format('D j M Y') }}</td><td>{{ $day['visits'] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </details>
        </section>

        <div class="in-two">
            @foreach ([
                'Where guests stopped filling in the form' => $stoppedAt,
                'Pages where guests clicked Book' => $clickPages,
                'Most viewed pages' => $pages,
                'Where visits came from' => $sources,
                'Device used' => $devices,
            ] as $title => $list)
                <section>
                    <h2>{{ $title }}</h2>
                    @if ($list->isEmpty())
                        <p class="mb-0">Nothing recorded yet.</p>
                    @else
                        <dl class="in-rows">
                            @foreach ($list as $label => $total)
                                <dt>{{ ['/' => 'Home page', '/connect' => 'Booking form', '/booking' => 'Guest booking page', '/my-booking' => 'Find my booking'][$label] ?? $label }}</dt>
                                <dd aria-hidden="true"><i style="width: {{ round($total / $list->max() * 100, 1) }}%"></i></dd>
                                <dd class="in-num">{{ number_format($total) }}</dd>
                            @endforeach
                        </dl>
                    @endif
                </section>
            @endforeach
        </div>
    </div>

    @include('admin.includes.footer')
</div>

@endsection
