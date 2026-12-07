<?php
$this->extend('layouts/dashboard');
$this->section('content');
// Importing duty Excel is a register-wide write; keep the shortcut off the page
// for reviewers who do not hold reports.view_all.
$canImportMechanisms = daluyan_user_can($user, 'reports.view_all');
?>
<div class="stack" data-attendance-page="approvals">
  <section class="hero">
    <div>
      <span class="eyebrow">Duty review queue</span>
      <h1>Pending <span class="grad-brand">Approvals</span></h1>
    </div>
    <div class="flex flex-wrap gap-2">
      <button type="button" data-duty-punch="check_in" class="action-button is-warm"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>Time in</button>
      <button type="button" data-duty-punch="check_out" class="action-button"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Time out</button>
      <?php if ($canImportMechanisms): ?>
      <button type="button" data-mechanism-import="duty" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import duty Excel</button>
      <?php endif ?>
    </div>
  </section>

  <section class="stats" aria-label="Attendance approval summary">
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Awaiting review</div><div id="approval-total" class="stat-value">--</div><div class="subtle">Pending duty entries</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><div class="stat-label">Committees in queue</div><div id="approval-committees" class="stat-value">--</div><div class="subtle">Represented in pending entries</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><div><div class="stat-label">Oldest submission</div><div id="approval-oldest" class="stat-value text-lg">--</div><div class="subtle">Awaiting review since</div></div></article>
  </section>

  <section class="panel overflow-hidden">
    <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
      <div><h2 class="text-sm font-semibold">Pending Duty Entries</h2><p class="mt-1 text-[11px] text-slate-500">Confirm the officer, event, venue, and entry type before choosing a decision.</p></div>
      <div class="grid w-full gap-3 lg:max-w-sm">
        <label class="period-control">Event / shift
          <select id="attendance-event-filter" class="field" aria-label="Filter approvals by event"><option value="">All events</option></select>
        </label>
      </div>
    </div>
    <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div id="approval-feedback" class="hidden rounded-lg px-4 py-3 text-xs" role="status" aria-live="polite"></div>
      <label class="w-full sm:max-w-sm"><span class="sr-only">Search approvals</span><input id="approval-search" class="field" type="search" placeholder="Search officer, event, venue..."></label>
    </div>
    <div class="table-shell">
      <table>
        <thead><tr><th>Officer</th><th>Committee</th><th>Event / shift</th><th>Venue</th><th>Entry type</th><th>Submitted</th><th>Decision</th></tr></thead>
        <tbody id="approval-rows"><tr><td class="empty-state" colspan="7">Loading pending entries...</td></tr></tbody>
      </table>
    </div>
    <div id="approval-result-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading pending entries...</div>
  </section>
</div>
<script src="<?= base_url('assets/js/executive-attendance.js') ?>"></script>
<?php $this->endSection(); ?>
