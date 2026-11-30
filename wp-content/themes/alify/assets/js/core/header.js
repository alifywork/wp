(function () {
  'use strict';

  var header = document.querySelector('.site-header');
  if (!header) return;

  var updateState = function () {
    header.classList.toggle('is-scrolled', window.scrollY > 18);
  };

  updateState();
  window.addEventListener('scroll', updateState, { passive: true });
}());
