// Counts visits and booking steps for the hotel. Never sends what a guest types.
(function (config) {
    function send(type, extra) {
        try {
            navigator.sendBeacon(config.url, new URLSearchParams(Object.assign({
                type: type, visit: config.visit, path: config.path
            }, extra)));
        } catch (error) { /* counting must never disturb the visitor */ }
    }

    send('page_view', {
        source: (new URLSearchParams(location.search).get('utm_source') || document.referrer || '').slice(0, 300)
    });

    function isBookingPage(url) {
        return new URL(url, location.href).pathname.replace(/\/$/, '').endsWith('/connect');
    }

    document.addEventListener('click', function (event) {
        var link = event.target.closest('a[href]');
        if (!link) return;
        if (link.dataset.booking) send('booking_whatsapp', { booking: link.dataset.booking });
        else if (link.href.indexOf('https://wa.me/') === 0) send('whatsapp_click');
        else if (link.protocol === 'tel:') send('call_click');
        else if (isBookingPage(link.href)) send('booking_click');
    });

    document.addEventListener('submit', function (event) {
        if (event.target.method === 'get' && isBookingPage(event.target.action)) send('booking_click');
    });

    var form = document.querySelector('form[data-new-booking]');
    if (!form) return;

    var lastField = null;
    var submitted = false;

    form.addEventListener('input', function (event) {
        if (event.target.name === 'website') return;
        if (!lastField) send('booking_started');
        lastField = event.target.name;
    });
    form.addEventListener('submit', function () { submitted = true; });
    window.addEventListener('pagehide', function () {
        if (lastField && !submitted) send('booking_left', { field: lastField });
    });
})(document.currentScript.dataset);
