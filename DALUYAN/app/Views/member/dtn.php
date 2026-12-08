<?php
/**
 * Member DTN page — the document tracking requests inside the signed-in
 * officer's access scope.
 *
 * The scope comes from daluyan_dtn_record_predicate(), so the list shows the
 * same rows as the review queue and the archive: an officer reads their own
 * requests, CommAIRS reads the council, a committee head reads the co-heads and
 * members of their own committees, and a DTN reviewer reads every request the
 * queue hands them.
 */
$this->extend('layouts/dashboard');
$this->section('content');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Document tracking</span>
    <h1>DTN <span class="grad-brand">Requests</span></h1>
    <p class="muted">Requests inside your access scope, newest first. Released documents download from the approval column.</p>
  </div>
  <button type="button" data-mechanism="dtn" class="action-button is-warm"><i class="fa-solid fa-plus" aria-hidden="true"></i>Request DTN</button>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head">
    <h2 class="text-sm font-semibold">Document Tracking Numbers</h2>
    <p class="mt-1 text-[11px] text-slate-500">A released request carries its tracking number beside the request code.</p>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Request / DTN</th><th>Document</th><th>Requestor</th><th>Classification</th><th>Status</th><th>Approval</th><th>Submitted</th></tr></thead>
      <tbody id="dtn-rows"><tr><td class="empty-state" colspan="7">Loading requests...</td></tr></tbody>
    </table>
  </div>
</section>

<script>
(() => {
  const request = window.execDashboardRequest;
  const escapeHtml = window.execDashboardEscape;
  const formatDate = window.execDashboardDate;
  const startCase = window.execDashboardStartCase;
  const rowsBody = document.getElementById('dtn-rows');

  const statusBadge = value => {
    const status = String(value ?? '').toLowerCase();
    const variant = ['pending', 'submitted'].includes(status) ? ' is-pending'
      : ['complete', 'approved', 'released'].includes(status) ? ' is-complete'
      : status === 'rejected' ? ' is-rejected' : '';
    return `<span class="status-tag${variant}">${escapeHtml(startCase(status))}</span>`;
  };

  function renderRows(rows) {
    if (!rows.length) {
      rowsBody.innerHTML = '<tr><td class="empty-state" colspan="7">No DTN requests are available in your access scope.</td></tr>';
      return;
    }
    rowsBody.innerHTML = rows.map(item => {
      // A release may carry several documents, so the cell lists every
      // attachment and each one downloads through its own file id.
      const approvals = Array.isArray(item.approvalFiles) ? item.approvalFiles : [];
      const approvalCell = approvals.length
        ? `<div class="grid gap-1">${approvals.map(file => `<a class="inline-flex items-center gap-1 text-xs text-brandCyan hover:text-white" href="dtn-approval/${Number(file.id)}" download><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i>${escapeHtml(file.name)}</a>`).join('')}</div>`
        : '<span class="subtle">—</span>';
      return `<tr>
        <td>${escapeHtml(item.code)}${item.assignedDtn ? `<br><strong class="font-mono text-emerald-300">${escapeHtml(item.assignedDtn)}</strong>` : ''}</td>
        <td>${escapeHtml(item.documentType)}<br><span class="subtle">${escapeHtml(item.projectTitle)}</span></td>
        <td>${escapeHtml(item.requestorName)}<br><span class="subtle">${escapeHtml(item.requesterEmail)}</span></td>
        <td>${escapeHtml(item.classification)}${item.position ? `<br><span class="subtle">${escapeHtml(item.position)}</span>` : ''}</td>
        <td>${statusBadge(item.status)}</td>
        <td>${approvalCell}</td>
        <td>${formatDate(item.createdAt)}</td>
      </tr>`;
    }).join('');
  }

  // The register lists every request in scope, so the whole workspace payload is
  // read once and only the DTN rows are drawn here.
  async function load() {
    try {
      const { workspace } = await request('workspace');
      renderRows(workspace.dtnRequests);
    } catch (error) {
      rowsBody.innerHTML = `<tr><td class="empty-state" colspan="7">${escapeHtml(error.message || 'Unable to load DTN requests.')}</td></tr>`;
    }
  }

  load();
})();
</script>

<?= $this->endSection() ?>
