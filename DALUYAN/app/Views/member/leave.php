<?php
/**
 * Member leave page — the leave of absence requests inside the signed-in
 * officer's access scope, plus the CommAIRS filing form.
 *
 * The scope comes from daluyan_leave_record_predicate(), so the list carries
 * the same rows as the review queue and the archive: an officer reads their own
 * leave, a committee head reads the co-heads and members of their own
 * committees without the executives' leave, and a reviewer also reads every
 * request they may decide.
 */
$this->extend('layouts/dashboard');
$this->section('content');
$canManageCommAirs = daluyan_user_has_assignment($user, 'CommAIRS');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Leave requests</span>
    <h1>Leave <span class="grad-brand">Of Absence</span></h1>
    <p class="muted">Requests inside your access scope, newest first. A filed leave is decided by the adviser or the committee reviewer.</p>
  </div>
  <button type="button" data-mechanism="leave" class="action-button is-warm"><i class="fa-solid fa-plus" aria-hidden="true"></i>File Leave Request</button>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head">
    <h2 class="text-sm font-semibold">Leave Requests</h2>
    <p class="mt-1 text-[11px] text-slate-500">Latest 100 requests within your access scope.</p>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Officer</th><th>Committee</th><th>Dates</th><th>Reason</th><th>Status</th><th>Submitted</th></tr></thead>
      <tbody id="leave-rows"><tr><td class="empty-state" colspan="6">Loading leave requests...</td></tr></tbody>
    </table>
  </div>
</section>

<?php if ($canManageCommAirs): ?>
<section class="panel overflow-hidden">
  <div class="panel-head">
    <h2 class="text-sm font-semibold">File Leave For A CommAIRS Officer</h2>
    <p class="mt-1 text-[11px] text-slate-500">CommAIRS files leave for the committee's active officers, including facilitating officers.</p>
  </div>
  <form id="leave-form" class="grid gap-3 px-4 pt-4 pb-4 sm:grid-cols-2">
    <label class="period-control">Officer<select class="field" name="email" required></select></label>
    <label class="period-control">Start date<input class="field" name="start" type="date" required></label>
    <label class="period-control">End date<input class="field" name="end" type="date" required></label>
    <label class="period-control sm:col-span-2">Reason<textarea class="field" name="reason" rows="3" required maxlength="2000"></textarea></label>
    <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
      <button class="action-button is-warm" type="submit">Submit Leave Request</button>
      <p id="leave-status" class="text-[11px] text-emerald-300" role="status"></p>
    </div>
  </form>
</section>
<?php endif ?>

<script>
(() => {
  const request = window.execDashboardRequest;
  const escapeHtml = window.execDashboardEscape;
  const formatDate = window.execDashboardDate;
  const startCase = window.execDashboardStartCase;
  const currentUserEmail = <?= json_encode((string) ($user['email'] ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

  const rowsBody = document.getElementById('leave-rows');
  const leaveForm = document.getElementById('leave-form');

  const statusBadge = value => {
    const status = String(value ?? '').toLowerCase();
    const variant = ['pending', 'submitted'].includes(status) ? ' is-pending'
      : ['complete', 'approved', 'released'].includes(status) ? ' is-complete'
      : status === 'rejected' ? ' is-rejected' : '';
    return `<span class="status-tag${variant}">${escapeHtml(startCase(status))}</span>`;
  };

  function fillOfficerPicker(officers) {
    const select = leaveForm?.querySelector('select[name="email"]');
    if (!select) return;
    const none = officers.length === 0;
    select.innerHTML = `<option value="">${none ? 'No active CommAIRS officers available' : 'Select a CommAIRS officer'}</option>${officers.map(member => `<option value="${escapeHtml(member.email)}">${escapeHtml(member.name)} — ${escapeHtml(member.position)}</option>`).join('')}`;
    select.disabled = none;
    leaveForm.querySelector('button[type="submit"]').disabled = none;
    // Filing for yourself is the common case, so start on the signed-in officer.
    const self = officers.find(member => String(member.email).toLowerCase() === String(currentUserEmail).toLowerCase());
    if (self) select.value = self.email;
  }

  function renderRows(rows) {
    if (!rows.length) {
      rowsBody.innerHTML = '<tr><td class="empty-state" colspan="6">No leave requests are available in your access scope.</td></tr>';
      return;
    }
    rowsBody.innerHTML = rows.map(item => `<tr>
      <td>${escapeHtml(item.name)}<br><span class="subtle">${escapeHtml(item.email)}</span></td>
      <td>${escapeHtml(item.committee)}</td>
      <td>${escapeHtml(item.startDate)} – ${escapeHtml(item.endDate)}</td>
      <td>${escapeHtml(item.reason)}</td>
      <td>${statusBadge(item.status)}</td>
      <td>${formatDate(item.createdAt)}</td>
    </tr>`).join('');
  }

  async function load() {
    try {
      const { workspace } = await request('workspace');
      renderRows(workspace.leaveRequests);
      fillOfficerPicker(workspace.commAirsMembers);
    } catch (error) {
      rowsBody.innerHTML = `<tr><td class="empty-state" colspan="6">${escapeHtml(error.message || 'Unable to load leave requests.')}</td></tr>`;
    }
  }

  if (leaveForm) {
    leaveForm.addEventListener('submit', async event => {
      event.preventDefault();
      const payload = Object.fromEntries(new FormData(leaveForm).entries());
      // CommAIRS files under its own committee, whatever the browser posts.
      payload.committee = 'CommAIRS';
      const message = document.getElementById('leave-status');
      try {
        await request('leave', { method: 'POST', body: JSON.stringify(payload) });
        window.execDashboardReload('Leave request submitted.');
      } catch (error) {
        message.textContent = error.message || 'Unable to submit leave request.';
      }
    });
  }

  load();
})();
</script>

<?= $this->endSection() ?>
