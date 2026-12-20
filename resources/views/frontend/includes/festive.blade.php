{{-- Yearly festive banner. Dates are set in config/festive.php --}}
@php($festive = \App\Support\FestiveSeason::current())
@if (config('festive.enabled') && $festive->isActive())
    <link rel="stylesheet" href="{{ asset('assets/css/festive.css') }}">
    <aside class="festive" id="festiveBanner" data-key="festive-{{ $festive->key() }}" aria-label="Season's greetings">
        <div class="festive-lights" aria-hidden="true"></div>
        <div class="festive-body">
            <p class="festive-text">
                <strong>{{ $festive->greeting() }}</strong>
                <span>from all of us at {{ $setting->company ?? 'Kivu Peace View Hotel' }}</span>
            </p>
            <a class="festive-link" href="{{ route('connect') }}">Book your stay</a>
        </div>
        <button type="button" class="festive-close" aria-label="Close greeting">&times;</button>
    </aside>
    <script>
        (function () {
            var banner = document.getElementById('festiveBanner');
            var key = banner.dataset.key;
            try { if (localStorage.getItem(key)) banner.hidden = true; } catch (e) {}
            banner.querySelector('.festive-close').addEventListener('click', function () {
                banner.hidden = true;
                try { localStorage.setItem(key, '1'); } catch (e) {}
            });
        })();
    </script>
@endif
