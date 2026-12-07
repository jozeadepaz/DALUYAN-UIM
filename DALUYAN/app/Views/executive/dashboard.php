<?php $this->extend('layouts/dashboard'); ?>
<?php $this->section('content'); ?>
<?php
// Advisers and higher executives get the approver and decision timestamp in the
// latest activity panel, the only listing (besides the Archive) that keeps
// decided requests.
$roleKey = (string) ($user['role'] ?? '');
$showApprover = in_array($roleKey, ['adviser', 'higher_executive'], true);
// Both flags gate the import row and are reused below for the fund queue entry
// and the browser-side fund counters, so each rule is evaluated once.
$canImportMechanisms = daluyan_user_can($user, 'reports.view_all');
$canReviewFunds = daluyan_can_review_fund_requests($user);
?>
<section class="hero">
  <div>
    <span class="eyebrow">Council operations</span>
    <h1>Attendance <span class="grad-brand">Overview</span></h1>
  </div>
  <label class="period-control">Reporting period
    <select id="report-period" class="field" aria-label="Reporting period">
      <option value="7">Last 7 days</option>
      <option value="30">Last 30 days</option>
      <option value="90">Last 90 days</option>
    </select>
  </label>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head">
    <h2 class="text-sm font-semibold">Mechanism Tools</h2>
    <p class="mt-1 text-[11px] text-slate-500">File a form or import council records without leaving the dashboard.</p>
  </div>
  <div class="grid gap-3 px-4 pt-4 sm:grid-cols-2 xl:grid-cols-5">
    <button type="button" data-mechanism="dtn" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandCyan/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Request DTN</strong><span class="text-[10px] text-slate-500">Document tracking number</span></span>
    </button>
    <button type="button" data-duty-punch="check_in" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandOrange/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Time In</strong><span class="text-[10px] text-slate-500">Start a duty shift</span></span>
    </button>
    <button type="button" data-duty-punch="check_out" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandOrange/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Time Out</strong><span class="text-[10px] text-slate-500">Close the open shift</span></span>
    </button>
    <button type="button" data-mechanism="leave" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandAmber/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandAmber/10 text-brandAmber"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">File Leave</strong><span class="text-[10px] text-slate-500">Leave of absence</span></span>
    </button>
    <button type="button" data-mechanism="fund" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-emerald-400/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-emerald-400/10 text-emerald-300"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Submit Fund Request</strong><span class="text-[10px] text-slate-500">Resolution and e-signature</span></span>
    </button>
  </div>
  <?php if ($canImportMechanisms || $canReviewFunds): ?>
  <div class="flex flex-wrap gap-3 px-4 py-4">
    <?php if ($canImportMechanisms): ?>
    <button type="button" data-mechanism-import="dtn" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import DTN Excel</button>
    <button type="button" data-mechanism-import="duty" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import duty Excel</button>
    <button type="button" data-mechanism-import="leave" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import leave Excel</button>
    <?php endif ?>
    <?php if ($canReviewFunds): ?>
    <button type="button" data-mechanism-import="fund" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import fund Excel</button>
    <?php endif ?>
  </div>
  <?php endif ?>
</section>

<section class="stats" aria-label="Council activity summary">
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
    <div><div class="stat-label">Records logged</div><div id="stat-records" class="stat-value">--</div><div id="stat-period" class="subtle">Selected period</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
    <div><div class="stat-label">Officers with activity</div><div id="stat-officers" class="stat-value">--</div><div id="stat-officers-detail" class="subtle">Attendance, DTN, and leave</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
    <div><div class="stat-label">Duty hours</div><div class="stat-value"><span id="stat-hours">--</span><span class="ml-1 text-base text-slate-400">hrs</span></div><div id="stat-attendance" class="subtle">Attendance entries</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
    <div><div class="stat-label">Pending actions</div><div id="stat-pending" class="stat-value">--</div><div id="stat-pending-detail" class="subtle">Attendance and leave reviews</div></div>
  </article>
</section>

