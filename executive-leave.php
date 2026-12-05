<?php
declare(strict_types=1);

require __DIR__ . DIRECTORY_SEPARATOR . 'executive-dashboard-layout.php';
executive_dashboard_page_start('leave', 'Leave of Absence', 'Leave of absence');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Leave requests</span>
    <h1>Leave of <span class="grad-brand">absence</span></h1>
    <p class="muted">Review leave requests and their current status within your dashboard access scope.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="mechanism-tools.html?tool=leave" class="action-button"><i class="fa-solid fa-file-signature" aria-hidden="true"></i>File leave request</a>
    <a href="mechanism-tools.html?import=leave" class="action-button is-warm"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import leave Excel</a>
  </div>
</section>

<section class="stats" aria-label="Leave request summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></span><div><div class="stat-label">Requests loaded</div><div id="leave-total" class="stat-value">--</div><div class="subtle">Latest records in your access scope</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Pending</div><div id="leave-pending" class="stat-value">--</div><div class="subtle">Requests awaiting a decision</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-check" aria-hidden="true"></i></span><div><div class="stat-label">Approved</div><div id="leave-approved" class="stat-value">--</div><div class="subtle">Among the latest records shown</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-xmark" aria-hidden="true"></i></span><div><div class="stat-label">Rejected</div><div id="leave-rejected" class="stat-value">--</div><div class="subtle">Among the latest records shown</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div><h2 class="text-sm font-semibold">Leave request register</h2><p class="mt-1 text-[11px] text-slate-500">The latest 100 requests are listed, including officer, committee, requested dates, and status.</p></div>
    <div class="grid w-full gap-3 sm:grid-cols-2 lg:max-w-xl">
      <label><span class="sr-only">Filter leave requests by status</span><select id="leave-status-filter" class="field" aria-label="Filter leave requests by status">
        <option value="all">All statuses</option>
        <option value="pending">Pending</option>
        <option value="approved">Approved</option>
        <option value="rejected">Rejected</option>
      </select></label>
      <label><span class="sr-only">Search leave requests</span><input id="leave-search" class="field" type="search" placeholder="Search officer, committee, reason..."></label>
    </div>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Officer</th><th>Committee</th><th>Leave dates</th><th>Reason</th><th>Status</th><th>Submitted</th></tr></thead>
      <tbody id="leave-rows"><tr><td class="empty-state" colspan="6">Loading leave requests...</td></tr></tbody>
    </table>
  </div>
  <div id="leave-result-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading leave requests...</div>
</section>
<script>
  let leaveRequests = [];
  const leaveSearch = document.getElementById('leave-search');
  const leaveStatusFilter = document.getElementById('leave-status-filter');

  function renderLeaveRequests() {
    const query = leaveSearch.value.trim().toLowerCase();
    const selectedStatus = leaveStatusFilter.value;
    const filtered = leaveRequests.filter(item => {
      const status = String(item.status).toLowerCase();
      return (selectedStatus === 'all' || status === selectedStatus)
        && [item.name, item.email, item.committee, item.reason, item.startDate, item.endDate]
          .join(' ').toLowerCase().includes(query);
    });
    const rows = filtered.map(item => {
      const status = String(item.status);
      const statusClass = status.toLowerCase() === 'pending' ? ' is-pending'
        : status.toLowerCase() === 'approved' ? ' is-complete' : '';
      return `<tr>
        <td><strong class="font-medium text-slate-100">${window.execDashboardEscape(item.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${window.execDashboardEscape(item.email)}</span></td>
        <td>${window.execDashboardEscape(item.committee)}</td>
        <td class="whitespace-nowrap">${window.execDashboardEscape(item.startDate)} – ${window.execDashboardEscape(item.endDate)}</td>
        <td class="min-w-52">${window.execDashboardEscape(item.reason)}</td>
        <td><span class="status-tag${statusClass}">${window.execDashboardEscape(status.replaceAll('_', ' '))}</span></td>
        <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
      </tr>`;
    }).join('');
    document.getElementById('leave-rows').innerHTML = rows || `<tr><td class="empty-state" colspan="6">${leaveRequests.length ? 'No leave requests match these filters.' : 'No leave requests are available in your access scope.'}</td></tr>`;
    document.getElementById('leave-result-count').textContent = `Showing ${filtered.length} of ${leaveRequests.length} loaded requests`;
  }

  async function loadLeaveRequests() {
    const { stats } = await window.execDashboardRequest('dashboard');
    leaveRequests = stats.leaveRequestList;
    const statusCounts = leaveRequests.reduce((counts, item) => {
      const status = String(item.status).toLowerCase();
      counts[status] = (counts[status] || 0) + 1;
      return counts;
    }, {});
    document.getElementById('sidebar-dtn-count').textContent = stats.dtnRequests;
    document.getElementById('leave-total').textContent = leaveRequests.length;
    document.getElementById('leave-pending').textContent = stats.pendingLeaves;
    document.getElementById('leave-approved').textContent = statusCounts.approved || 0;
    document.getElementById('leave-rejected').textContent = statusCounts.rejected || 0;
    document.getElementById('dashboard-status').classList.add('hidden');
    renderLeaveRequests();
  }

  leaveSearch.addEventListener('input', renderLeaveRequests);
  leaveStatusFilter.addEventListener('change', renderLeaveRequests);
  loadLeaveRequests().catch(error => {
    const message = error.message || 'Unable to load leave requests.';
    window.execDashboardShowStatus(message);
    document.getElementById('leave-rows').innerHTML = '<tr><td class="empty-state" colspan="6">Leave request data is unavailable.</td></tr>';
    document.getElementById('leave-result-count').textContent = 'Leave request data unavailable';
    for (const id of ['leave-total', 'leave-pending', 'leave-approved', 'leave-rejected']) {
      document.getElementById(id).textContent = '—';
    }
  });
</script>
<?php executive_dashboard_page_end(); ?>
