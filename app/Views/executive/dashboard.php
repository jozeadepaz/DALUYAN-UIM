<?php $this->extend('layouts/dashboard'); ?>
<?php $this->section('content'); ?>
<section class="hero">
  <div>
    <span class="eyebrow">Council operations</span>
    <h1>Attendance <span class="grad-brand">overview</span></h1>
    <p class="muted">A snapshot of council activity, outstanding reviews, and committee participation.</p>
  </div>
  <label class="period-control">Reporting period
    <select id="report-period" class="field" aria-label="Reporting period">
      <option value="7">Last 7 days</option>
      <option value="30">Last 30 days</option>
      <option value="90">Last 90 days</option>
    </select>
  </label>
</section>

<section class="stats" aria-label="Council activity summary">
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
    <div><div class="stat-label">Attendance entries</div><div id="stat-attendance" class="stat-value">--</div><div id="stat-period" class="subtle">Selected period</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span>
    <div><div class="stat-label">Active officers</div><div id="stat-officers" class="stat-value">--</div><div class="subtle">With recorded activity</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
    <div><div class="stat-label">Duty hours</div><div class="stat-value"><span id="stat-hours">--</span><span class="ml-1 text-base text-slate-400">hrs</span></div><div class="subtle">Completed shifts</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-bell" aria-hidden="true"></i></span>
    <div><div class="stat-label">Pending actions</div><div id="stat-pending" class="stat-value">--</div><div id="stat-pending-detail" class="subtle">Attendance and leave reviews</div></div>
  </article>
</section>

<section class="grid gap-5 xl:grid-cols-[1.4fr_.8fr]">
  <article class="panel overflow-hidden">
    <div class="panel-head flex items-center justify-between gap-3">
      <div><h2 class="text-sm font-semibold">Committee participation</h2><p class="mt-1 text-[11px] text-slate-500">Share of recorded duty hours in the selected period.</p></div>
      <span id="committee-period" class="rounded-full bg-brandCyan/10 px-3 py-1 text-[10px] text-brandCyan">Last 7 days</span>
    </div>
    <div id="committee-summary" class="divide-y divide-white/5">
      <p class="empty-state">Loading committee activity...</p>
    </div>
  </article>

  <article class="panel overflow-hidden">
    <div class="panel-head"><h2 class="text-sm font-semibold">Review queue</h2><p class="mt-1 text-[11px] text-slate-500">Items requiring administrator attention.</p></div>
    <div class="space-y-2 p-4">
      <a href="<?= base_url('executive/dtn') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandCyan/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">DTN requests</strong><span class="text-[10px] text-slate-500">All submitted document requests</span></span></span>
        <span id="review-dtn-count" class="dashboard-sidebar-count">--</span>
      </a>
      <a href="<?= base_url('executive/attendance') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandOrange/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-clipboard-user" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Attendance</strong><span class="text-[10px] text-slate-500">Open the event duty tracker</span></span></span>
        <span id="review-approval-count" class="dashboard-sidebar-count is-pending">--</span>
      </a>
      <a href="<?= base_url('executive/records') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandAmber/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandAmber/10 text-brandAmber"><i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Recent records</strong><span class="text-[10px] text-slate-500">Attendance, DTN, and leave activity</span></span></span>
        <i class="fa-solid fa-arrow-right text-[10px] text-slate-500" aria-hidden="true"></i>
      </a>
      <a href="<?= base_url('executive/fund-requests') ?>" class="flex items-center justify-between gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 transition hover:border-brandOrange/25 hover:bg-white/[.05]">
        <span class="flex items-center gap-3"><span class="grid h-9 w-9 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i></span><span><strong class="block text-xs font-medium">Fund requests</strong><span class="text-[10px] text-slate-500">CommFIMA review queue</span></span></span>
        <span id="review-fund-request-count" class="dashboard-sidebar-count is-pending">--</span>
      </a>
    </div>
  </article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex items-center justify-between gap-3">
    <div><h2 class="text-sm font-semibold">Latest activity</h2><p class="mt-1 text-[11px] text-slate-500">A short preview across council records.</p></div>
    <a class="text-xs font-semibold text-brandCyan hover:text-white" href="<?= base_url('executive/records') ?>">View all records <i class="fa-solid fa-arrow-right ml-1" aria-hidden="true"></i></a>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Type</th><th>Reference</th><th>Details</th><th>Committee</th><th>Status</th><th>Date</th></tr></thead>
      <tbody id="overview-records"><tr><td class="empty-state" colspan="6">Loading recent activity...</td></tr></tbody>
    </table>
  </div>
