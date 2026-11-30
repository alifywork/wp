(function () {
  'use strict';

  var shell = document.getElementById('alify-site-shell');
  var activePanel = null;
  var activeTrigger = null;
  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var focusableSelector = 'a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])';

  function getBackdrop(id) {
    return document.querySelector('.panel-backdrop[data-panel-close="' + id + '"]');
  }

  function setExpanded(id, expanded) {
    document.querySelectorAll('[aria-controls="' + id + '"]').forEach(function (trigger) {
      trigger.setAttribute('aria-expanded', expanded ? 'true' : 'false');
    });
  }

  function closePanel(panel, restoreFocus, immediate) {
    if (!panel) return;
    var id = panel.id;
    panel.classList.remove('is-open');
    panel.setAttribute('aria-hidden', 'true');
    panel.inert = true;
    var backdrop = getBackdrop(id);
    if (backdrop) {
      backdrop.classList.remove('is-open');
      if (immediate) backdrop.hidden = true;
      else window.setTimeout(function () { backdrop.hidden = true; }, 300);
    }
    document.body.classList.remove('panel-open', 'push-menu-open', 'about-drawer-open');
    if (shell) shell.inert = false;
    setExpanded(id, false);
    if (activePanel === panel) activePanel = null;
    var trigger = activeTrigger;
    activeTrigger = null;
    if (restoreFocus && trigger) trigger.focus();
    if (!immediate) {
      window.setTimeout(function () {
        if (!panel.classList.contains('is-open')) panel.setAttribute('aria-hidden', 'true');
      }, 450);
    }
  }

  function openPanel(panel, trigger) {
    if (!panel) return;
    if (activePanel && activePanel !== panel) {
      var priorPanel = activePanel;
      var priorTrigger = activeTrigger;
      var triggerInsidePriorPanel = trigger && priorPanel.contains(trigger);
      closePanel(priorPanel, false, true);
      if (triggerInsidePriorPanel) trigger = priorTrigger;
    }
    activePanel = panel;
    activeTrigger = trigger || document.querySelector('[aria-controls="' + panel.id + '"]');
    panel.inert = false;
    panel.setAttribute('aria-hidden', 'false');
    var backdrop = getBackdrop(panel.id);
    if (backdrop) {
      backdrop.hidden = false;
      window.requestAnimationFrame(function () { backdrop.classList.add('is-open'); });
    }
    document.body.classList.add('panel-open');
    if (panel.id === 'alify-mobile-menu') document.body.classList.add('push-menu-open');
    if (panel.id === 'alify-about-drawer') document.body.classList.add('about-drawer-open');
    if (shell) shell.inert = true;
    setExpanded(panel.id, true);
    window.requestAnimationFrame(function () { panel.classList.add('is-open'); });
    var firstFocusable = panel.querySelector(focusableSelector);
    if (firstFocusable) window.setTimeout(function () { firstFocusable.focus(); }, 40);
  }

  document.addEventListener('click', function (event) {
    var openTrigger = event.target.closest('[data-panel-open]');
    if (openTrigger) {
      event.preventDefault();
      openPanel(document.getElementById(openTrigger.getAttribute('data-panel-open')), openTrigger);
      return;
    }

    var closeTrigger = event.target.closest('[data-panel-close]');
    if (closeTrigger && activePanel && closeTrigger.getAttribute('data-panel-close') === activePanel.id) {
      event.preventDefault();
      closePanel(activePanel, true, false);
      return;
    }

    var submenuToggle = event.target.closest('.submenu-toggle');
    if (submenuToggle) {
      var parentItem = submenuToggle.closest('.menu-item-has-children');
      var isExpanded = submenuToggle.getAttribute('aria-expanded') === 'true';
      submenuToggle.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
      submenuToggle.setAttribute('aria-label', isExpanded ? 'Open submenu' : 'Close submenu');
      if (parentItem) parentItem.classList.toggle('is-submenu-open', !isExpanded);
      return;
    }

    var scrollButton = event.target.closest('[data-scroll-to]');
    if (scrollButton) {
      var destination = scrollButton.getAttribute('data-scroll-to') === 'bottom' ? document.documentElement.scrollHeight : 0;
      window.scrollTo({ top: destination, behavior: reducedMotion ? 'auto' : 'smooth' });
    }
  });

  document.addEventListener('keydown', function (event) {
    if (!activePanel) return;
    if (event.key === 'Escape') {
      event.preventDefault();
      closePanel(activePanel, true, false);
      return;
    }
    if (event.key !== 'Tab') return;
    var focusables = Array.prototype.slice.call(activePanel.querySelectorAll(focusableSelector)).filter(function (item) {
      return !item.hidden && item.getAttribute('aria-hidden') !== 'true' && item.getClientRects().length > 0;
    });
    if (!focusables.length) return;
    var first = focusables[0];
    var last = focusables[focusables.length - 1];
    if (event.shiftKey && document.activeElement === first) {
      event.preventDefault();
      last.focus();
    } else if (!event.shiftKey && document.activeElement === last) {
      event.preventDefault();
      first.focus();
    }
  });

  document.querySelectorAll('.mobile-nav-list .menu-item-has-children').forEach(function (item, index) {
    var submenu = item.querySelector(':scope > .sub-menu');
    var parentLink = item.querySelector(':scope > a');
    if (!submenu || !parentLink || item.querySelector(':scope > .submenu-toggle')) return;
    var toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'submenu-toggle';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-label', 'Open submenu: ' + parentLink.textContent.trim());
    toggle.setAttribute('aria-controls', 'alify-mobile-submenu-' + index);
    var icon = document.createElement('span');
    icon.setAttribute('aria-hidden', 'true');
    icon.textContent = '+';
    toggle.appendChild(icon);
    submenu.id = 'alify-mobile-submenu-' + index;
    item.appendChild(toggle);
  });

  var dockButtons = document.querySelectorAll('.scroll-dock-button');
  function updateScrollDock() {
    var scrollTop = window.scrollY || document.documentElement.scrollTop;
    var nearBottom = window.innerHeight + scrollTop >= document.documentElement.scrollHeight - 100;
    dockButtons.forEach(function (button) {
      var direction = button.getAttribute('data-scroll-to');
      button.hidden = direction === 'top' ? scrollTop < 320 : nearBottom;
    });
  }
  window.addEventListener('scroll', updateScrollDock, { passive: true });
  window.addEventListener('resize', updateScrollDock, { passive: true });
  window.addEventListener('load', updateScrollDock);
  updateScrollDock();

  if (reducedMotion) {
    document.querySelectorAll('.footer-cta-video').forEach(function (video) { video.pause(); });
  }
}());
