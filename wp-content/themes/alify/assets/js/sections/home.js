(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var scrollBehavior = reducedMotion ? 'auto' : 'smooth';

  document.querySelectorAll('.hero-video, .acf-detail-hero video').forEach(function (video) {
    if (reducedMotion) video.pause();
  });

  function setupSlider(id) {
    var track = document.querySelector('[data-slider="' + id + '"]');
    if (!track) return;

    var slides = Array.prototype.slice.call(track.children);
    var controls = track.parentElement.querySelector('.home-slider-controls');
    var previous = controls && controls.querySelector('[data-slider-prev]');
    var next = controls && controls.querySelector('[data-slider-next]');
    var pagination = controls && controls.querySelector('[data-slider-dots]');
    if (!slides.length || !controls) return;

    track.setAttribute('aria-roledescription', 'carousel');
    var dots = slides.map(function (slide, index) {
      slide.setAttribute('role', 'group');
      slide.setAttribute('aria-roledescription', 'slide');
      slide.setAttribute('aria-label', (index + 1) + ' of ' + slides.length);
      if (!pagination) return null;
      var dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'slider-dot';
      dot.setAttribute('aria-label', 'Go to item ' + (index + 1));
      dot.addEventListener('click', function () { goTo(index); });
      pagination.appendChild(dot);
      return dot;
    });

    function goTo(index) {
      var target = Math.max(0, Math.min(index, slides.length - 1));
      var offset = slides[target].getBoundingClientRect().left - track.getBoundingClientRect().left;
      track.scrollTo({ left: track.scrollLeft + offset, behavior: scrollBehavior });
    }

    function update() {
      var trackLeft = track.getBoundingClientRect().left;
      var activeIndex = 0;
      var closest = Infinity;
      slides.forEach(function (slide, index) {
        var distance = Math.abs(slide.getBoundingClientRect().left - trackLeft);
        if (distance < closest) {
          closest = distance;
          activeIndex = index;
        }
      });
      dots.forEach(function (dot, index) {
        if (!dot) return;
        dot.classList.toggle('is-active', index === activeIndex);
        if (index === activeIndex) dot.setAttribute('aria-current', 'true');
        else dot.removeAttribute('aria-current');
      });
      if (previous) previous.disabled = track.scrollLeft <= 2;
      if (next) next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
      controls.hidden = track.scrollWidth <= track.clientWidth + 2;
    }

    if (previous) previous.addEventListener('click', function () { goTo(slides.findIndex(function (slide) { return slide.getBoundingClientRect().left >= track.getBoundingClientRect().left + 2; }) - 1); });
    if (next) next.addEventListener('click', function () { goTo(slides.findIndex(function (slide) { return slide.getBoundingClientRect().left > track.getBoundingClientRect().left + 2; })); });
    track.addEventListener('scroll', update, { passive: true });
    track.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowRight') { event.preventDefault(); goTo(currentIndex() + 1); }
      if (event.key === 'ArrowLeft') { event.preventDefault(); goTo(currentIndex() - 1); }
    });
    function currentIndex() {
      var left = track.getBoundingClientRect().left;
      var best = 0, distance = Infinity;
      slides.forEach(function (slide, index) {
        var delta = Math.abs(slide.getBoundingClientRect().left - left);
        if (delta < distance) { best = index; distance = delta; }
      });
      return best;
    }
    window.addEventListener('resize', update, { passive: true });
    update();
  }

  ['work', 'industries', 'testimonials'].forEach(setupSlider);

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
