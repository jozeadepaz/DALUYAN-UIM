<?php
/**
 * Member fund requests page — the requests the signed-in officer filed.
 *
 * Every officer reaches this tab; what changes with access is what it also
 * offers. CommFIMA, the finance offices, and the oversight keep a shortcut to
 * the review queue, while the table below always shows their own filings.
 *
 * Variables expected from FundRequests::myRequests():
 *   $user, $requests, $counts, $totalAmount, $canReview, $queueCount
 */
$this->extend('layouts/dashboard');
$this->section('content');

$statusStyles = [
    'pending'  => ['is-pending', 'fa-hourglass-half'],
    'released' => ['is-complete', 'fa-circle-check'],
    'rejected' => ['is-rejected', 'fa-circle-xmark'],
];
?>
<section class="hero">
  <div>
    <span class="eyebrow">CommFIMA · Finance</span>
    <h1>Fund <span class="grad-brand">Requests</span></h1>
    <p class="muted">File a request here and follow its decision. Approved requests are released, rejected ones carry the reviewer's remarks.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <button type="button" data-mechanism="fund" class="action-button is-warm"><i class="fa-solid fa-file-signature" aria-hidden="true"></i>File Fund Request</button>
    <?php if ($canReview): ?>
    <a href="<?= base_url('executive/fund-requests') ?>" class="action-button"><i class="fa-solid fa-gavel" aria-hidden="true"></i>Review Queue<?= $queueCount > 0 ? ' (' . $queueCount . ')' : '' ?></a>
    <?php endif ?>
  </div>
</section>

<?php if ($message = session()->getFlashdata('message')): ?><div class="panel fund-notice" role="status"><?= esc($message) ?></div><?php endif ?>
<?php if ($error = session()->getFlashdata('error')): ?><div class="panel fund-notice fund-notice-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<?php if ($warning = session()->getFlashdata('warning')): ?><div class="panel fund-notice" role="status"><?= esc($warning) ?></div><?php endif ?>

<section class="stats" aria-label="My fund request summary">
  <article class="panel stat">
    <span class="stat-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
    <div><p class="stat-label">Awaiting Review</p><p class="stat-value"><?= $counts['pending'] ?></p></div>
  </article>
  <article class="panel stat">
    <span class="stat-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
    <div><p class="stat-label">Released</p><p class="stat-value"><?= $counts['released'] ?></p></div>
  </article>
  <article class="panel stat">
    <span class="stat-icon"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i></span>
    <div><p class="stat-label">Rejected</p><p class="stat-value"><?= $counts['rejected'] ?></p></div>
  </article>
  <article class="panel stat">
    <span class="stat-icon"><i class="fa-solid fa-peso-sign" aria-hidden="true"></i></span>
    <div><p class="stat-label">Total Requested</p><p class="stat-value">₱<?= number_format($totalAmount, 2) ?></p></div>
  </article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div><h2 class="text-sm font-semibold">My Fund Requests</h2><p class="mt-1 text-[11px] text-slate-500">Latest 100 requests you filed. Open the attachments or print the summary from the links on each row.</p></div>
    <label class="w-full sm:max-w-sm"><span class="sr-only">Search my fund requests</span><input id="my-fund-search" class="field" type="search" placeholder="Search request code or event..."></label>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Request</th><th>Event</th><th>Amount</th><th>Status</th><th>Submitted</th><th>Decision</th><th>Documents</th></tr></thead>
      <tbody id="my-fund-rows">
        <?php if (!$requests): ?>
        <tr><td class="empty-state" colspan="7">You have not filed a fund request yet. Use File Fund Request to start one.</td></tr>
        <?php endif ?>
        <?php foreach ($requests as $request): ?>
        <?php
            $status = (string) $request['status'];
            $style  = $statusStyles[$status] ?? $statusStyles['pending'];
            $requestId = (int) $request['id'];
            $searchText = mb_strtolower(implode(' ', [(string) $request['request_code'], (string) $request['event_name'], (string) $request['complete_event_name']]));
        ?>
        <tr data-my-fund-row data-search="<?= esc($searchText) ?>">
          <td><strong class="font-medium text-slate-100"><?= esc($request['request_code']) ?></strong><span class="mt-1 block text-[10px] text-slate-500"><?= esc($request['project_head_name']) ?>, <?= esc($request['project_head_position']) ?></span></td>
          <td><?= esc($request['event_name']) ?><span class="mt-1 block text-[10px] text-slate-500"><?= esc($request['complete_event_name']) ?></span></td>
          <td class="whitespace-nowrap">₱<?= number_format((float) $request['total_amount'], 2) ?></td>
          <td><span class="status-tag <?= esc($style[0]) ?>"><i class="fa-solid <?= esc($style[1]) ?> mr-1.5" aria-hidden="true"></i><?= esc(daluyan_start_case($status)) ?></span></td>
          <td class="whitespace-nowrap"><?= esc($request['created_at']) ?></td>
          <td>
            <?php if ($status === 'pending'): ?>
            <span class="text-[11px] text-slate-500">Waiting for CommFIMA</span>
            <?php else: ?>
            <span class="text-[11px] text-slate-300"><?= esc(daluyan_start_case($status)) ?></span>
            <?php if (!empty($request['reviewed_at'])): ?><span class="mt-1 block text-[10px] text-slate-500"><?= esc($request['reviewed_at']) ?></span><?php endif ?>
            <?php if (!empty($request['review_remarks'])): ?><span class="mt-1 block text-[10px] text-slate-400"><?= esc($request['review_remarks']) ?></span><?php endif ?>
            <?php endif ?>
          </td>
          <td>
            <div class="flex flex-wrap gap-x-4 gap-y-2 text-[10px] font-semibold">
              <a class="inline-flex items-center gap-2 text-brandCyan" target="_blank" rel="noopener" href="<?= base_url('my-dashboard/fund/' . $requestId . '/file/resolution') ?>"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Resolution PDF</a>
              <a class="inline-flex items-center gap-2 text-slate-300 hover:text-white" target="_blank" rel="noopener" href="<?= base_url('my-dashboard/fund/' . $requestId . '/file/signature') ?>"><i class="fa-solid fa-signature" aria-hidden="true"></i>E-signature</a>
              <a class="inline-flex items-center gap-2 text-slate-300 hover:text-white" target="_blank" rel="noopener" href="<?= base_url('my-dashboard/fund/' . $requestId . '/summary') ?>"><i class="fa-solid fa-print" aria-hidden="true"></i>Print summary</a>
            </div>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
  <div id="my-fund-result-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Showing <?= count($requests) ?> of <?= count($requests) ?> requests</div>
</section>

<script>
(() => {
  const search = document.getElementById('my-fund-search');
  const rows = Array.from(document.querySelectorAll('[data-my-fund-row]'));
  const count = document.getElementById('my-fund-result-count');
  if (!search) return;

  function filter() {
    const query = search.value.trim().toLowerCase();
    let shown = 0;
    for (const row of rows) {
      const visible = !query || row.dataset.search.includes(query);
      row.hidden = !visible;
      if (visible) shown += 1;
    }
    count.textContent = `Showing ${shown} of ${rows.length} requests`;
  }

  search.addEventListener('input', filter);
})();
</script>
<?= $this->endSection() ?>
