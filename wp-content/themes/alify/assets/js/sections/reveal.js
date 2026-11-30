(function () {
  'use strict';

  var elements = document.querySelectorAll('[data-reveal]');
  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!elements.length || reducedMotion || !window.gsap || !('IntersectionObserver' in window)) return;

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      window.gsap.fromTo(entry.target, { y: 26, opacity: 0 }, {
        y: 0,
        opacity: 1,
        duration: .72,
        ease: 'power2.out',
        clearProps: 'transform,opacity'
      });
      observer.unobserve(entry.target);
    });
  }, { threshold: .14 });

  elements.forEach(function (element) { observer.observe(element); });
}());
