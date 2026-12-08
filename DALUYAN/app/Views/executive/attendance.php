<?php
$this->extend('layouts/dashboard');
$this->section('content');
// Duty Excel import rewrites register rows, so the shortcut only appears for
// reports.view_all holders.
$canImportMechanisms = daluyan_user_can($user, 'reports.view_all');
?>

<div class="stack" data-attendance-page="attendance">
  <section class="hero">
    <div>
      <span class="eyebrow">Duty logs</span>
      <h1>Attendance <span class="grad-brand">Records</span></h1>
    </div>
    <div class="flex flex-wrap gap-2">
      <button type="button" data-duty-punch="check_in" class="action-button is-warm"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>Time In</button>
      <button type="button" data-duty-punch="check_out" class="action-button"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Time Out</button>
      <?php if ($canImportMechanisms): ?>
      <button type="button" data-mechanism-import="duty" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import Duty Excel</button>
      <?php endif ?>
    </div>
  </section>

  <section class="stats" aria-label="Attendance summary">
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></span><div><div class="stat-label">Attendance entries</div><div id="attendance-total" class="stat-value">--</div><div class="subtle">Selected period and event</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><div><div class="stat-label">Active officers</div><div id="attendance-officers" class="stat-value">--</div><div class="subtle">With recorded activity</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><div><div class="stat-label">Duty hours</div><div class="stat-value"><span id="attendance-hours">--</span><span class="ml-1 text-base text-slate-400">hrs</span></div><div class="subtle">Recorded shifts</div></div></article>
  </section>

  <section class="panel overflow-hidden">
    <div class="panel-head flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
      <div><h2 class="text-sm font-semibold">Attendance Log</h2><p class="mt-1 text-[11px] text-slate-500">Latest 100 records within your access scope.</p></div>
      <div class="grid w-full gap-3 sm:grid-cols-2 lg:max-w-2xl">
        <label class="period-control">Event / shift
          <select id="attendance-event-filter" class="field" aria-label="Filter attendance by event"><option value="">All events</option></select>
        </label>
        <label class="period-control">Reporting period
          <select id="attendance-report-period" class="field" aria-label="Attendance reporting period">
            <option value="7">Last 7 days</option>
            <option value="30" selected>Last 30 days</option>
            <option value="90">Last 90 days</option>
            <option value="365">Last 365 days</option>
          </select>
        </label>
      </div>
    </div>
    <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <label class="w-full sm:max-w-sm"><span class="sr-only">Search attendance records</span><input id="attendance-search" class="field" type="search" placeholder="Search officer, committee, event..."></label>
      <button id="attendance-export" type="button" class="action-button is-warm" title="Export records matching the selected filters and search" disabled><i class="fa-solid fa-file-export" aria-hidden="true"></i>Export CSV</button>
    </div>
    <div class="table-shell">
      <table>
        <thead><tr><th>Officer</th><th>Committee / role</th><th>Event / shift</th><th>Venue</th><th>Time in</th><th>Time out</th><th>Status</th><th>Duty hours</th></tr></thead>
        <tbody id="attendance-rows"><tr><td class="empty-state" colspan="8">Loading attendance records...</td></tr></tbody>
      </table>
    </div>
    <div id="attendance-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading attendance records...</div>
  </section>
</div>
<script src="<?= base_url('assets/js/executive-attendance.js') ?>"></script>

<?= $this->endSection() ?>
