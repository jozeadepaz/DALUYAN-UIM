<?php
/**
 * Leave review queue.
 *
 * Every pending leave request in the reviewer's scope is listed with the
 * decision form attached, so a reviewer can approve or reject without leaving
 * the page. Reviewed requests leave this queue and appear on the archive page.
 *
 * Variables expected from Executive::leave():
 *   $user           — current user array
 *   $canReviewLeave — whether the account holds a leave review permission
 *   $queue          — pending leave requests in review scope
 *   $summary        — pending / approved / rejected counts and oldest pending age
 */

$this->extend('layouts/dashboard');
$this->section('content');

$canImportMechanisms = daluyan_user_can($user, 'reports.view_all');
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
$leaveDays = static function (string $start, string $end): int {
    try {
        $from = new DateTimeImmutable($start, new DateTimeZone('UTC'));
        $to   = new DateTimeImmutable($end, new DateTimeZone('UTC'));
        return max(1, (int) $from->diff($to)->days + 1);
    } catch (Throwable $error) {
        return 1;
    }
};
$committeeChoices = [];
foreach ($queue as $request) {
    $committeeChoices[(string) $request['committeeKey']] = (string) $request['committee'];
}
ksort($committeeChoices);
?>
<style>
  .leave-decision .field { min-height: 4.6rem; }
  #leave-rows tr[hidden] { display: none; }
</style>

<section class="hero">
  <div>
    <span class="eyebrow">CommAIRS · Leave</span>
    <h1>Leave review <span class="grad-brand">queue</span></h1>
    <p class="muted">Approve or reject pending leave requests. Every decision records the reviewer, the timestamp, and the remarks; decided requests move to the archive.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <a href="<?= base_url('executive/archive?type=leave') ?>" class="action-button"><i class="fa-solid fa-box-archive" aria-hidden="true"></i>Open archive</a>
    <button type="button" data-mechanism="leave" class="action-button is-warm"><i class="fa-solid fa-file-signature" aria-hidden="true"></i>File leave request</button>
    <?php if ($canImportMechanisms): ?>
    <button type="button" data-mechanism-import="leave" class="action-button"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import leave Excel</button>
    <?php endif; ?>
  </div>
</section>

<?php if ($message = session()->getFlashdata('message')): ?>
<div class="rounded-xl border border-emerald-400/25 bg-emerald-400/10 px-4 py-3 text-xs text-emerald-200" role="status"><?= esc($message) ?></div>
<?php endif; ?>
<?php if ($error = session()->getFlashdata('error')): ?>
<div class="rounded-xl border border-rose-400/25 bg-rose-400/10 px-4 py-3 text-xs text-rose-200" role="alert"><?= esc($error) ?></div>
<?php endif; ?>

