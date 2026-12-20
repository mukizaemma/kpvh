// Sections and cards move up gently as they scroll into view, once per page.
// Only content below the first screen is hidden, and only by this script, so
// nothing can stay invisible if it does not load. Timing is set in site.css.
(function () {
    if (!('IntersectionObserver' in window) || !Element.prototype.animate
        || matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var BLOCKS = [
        '.kp-head', '.kp-intro', '.kp-card', '.kp-sub', '.kp-prose', '.kp-amenities', '.kp-photos a',
        '.kp-book', '.kp-form', '.kp-contact',
        '.title-area', '.choose-about', '.img-box3', '.img-box10', '.img-box11', '.slider-area',
        '.th-blog', '.tour-page-single', '.room__details', '.sidebar-area .widget', '.footer-widget'
    ].join(',');

    var root = getComputedStyle(document.documentElement);
    var duration = parseFloat(root.getPropertyValue('--kp-rise-time')) || 700;
    var distance = root.getPropertyValue('--kp-rise').trim() || '32px';
    var easing = root.getPropertyValue('--kp-ease').trim() || 'ease-out';

    var observer = new IntersectionObserver(function (entries) {
        entries.filter(function (entry) { return entry.isIntersecting; }).forEach(function (entry, index) {
            observer.unobserve(entry.target);
            entry.target.classList.remove('kp-wait');
            entry.target.animate(
                [{ opacity: 0, translate: '0 ' + distance }, { opacity: 1, translate: '0 0' }],
                { duration: duration, easing: easing, delay: Math.min(index, 5) * 90, fill: 'backwards' }
            );
        });
    }, { rootMargin: '0px 0px -6% 0px' });

    Array.from(document.querySelectorAll(BLOCKS)).filter(function (block) {
        return !block.parentElement.closest(BLOCKS) && block.getBoundingClientRect().top >= innerHeight;
    }).forEach(function (block) {
        block.classList.add('kp-wait');
        observer.observe(block);
    });
})();
