<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('tools', 'Mechanism tools', 'Council workflow toolkit');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Council workflows</span>
    <h1>Mechanism <span class="grad-brand">tools</span></h1>
    <p class="muted">Open a focused workspace for document tracking, event duty, leave requests, or attendance reports.</p>
  </div>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head"><h2 class="text-sm font-semibold">Workflow toolkit</h2><p class="mt-1 text-[11px] text-slate-500">Each tool opens in its own workspace and applies your account permissions.</p></div>
  <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-4">
    <article class="group rounded-2xl border border-white/10 bg-white/[.025] p-5 transition hover:-translate-y-1 hover:border-brandCyan/35 hover:bg-brandCyan/[.045]">
      <span class="grid h-11 w-11 place-items-center rounded-xl border border-brandCyan/20 bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span>
      <h3 class="mt-5 text-sm font-semibold">DTN request</h3>
      <p class="mt-2 min-h-12 text-[11px] leading-relaxed text-slate-400">Create a document tracking request or submit one for an eligible council account.</p>
      <div class="mt-5 flex flex-wrap gap-x-4 gap-y-2 text-[10px] font-semibold">
        <a href="mechanism-tools.html?tool=dtn" class="inline-flex items-center gap-2 text-brandCyan">Open document tracking <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        <a href="mechanism-tools.html?import=dtn" class="inline-flex items-center gap-2 text-slate-300 hover:text-white"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import Excel</a>
      </div>
    </article>
    <article class="group rounded-2xl border border-white/10 bg-white/[.025] p-5 transition hover:-translate-y-1 hover:border-brandOrange/35 hover:bg-brandOrange/[.045]">
      <span class="grid h-11 w-11 place-items-center rounded-xl border border-brandOrange/20 bg-brandOrange/10 text-brandOrange"><i class="fa-solid fa-user-clock" aria-hidden="true"></i></span>
      <h3 class="mt-5 text-sm font-semibold">Event duty tracker</h3>
      <p class="mt-2 min-h-12 text-[11px] leading-relaxed text-slate-400">Log event attendance, including check-in, check-out, and on-call duty entries.</p>
      <div class="mt-5 flex flex-wrap gap-x-4 gap-y-2 text-[10px] font-semibold">
        <a href="mechanism-tools.html?tool=duty" class="inline-flex items-center gap-2 text-brandOrange">Open duty tracker <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        <a href="mechanism-tools.html?import=duty" class="inline-flex items-center gap-2 text-slate-300 hover:text-white"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import Excel</a>
      </div>
    </article>
    <article class="group rounded-2xl border border-white/10 bg-white/[.025] p-5 transition hover:-translate-y-1 hover:border-brandAmber/35 hover:bg-brandAmber/[.045]">
      <span class="grid h-11 w-11 place-items-center rounded-xl border border-brandAmber/20 bg-brandAmber/10 text-brandAmber"><i class="fa-solid fa-file-signature" aria-hidden="true"></i></span>
      <h3 class="mt-5 text-sm font-semibold">Leave of absence</h3>
      <p class="mt-2 min-h-12 text-[11px] leading-relaxed text-slate-400">File an administrative leave request for yourself or an eligible assigned officer.</p>
      <div class="mt-5 flex flex-wrap gap-x-4 gap-y-2 text-[10px] font-semibold">
        <a href="mechanism-tools.html?tool=leave" class="inline-flex items-center gap-2 text-brandAmber">Open leave request <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
        <a href="mechanism-tools.html?import=leave" class="inline-flex items-center gap-2 text-slate-300 hover:text-white"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import Excel</a>
      </div>
    </article>
    <a href="executive-approvals.php" class="group rounded-2xl border border-white/10 bg-white/[.025] p-5 transition hover:-translate-y-1 hover:border-emerald-400/35 hover:bg-emerald-400/[.045]">
      <span class="grid h-11 w-11 place-items-center rounded-xl border border-emerald-400/20 bg-emerald-400/10 text-emerald-300"><i class="fa-solid fa-chart-pie" aria-hidden="true"></i></span>
      <h3 class="mt-5 text-sm font-semibold">Event duty report</h3>
      <p class="mt-2 min-h-12 text-[11px] leading-relaxed text-slate-400">Review weekly attendance activity and compliance in your reporting scope.</p>
      <span class="mt-5 inline-flex items-center gap-2 text-[10px] font-semibold text-emerald-300">Open event duty dashboard <i class="fa-solid fa-arrow-right transition-transform group-hover:translate-x-1" aria-hidden="true"></i></span>
    </a>
  </div>
</section>

<section class="grid gap-5 lg:grid-cols-[1.2fr_.8fr]">
  <article class="panel p-5 sm:p-6">
    <span class="eyebrow">Review workflow</span>
    <h2 class="mt-3 text-lg font-semibold">Submitted duty entries stay pending</h2>
    <p class="mt-2 max-w-2xl text-xs leading-relaxed text-slate-400">New attendance submissions do not become official attendance records until they are reviewed. Use the event duty tracker to confirm or reject entries and inspect event activity reports.</p>
    <a href="executive-approvals.php" class="action-button is-warm mt-5"><i class="fa-solid fa-user-clock" aria-hidden="true"></i>Go to event duty tracker</a>
  </article>
  <article class="panel p-5 sm:p-6">
    <span class="eyebrow">Access and scope</span>
    <h2 class="mt-3 text-lg font-semibold">Workflows respect account permissions</h2>
    <p class="mt-2 text-xs leading-relaxed text-slate-400">Available records and actions are restricted by your role and committee assignments. The service validates permissions when each tool is opened and when a request is submitted.</p>
    <a href="executive-records.php" class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-brandCyan hover:text-white">View recent records <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
  </article>
</section>
<script>
  window.execDashboardRequest('dashboard').then(({ stats }) => {
    document.getElementById('sidebar-dtn-count').textContent = stats.dtnRequests;
    document.getElementById('sidebar-attendance-count').textContent = stats.attendanceApprovals.length;
    document.getElementById('dashboard-status').classList.add('hidden');
  }).catch(error => window.execDashboardShowStatus(error.message || 'Unable to load dashboard counts.'));
</script>
<?php executive_dashboard_page_end(); ?>
