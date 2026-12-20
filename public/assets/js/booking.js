// Keeps dates valid, shows the estimated price and stops double submits.
document.querySelectorAll('form[data-booking]').forEach(function (form) {
    var dateIn = form.querySelector('[data-date-in]');
    var dateOut = form.querySelector('[data-date-out]');
    var total = form.querySelector('[data-total]');
    var room = form.querySelector('select[name="room_id"]');
    var fixedPrice = form.querySelector('input[data-price]');

    function nextDay(value) {
        var day = new Date(value + 'T00:00:00Z');
        day.setUTCDate(day.getUTCDate() + 1);
        return day.toISOString().slice(0, 10);
    }

    function refresh() {
        if (dateIn.value) {
            dateOut.min = nextDay(dateIn.value);
            if (dateOut.value && dateOut.value < dateOut.min) dateOut.value = dateOut.min;
        }
        if (room) dateOut.required = room.value !== '';
        if (!total) return;

        var source = fixedPrice || (room && room.selectedOptions[0]);
        var price = source ? parseFloat(source.dataset.price) : 0;
        var nights = dateIn.value && dateOut.value ? Math.round((new Date(dateOut.value) - new Date(dateIn.value)) / 864e5) : 0;

        total.hidden = !(price > 0 && nights > 0);
        total.textContent = nights + (nights === 1 ? ' night' : ' nights') + ', about $' + (price * nights).toLocaleString('en-US');
    }

    form.addEventListener('change', refresh);
    refresh();

    form.addEventListener('submit', function () {
        var button = form.querySelector('[type="submit"]');
        setTimeout(function () { button.disabled = true; });
        // Coming back with the Back button must leave the form usable.
        window.addEventListener('pageshow', function () { button.disabled = false; });
    });
});

// After a rejected form, take the guest straight to the first problem.
var firstProblem = document.querySelector('.kp-main [aria-invalid="true"]');
if (firstProblem) {
    firstProblem.focus({ preventScroll: true });
    firstProblem.scrollIntoView({ block: 'center' });
}
