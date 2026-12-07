<?php $this->extend('layouts/dashboard'); $this->section('content'); ?>

<?php $canManageEvents = daluyan_user_can($user, 'attendance.manage_events'); ?>

<div class="stack" data-attendance-page="events">
  <section class="hero">
    <div>
      <span class="eyebrow">Schedule &amp; activity</span>
      <h1>Manage <span class="grad-brand">Events</span></h1>
    </div>
    <div class="flex flex-wrap gap-2">
      <button id="create-event" type="button" class="action-button is-warm" disabled><i class="fa-solid fa-plus" aria-hidden="true"></i>Create event</button>
      <?php if ($canManageEvents): ?>
      <button id="import-events" type="button" class="action-button" disabled><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import events Excel</button>
      <?php endif ?>
    </div>
  </section>

  <div id="event-form-error" class="hidden rounded-xl border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs text-rose-200" role="alert"></div>

  <section class="panel overflow-hidden">
    <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div><h2 class="text-sm font-semibold">Events And Shifts</h2><p class="mt-1 text-[11px] text-slate-500">The Active event badge appears while today's start and end time are running; events without times stay active all day.</p></div>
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
        <div><span class="eyebrow">Event Schedule</span><h2 id="event-modal-title" class="mt-2 text-base font-semibold">Create Event</h2></div>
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
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="period-control">Starts
            <input id="event-start-time" class="field" type="time">
          </label>
          <label class="period-control">Ends
            <input id="event-end-time" class="field" type="time">
          </label>
          <p class="text-[10px] leading-relaxed text-slate-500 sm:col-span-2">Leave both blank for an all-day event. Members can only time in to an event while this window is running.</p>
        </div>
        <div id="event-modal-error" class="hidden rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200" role="alert"></div>
        <div class="flex justify-end gap-2">
          <button type="button" class="action-button" data-close-event-modal>Cancel</button>
          <button id="event-save" type="submit" class="action-button is-warm"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>Save event</button>
        </div>
      </form>
    </div>
  </div>

  <?php if ($canManageEvents): ?>
  <div id="event-import-modal" class="hidden fixed inset-0 z-[100] items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="event-import-title">
    <div class="panel event-modal-panel w-full max-w-xl overflow-hidden">
      <div class="panel-head flex items-center justify-between gap-4">
        <div><span class="eyebrow">Excel Data Import</span><h2 id="event-import-title" class="mt-2 text-base font-semibold">Import Events</h2></div>
        <button type="button" class="action-button" data-close-event-import aria-label="Close import form"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form id="event-import-form" class="grid gap-4 p-5">
        <p class="text-xs leading-relaxed text-slate-400">Choose an Excel workbook with a header row on its first worksheet. The file is parsed in your browser and every row is validated before any event is saved. A name that already exists in your event access scope has its date and venue updated, so a corrected file can be imported again.</p>
        <label class="period-control">Excel file
          <input id="event-import-file" class="field" type="file" accept=".xlsx,.xls" required>
        </label>
        <p class="text-[10px] leading-relaxed text-slate-500">Required columns: eventName, eventDate, venue. Optional: startTime, endTime as HH:MM (leave blank for an all-day event). Use YYYY-MM-DD for eventDate; real Excel dates are converted automatically. Up to 100 rows per file.</p>
        <div id="event-import-feedback" class="hidden rounded-lg border px-3 py-2 text-xs" role="status" aria-live="polite"></div>
        <div class="flex flex-wrap justify-end gap-2">
          <button id="event-import-template" type="button" class="action-button"><i class="fa-solid fa-download" aria-hidden="true"></i>Download template</button>
          <button type="button" class="action-button" data-close-event-import>Cancel</button>
          <button id="event-import-submit" type="submit" class="action-button is-warm"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import events</button>
        </div>
      </form>
    </div>
  </div>
  <?php endif; ?>
</div>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
<script src="<?= base_url('assets/js/executive-attendance.js') ?>"></script>

<?= $this->endSection() ?>
