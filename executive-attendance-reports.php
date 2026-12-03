<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('reports', 'Attendance Reports & Export', 'Attendance reports');
?>
<div class="stack" data-attendance-page="reports">
  <section class="hero">
    <div>
      <span class="eyebrow">Data &amp; insights</span>
      <h1>Reports <span class="grad-brand">&amp; export</span></h1>
      <p class="muted">Attendance totals, committee participation, activity trends, and downloadable records.</p>
    </div>
    <div class="grid w-full gap-3 sm:grid-cols-2 sm:max-w-lg">
      <label class="period-control">Event / shift
        <select id="attendance-event-filter" class="field" aria-label="Filter report by event"><option value="">All events</option></select>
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
  </section>

  <section class="executive-attendance-report panel">
    <div class="stats" aria-label="Attendance report totals">
      <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-list-check" aria-hidden="true"></i></span><div><div class="stat-label">Attendance entries</div><div id="report-attendance-entries" class="stat-value">--</div></div></article>
      <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><div><div class="stat-label">Active officers</div><div id="report-active-officers" class="stat-value">--</div></div></article>
      <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><div><div class="stat-label">Duty hours</div><div class="stat-value"><span id="report-duty-hours">--</span><span class="ml-1 text-base text-slate-400">hrs</span></div></div></article>
      <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span><div><div class="stat-label">Completed shifts</div><div id="report-completed-entries" class="stat-value">--</div></div></article>
    </div>
    <div class="flex flex-wrap items-center gap-2" aria-label="Open and on-call attendance">
      <span id="report-open-entries" class="status-tag is-pending">Checked in: --</span>
      <span id="report-on-call-entries" class="status-tag">On call: --</span>
      <span id="report-period-label" class="text-[10px] text-slate-500"></span>
    </div>
    <div class="grid gap-5 xl:grid-cols-2">
      <article class="panel overflow-hidden">
        <div class="panel-head"><h2 class="text-xs font-semibold">Duty hours over time</h2><p id="report-chart-description" class="mt-1 text-[10px] text-slate-500">Recorded hours by day.</p></div>
        <div id="attendance-hours-chart" class="executive-attendance-chart" role="list" aria-label="Duty hours over time"><p class="empty-state">Loading attendance trend...</p></div>
      </article>
      <article class="panel overflow-hidden">
        <div class="panel-head"><h2 class="text-xs font-semibold">Committee participation</h2><p class="mt-1 text-[10px] text-slate-500">Entries, active officers, and duty hours.</p></div>
        <div id="attendance-committee-report" class="table-shell"><p class="empty-state">Loading committee report...</p></div>
      </article>
    </div>
    <article class="panel overflow-hidden">
      <div class="panel-head"><h2 class="text-xs font-semibold">Top events by duty hours</h2><p class="mt-1 text-[10px] text-slate-500">Highest activity in the selected reporting period.</p></div>
      <div id="attendance-event-report" class="table-shell"><p class="empty-state">Loading event report...</p></div>
    </article>
    <article class="panel overflow-hidden">
      <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div><h2 class="text-xs font-semibold">Export event attendance</h2><p class="mt-1 text-[10px] text-slate-500">Download up to 100 latest matching records as a CSV for Excel or Google Sheets.</p></div>
        <button id="attendance-export" type="button" class="action-button is-warm" disabled><i class="fa-solid fa-file-export" aria-hidden="true"></i>Download CSV report</button>
      </div>
      <div class="panel-head">
        <label class="block w-full sm:max-w-sm"><span class="sr-only">Search report records</span><input id="attendance-search" class="field" type="search" placeholder="Filter export by officer, event, or committee..."></label>
        <p id="attendance-count" class="mt-2 text-[10px] text-slate-500">Loading export records...</p>
      </div>
    </article>
  </section>
</div>
<script src="executive-attendance.js"></script>
<?php executive_dashboard_page_end(); ?>
