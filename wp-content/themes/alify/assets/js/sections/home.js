(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  document.querySelectorAll('.hero-video, .acf-detail-hero video').forEach(function (video) {
    if (reducedMotion) video.pause();
  });

  var counters = document.querySelectorAll('[data-counter]');
  if (!counters.length || reducedMotion || !('IntersectionObserver' in window)) return;
  var counterObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      var el = entry.target;
      var goal = parseFloat(el.getAttribute('data-counter')) || 0;
      var suffix = el.getAttribute('data-counter-suffix') || '';
      var start = null;
      var duration = 1300;
      function tick(now) {
        if (start === null) start = now;
        var progress = Math.min((now - start) / duration, 1);
        var eased = 1 - Math.pow(1 - progress, 3);
        var value = goal % 1 ? (goal * eased).toFixed(1) : Math.round(goal * eased);
        el.textContent = value + suffix;
        if (progress < 1) window.requestAnimationFrame(tick);
      }
      window.requestAnimationFrame(tick);
      counterObserver.unobserve(el);
    });
  }, { threshold: .65 });
  counters.forEach(function (counter) { counterObserver.observe(counter); });
}());
