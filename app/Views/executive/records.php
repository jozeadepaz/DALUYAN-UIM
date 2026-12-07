<?php $this->extend('layouts/dashboard'); $this->section('content'); ?>

<?php
// The activity register is the only listing outside the Archive that keeps
// decided requests, so advisers and higher executives see who approved each
// one and when.
$roleKey = (string) ($user['role'] ?? '');
$showApprover = in_array($roleKey, ['adviser', 'higher_executive'], true);
?>

<section class="hero">
  <div>
    <span class="eyebrow">Operations archive</span>
    <h1>Recent <span class="grad-brand">Records</span></h1>
  </div>
</section>

<section class="stats" aria-label="Recent record summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-layer-group" aria-hidden="true"></i></span><div><div class="stat-label">Records loaded</div><div id="records-total" class="stat-value">--</div><div class="subtle">Latest records in your scope</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-calendar-check" aria-hidden="true"></i></span><div><div class="stat-label">Attendance</div><div id="records-attendance" class="stat-value">--</div><div class="subtle">Duty record entries</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-file-lines" aria-hidden="true"></i></span><div><div class="stat-label">Requests</div><div id="records-requests" class="stat-value">--</div><div class="subtle">DTN and leave activity</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div><h2 class="text-sm font-semibold">Activity Register</h2><p class="mt-1 text-[11px] text-slate-500">The latest 100 records are available. Search and combine filters to find an entry.</p></div>
    <div class="grid w-full gap-2 sm:grid-cols-2 lg:max-w-3xl lg:grid-cols-[1fr_180px_180px]">
      <label class="sr-only" for="records-search">Search records</label>
      <input id="records-search" class="field" type="search" placeholder="Search reference, event, or detail...">
      <label class="sr-only" for="records-type">Filter by record type</label>
      <select id="records-type" class="field"><option value="">All record types</option></select>
      <label class="sr-only" for="records-committee">Filter by committee</label>
      <select id="records-committee" class="field"><option value="">All committees</option></select>
    </div>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Record type</th><th>Reference / officer</th><th>Details</th><th>Committee</th><th>Status</th><?php if ($showApprover): ?><th>Approved by</th><?php endif; ?><th>Date</th></tr></thead>
      <tbody id="records-rows"><tr><td class="empty-state" colspan="<?= $showApprover ? 7 : 6 ?>">Loading records...</td></tr></tbody>
    </table>
  </div>
  <div id="records-result-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading records...</div>
</section>
<script>
  const showApprover = <?= $showApprover ? 'true' : 'false' ?>;
  // Every committee the council seats, keyed by committee key, so the dropdown
  // can offer a seat that has no record on screen yet.
  const committeeFilters = <?= json_encode(daluyan_committee_filter_choices(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
  let activityRecords = [];
  const recordsSearch = document.getElementById('records-search');
  const recordsType = document.getElementById('records-type');
  const recordsCommittee = document.getElementById('records-committee');

  function populateRecordFilter(select, options) {
    select.insertAdjacentHTML('beforeend', options.map(option => `<option value="${window.execDashboardEscape(option.value)}">${window.execDashboardEscape(option.label)}</option>`).join(''));
  }

  function committeeFilterOptions() {
    const options = Object.entries(committeeFilters).map(([value, label]) => ({ value, label }));
    // A record filed under a seat the directory no longer lists still needs a
    // choice, otherwise those rows vanish as soon as a committee is picked. The
    // adviser seat is a faculty appointment rather than a committee, so it never
    // becomes a filter choice.
    for (const item of activityRecords) {
      const key = item.committeeKey || '';
      if (key === '' || key === 'Adviser') continue;
      if (!options.some(option => option.value === key)) {
        options.push({ value: key, label: item.committee || key });
      }
    }
    options.sort((left, right) => left.label.localeCompare(right.label));
    options.push({ value: '__unassigned__', label: 'No committee assigned' });
    return options;
  }

  populateRecordFilter(recordsType, [
    { value: 'Attendance', label: 'Attendance' },
    { value: 'DTN request', label: 'DTN request' },
    { value: 'Leave request', label: 'Leave request' },
    { value: 'Fund request', label: 'Fund request' }
  ]);
  function renderRecords() {
    const query = recordsSearch.value.trim().toLowerCase();
    const type = recordsType.value;
    const committee = recordsCommittee.value;
    const filtered = activityRecords.filter(item => {
      const searchable = [item.type, item.subject, item.detail, item.committee, item.status].join(' ').toLowerCase();
      const committeeKey = item.committeeKey || '';
      return (!query || searchable.includes(query))
        && (!type || item.type === type)
        && (!committee || (committee === '__unassigned__' ? !committeeKey : committeeKey === committee));
    });
    const rows = filtered.map(item => {
      const status = item.status.toLowerCase();
      const statusClass = ['pending', 'submitted', 'under_review'].includes(status) ? ' is-pending'
        : ['approved', 'released', 'complete', 'completed'].includes(status) ? ' is-complete' : '';
      return `<tr>
        <td><span class="status-tag">${window.execDashboardEscape(item.type)}</span></td>
        <td class="font-medium text-slate-100">${window.execDashboardEscape(item.subject)}</td>
        <td class="max-w-xl whitespace-normal">${window.execDashboardEscape(item.detail)}</td>
        <td>${window.execDashboardEscape(item.committee || '—')}</td>
        <td><span class="status-tag${statusClass}">${window.execDashboardEscape(status.replaceAll('_', ' '))}</span></td>
        ${showApprover ? `<td class="whitespace-nowrap"><span class="block">${window.execDashboardEscape(item.reviewer || '—')}</span><span class="mt-1 block text-[10px] text-slate-500">${item.decidedAt ? window.execDashboardDate(item.decidedAt) : '—'}</span></td>` : ''}
        <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
      </tr>`;
    }).join('');
    document.getElementById('records-rows').innerHTML = rows || `<tr><td class="empty-state" colspan="${showApprover ? 7 : 6}">No records match these filters.</td></tr>`;
    document.getElementById('records-result-count').textContent = `Showing ${filtered.length} of ${activityRecords.length} records`;
  }

  async function loadRecords() {
    const { stats } = await window.execDashboardRequest('dashboard');
    activityRecords = stats.recentActivity;
    populateRecordFilter(recordsCommittee, committeeFilterOptions());
    document.getElementById('sidebar-dtn-count').textContent = stats.dtnRequests;
    document.getElementById('sidebar-attendance-count').textContent = stats.attendanceApprovals.length;
    const fundBadge = document.getElementById('sidebar-fund-request-count');
    if (fundBadge) fundBadge.textContent = stats.pendingFundRequests ?? 0;
    document.getElementById('records-total').textContent = activityRecords.length;
    document.getElementById('records-attendance').textContent = activityRecords.filter(item => item.type === 'Attendance').length;
    document.getElementById('records-requests').textContent = activityRecords.filter(item => item.type !== 'Attendance').length;
    document.getElementById('dashboard-status').classList.add('hidden');
    renderRecords();
  }

  for (const control of [recordsSearch, recordsType, recordsCommittee]) {
    control.addEventListener(control === recordsSearch ? 'input' : 'change', renderRecords);
  }
  loadRecords().catch(error => {
    window.execDashboardShowStatus(error.message || 'Unable to load recent records.');
    document.getElementById('records-rows').innerHTML = '<tr><td class="empty-state" colspan="6">Record data is unavailable.</td></tr>';
    document.getElementById('records-result-count').textContent = 'Record data unavailable';
  });
</script>

<?= $this->endSection() ?>