<section class="stats" aria-label="Leave review summary">
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span><div><div class="stat-label">Awaiting decision</div><div class="stat-value"><?= (int) $summary['pending'] ?></div><div class="subtle">Pending requests in your scope</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span><div><div class="stat-label">Approved</div><div class="stat-value"><?= (int) $summary['approved'] ?></div><div class="subtle">Approved requests in your scope</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i></span><div><div class="stat-label">Rejected</div><div class="stat-value"><?= (int) $summary['rejected'] ?></div><div class="subtle">Rejected requests in your scope</div></div></article>
  <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-clock" aria-hidden="true"></i></span><div><div class="stat-label">Oldest pending</div><div class="stat-value"><?= (int) $summary['oldestPendingDays'] ?><span class="text-sm font-medium text-slate-400"> day<?= (int) $summary['oldestPendingDays'] === 1 ? '' : 's' ?></span></div><div class="subtle">Waiting since submission</div></div></article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
    <div>
      <h2 class="text-sm font-semibold">Pending leave requests</h2>
      <p class="mt-1 text-[11px] text-slate-500">Requests stay here until a reviewer decides. Rejections require remarks.</p>
    </div>
    <div class="grid w-full gap-3 sm:grid-cols-2 lg:max-w-xl">
      <label><span class="sr-only">Search pending leave requests</span><input id="leave-search" class="field" type="search" placeholder="Search officer, committee, reason..."></label>
      <label><span class="sr-only">Filter by committee</span><select id="leave-committee" class="field">
        <option value="">All committees</option>
        <?php foreach ($committeeChoices as $key => $label): ?>
        <option value="<?= esc($key) ?>"><?= esc($label) ?></option>
        <?php endforeach; ?>
      </select></label>
    </div>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Officer</th><th>Committee</th><th>Leave dates</th><th>Reason</th><th>Submitted</th><th>Decision</th></tr></thead>
      <tbody id="leave-rows">
        <?php if ($queue === []): ?>
        <tr><td class="empty-state" colspan="6"><?= $canReviewLeave ? 'No leave requests are awaiting a decision in your scope.' : 'Your account can view the queue but does not hold a leave review permission.' ?></td></tr>
        <?php endif; ?>
        <?php foreach ($queue as $request): ?>
        <?php
        $requestId = (int) $request['id'];
        $searchText = strtolower(implode(' ', [
            (string) $request['name'], (string) $request['email'], (string) $request['position'],
            (string) $request['committeeKey'], (string) $request['committee'],
            (string) $request['reason'], (string) $request['startDate'], (string) $request['endDate'],
        ]));
        ?>
        <tr data-leave-row data-committee="<?= esc($request['committeeKey']) ?>" data-search="<?= esc($searchText) ?>">
          <td>
            <strong class="font-medium text-slate-100"><?= esc($request['name']) ?></strong>
            <span class="mt-1 block text-[10px] text-slate-500"><?= esc($request['email']) ?></span>
            <span class="mt-1 block text-[10px] text-slate-400"><?= esc($request['position']) ?></span>
          </td>
          <td><?= esc($request['committee']) ?></td>
          <td class="whitespace-nowrap">
            <?= esc($request['startDate']) ?> – <?= esc($request['endDate']) ?>
            <span class="mt-1 block text-[10px] text-slate-500"><?= $leaveDays((string) $request['startDate'], (string) $request['endDate']) ?> day<?= $leaveDays((string) $request['startDate'], (string) $request['endDate']) === 1 ? '' : 's' ?></span>
          </td>
          <td class="max-w-xs whitespace-normal text-[11px] leading-relaxed"><?= esc($request['reason']) ?></td>
          <td class="whitespace-nowrap text-[11px]">
            <?= esc($manilaTime((string) $request['createdAt'])) ?>
            <span class="mt-1 block text-[10px] <?= (int) $request['daysPending'] > 2 ? 'text-brandAmber' : 'text-slate-500' ?>">
              <?= (int) $request['daysPending'] === 0 ? 'Today' : (int) $request['daysPending'] . ' day' . ((int) $request['daysPending'] === 1 ? '' : 's') . ' waiting' ?>
            </span>
            <?php if ((string) $request['submittedBy'] !== ''): ?>
            <span class="mt-1 block text-[10px] text-slate-500">Filed by <?= esc($request['submittedBy']) ?></span>
            <?php endif; ?>
          </td>
          <td>
            <?php if ($canReviewLeave): ?>
            <form method="post" action="<?= base_url('executive/leave/' . $requestId . '/review') ?>" class="leave-decision min-w-56 space-y-2">
              <input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>">
              <label class="sr-only" for="leave-remarks-<?= $requestId ?>">Review remarks</label>
              <textarea id="leave-remarks-<?= $requestId ?>" class="field w-full" name="remarks" rows="2" maxlength="2000" placeholder="Remarks (required for rejection)"></textarea>
              <div class="flex flex-wrap gap-2">
                <button type="submit" class="action-button" name="decision" value="approved"><i class="fa-solid fa-circle-check" aria-hidden="true"></i>Approve</button>
                <button type="submit" class="action-button is-warm" name="decision" value="rejected"><i class="fa-solid fa-circle-xmark" aria-hidden="true"></i>Reject</button>
              </div>
            </form>
            <?php else: ?>
            <span class="text-[10px] text-slate-500">Read only</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">
    <span id="leave-result-count">Showing <?= count($queue) ?> of <?= count($queue) ?> pending requests</span>
    <span>Decided requests move to the <a class="text-brandCyan hover:text-white" href="<?= base_url('executive/archive?type=leave') ?>">archive</a>.</span>
  </div>
</section>

<script>
  const leaveRows = Array.from(document.querySelectorAll('#leave-rows tr[data-leave-row]'));
  const leaveSearch = document.getElementById('leave-search');
  const leaveCommittee = document.getElementById('leave-committee');
  const leaveCount = document.getElementById('leave-result-count');

  function filterLeaveRows() {
    const query = leaveSearch.value.trim().toLowerCase();
    const committee = leaveCommittee.value;
    let shown = 0;
    for (const row of leaveRows) {
      const visible = (!query || row.dataset.search.includes(query))
        && (!committee || row.dataset.committee === committee);
      row.hidden = !visible;
      if (visible) shown += 1;
    }
    leaveCount.textContent = `Showing ${shown} of ${leaveRows.length} pending requests`;
  }

  leaveSearch.addEventListener('input', filterLeaveRows);
  leaveCommittee.addEventListener('change', filterLeaveRows);

  const leaveBadge = document.getElementById('sidebar-leave-count');
  if (leaveBadge) leaveBadge.textContent = '<?= (int) $summary['pending'] ?>';
</script>

<?= $this->endSection() ?>
