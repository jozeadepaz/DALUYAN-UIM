<?php
/**
 * Member overview — the landing tab of the member workspace.
 *
 * Expected from Dashboard::index(): $user, $csrfToken, $activePage, $title,
 * $headerTitle, $safeRole. The layout draws the shell and the sidebar; the
 * totals below come from the same workspace payload the executive overview
 * reads, narrowed by daluyan_scope_predicate().
 */
$this->extend('layouts/dashboard');
$this->section('content');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Council operations</span>
    <h1>My <span class="grad-brand">Dashboard</span></h1>
    <div class="mt-2"><span id="role-scope" class="status-tag">Loading access scope</span></div>
  </div>
  <label class="period-control">Reporting period
    <select id="report-period" class="field" aria-label="Reporting period">
      <option value="7">Last 7 days</option>
      <option value="30" selected>Last 30 days</option>
      <option value="90">Last 90 days</option>
    </select>
  </label>
</section>

<section class="stats" aria-label="Attendance summary">
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-chart-line" aria-hidden="true"></i></span>
    <div><div class="stat-label">Attendance entries</div><div id="attendance-count" class="stat-value">--</div><div id="attendance-pending" class="subtle">Inside your access scope</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span>
    <div><div class="stat-label">Completed duty hours</div><div class="stat-value"><span id="attendance-hours">--</span><span class="ml-1 text-base text-slate-400">hrs</span></div><div class="subtle">Recorded shifts</div></div>
  </article>
  <article class="stat panel">
    <span class="stat-icon"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span>
    <div><div class="stat-label">DTN requests in view</div><div id="dtn-count" class="stat-value">--</div><div class="subtle">Tracking numbers you may read</div></div>
  </article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head">
    <h2 class="text-sm font-semibold">Mechanism Tools</h2>
    <p class="mt-1 text-[11px] text-slate-500">File a form here instead of leaving the dashboard.</p>
  </div>
  <div class="grid gap-3 px-4 pt-4 pb-4 sm:grid-cols-2 xl:grid-cols-4">
    <button type="button" data-mechanism="dtn" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandCyan/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Request DTN</strong><span class="text-[10px] text-slate-500">Document tracking number</span></span>
    </button>
    <a href="<?= base_url('my-dashboard/attendance') ?>" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandOrange/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-user-clock" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Log Attendance</strong><span class="text-[10px] text-slate-500">Duty clock and log</span></span>
    </a>
    <button type="button" data-mechanism="leave" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-brandAmber/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-brandAmber/10 text-brandAmber"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">File Leave</strong><span class="text-[10px] text-slate-500">Leave of absence</span></span>
    </button>
    <button type="button" data-mechanism="fund" class="flex items-center gap-3 rounded-xl border border-white/5 bg-white/[.025] p-4 text-left transition hover:border-emerald-400/25 hover:bg-white/[.05]">
      <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-emerald-400/10 text-emerald-300"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i></span>
      <span class="min-w-0"><strong class="block text-xs font-medium">Submit Fund Request</strong><span class="text-[10px] text-slate-500">Resolution and e-signature</span></span>
    </button>
  </div>
</section>

<script>
(() => {
  const request = window.execDashboardRequest;
  const period = document.getElementById('report-period');
  const scopeChip = document.getElementById('role-scope');

  // The chip names what the totals below cover: the council, the committees a
  // lead answers for, or the signed-in officer's own records.
  const scopeText = scope => scope.attendance === 'all' ? 'Adviser · all records'
    : scope.attendance === 'committee' ? `${scope.committees.join(', ')} · committee records`
    : 'Personal records';

  async function load() {
    try {
      const { workspace } = await request('workspace', {}, `&days=${Number(period.value)}`);
      document.getElementById('attendance-count').textContent = workspace.attendanceSummary.entries;
      document.getElementById('attendance-hours').textContent = Number(workspace.attendanceSummary.hours).toFixed(2);
      document.getElementById('dtn-count').textContent = workspace.dtnRequests.length;
      // Only approved entries are counted above, so the note names the ones the
      // log already shows but a reviewer has not decided yet.
      const pendingEntries = Number(workspace.attendanceSummary.pending || 0);
      document.getElementById('attendance-pending').textContent = pendingEntries === 1
        ? '1 entry awaiting approval'
        : `${pendingEntries} entries awaiting approval`;
      scopeChip.textContent = scopeText(workspace.scope);
    } catch (error) {
      window.execDashboardShowStatus(error.message || 'Unable to load your dashboard.');
      for (const id of ['attendance-count', 'attendance-hours', 'dtn-count']) {
        document.getElementById(id).textContent = '—';
      }
      document.getElementById('attendance-pending').textContent = 'Approval state unavailable';
    }
  }

  period.addEventListener('change', load);
  load();
})();
</script>

<?= $this->endSection() ?>
