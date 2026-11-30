(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var behavior = reducedMotion ? 'auto' : 'smooth';

  document.querySelectorAll('.hero-video').forEach(function (video) {
    if (reducedMotion) video.pause();
  });

  function setupSlider(id) {
    var track = document.querySelector('[data-slider="' + id + '"]');
    if (!track) return;
    var slides = Array.prototype.slice.call(track.children).filter(function (item) {
      return item.classList.contains('home-testimonial-slide') || item.classList.contains('home-work-card') || item.classList.contains('industry-slide');
    });
    var previous = document.querySelector('[data-slider-prev="' + id + '"]');
    var next = document.querySelector('[data-slider-next="' + id + '"]');
    var dots = document.querySelector('[data-slider-dots="' + id + '"]');
    if (!slides.length) {
      if (previous) previous.hidden = true;
      if (next) next.hidden = true;
      if (dots) dots.hidden = true;
      return;
    }
    if (previous && previous.parentElement) previous.parentElement.classList.add('is-enhanced');

    var activeIndex = 0;
    var isCentered = id === 'testimonials';
    var dotButtons = [];
    if (dots) {
      slides.forEach(function (_slide, index) {
        var dot = document.createElement('button');
        dot.type = 'button';
        dot.setAttribute('aria-label', 'Show item ' + (index + 1));
        dot.addEventListener('click', function () { goTo(index); });
        dots.appendChild(dot);
        dotButtons.push(dot);
      });
    }

    function goTo(index) {
      activeIndex = Math.max(0, Math.min(index, slides.length - 1));
      var slide = slides[activeIndex];
      var trackRect = track.getBoundingClientRect();
      var slideRect = slide.getBoundingClientRect();
      var left = track.scrollLeft + slideRect.left - trackRect.left - (isCentered ? (track.clientWidth - slide.clientWidth) / 2 : 0);
      track.scrollTo({ left: left, behavior: behavior });
      updateState();
    }

    function updateState() {
      if (isCentered) {
        var trackRect = track.getBoundingClientRect();
        var center = track.clientWidth / 2;
        var closestDistance = Infinity;
        slides.forEach(function (slide, index) {
          var slideRect = slide.getBoundingClientRect();
          var slideCenter = slideRect.left - trackRect.left + slideRect.width / 2;
          var distance = Math.abs(center - slideCenter);
          if (distance < closestDistance) {
            closestDistance = distance;
            activeIndex = index;
          }
        });
        track.classList.add('is-enhanced');
        slides.forEach(function (slide, index) {
          slide.classList.toggle('is-active', index === activeIndex);
        });
        dotButtons.forEach(function (dot, index) {
          dot.classList.toggle('is-active', index === activeIndex);
          if (index === activeIndex) dot.setAttribute('aria-current', 'true');
          else dot.removeAttribute('aria-current');
        });
      } else {
        var trackStart = track.getBoundingClientRect().left;
        var nearestStart = Infinity;
        slides.forEach(function (slide, index) {
          var distance = Math.abs(slide.getBoundingClientRect().left - trackStart);
          if (distance < nearestStart) {
            nearestStart = distance;
            activeIndex = index;
          }
        });
      }
      if (previous) previous.disabled = track.scrollLeft <= 2;
      if (next) next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 2;
      var hasOverflow = track.scrollWidth > track.clientWidth + 2;
      if (previous) previous.hidden = !hasOverflow;
      if (next) next.hidden = !hasOverflow;
      if (dots) dots.hidden = slides.length < 2;
    }

    var scrollTimer;
    track.addEventListener('scroll', function () {
      window.clearTimeout(scrollTimer);
      scrollTimer = window.setTimeout(updateState, 70);
    }, { passive: true });
    if (previous) previous.addEventListener('click', function () { goTo(activeIndex - 1); });
    if (next) next.addEventListener('click', function () { goTo(activeIndex + 1); });
    updateState();
    window.addEventListener('resize', updateState, { passive: true });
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
