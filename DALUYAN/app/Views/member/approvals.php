<?php
/**
 * Member approvals page — the duty entries this reviewer may decide.
 *
 * The queue comes from the same workspace payload every member page reads, so
 * the row scope is daluyan_scope_predicate(): an adviser or higher executive
 * decides council-wide, the Secretariat and CommAIRS decide the committees they
 * sit on, and a committee lead never sees an executive officer's entry.
 */
$this->extend('layouts/dashboard');
$this->section('content');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Duty review queue</span>
    <h1>Pending <span class="grad-brand">Approvals</span></h1>
    <p class="muted">Entries are in the officer's log already. Approving one makes it an official attendance record.</p>
  </div>
</section>

<section class="stats" aria-label="Attendance approval summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Awaiting Review</div><div id="approval-total" class="stat-value">--</div><div class="subtle">Pending duty entries</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><div class="stat-label">Committees in queue</div><div id="approval-committees" class="stat-value">--</div><div class="subtle">Represented in pending entries</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><div><div class="stat-label">Oldest submission</div><div id="approval-oldest" class="stat-value text-lg">--</div><div class="subtle">Awaiting review since</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div><h2 class="text-sm font-semibold">Pending Duty Entries</h2><p class="mt-1 text-[11px] text-slate-500">Confirm the officer, event, venue, and entry type before choosing a decision.</p></div>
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

<script>
(() => {
  const request = window.execDashboardRequest;
  const escapeHtml = window.execDashboardEscape;
  const formatDate = window.execDashboardDate;
  const dutyLabels = { check_in: 'Check-In', check_out: 'Check-Out', on_call: 'On Call' };

  const rowsBody = document.getElementById('approval-rows');
  const search = document.getElementById('approval-search');
  let pending = [];

  function setText(id, value) {
    const element = document.getElementById(id);
    if (element) element.textContent = value;
  }

  function render() {
    const query = search ? search.value.trim().toLowerCase() : '';
    const filtered = pending.filter(item =>
      [item.name, item.email, item.committee, item.event, item.venue, item.dutyAction].join(' ').toLowerCase().includes(query)
    );
    rowsBody.innerHTML = filtered.map(item => `<tr>
      <td><strong class="font-medium text-slate-100">${escapeHtml(item.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${escapeHtml(item.email)}</span></td>
      <td>${escapeHtml(item.committee)}</td>
      <td>${escapeHtml(item.event)}</td>
      <td>${escapeHtml(item.venue)}</td>
      <td><span class="status-tag">${escapeHtml(dutyLabels[item.dutyAction] || window.execDashboardStartCase(item.dutyAction))}</span></td>
      <td class="whitespace-nowrap">${formatDate(item.createdAt)}</td>
      <td><div class="flex flex-wrap gap-2">
        <button type="button" class="action-button is-warm" data-attendance-review="${Number(item.id)}" data-decision="approved"><i class="fa-solid fa-check" aria-hidden="true"></i>Approve</button>
        <button type="button" class="action-button" data-attendance-review="${Number(item.id)}" data-decision="rejected"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Reject</button>
      </div></td>
    </tr>`).join('') || `<tr><td class="empty-state" colspan="7">${pending.length ? 'No entries match this search.' : 'There are no attendance entries waiting for your approval.'}</td></tr>`;
    setText('approval-total', pending.length);
    setText('approval-committees', new Set(pending.map(item => item.committee)).size);
    setText('approval-oldest', pending.length ? formatDate(pending[0].createdAt) : '—');
    setText('approval-result-count', `Showing ${filtered.length} of ${pending.length} pending entries`);
  }

  async function load() {
    try {
      const { workspace } = await request('workspace');
      pending = workspace.attendanceApprovals || [];
      render();
    } catch (error) {
      rowsBody.innerHTML = `<tr><td class="empty-state" colspan="7">${escapeHtml(error.message || 'Unable to load pending entries.')}</td></tr>`;
    }
  }

  rowsBody.addEventListener('click', async event => {
    const button = event.target.closest('button[data-attendance-review]');
    if (!button) return;
    const decision = button.dataset.decision;
    const label = decision === 'approved' ? 'approve' : 'reject';
    if (!window.confirm(`Are you sure you want to ${label} this duty entry?`)) return;
    rowsBody.querySelectorAll('button[data-attendance-review]').forEach(actionButton => { actionButton.disabled = true; });
    try {
      // The log and the totals are re-read from the server, so the page reloads
      // once the decision is saved.
      await request('attendance-review', {
        method: 'POST',
        body: JSON.stringify({ id: Number(button.dataset.attendanceReview), decision })
      });
      window.execDashboardReload(`Duty entry ${decision}.`);
    } catch (error) {
      window.execDashboardShowStatus(error.message || 'Unable to save the decision.', true);
      rowsBody.querySelectorAll('button[data-attendance-review]').forEach(actionButton => { actionButton.disabled = false; });
    }
  });

  if (search) search.addEventListener('input', render);
  load();
})();
</script>
<?= $this->endSection() ?>
