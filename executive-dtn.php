<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('dtn', 'DTN requests', 'DTN request review');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Document tracking</span>
    <h1>DTN <span class="grad-brand">requests</span></h1>
    <p class="muted">Search and review submitted document tracking requests in your access scope.</p>
  </div>
  <a href="mechanism-tools.html?import=dtn" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import DTN Excel</a>
</section>

<section class="stats" aria-label="DTN request summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span><div><div class="stat-label">Requests in list</div><div id="dtn-total" class="stat-value">--</div><div class="subtle">Latest requests returned by the service</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-regular fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Pending requests</div><div id="dtn-pending" class="stat-value">--</div><div class="subtle">Awaiting processing</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><div class="stat-label">Committees represented</div><div id="dtn-committees" class="stat-value">--</div><div class="subtle">In the current request list</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div><h2 class="text-sm font-semibold">Request register</h2><p class="mt-1 text-[11px] text-slate-500">Filter by requester, reference, subject, committee, or status.</p></div>
    <div class="grid w-full gap-2 sm:grid-cols-2 lg:max-w-3xl lg:grid-cols-[1fr_200px_200px]">
      <label class="sr-only" for="dtn-search">Search requests</label>
      <input id="dtn-search" class="field" type="search" placeholder="Search requests...">
      <label class="sr-only" for="dtn-status">Filter by status</label>
      <select id="dtn-status" class="field"><option value="">All statuses</option></select>
      <label class="sr-only" for="dtn-committee">Filter by committee</label>
      <select id="dtn-committee" class="field"><option value="">All committees</option></select>
    </div>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Request</th><th>Subject & description</th><th>Requester</th><th>Committee</th><th>Status</th><th>Submitted</th></tr></thead>
      <tbody id="dtn-rows"><tr><td class="empty-state" colspan="6">Loading requests...</td></tr></tbody>
    </table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">
    <span id="dtn-result-count">Loading requests...</span>
    <span>Use the search and filters to narrow the register.</span>
  </div>
</section>
<script>
  let dtnRequests = [];
  const dtnSearch = document.getElementById('dtn-search');
  const dtnStatus = document.getElementById('dtn-status');
  const dtnCommittee = document.getElementById('dtn-committee');

  function populateDtnFilters(select, options) {
    select.insertAdjacentHTML('beforeend', options.map(option => `<option value="${window.execDashboardEscape(option.value)}">${window.execDashboardEscape(option.label)}</option>`).join(''));
  }

  populateDtnFilters(dtnStatus, [
    { value: 'submitted', label: 'Submitted' },
    { value: 'approved', label: 'Approved' },
    { value: 'rejected', label: 'Rejected' }
  ]);
  function renderDtnRequests() {
    const query = dtnSearch.value.trim().toLowerCase();
    const status = dtnStatus.value;
    const committee = dtnCommittee.value;
    const filtered = dtnRequests.filter(item => {
      const searchable = [item.code, item.subject, item.description, item.requesterEmail, item.committee, item.status].join(' ').toLowerCase();
      return (!query || searchable.includes(query))
        && (!status || item.status === status)
        && (!committee || item.committee === committee);
    });
    const rows = filtered.map(item => {
      const statusClass = ['pending', 'submitted', 'under_review'].includes(item.status.toLowerCase()) ? ' is-pending'
        : ['approved', 'complete'].includes(item.status.toLowerCase()) ? ' is-complete' : '';
      return `<tr>
        <td class="font-mono text-brandCyan">${window.execDashboardEscape(item.code)}</td>
        <td><strong class="font-medium text-slate-100">${window.execDashboardEscape(item.subject)}</strong><p class="mt-1 max-w-xl whitespace-normal text-[10px] leading-relaxed text-slate-500">${window.execDashboardEscape(item.description || 'No description provided.')}</p></td>
        <td>${window.execDashboardEscape(item.requesterEmail)}</td>
        <td>${window.execDashboardEscape(item.committee)}</td>
        <td><span class="status-tag${statusClass}">${window.execDashboardEscape(item.status.replaceAll('_', ' '))}</span></td>
        <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
      </tr>`;
    }).join('');
    document.getElementById('dtn-rows').innerHTML = rows || '<tr><td class="empty-state" colspan="6">No requests match these filters.</td></tr>';
    document.getElementById('dtn-result-count').textContent = `Showing ${filtered.length} of ${dtnRequests.length} requests`;
  }

  async function loadDtnRequests() {
    const { stats } = await window.execDashboardRequest('dashboard');
    dtnRequests = stats.dtnRequestList;
    populateDtnFilters(dtnCommittee, stats.committeeOptions.map(committee => ({
      value: committee.key,
      label: committee.name
    })));
    const committees = [...new Set(dtnRequests.map(item => item.committee))];
    document.getElementById('sidebar-dtn-count').textContent = stats.dtnRequests;
    document.getElementById('sidebar-attendance-count').textContent = stats.attendanceApprovals.length;
    document.getElementById('dtn-total').textContent = dtnRequests.length;
    document.getElementById('dtn-pending').textContent = dtnRequests.filter(item => ['pending', 'submitted', 'under_review'].includes(item.status.toLowerCase())).length;
    document.getElementById('dtn-committees').textContent = committees.length;
    document.getElementById('dashboard-status').classList.add('hidden');
    renderDtnRequests();
  }

  for (const control of [dtnSearch, dtnStatus, dtnCommittee]) {
    control.addEventListener(control === dtnSearch ? 'input' : 'change', renderDtnRequests);
  }
  loadDtnRequests().catch(error => {
    window.execDashboardShowStatus(error.message || 'Unable to load DTN requests.');
    document.getElementById('dtn-rows').innerHTML = '<tr><td class="empty-state" colspan="6">Request data is unavailable.</td></tr>';
    document.getElementById('dtn-result-count').textContent = 'Request data unavailable';
  });
</script>
<?php executive_dashboard_page_end(); ?>