</section>
<script>
  const reportPeriod = document.getElementById('report-period');
  const committeeColors = {
    CommAIRS: 'bg-brandCyan', CommCREL: 'bg-brandTeal', CommFIMA: 'bg-brandOrange',
    CommPROL: 'bg-brandAmber', Executives: 'bg-emerald-400'
  };

  async function loadOverview() {
    const days = Number(reportPeriod.value);
    const { stats } = await window.execDashboardRequest('dashboard', {}, `&days=${days}`);
    const attendanceApprovals = stats.attendanceApprovals.length;
    document.getElementById('sidebar-dtn-count').textContent = stats.dtnRequests;
    document.getElementById('sidebar-attendance-count').textContent = attendanceApprovals;
    document.getElementById('review-dtn-count').textContent = stats.dtnRequests;
    document.getElementById('review-approval-count').textContent = attendanceApprovals;
    document.getElementById('sidebar-fund-request-count').textContent = stats.pendingFundRequests ?? 0;
    document.getElementById('review-fund-request-count').textContent = stats.pendingFundRequests ?? 0;
    document.getElementById('stat-attendance').textContent = stats.attendanceEntries;
    document.getElementById('stat-officers').textContent = stats.activeOfficers;
    document.getElementById('stat-hours').textContent = Number(stats.dutyHours).toFixed(2);
    document.getElementById('stat-pending').textContent = attendanceApprovals + stats.pendingLeaves + (stats.pendingFundRequests ?? 0);
    document.getElementById('stat-pending-detail').textContent = `${attendanceApprovals} attendance · ${stats.pendingLeaves} leave · ${stats.pendingFundRequests ?? 0} fund`;
    document.getElementById('stat-period').textContent = `Last ${days} days`;
    document.getElementById('committee-period').textContent = `Last ${days} days`;

    const totalHours = Number(stats.dutyHours);
    const committeeRows = stats.byCommittee.map(item => {
      const hours = Number(item.hours);
      const percent = totalHours > 0 ? Math.min(100, hours / totalHours * 100) : 0;
      const color = committeeColors[item.committee] || 'bg-brandCyan';
      return `<div class="grid gap-2 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
        <div><div class="flex justify-between gap-4 text-xs"><span class="font-medium">${window.execDashboardEscape(item.committee)}</span><span class="font-mono text-slate-400">${hours.toFixed(2)} hrs · ${item.officers} officers</span></div>
        <div class="data-bar mt-2"><span class="${color}" style="width:${percent}%"></span></div></div>
        <span class="text-[10px] text-slate-500">${item.entries} entries</span>
      </div>`;
    }).join('');
    document.getElementById('committee-summary').innerHTML = committeeRows || '<p class="empty-state">No committee attendance in this period.</p>';

    const recentRows = stats.recentActivity.slice(0, 5).map(item => `<tr>
      <td>${window.execDashboardEscape(item.type)}</td>
      <td>${window.execDashboardEscape(item.subject)}</td>
      <td>${window.execDashboardEscape(item.detail)}</td>
      <td>${window.execDashboardEscape(item.committee || '—')}</td>
      <td><span class="status-tag">${window.execDashboardEscape(item.status.replaceAll('_', ' '))}</span></td>
      <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
    </tr>`).join('');
    document.getElementById('overview-records').innerHTML = recentRows || '<tr><td class="empty-state" colspan="6">No activity has been recorded in this period.</td></tr>';
    document.getElementById('dashboard-status').classList.add('hidden');
  }

  reportPeriod.addEventListener('change', () => loadOverview().catch(error => window.execDashboardShowStatus(error.message || 'Unable to load dashboard overview.')));
  loadOverview().catch(error => window.execDashboardShowStatus(error.message || 'Unable to load dashboard overview.'));
</script>
<?php $this->endSection(); ?>
