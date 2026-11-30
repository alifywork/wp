(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function (event) {
      var selector = link.getAttribute('href');
      if (!selector || selector === '#') return;

      var target;
      try {
        target = document.querySelector(selector);
      } catch (error) {
        return;
      }
      if (!target) return;

      event.preventDefault();
      target.scrollIntoView({ behavior: reducedMotion ? 'auto' : 'smooth', block: 'start' });

      var collapse = document.querySelector('.navbar-collapse.show');
      if (collapse && window.bootstrap) {
        window.bootstrap.Collapse.getOrCreateInstance(collapse).hide();
      }
    });
  });
}());
