/**
 * Live date and time for the dashboard header.
 *
 * Every element carrying [data-local-clock] shows the visitor's local date and
 * time and refreshes once a second. The server renders the same format as a
 * fallback, so the header reads correctly even before this script runs.
 */
(function () {
  'use strict';

  const dateFormat = new Intl.DateTimeFormat('en-PH', {
    weekday: 'short',
    month: 'short',
    day: 'numeric',
    year: 'numeric'
  });
  const timeFormat = new Intl.DateTimeFormat('en-PH', {
    hour: 'numeric',
    minute: '2-digit',
    second: '2-digit',
    hour12: true
  });

  function render(target) {
    const now = new Date();
    target.textContent = `${dateFormat.format(now)} \u00b7 ${timeFormat.format(now)}`;
  }

  function mount() {
    const targets = document.querySelectorAll('[data-local-clock]');
    if (targets.length === 0) {
      return;
    }
    const tick = () => targets.forEach(render);
    tick();
    window.setInterval(tick, 1000);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', mount);
  } else {
    mount();
  }
})();
