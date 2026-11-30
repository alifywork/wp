(function () {
  'use strict';

  if (!window.gsap || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var copy = document.querySelector('.hero-copy');
  var artwork = document.querySelector('.hero-art');

  if (copy) {
    window.gsap.from(copy.children, {
      y: 24,
      opacity: 0,
      duration: .8,
      stagger: .12,
      ease: 'power3.out',
      delay: .12
    });
  }
  if (artwork) {
    window.gsap.from(artwork, {
      y: 30,
      opacity: 0,
      duration: 1,
      ease: 'power3.out',
      delay: .22
    });
  }
}());
