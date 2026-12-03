<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('committees', 'Committees', 'Committee overview');
?>
<div class="stack" data-committee-page>
  <section class="hero">
    <div>
      <span class="eyebrow">People &amp; teams</span>
      <h1>Committee <span class="grad-brand">overview</span></h1>
      <p class="muted">Choose a committee to view its directory-visible members and activation status.</p>
    </div>
  </section>

  <section class="stats" aria-label="Committee roster overview">
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><div class="stat-label">Committees</div><div id="committee-total" class="stat-value">--</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><div><div class="stat-label">Members</div><div id="committee-members-total" class="stat-value">--</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span><div><div class="stat-label">Active accounts</div><div id="committee-active-total" class="stat-value">--</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-user-clock" aria-hidden="true"></i></span><div><div class="stat-label">Inactive accounts</div><div id="committee-pending-total" class="stat-value">--</div></div></article>
  </section>

  <section class="panel overflow-hidden">
    <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-sm font-semibold">Committee members</h2>
        <p class="mt-1 text-[11px] text-slate-500">The overview includes every directory-visible account in your access scope.</p>
      </div>
      <div class="grid w-full gap-3 sm:max-w-xl sm:grid-cols-2">
        <label class="period-control">Committee
          <select id="committee-filter" class="field" aria-label="Select a committee">
            <option value="">All committees</option>
          </select>
        </label>
        <label class="period-control">Search
          <input id="committee-search" class="field" type="search" placeholder="Search name, email, or role...">
        </label>
      </div>
    </div>
    <div id="committee-error" class="hidden mx-4 mt-4 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200" role="alert"></div>
    <div class="table-shell">
      <table>
        <thead><tr><th>Member</th><th>Committee</th><th>Role / position</th><th>Account</th></tr></thead>
        <tbody id="committee-member-rows"><tr><td class="empty-state" colspan="4">Loading committee members...</td></tr></tbody>
      </table>
    </div>
    <div id="committee-member-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading committee members...</div>
  </section>
</div>
<script src="executive-committees.js"></script>
<?php executive_dashboard_page_end(); ?>
