<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('dtn', 'DTN requests', 'DTN request review');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Document tracking</span>
    <h1>DTN <span class="grad-brand">requests</span></h1>
    <p class="muted">Review pending requests. Releasing a request assigns the next official DTN and notifies the requestor.</p>
  </div>
</section>

<section class="stats" aria-label="DTN request summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span><div><div class="stat-label">Requests in list</div><div id="dtn-total" class="stat-value">--</div><div class="subtle">Latest requests returned by the service</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Pending review</div><div id="dtn-pending" class="stat-value">--</div><div class="subtle">Awaiting Secretariat action</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span><div><div class="stat-label">DTNs released</div><div id="dtn-released" class="stat-value">--</div><div class="subtle">Official numbers issued</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div><h2 class="text-sm font-semibold">Request register & review queue</h2><p class="mt-1 text-[11px] text-slate-500">Review within 24 hours. Remarks are visible to the requestor. Rejections require a reason.</p></div>
    <div class="grid w-full gap-2 sm:grid-cols-2 lg:max-w-3xl lg:grid-cols-[1fr_200px]">
      <label class="sr-only" for="dtn-search">Search requests</label>
      <input id="dtn-search" class="field" type="search" placeholder="Search request, document, requestor...">
      <label class="sr-only" for="dtn-status">Filter by status</label>
      <select id="dtn-status" class="field"><option value="">All statuses</option><option value="pending">Pending</option><option value="released">Released</option><option value="rejected">Rejected</option></select>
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
  const dtnSearch = document.getElementById('dtn-search');
  const dtnStatus = document.getElementById('dtn-status');
  const dtnRows = document.getElementById('dtn-rows');
  const dtnFeedback = document.getElementById('dtn-feedback');

  function showDtnFeedback(message, isError = false) {
    dtnFeedback.textContent = message;
    dtnFeedback.className = isError
      ? 'mx-5 mb-4 rounded-lg border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs text-rose-200'
      : 'mx-5 mb-4 rounded-lg border border-emerald-400/20 bg-emerald-400/5 px-4 py-3 text-xs text-emerald-200';
  }

  function renderDtnRequests() {
    const query = dtnSearch.value.trim().toLowerCase();
    const status = dtnStatus.value;
    const filtered = dtnRequests.filter(item => {
      const searchable = [item.code, item.assignedDtn, item.projectTitle, item.documentType, item.purpose,
        item.requestorName, item.requesterEmail, item.classification, item.position, item.status].join(' ').toLowerCase();
      return (!query || searchable.includes(query)) && (!status || item.status === status);
    });
    const rows = filtered.map(item => {
      const statusClass = item.status === 'pending' ? ' is-pending' : item.status === 'released' ? ' is-complete' : '';
      const failedEmails = [];
      if (!item.confirmationSentAt) failedEmails.push('confirmation');
      if (item.status === 'released' && !item.releaseSentAt) failedEmails.push('release');
      if (item.status === 'rejected' && !item.rejectionSentAt) failedEmails.push('rejection');
      const notificationButtons = failedEmails.map(type =>
        `<button type="button" class="mt-2 mr-2 text-[10px] font-semibold text-brandCyan underline" data-dtn-notify="${type}" data-id="${item.id}">Retry ${type} email</button>`
      ).join('');
      const reviewControl = item.status === 'pending'
        ? `<div class="min-w-64 space-y-2">
            <label class="sr-only" for="dtn-remarks-${item.id}">Secretariat remarks</label>
            <textarea id="dtn-remarks-${item.id}" data-dtn-remarks class="field min-h-20 w-full" maxlength="4000" placeholder="Optional release notes; required for rejection"></textarea>
            <div class="flex flex-wrap gap-2">
              <button type="button" class="action-button" data-dtn-decision="release" data-id="${item.id}">Release & assign DTN</button>
              <button type="button" class="action-button is-warm" data-dtn-decision="reject" data-id="${item.id}">Reject</button>
            </div>
            ${notificationButtons}
          </div>`
        : `<p class="max-w-xs whitespace-pre-wrap text-[10px] leading-relaxed text-slate-400">${window.execDashboardEscape(item.remarks || 'No remarks.')}</p>${notificationButtons}`;
      const emailIssue = failedEmails.length > 0;
      return `<tr>
        <td><strong class="font-mono text-brandCyan">${window.execDashboardEscape(item.code)}</strong>
          ${item.assignedDtn ? `<span class="mt-1 block font-mono text-xs font-semibold text-emerald-300">${window.execDashboardEscape(item.assignedDtn)}</span>` : '<span class="mt-1 block text-[10px] text-slate-500">DTN not yet assigned</span>'}</td>
        <td><strong class="font-medium text-slate-100">${window.execDashboardEscape(item.projectTitle)}</strong>
          <span class="mt-1 block text-[10px] text-brandAmber">${window.execDashboardEscape(item.documentType)}</span>
          <p class="mt-1 max-w-xs whitespace-normal text-[10px] leading-relaxed text-slate-500">${window.execDashboardEscape(item.purpose || 'No purpose provided.')}</p></td>
        <td>${window.execDashboardEscape(item.requestorName)}<span class="mt-1 block text-[10px] text-slate-500">${window.execDashboardEscape(item.requesterEmail)}</span>
          <span class="mt-1 block text-[10px] text-slate-400">${window.execDashboardEscape(item.classification)}${item.position ? ` · ${window.execDashboardEscape(item.position)}` : ''}</span></td>
        <td><span class="status-tag${statusClass}">${window.execDashboardEscape(item.status)}</span>
          ${emailIssue ? '<span class="mt-1 block text-[10px] text-amber-300">Email not sent</span>' : ''}</td>
        <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
        <td>${reviewControl}</td>
      </tr>`;
    }).join('');
    dtnRows.innerHTML = rows || '<tr><td class="empty-state" colspan="6">No requests match these filters.</td></tr>';
    document.getElementById('dtn-result-count').textContent = `Showing ${filtered.length} of ${dtnRequests.length} requests`;
    document.getElementById('dtn-total').textContent = dtnRequests.length;
    document.getElementById('dtn-pending').textContent = dtnRequests.filter(item => item.status === 'pending').length;
    document.getElementById('dtn-released').textContent = dtnRequests.filter(item => item.status === 'released').length;
    document.getElementById('sidebar-dtn-count').textContent = dtnRequests.filter(item => item.status === 'pending').length;
  }

  async function loadDtnRequests() {
    const { requests } = await window.execDashboardRequest('dtn-requests');
    dtnRequests = requests;
    renderDtnRequests();
    document.getElementById('dashboard-status').classList.add('hidden');
  }

  dtnSearch.addEventListener('input', renderDtnRequests);
  dtnStatus.addEventListener('change', renderDtnRequests);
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
        const result = await window.execDashboardRequest('dtn-review', {
          method: 'POST',
          body: JSON.stringify({ id: Number(button.dataset.id), decision, remarks })
        });
        const notificationName = result.request.status === 'released' ? 'release' : 'rejection';
        showDtnFeedback(result.request.status === 'released'
          ? (result.request.notificationSent
            ? `Request released. DTN ${result.request.assignedDtn} assigned and release email sent.`
            : `Request released and DTN ${result.request.assignedDtn} assigned, but the release email could not be sent. Check mail configuration and retry.`)
          : (result.request.notificationSent
            ? 'Request rejected and the requestor was notified.'
            : `Request rejected, but the ${notificationName} email could not be sent. Check mail configuration and retry.`));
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
<?php executive_dashboard_page_end(); ?>
