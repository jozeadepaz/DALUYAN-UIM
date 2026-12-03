<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('events', 'Events', 'Event attendance');
?>
<div class="stack" data-attendance-page="events">
  <section class="hero">
    <div>
      <span class="eyebrow">Schedule &amp; activity</span>
      <h1>Manage <span class="grad-brand">events</span></h1>
      <p class="muted">Create event schedules and review attendance.</p>
    </div>
    <button id="create-event" type="button" class="action-button is-warm" disabled><i class="fa-solid fa-plus" aria-hidden="true"></i>Create event</button>
  </section>

  <div id="event-form-error" class="hidden rounded-xl border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs text-rose-200" role="alert"></div>

  <section class="panel overflow-hidden">
    <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div><h2 class="text-sm font-semibold">Events and shifts</h2><p class="mt-1 text-[11px] text-slate-500">The Active event badge appears for events scheduled for today.</p></div>
      <label class="w-full sm:max-w-sm"><span class="sr-only">Search events</span><input id="event-search" class="field" type="search" placeholder="Search event or venue..."></label>
    </div>
    <div id="event-grid" class="attendance-card-grid p-4">
      <p class="empty-state">Loading events...</p>
    </div>
    <div id="event-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading events...</div>
  </section>

  <div id="event-modal" class="hidden fixed inset-0 z-[100] items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="event-modal-title">
    <div class="panel event-modal-panel w-full max-w-xl overflow-hidden">
      <div class="panel-head flex items-center justify-between gap-4">
        <div><span class="eyebrow">Event schedule</span><h2 id="event-modal-title" class="mt-2 text-base font-semibold">Create event</h2></div>
        <button type="button" class="action-button" data-close-event-modal aria-label="Close event form"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form id="event-form" class="grid gap-4 p-5">
        <input id="event-id" type="hidden">
        <label class="period-control">Event name
          <input id="event-name" class="field" type="text" maxlength="200" required>
          <span class="text-[10px] text-slate-500">Event names must be unique.</span>
        </label>
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="period-control">Event date
            <input id="event-date" class="field" type="date" required>
          </label>
          <label class="period-control">Venue
            <input id="event-venue" class="field" type="text" maxlength="200" required>
          </label>
        </div>
        <div id="event-modal-error" class="hidden rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200" role="alert"></div>
        <div class="flex justify-end gap-2">
          <button type="button" class="action-button" data-close-event-modal>Cancel</button>
          <button id="event-save" type="submit" class="action-button is-warm"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>Save event</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script src="executive-attendance.js"></script>
<?php executive_dashboard_page_end(); ?>