<section class="grid gap-5 xl:grid-cols-[1.4fr_.8fr]">
  <article class="panel overflow-hidden">
    <div class="panel-head flex items-center justify-between gap-3">
      <div><h2 class="text-sm font-semibold">Activity Trend</h2><p class="mt-1 text-[11px] text-slate-500">Records logged per day across attendance, DTN, and leave.</p></div>
      <span id="trend-period" class="rounded-full bg-brandCyan/10 px-3 py-1 text-[10px] text-brandCyan">Last 7 days</span>
    </div>
    <div id="activity-trend" class="px-5 pb-4 pt-5">
      <p class="empty-state">Loading activity trend...</p>
    </div>
  </article>

  <article class="panel overflow-hidden">
    <div class="panel-head flex items-center justify-between gap-3">
      <div><h2 class="text-sm font-semibold">Upcoming Events</h2><p class="mt-1 text-[11px] text-slate-500">Next schedules you can manage.</p></div>
      <a class="text-xs font-semibold text-brandCyan hover:text-white" href="<?= base_url('executive/events') ?>">Manage <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></a>
    </div>
    <div id="upcoming-events" class="divide-y divide-white/5">
      <p class="empty-state">Loading upcoming events...</p>
    </div>
  </article>
</section>

<section class="grid gap-5 xl:grid-cols-[1.4fr_.8fr]">
  <article class="panel overflow-hidden">
    <div class="panel-head flex items-center justify-between gap-3">
      <div><h2 class="text-sm font-semibold">Committee Participation</h2><p class="mt-1 text-[11px] text-slate-500">Records logged per committee in the selected period.</p></div>
      <span id="committee-period" class="rounded-full bg-brandCyan/10 px-3 py-1 text-[10px] text-brandCyan">Last 7 days</span>
    </div>
    <div id="committee-summary" class="divide-y divide-white/5">
      <p class="empty-state">Loading committee activity...</p>
    </div>
  </article>

  <article class="panel overflow-hidden">
    <div class="panel-head"><h2 class="text-sm font-semibold">Review Queue</h2><p class="mt-1 text-[11px] text-slate-500">Items requiring administrator attention.</p></div>
    <div class="space-y-2 p-4">
      <a href="<?= base_url('executive/dtn') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandCyan/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Document Tracking Number Requests</strong><span class="text-[10px] text-slate-500">Pending document requests</span></span></span>
        <span id="review-dtn-count" class="dashboard-sidebar-count">--</span>
      </a>
      <a href="<?= base_url('executive/attendance') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandOrange/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Attendance</strong><span class="text-[10px] text-slate-500">Open the event duty tracker</span></span></span>
        <span id="review-approval-count" class="dashboard-sidebar-count is-pending">--</span>
      </a>
      <a href="<?= base_url('executive/leave') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandAmber/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandAmber/10 text-brandAmber"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Leave Requests</strong><span class="text-[10px] text-slate-500">Pending leave review queue</span></span></span>
        <span id="review-leave-count" class="dashboard-sidebar-count is-pending">--</span>
      </a>
      <?php if ($canReviewFunds): ?>
      <a href="<?= base_url('executive/fund-requests') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandOrange/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Fund Requests</strong><span class="text-[10px] text-slate-500">CommFIMA review queue</span></span></span>
        <span id="review-fund-request-count" class="dashboard-sidebar-count is-pending">--</span>
      </a>
      <?php endif; ?>
      <a href="<?= base_url('executive/records') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandAmber/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandAmber/10 text-brandAmber"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Recent Records</strong><span class="text-[10px] text-slate-500">Attendance, DTN, and leave activity</span></span></span>
        <i class="fa-solid fa-arrow-right text-[10px] text-slate-500" aria-hidden="true"></i>
      </a>
      <a href="<?= base_url('executive/archive') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandCyan/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-box-archive" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Archive</strong><span class="text-[10px] text-slate-500">Every decided document</span></span></span>
        <i class="fa-solid fa-arrow-right text-[10px] text-slate-500" aria-hidden="true"></i>
      </a>
    </div>
  </article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex items-center justify-between gap-3">
    <div><h2 class="text-sm font-semibold">Latest Activity</h2><p class="mt-1 text-[11px] text-slate-500">A short preview across council records.</p></div>
    <a class="text-xs font-semibold text-brandCyan hover:text-white" href="<?= base_url('executive/records') ?>">View all records <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></a>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Type</th><th>Reference</th><th>Details</th><th>Committee</th><th>Status</th><?php if ($showApprover): ?><th>Approved by</th><?php endif; ?><th>Date</th></tr></thead>
      <tbody id="overview-records"><tr><td class="empty-state" colspan="<?= $showApprover ? 7 : 6 ?>">Loading recent activity...</td></tr></tbody>
    </table>
  </div>
