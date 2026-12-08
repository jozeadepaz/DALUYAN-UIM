<?php
/**
 * Reviewed document archive.
 *
 * Every decision recorded by the council registers lands here: released or
 * rejected DTN requests, approved or rejected duty entries, leave decisions,
 * and fund request releases. Rows are already limited to the reader's access
 * scope by daluyan_archive_documents().
 *
 * Variables expected from Executive::archive():
 *   $user      — current user array
 *   $documents — normalised reviewed documents, newest decision first
 */

$this->extend('layouts/dashboard');
$this->section('content');

$manilaTime = static function (string $value): string {
    if ($value === '') {
        return '—';
    }
    try {
        return (new DateTimeImmutable($value, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('Asia/Manila'))
            ->format('M j, Y g:i A');
    } catch (Throwable $error) {
        return $value;
    }
};
$monthStart = (new DateTimeImmutable('first day of this month', new DateTimeZone('Asia/Manila')))->format('Y-m-d');
$typeMeta = [
    'dtn'        => ['label' => 'DTN request',   'icon' => 'fa-hashtag'],
    'attendance' => ['label' => 'Attendance',    'icon' => 'fa-user-clock'],
    'leave'      => ['label' => 'Leave request', 'icon' => 'fa-file-signature'],
    'fund'       => ['label' => 'Fund request',  'icon' => 'fa-file-invoice-dollar'],
];

$total = count($documents);
$approved = 0;
$rejected = 0;
$thisMonth = 0;
$types = [];
foreach ($documents as $document) {
    $status = (string) $document['status'];
    if ($status === 'approved' || $status === 'released') {
        $approved++;
    } else {
        $rejected++;
    }
    $decidedLocal = '';
    try {
        $decidedLocal = (new DateTimeImmutable((string) $document['decidedAt'], new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('Asia/Manila'))->format('Y-m-d');
    } catch (Throwable $error) {
        $decidedLocal = '';
    }
    if ($decidedLocal >= $monthStart) {
        $thisMonth++;
    }
    $types[$document['typeKey']] = $typeMeta[$document['typeKey']]['label'] ?? (string) $document['type'];
}
ksort($types);

// The filter lists every council committee, not only the ones already decided,
// so an empty seat stays selectable instead of disappearing from the dropdown.
// The adviser seat is a faculty appointment rather than a committee, so a
// document filed under it never turns "SSC Faculty Adviser" into a choice.
$committeeChoices = daluyan_committee_filter_choices();
foreach ($documents as $document) {
    $key = (string) ($document['committeeKey'] ?? '');
    if ($key === '' || $key === 'Adviser' || isset($committeeChoices[$key])) {
        continue;
    }
    // A record filed under a seat the directory no longer lists still needs its
    // own choice, otherwise those rows vanish as soon as a committee is picked.
    $committeeChoices[$key] = (string) $document['committee'] !== '' ? (string) $document['committee'] : $key;
}
ksort($committeeChoices);
$preselectedType = (string) ($_GET['type'] ?? '');
if (!isset($types[$preselectedType])) {
    $preselectedType = '';
}
?>

<style>
  #archive-rows tr[hidden] { display: none; }
</style>

<section class="hero">
  <div>
    <span class="eyebrow">Council records · Archive</span>
    <h1>Reviewed <span class="grad-brand">Documents</span></h1>
  </div>
</section>

<?php if ($message = session()->getFlashdata('message')): ?><div class="panel fund-notice" role="status"><?= esc($message) ?></div><?php endif ?>
<?php if ($warning = session()->getFlashdata('warning')): ?><div class="panel fund-notice" role="status"><?= esc($warning) ?></div><?php endif ?>
<?php if ($error = session()->getFlashdata('error')): ?><div class="panel fund-notice fund-notice-error" role="alert"><?= esc($error) ?></div><?php endif ?>

<section class="stats" aria-label="Archive summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-box-archive" aria-hidden="true"></i></span><div><div class="stat-label">Archived documents</div><div class="stat-value"><?= $total ?></div><div class="subtle">Decided records in your scope</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span><div><div class="stat-label">Approved / Released</div><div class="stat-value"><?= $approved ?></div><div class="subtle">Completed decisions</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i></span><div><div class="stat-label">Rejected</div><div class="stat-value"><?= $rejected ?></div><div class="subtle">Declined with remarks</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span><div><div class="stat-label">Decided this month</div><div class="stat-value"><?= $thisMonth ?></div><div class="subtle">Since the 1st</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
    <div>
      <h2 class="text-sm font-semibold">Document Archive</h2>
      <p class="mt-1 text-[11px] text-slate-500">Search by reference, officer, or event, then narrow by record type, decision, or committee.</p>
    </div>
    <div class="grid w-full gap-2 sm:grid-cols-2 xl:max-w-3xl xl:grid-cols-[1fr_170px_160px_200px]">
      <label><span class="sr-only">Search archive</span><input id="archive-search" class="field" type="search" placeholder="Search reference, officer, event..."></label>
      <label><span class="sr-only">Filter by record type</span><select id="archive-type" class="field">
        <option value="">All record types</option>
        <?php foreach ($types as $key => $label): ?>
        <option value="<?= esc($key) ?>"<?= $key === $preselectedType ? ' selected' : '' ?>><?= esc($label) ?></option>
        <?php endforeach; ?>
      </select></label>
      <label><span class="sr-only">Filter by decision</span><select id="archive-status" class="field">
        <option value="">All Decisions</option>
        <option value="approved">Approved / Released</option>
        <option value="rejected">Rejected</option>
      </select></label>
      <label><span class="sr-only">Filter by committee</span><select id="archive-committee" class="field">
        <option value="">All committees</option>
        <?php foreach ($committeeChoices as $key => $label): ?>
        <option value="<?= esc($key) ?>"><?= esc($label) ?></option>
        <?php endforeach; ?>
      </select></label>
    </div>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Type</th><th>Reference</th><th>Subject</th><th>Committee</th><th>Decision</th><th>Approved by</th><th>Record</th></tr></thead>
      <tbody id="archive-rows">
        <?php if ($documents === []): ?>
        <tr><td class="empty-state" colspan="7">No reviewed documents are in your archive yet. Decisions from the leave, DTN, attendance, and fund queues appear here.</td></tr>
        <?php endif; ?>
        <?php foreach ($documents as $index => $document): ?>
        <?php
        $status = (string) $document['status'];
        $statusKey = ($status === 'approved' || $status === 'released') ? 'approved' : 'rejected';
        $statusLabel = daluyan_start_case($status);
        $meta = $typeMeta[$document['typeKey']] ?? ['label' => (string) $document['type'], 'icon' => 'fa-file'];
        $searchText = strtolower(implode(' ', [
            (string) $document['reference'], (string) $document['subject'], (string) $document['detail'],
            (string) $document['committee'], (string) $document['reviewer'], (string) $document['remarks'], $meta['label'],
        ]));
        $rowId = 'archive-row-' . $index;
        ?>
        <tr id="<?= $rowId ?>" data-archive-row data-type="<?= esc($document['typeKey']) ?>" data-status="<?= esc($statusKey) ?>" data-committee="<?= esc((string) ($document['committeeKey'] ?? '')) ?>" data-search="<?= esc($searchText) ?>">
          <td><span class="status-tag"><i class="fa-solid <?= esc($meta['icon']) ?> mr-1.5" aria-hidden="true"></i><?= esc($meta['label']) ?></span></td>
          <td class="whitespace-nowrap font-mono text-xs font-semibold text-brandCyan"><?= esc($document['reference']) ?></td>
          <td>
            <strong class="font-medium text-slate-100"><?= esc($document['subject']) ?></strong>
            <span class="mt-1 block max-w-xs whitespace-normal text-[10px] leading-relaxed text-slate-500"><?= esc($document['detail']) ?></span>
          </td>
          <td class="text-[11px]"><?= esc($document['committee'] !== '' ? $document['committee'] : '—') ?></td>
          <td class="whitespace-nowrap">
            <span class="status-tag <?= $statusKey === 'approved' ? 'is-complete' : 'is-rejected' ?>"><?= esc($statusLabel) ?></span>
          </td>
          <td class="whitespace-nowrap text-[11px]">
            <span class="block font-medium text-slate-200"><?= esc($document['reviewer'] !== '' ? $document['reviewer'] : '—') ?></span>
            <span class="mt-1 block text-[10px] text-slate-500"><?= esc($manilaTime((string) $document['decidedAt'])) ?></span>
          </td>
          <td class="max-w-xs whitespace-normal">
            <p class="text-[10px] leading-relaxed text-slate-400"><?= esc($document['remarks'] !== '' ? $document['remarks'] : 'No remarks recorded.') ?></p>
            <?php if ($document['links'] !== []): ?>
            <div class="mt-2 flex flex-wrap gap-x-3 gap-y-1 text-[10px] font-semibold">
              <?php foreach ($document['links'] as $link): ?>
              <a class="inline-flex items-center gap-1.5 text-brandCyan hover:text-white" target="_blank" rel="noopener" href="<?= base_url($link['href']) ?>"><i class="fa-solid <?= esc($link['icon']) ?>" aria-hidden="true"></i><?= esc($link['label']) ?></a>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if (($document['actions'] ?? []) !== []): ?>
            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-[10px] font-semibold">
              <?php foreach ($document['actions'] as $action): ?>
              <?php if ($action['kind'] === 'dtn-notify'): ?>
              <button type="button" class="text-brandCyan underline" data-archive-dtn-notify data-id="<?= (int) $action['id'] ?>" data-type="<?= esc($action['type']) ?>"><?= esc($action['label']) ?></button>
              <?php else: ?>
              <form method="post" action="<?= base_url($action['href']) ?>">
                <input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>">
                <button type="submit" class="text-brandCyan underline"><?= esc($action['label']) ?></button>
              </form>
              <?php endif; ?>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">
    <span id="archive-result-count">Showing <?= $total ?> of <?= $total ?> archived documents</span>
    <span>Newest decision first · times in Asia/Manila.</span>
  </div>
</section>

<script>
  const archiveRows = Array.from(document.querySelectorAll('#archive-rows tr[data-archive-row]'));
  const archiveSearch = document.getElementById('archive-search');
  const archiveType = document.getElementById('archive-type');
  const archiveStatus = document.getElementById('archive-status');
  const archiveCommittee = document.getElementById('archive-committee');
  const archiveCount = document.getElementById('archive-result-count');

  function filterArchive() {
    const query = archiveSearch.value.trim().toLowerCase();
    const type = archiveType.value;
    const status = archiveStatus.value;
    const committee = archiveCommittee.value;
    let shown = 0;
    for (const row of archiveRows) {
      const visible = (!query || row.dataset.search.includes(query))
        && (!type || row.dataset.type === type)
        && (!status || row.dataset.status === status)
        && (!committee || row.dataset.committee === committee);
      row.hidden = !visible;
      if (visible) shown += 1;
    }
    archiveCount.textContent = `Showing ${shown} of ${archiveRows.length} archived documents`;
  }

  for (const control of [archiveSearch, archiveType, archiveStatus, archiveCommittee]) {
    control.addEventListener(control === archiveSearch ? 'input' : 'change', filterArchive);
  }
  filterArchive();

  document.getElementById('archive-rows').addEventListener('click', async event => {
    const button = event.target.closest('[data-archive-dtn-notify]');
    if (!button) return;
    button.disabled = true;
    try {
      const result = await window.execDashboardRequest('dtn-notify', {
        method: 'POST',
        body: JSON.stringify({ id: Number(button.dataset.id), type: button.dataset.type })
      });
      if (result.sent) {
        // Reload so the row and any counts settle on the saved state instead of
        // leaving the officer to refresh by hand.
        window.execDashboardReload('Notification email sent.');
        return;
      }
      window.execDashboardShowStatus('The email still could not be sent. Try again in a moment.');
      button.textContent = 'Email Still Not Sent';
      button.disabled = false;
    } catch (error) {
      window.execDashboardShowStatus(error.message || 'The notification email could not be sent.');
      button.disabled = false;
    }
  });
</script>

<?= $this->endSection() ?>
