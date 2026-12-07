<?php $this->extend('layouts/dashboard'); ?>
<?php $this->section('content'); ?>
<?php
$documentTypes = daluyan_dtn_document_types();
// Importing DTN Excel writes into every committee's queue, so the shortcut
// stays off the page for reviewers who do not hold reports.view_all.
$canImportMechanisms = daluyan_user_can($user, 'reports.view_all');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Document tracking</span>
    <h1>Document Tracking Number <span class="grad-brand">Requests</span></h1>
  </div>
  <div class="flex flex-wrap gap-2">
    <button type="button" data-mechanism="dtn" class="action-button is-warm"><i class="fa-solid fa-plus" aria-hidden="true"></i>Request DTN</button>
    <?php if ($canImportMechanisms): ?>
    <button type="button" data-mechanism-import="dtn" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import DTN Excel</button>
    <?php endif ?>
  </div>
</section>

<section class="stats" aria-label="DTN request summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span><div><div class="stat-label">Pending review</div><div id="dtn-pending" class="stat-value">--</div><div class="subtle">Awaiting Secretariat action</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Oldest wait</div><div id="dtn-oldest" class="stat-value">--</div><div class="subtle">Longest pending request</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span><div><div class="stat-label">Released to date</div><div id="dtn-released" class="stat-value">--</div><div class="subtle">Filed in the Archive</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div><h2 class="text-sm font-semibold">Pending Review Queue</h2><p class="mt-1 text-[11px] text-slate-500">Released and rejected requests move to the Archive. Review within 24 hours. Remarks are visible to the requestor. Rejections require a reason.</p></div>
    <div class="grid w-full gap-2 sm:grid-cols-2 lg:max-w-xl">
      <label class="sr-only" for="dtn-search">Search requests</label>
      <input id="dtn-search" class="field" type="search" placeholder="Search request, document, requestor...">
      <label class="sr-only" for="dtn-type">Filter by document type</label>
      <select id="dtn-type" class="field">
        <option value="">All document types</option>
        <?php foreach ($documentTypes as $documentType): ?>
        <option value="<?= esc($documentType) ?>"><?= esc($documentType) ?></option>
        <?php endforeach ?>
      </select>
    </div>
  </div>
  <div id="dtn-feedback" class="hidden mx-5 mb-4 rounded-lg px-4 py-3 text-xs" role="status" aria-live="polite"></div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Request / DTN</th><th>Document</th><th>Requestor</th><th>Status</th><th>Submitted</th><th>Secretariat review</th></tr></thead>
      <tbody id="dtn-rows"><tr><td class="empty-state" colspan="6">Loading requests...</td></tr></tbody>
    </table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">
    <span id="dtn-result-count">Loading requests...</span>
    <span>Numbers are assigned only when a request is released.</span>
  </div>