</section>
<script>
  const reportPeriod = document.getElementById('report-period');
  const canReviewFunds = <?= $canReviewFunds ? 'true' : 'false' ?>;
  const showApprover = <?= $showApprover ? 'true' : 'false' ?>;
  const setCount = (id, value) => {
    const node = document.getElementById(id);
    if (node) node.textContent = value;
  };
  const committeeColors = {
    Executives: 'bg-emerald-400', CommAIRS: 'bg-brandCyan', CommCREL: 'bg-brandTeal',
    CommFIMA: 'bg-brandOrange', CommPROL: 'bg-brandAmber', CommCAP: 'bg-brandTeal',
    CommVIDTO: 'bg-brandCyan', CommAACE: 'bg-brandOrange', CommSSG: 'bg-brandAmber',
    CommDRRM: 'bg-rose-400', CommSDG: 'bg-emerald-400'
  };
  const committeeFallbackColors = ['bg-brandCyan', 'bg-brandOrange', 'bg-brandAmber', 'bg-emerald-400', 'bg-rose-400', 'bg-brandTeal'];

  const formatShortDate = value => {
    const [year, month, day] = String(value).split('-').map(Number);
    if (!year || !month || !day) return String(value);
    return new Date(year, month - 1, day).toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
  };

  function renderTrend(trend, recordsLogged) {
    const container = document.getElementById('activity-trend');
    const points = trend;
    if (points.length === 0 || recordsLogged === 0) {
      container.innerHTML = '<p class="empty-state">No records have been logged in this period.</p>';
      return;
    }
    const peak = Math.max(1, ...points.map(point => Number(point.total) || 0));
    const bars = points.map(point => {
      const total = Number(point.total) || 0;
      const height = total > 0 ? Math.max(8, Math.round(total / peak * 100)) : 2;
      const parts = [`${total} record${total === 1 ? '' : 's'}`];
      if (point.attendance) parts.push(`${point.attendance} attendance`);
      if (point.dtn) parts.push(`${point.dtn} DTN`);
      if (point.leave) parts.push(`${point.leave} leave`);
      const title = `${formatShortDate(point.date)}: ${parts.join(' · ')}`;
      return `<div class="group flex-1" title="${window.execDashboardEscape(title)}"><div class="flex h-28 items-end"><span class="block w-full rounded-t-sm ${total > 0 ? 'bg-brandCyan/70 group-hover:bg-brandCyan' : 'bg-white/5'}" style="height:${height}%"></span></div></div>`;
    }).join('');
    container.innerHTML = `<div class="flex items-end gap-[3px]">${bars}</div>
      <div class="mt-2 flex justify-between text-[10px] text-slate-500"><span>${window.execDashboardEscape(formatShortDate(points[0].date))}</span><span>${window.execDashboardEscape(formatShortDate(points[points.length - 1].date))}</span></div>`;
  }

  function renderUpcomingEvents(events) {
    const container = document.getElementById('upcoming-events');
    if (events.length === 0) {
      container.innerHTML = '<p class="empty-state">No upcoming events scheduled. Add one from the events page.</p>';
      return;
    }
    container.innerHTML = events.map(event => {
      const [year, month, day] = String(event.eventDate).split('-').map(Number);
      const date = new Date(year, (month || 1) - 1, day || 1);
      const monthLabel = date.toLocaleDateString(undefined, { month: 'short' });
      return `<div class="flex items-center gap-3 px-5 py-4">
        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-lg bg-brandCyan/10 text-brandCyan">
          <span class="text-[9px] uppercase tracking-wide">${window.execDashboardEscape(monthLabel)}</span>
          <span class="text-sm font-semibold leading-none">${date.getDate()}</span>
        </span>
        <div class="min-w-0">
          <strong class="block truncate text-xs font-medium">${window.execDashboardEscape(event.name)}</strong>
          <span class="text-[10px] text-slate-500">${window.execDashboardEscape(event.venue || 'Venue to be confirmed')} · ${event.assigned} assigned</span>
        </div>
      </div>`;
    }).join('');
  }

  async function loadOverview() {
    const days = Number(reportPeriod.value);
    const { stats } = await window.execDashboardRequest('dashboard', {}, `&days=${days}`);
    const attendanceApprovals = stats.attendanceApprovals.length;
    const pendingDtn = Number(stats.dtnRequests) || 0;
    const pendingLeaves = Number(stats.pendingLeaves) || 0;
    const pendingFunds = canReviewFunds ? Number(stats.pendingFundRequests ?? 0) : 0;
    setCount('sidebar-dtn-count', pendingDtn);
    setCount('sidebar-attendance-count', attendanceApprovals);
    setCount('sidebar-leave-count', pendingLeaves);
    setCount('review-dtn-count', pendingDtn);
    setCount('review-approval-count', attendanceApprovals);
    setCount('review-leave-count', pendingLeaves);
    if (canReviewFunds) {
      setCount('sidebar-fund-request-count', pendingFunds);
      setCount('review-fund-request-count', pendingFunds);
    }
    document.getElementById('stat-records').textContent = stats.recordsLogged ?? 0;
    document.getElementById('stat-officers').textContent = stats.officersWithActivity ?? 0;
    document.getElementById('stat-hours').textContent = Number(stats.dutyHours).toFixed(2);
    document.getElementById('stat-attendance').textContent = `${stats.periodAttendance ?? 0} attendance entries`;
    document.getElementById('stat-pending').textContent = pendingDtn + attendanceApprovals + pendingLeaves + pendingFunds;
    document.getElementById('stat-pending-detail').textContent = canReviewFunds
      ? `${pendingDtn} DTN · ${attendanceApprovals} attendance · ${pendingLeaves} leave · ${pendingFunds} fund`
      : `${pendingDtn} DTN · ${attendanceApprovals} attendance · ${pendingLeaves} leave`;
    document.getElementById('stat-period').textContent = `Last ${days} days`;
    document.getElementById('committee-period').textContent = `Last ${days} days`;
    document.getElementById('trend-period').textContent = `Last ${days} days`;

    renderTrend(stats.activityTrend || [], Number(stats.recordsLogged) || 0);
    renderUpcomingEvents(stats.upcomingEvents || []);

    const committeeEntries = (stats.byCommittee || []).slice(0, 8);
    const peakRecords = Math.max(1, ...committeeEntries.map(item => Number(item.records) || 0));
    const committeeRows = committeeEntries.map((item, index) => {
      const records = Number(item.records) || 0;
      const hours = Number(item.hours) || 0;
      const percent = records > 0 ? Math.max(4, Math.min(100, records / peakRecords * 100)) : 0;
      const color = committeeColors[item.committee] || committeeFallbackColors[index % committeeFallbackColors.length];
      const breakdown = [
        item.attendance ? `${item.attendance} attendance` : '',
        item.dtn ? `${item.dtn} DTN` : '',
        item.leave ? `${item.leave} leave` : ''
      ].filter(Boolean).join(' · ');
      return `<div class="grid gap-2 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
        <div>
          <div class="flex justify-between gap-4 text-xs"><span class="font-medium">${window.execDashboardEscape(item.name)}</span><span class="font-mono text-slate-400">${records} record${records === 1 ? '' : 's'}${hours > 0 ? ` · ${hours.toFixed(2)} hrs` : ''}</span></div>
          <div class="data-bar mt-2"><span class="${color}" style="width:${percent}%"></span></div>
          <p class="mt-1 text-[10px] text-slate-500">${window.execDashboardEscape(breakdown || 'No records yet')}</p>
        </div>
        <span class="text-[10px] text-slate-500">${item.officers} officer${item.officers === 1 ? '' : 's'}</span>
      </div>`;
    }).join('');
    document.getElementById('committee-summary').innerHTML = committeeRows || '<p class="empty-state">No committee activity in this period.</p>';

    const recentRows = stats.recentActivity.slice(0, 5).map(item => `<tr>
      <td>${window.execDashboardEscape(item.type)}</td>
      <td>${window.execDashboardEscape(item.subject)}</td>
      <td>${window.execDashboardEscape(item.detail)}</td>
      <td>${window.execDashboardEscape(item.committee || '—')}</td>
      <td><span class="status-tag">${window.execDashboardEscape(item.status.replaceAll('_', ' '))}</span></td>
      ${showApprover ? `<td class="whitespace-nowrap"><span class="block">${window.execDashboardEscape(item.reviewer || '—')}</span><span class="mt-1 block text-[10px] text-slate-500">${item.decidedAt ? window.execDashboardDate(item.decidedAt) : '—'}</span></td>` : ''}
      <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
    </tr>`).join('');
    document.getElementById('overview-records').innerHTML = recentRows || `<tr><td class="empty-state" colspan="${showApprover ? 7 : 6}">No activity has been recorded in this period.</td></tr>`;
    document.getElementById('dashboard-status').classList.add('hidden');
  }

  reportPeriod.addEventListener('change', () => loadOverview().catch(error => window.execDashboardShowStatus(error.message || 'Unable to load dashboard overview.')));
  loadOverview().catch(error => window.execDashboardShowStatus(error.message || 'Unable to load dashboard overview.'));
</script>
<?php $this->endSection(); ?>
