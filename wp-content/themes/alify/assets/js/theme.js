(function () {
  'use strict';

  var nav = document.querySelector('.site-header');
  var syncHeader = function () {
    if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 18);
  };
  syncHeader();
  window.addEventListener('scroll', syncHeader, { passive: true });

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!reducedMotion && window.gsap) {
    gsap.from('.hero-copy > *', { y: 24, opacity: 0, duration: 0.8, stagger: 0.12, ease: 'power3.out', delay: 0.12 });
    gsap.from('.hero-art', { y: 30, opacity: 0, duration: 1, ease: 'power3.out', delay: 0.22 });

    var revealItems = document.querySelectorAll('[data-reveal]');
    if ('IntersectionObserver' in window) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (!entry.isIntersecting) return;
          gsap.fromTo(entry.target, { y: 26, opacity: 0 }, {
            y: 0,
            opacity: 1,
            duration: 0.72,
            ease: 'power2.out',
            clearProps: 'transform,opacity'
          });
          observer.unobserve(entry.target);
        });
      }, { threshold: 0.14 });
      revealItems.forEach(function (item) { observer.observe(item); });
    }
  }

  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      var target = document.querySelector(link.getAttribute('href'));
      if (!target) return;
      event.preventDefault();
      target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });
      var collapse = document.querySelector('.navbar-collapse.show');
      if (collapse && window.bootstrap) window.bootstrap.Collapse.getOrCreateInstance(collapse).hide();
    });
  });
}());