</section>
<script>
  let dtnRequests = [];
  let dtnReleasedCount = 0;
  const dtnSearch = document.getElementById('dtn-search');
  const dtnType   = document.getElementById('dtn-type');
  const dtnRows   = document.getElementById('dtn-rows');
  const dtnFeedback = document.getElementById('dtn-feedback');

  function showDtnFeedback(message, isError = false) {
    dtnFeedback.textContent = message;
    dtnFeedback.className = isError
      ? 'mx-5 mb-4 rounded-lg border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs text-rose-200'
      : 'mx-5 mb-4 rounded-lg border border-emerald-400/20 bg-emerald-400/5 px-4 py-3 text-xs text-emerald-200';
  }

  function renderDtnRequests() {
    const query = dtnSearch.value.trim().toLowerCase();
    const documentType = dtnType.value;
    const filtered = dtnRequests.filter(item => {
      const searchable = [item.code, item.assignedDtn, item.projectTitle, item.documentType, item.purpose,
        item.requestorName, item.requesterEmail, item.classification, item.position, item.status].join(' ').toLowerCase();
      // documentType holds every type the tracking number covers, joined with a
      // comma, so the filter matches one type inside the list.
      const types = String(item.documentType || '').split(', ').map(type => type.trim());
      return (!documentType || types.includes(documentType))
        && (!query || searchable.includes(query));
    });
    const rows = filtered.map(item => {
      const statusClass = ' is-pending';
      const failedEmails = [];
      if (!item.confirmationSentAt) failedEmails.push('confirmation');
      const notificationButtons = failedEmails.map(type =>
        `<button type="button" class="mt-2 mr-2 text-[11px] font-semibold text-brandCyan underline" data-dtn-notify="${type}" data-id="${item.id}">Retry ${type} email</button>`
      ).join('');
      const reviewControl = `<div class="min-w-64 space-y-2">
            <label class="sr-only" for="dtn-remarks-${item.id}">Secretariat remarks</label>
            <textarea id="dtn-remarks-${item.id}" data-dtn-remarks class="field min-h-20 w-full" maxlength="4000" placeholder="Optional release notes; required for rejection"></textarea>
            <div>
              <label class="block text-[11px] font-semibold uppercase tracking-wide text-slate-500" for="dtn-file-${item.id}">Approval documents</label>
              <input id="dtn-file-${item.id}" type="file" data-dtn-file multiple accept=".pdf,.png,.jpg,.jpeg" class="mt-1 w-full text-[11px] text-slate-400 file:mr-2 file:cursor-pointer file:rounded-md file:border-0 file:bg-white/10 file:px-2 file:py-1 file:text-[11px] file:font-semibold file:text-slate-200">
              <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Sent with the release so the requestor can download them. Up to 5 PDF, PNG, or JPG files, 10 MB each.</p>
            </div>
            <div class="flex flex-wrap gap-2">
              <button type="button" class="action-button" data-dtn-decision="release" data-id="${item.id}">Release & assign DTN</button>
              <button type="button" class="action-button is-warm" data-dtn-decision="reject" data-id="${item.id}">Reject</button>
            </div>
            ${notificationButtons}
          </div>`;
      return `<tr>
        <td><strong class="font-mono text-brandCyan">${window.execDashboardEscape(item.code)}</strong>
          ${item.assignedDtn ? `<span class="mt-1 block font-mono text-sm font-semibold text-emerald-300">${window.execDashboardEscape(item.assignedDtn)}</span>` : '<span class="mt-1 block text-[11px] text-slate-500">DTN not yet assigned</span>'}</td>
        <td><strong class="font-medium text-slate-100">${window.execDashboardEscape(item.projectTitle)}</strong>
          <span class="mt-1 block text-[11px] text-brandAmber">${window.execDashboardEscape(item.documentType)}</span>
          <p class="mt-1 max-w-xs whitespace-normal text-[11px] leading-relaxed text-slate-500">${window.execDashboardEscape(item.purpose || 'No purpose provided.')}</p></td>
        <td>${window.execDashboardEscape(item.requestorName)}<span class="mt-1 block text-[11px] text-slate-500">${window.execDashboardEscape(item.requesterEmail)}</span>
          <span class="mt-1 block text-[11px] text-slate-400">${window.execDashboardEscape(item.classification)}${item.position ? ` · ${window.execDashboardEscape(item.position)}` : ''}</span></td>
        <td><span class="status-tag${statusClass}">${window.execDashboardEscape(item.status)}</span>
          ${failedEmails.length ? '<span class="mt-1 block text-[11px] text-amber-300">Email not sent</span>' : ''}</td>
        <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
        <td>${reviewControl}</td>
      </tr>`;
    }).join('');
    dtnRows.innerHTML = rows || '<tr><td class="empty-state" colspan="6">No pending requests match this search.</td></tr>';
    document.getElementById('dtn-result-count').textContent = `Showing ${filtered.length} of ${dtnRequests.length} pending requests`;
    document.getElementById('dtn-pending').textContent = dtnRequests.length;
    const oldestWait = dtnRequests.reduce((max, item) => {
      const timestamp = Date.parse(String(item.createdAt).replace(' ', 'T') + 'Z');
      if (Number.isNaN(timestamp)) return max;
      return Math.max(max, Math.floor((Date.now() - timestamp) / 86400000));
    }, 0);
    document.getElementById('dtn-oldest').textContent = dtnRequests.length ? oldestWait + 'd' : '—';
    document.getElementById('dtn-released').textContent = dtnReleasedCount;
    document.getElementById('sidebar-dtn-count').textContent = dtnRequests.length;
  }

  async function loadDtnRequests() {
    const { requests, releasedCount } = await window.execDashboardRequest('dtn-requests');
    dtnRequests = requests;
    dtnReleasedCount = releasedCount ?? 0;
    renderDtnRequests();
    document.getElementById('dashboard-status').classList.add('hidden');
  }

  // The decision travels as multipart because it may carry the released
  // documents; an empty file input simply sends the three fields.
  function reviewPayload(button, decision, remarks) {
    const row = button.closest('tr');
    const files = decision === 'release'
      ? Array.from(row.querySelector('[data-dtn-file]')?.files ?? [])
      : [];
    const payload = new FormData();
    payload.append('id', button.dataset.id);
    payload.append('decision', decision);
    payload.append('remarks', remarks);
    files.forEach(file => payload.append('approval[]', file));
    return payload;
  }

  dtnSearch.addEventListener('input', renderDtnRequests);
  dtnType.addEventListener('change', renderDtnRequests);
  dtnRows.addEventListener('click', async event => {
    const decisionButton = event.target.closest('[data-dtn-decision]');
    const notificationButton = event.target.closest('[data-dtn-notify]');
    if (!decisionButton && !notificationButton) return;
    const button = decisionButton || notificationButton;
    button.disabled = true;
    try {
      if (decisionButton) {
        const row = button.closest('tr');
        const remarks = row.querySelector('[data-dtn-remarks]').value.trim();
        const decision = button.dataset.dtnDecision;
        if (decision === 'reject' && !remarks) {
          showDtnFeedback('Add a reason before rejecting a request.', true);
          button.disabled = false;
          return;
        }
        const attached = decision === 'release'
          ? Array.from(row.querySelector('[data-dtn-file]')?.files ?? [])
          : [];
        if (attached.length > 5) {
          showDtnFeedback('Attach up to 5 approval documents.', true);
          button.disabled = false;
          return;
        }
        if (attached.reduce((total, file) => total + file.size, 0) > 35 * 1024 * 1024) {
          showDtnFeedback('Keep the approval documents under 35 MB in total.', true);
          button.disabled = false;
          return;
        }
        const result = await window.execDashboardRequest('dtn-review', {
          method: 'POST',
          body: reviewPayload(button, decision, remarks)
        });
        const notificationName = result.request.status === 'released' ? 'release' : 'rejection';
        const attachments = Array.isArray(result.request.approvalFiles) ? result.request.approvalFiles : [];
        const attachment = attachments.length
          ? ` The approval ${attachments.length === 1 ? 'document' : 'documents'} ${attachments.join(', ')} ${attachments.length === 1 ? 'is' : 'are'} now on the requestor's dashboard.`
          : '';
        showDtnFeedback(result.request.status === 'released'
          ? (result.request.notificationSent
            ? `Request released. DTN ${result.request.assignedDtn} assigned and release email sent.${attachment}`
            : `Request released and DTN ${result.request.assignedDtn} assigned, but the release email could not be sent.${attachment}`)
          : (result.request.notificationSent
            ? 'Request rejected and the requestor was notified.'
            : `Request rejected, but the ${notificationName} email could not be sent.`));
      } else {
        const result = await window.execDashboardRequest('dtn-notify', {
          method: 'POST',
          body: JSON.stringify({ id: Number(button.dataset.id), type: button.dataset.dtnNotify })
        });
        showDtnFeedback(result.sent ? 'Email notification sent.' : 'Email notification was not sent. Check DALUYAN_MAIL_FROM and the server mail transport.');
      }
      await loadDtnRequests();
    } catch (error) {
      showDtnFeedback(error.message || 'The DTN action could not be completed.', true);
      button.disabled = false;
    }
  });

  loadDtnRequests().catch(error => {
    window.execDashboardShowStatus(error.message || 'Unable to load DTN requests.');
    dtnRows.innerHTML = '<tr><td class="empty-state" colspan="6">Request data is unavailable.</td></tr>';
    document.getElementById('dtn-result-count').textContent = 'Request data unavailable';
  });
</script>
<?php $this->endSection(); ?>
