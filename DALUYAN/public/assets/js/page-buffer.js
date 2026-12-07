/**
 * Delayed loading buffer.
 *
 * A page or data load that finishes quickly should never flash an overlay, so
 * nothing is drawn until the wait passes the delay below. The buffer covers
 * three cases:
 *
 *   - a link click or GET form submit that the browser takes too long to
 *     replace,
 *   - any request made through window.execDashboardRequest (the dashboards
 *     call it for their initial data),
 *   - any page script that calls daluyanBuffer.start() / stop() itself.
 *
 * The script is loaded in <head>, so page scripts can rely on the API even
 * though the overlay markup is only created when it is first needed.
 */
(function () {
  'use strict';

  const DELAY = 600;
  const FADE  = 180;
  // A click that looks like a navigation can stay on the same page (a download
  // response, for example), so a visible buffer gives up after this long.
  const MAX   = 15000;

  let pending     = 0;
  let revealTimer = null;
  let hideTimer   = null;
  let maxTimer    = null;
  let overlay     = null;

  function overlayElement() {
    if (overlay) {
      return overlay;
    }
    const panel   = document.createElement('div');
    const spinner = document.createElement('span');
    const label   = document.createElement('p');
    overlay = document.createElement('div');
    overlay.className = 'page-buffer';
    overlay.id = 'page-buffer';
    overlay.hidden = true;
    panel.className = 'page-buffer-panel';
    panel.setAttribute('role', 'status');
    panel.setAttribute('aria-live', 'polite');
    spinner.className = 'page-buffer-spinner';
    spinner.setAttribute('aria-hidden', 'true');
    label.className = 'page-buffer-label';
    label.textContent = 'Loading\u2026';
    panel.appendChild(spinner);
    panel.appendChild(label);
    overlay.appendChild(panel);
    (document.body || document.documentElement).appendChild(overlay);
    return overlay;
  }

  function labelElement() {
    return overlayElement().querySelector('.page-buffer-label');
  }

  function reveal(label) {
    const element = overlayElement();
    if (label) {
      labelElement().textContent = label;
    }
    clearTimeout(hideTimer);
    hideTimer = null;
    if (!element.hidden) {
      return;
    }
    element.hidden = false;
    void element.offsetWidth;
    element.classList.add('is-visible');
    document.documentElement.setAttribute('aria-busy', 'true');
    clearTimeout(maxTimer);
    maxTimer = window.setTimeout(function () {
      maxTimer = null;
      pending = 0;
      conceal();
    }, MAX);
  }

  function conceal() {
    clearTimeout(maxTimer);
    maxTimer = null;
    if (!overlay || overlay.hidden) {
      return;
    }
    overlay.classList.remove('is-visible');
    document.documentElement.removeAttribute('aria-busy');
    hideTimer = window.setTimeout(function () {
      hideTimer = null;
      if (overlay && !overlay.classList.contains('is-visible')) {
        overlay.hidden = true;
      }
    }, FADE);
  }

  function start(label) {
    pending += 1;
    if (pending > 1) {
      return;
    }
    clearTimeout(revealTimer);
    revealTimer = window.setTimeout(function () {
      revealTimer = null;
      reveal(label || 'Loading\u2026');
    }, DELAY);
  }

  function stop() {
    pending = Math.max(0, pending - 1);
    if (pending > 0) {
      return;
    }
    clearTimeout(revealTimer);
    revealTimer = null;
    conceal();
  }

  function reset() {
    pending = 0;
    clearTimeout(revealTimer);
    clearTimeout(hideTimer);
    clearTimeout(maxTimer);
    revealTimer = null;
    hideTimer = null;
    maxTimer = null;
    if (overlay) {
      overlay.classList.remove('is-visible');
      overlay.hidden = true;
    }
    document.documentElement.removeAttribute('aria-busy');
  }

  window.daluyanBuffer = { start: start, stop: stop, reset: reset };

  function navigableLink(target) {
    const link = target instanceof Element ? target.closest('a[href]') : null;
    if (!link || link.hasAttribute('download') || link.dataset.noBuffer !== undefined) {
      return null;
    }
    if (link.target && link.target !== '_self') {
      return null;
    }
    const raw = (link.getAttribute('href') || '').trim();
    if (raw === '' || raw.charAt(0) === '#' || /^javascript:/i.test(raw)) {
      return null;
    }
    let url;
    try {
      url = new URL(link.href, window.location.href);
    } catch (error) {
      return null;
    }
    if ((url.protocol !== 'http:' && url.protocol !== 'https:') || url.origin !== window.location.origin) {
      return null;
    }
    // A jump inside the current document does not load anything.
    if (url.pathname === window.location.pathname && url.search === window.location.search) {
      return null;
    }
    return link;
  }

  document.addEventListener('click', function (event) {
    if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
      return;
    }
    const link = navigableLink(event.target);
    if (link) {
      start(link.dataset.buffer || 'Loading\u2026');
    }
  });

  document.addEventListener('submit', function (event) {
    const form = event.target;
    if (event.defaultPrevented || !(form instanceof HTMLFormElement) || form.dataset.noBuffer !== undefined) {
      return;
    }
    // Only the forms this browser navigates on its own: POST forms are either
    // real submissions to a server action or handled by the page scripts.
    if ((form.getAttribute('target') || '_self') !== '_self') {
      return;
    }
    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'get') {
      return;
    }
    start(form.dataset.buffer || 'Loading\u2026');
  });

  // A restored page (back/forward cache) is already rendered, so any buffer
  // left from the previous navigation is stale. Only the restored case resets:
  // the first pageshow arrives just after load, while a page script may have
  // already started waiting for its data.
  window.addEventListener('pageshow', function (event) {
    if (event.persisted) {
      reset();
    }
  });
  window.addEventListener('pagehide', function () {
    clearTimeout(revealTimer);
    revealTimer = null;
  });
})();
