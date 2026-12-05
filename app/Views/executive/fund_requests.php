<?php
/**
 * Fund request review queue — CommFIMA, Finance Officers, and advisers.
 *
 * Reads like the rest of the workspace: a hero, a card grid for the queue, and
 * two supporting panels, so the review page matches the other review tabs.
 *
 * Variables expected from FundRequests::index():
 *   $user        — current user array
 *   $requests    — pending fund_requests rows
 *   $counts      — totals per status
 *   $totalAmount — all-time requested amount
 */

$counts      = $counts ?? ['pending' => count($requests), 'released' => 0, 'rejected' => 0];
$totalAmount = $totalAmount ?? 0.0;

$statusStyles = [
    'pending'  => ['is-pending', 'fa-hourglass-half', 'border-brandAmber/20 bg-brandAmber/10 text-brandAmber'],
    'released' => ['is-complete', 'fa-circle-check', 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300'],
    'rejected' => ['', 'fa-circle-xmark', 'border-rose-400/20 bg-rose-400/10 text-rose-300'],
];
$backHref = daluyan_is_executive_workspace_user($user) ? base_url('executive/dashboard') : base_url('my-dashboard');

$eventChoices = [];
foreach ($requests as $request) {
    $eventChoices[(string) $request['event_name']] = true;
}
$eventChoices = array_keys($eventChoices);
sort($eventChoices, SORT_NATURAL | SORT_FLAG_CASE);
?>
<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<style>
  .fund-card[hidden] { display: none; }
</style>

<section class="hero">
  <div>
    <span class="eyebrow">CommFIMA · Finance</span>
    <h1>Fund request <span class="grad-brand">review</span></h1>
    <p class="muted">Check the approved resolution, the release amount, and the e-signature before releasing or rejecting a request. Released and rejected requests are filed in the Archive.</p>
  </div>
  <div class="flex flex-wrap gap-2">
    <?php if (daluyan_is_executive_workspace_user($user)): ?>
    <a href="<?= base_url('executive/archive?type=fund') ?>" class="action-button"><i class="fa-solid fa-box-archive" aria-hidden="true"></i>Open archive</a>
    <?php endif ?>
    <a href="<?= $backHref ?>" class="action-button"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Back to workspace</a>
  </div>
</section>

<?php if ($message = session()->getFlashdata('message')): ?><div class="panel fund-notice" role="status"><?= esc($message) ?></div><?php endif ?>
<?php if ($error = session()->getFlashdata('error')): ?><div class="panel fund-notice fund-notice-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<?php if ($warning = session()->getFlashdata('warning')): ?><div class="panel fund-notice" role="status"><?= esc($warning) ?></div><?php endif ?>

<section class="stats" aria-label="Fund request summary">
  <article class="panel stat">
    <span class="stat-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
    <div><p class="stat-label">Awaiting review</p><p class="stat-value"><?= $counts['pending'] ?></p></div>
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
    <div><p class="stat-label">Total requested</p><p class="stat-value">₱<?= number_format($totalAmount, 2) ?></p></div>
  </article>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-3">
      <span class="grid h-11 w-11 flex-none place-items-center rounded-xl border border-brandCyan/20 bg-brandCyan/10 text-brandCyan"><i class="fa-solid fa-file-invoice-dollar" aria-hidden="true"></i></span>
      <div><h2 class="text-sm font-semibold">Review queue</h2><p class="mt-1 text-[11px] text-slate-500">Requests stay here until a reviewer releases or rejects them. Decisions move to the Archive. Rejections need remarks.</p></div>
    </div>
    <span class="status-tag is-pending"><i class="fa-solid fa-hourglass-half mr-1.5" aria-hidden="true"></i><?= $counts['pending'] ?> awaiting decision</span>
  </div>
  <div class="flex flex-col gap-2 border-b border-white/5 px-4 py-3 sm:flex-row sm:items-end">
    <label class="w-full sm:max-w-sm"><span class="sr-only">Search pending fund requests</span><input id="fund-search" class="field" type="search" placeholder="Search request code, event, or submitter..."></label>
    <label class="w-full sm:w-64"><span class="sr-only">Filter by event</span><select id="fund-event" class="field">
      <option value="">All events</option>
      <?php foreach ($eventChoices as $eventChoice): ?>
      <option value="<?= esc($eventChoice) ?>"><?= esc($eventChoice) ?></option>
      <?php endforeach ?>
    </select></label>
  </div>
  <div class="grid gap-3 p-4 sm:grid-cols-2 xl:grid-cols-3">
    <?php if (!$requests): ?>
    <p class="empty-state sm:col-span-2 xl:col-span-3">No fund requests are waiting for review. New submissions appear here; released and rejected requests are filed in the Archive.</p>
    <?php endif ?>
    <p id="fund-no-match" class="empty-state sm:col-span-2 xl:col-span-3" hidden>No pending requests match these filters.</p>
    <?php foreach ($requests as $request): ?>
    <?php
        $status    = (string) $request['status'];
        $style     = $statusStyles[$status] ?? $statusStyles['pending'];
        $requestId = (int) $request['id'];
        $searchText = mb_strtolower(implode(' ', [
            (string) $request['request_code'], (string) $request['event_name'],
            (string) $request['complete_event_name'], (string) $request['project_head_name'],
            (string) $request['project_head_position'], (string) $request['submitter_email'],
        ]));
    ?>
    <article class="fund-card flex flex-col gap-4 rounded-2xl border border-white/10 bg-white/[.025] p-5 transition hover:-translate-y-1 hover:border-brandCyan/30 hover:bg-brandCyan/[.045]" data-fund-card data-event="<?= esc($request['event_name']) ?>" data-search="<?= esc($searchText) ?>">
      <header class="flex items-start justify-between gap-3">
        <div class="min-w-0">
          <span class="subtle"><?= esc($request['request_code']) ?></span>
          <p class="mt-1 text-lg font-semibold leading-tight">₱<?= number_format((float) $request['total_amount'], 2) ?></p>
        </div>
        <span class="status-tag <?= esc($style[0]) ?>"><i class="fa-solid <?= esc($style[1]) ?> mr-1.5" aria-hidden="true"></i><?= esc(ucfirst($status)) ?></span>
      </header>

      <div class="flex items-start gap-3">
        <span class="grid h-9 w-9 flex-none place-items-center rounded-lg border <?= esc($style[2]) ?>"><i class="fa-solid fa-calendar-days" aria-hidden="true"></i></span>
        <div class="min-w-0">
          <h3 class="text-sm font-semibold"><?= esc($request['event_name']) ?></h3>
          <p class="mt-1 text-[11px] leading-relaxed text-slate-400"><?= esc($request['complete_event_name']) ?></p>
        </div>
      </div>

      <dl class="grid gap-1 text-[11px] text-slate-400">
        <div class="flex justify-between gap-3"><dt class="text-slate-500">Project head</dt><dd class="text-right text-slate-300"><?= esc($request['project_head_name']) ?>, <?= esc($request['project_head_position']) ?></dd></div>
        <div class="flex justify-between gap-3"><dt class="text-slate-500">Submitted by</dt><dd class="truncate text-right text-slate-300"><?= esc($request['submitter_email']) ?></dd></div>
        <div class="flex justify-between gap-3"><dt class="text-slate-500">Submitted</dt><dd class="text-right"><?= esc($request['created_at']) ?></dd></div>
        <div class="flex justify-between gap-3"><dt class="text-slate-500">Emails</dt><dd class="text-right">Confirmation: <?= esc($request['confirmation_email_status']) ?> · Decision: <?= esc($request['notification_email_status']) ?></dd></div>
      </dl>

      <div class="flex flex-wrap gap-x-4 gap-y-2 text-[10px] font-semibold">
        <a class="inline-flex items-center gap-2 text-brandCyan" target="_blank" rel="noopener" href="<?= base_url('executive/fund-requests/' . $requestId . '/file/resolution') ?>"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i>Resolution PDF</a>
        <a class="inline-flex items-center gap-2 text-slate-300 hover:text-white" target="_blank" rel="noopener" href="<?= base_url('executive/fund-requests/' . $requestId . '/file/signature') ?>"><i class="fa-solid fa-signature" aria-hidden="true"></i>E-signature</a>
        <a class="inline-flex items-center gap-2 text-slate-300 hover:text-white" target="_blank" rel="noopener" href="<?= base_url('executive/fund-requests/' . $requestId . '/summary') ?>"><i class="fa-solid fa-print" aria-hidden="true"></i>Print summary</a>
      </div>

      <?php if ($request['confirmation_email_status'] !== 'sent'): ?>
      <form method="post" action="<?= base_url('executive/fund-requests/' . $requestId . '/retry-confirmation') ?>">
        <input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>">
        <button class="fund-link" type="submit">Retry confirmation email</button>
      </form>
      <?php endif ?>

      <?php if ($status === 'pending'): ?>
      <details class="rounded-xl border border-white/10 bg-black/20">
        <summary class="cursor-pointer list-none px-3 py-2 text-[11px] font-semibold text-brandCyan"><i class="fa-solid fa-gavel mr-2" aria-hidden="true"></i>Review this request</summary>
        <form method="post" action="<?= base_url('executive/fund-requests/' . $requestId . '/review') ?>" class="grid gap-2 p-3">
          <input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>">
          <label class="sr-only" for="remarks-<?= $requestId ?>">Review remarks</label>
          <textarea id="remarks-<?= $requestId ?>" class="field" name="remarks" rows="2" placeholder="Remarks (required for rejection)"></textarea>
          <div class="flex flex-wrap gap-2">
            <button class="fund-button" name="decision" value="released"><i class="fa-solid fa-circle-check mr-2" aria-hidden="true"></i>Release</button>
            <button class="fund-button fund-button-secondary" name="decision" value="rejected"><i class="fa-solid fa-circle-xmark mr-2" aria-hidden="true"></i>Reject</button>
          </div>
        </form>
      </details>
      <?php else: ?>
      <div class="rounded-xl border border-white/10 bg-black/20 px-3 py-2 text-[11px] leading-relaxed text-slate-400">
        <span class="font-semibold text-slate-300"><?= esc(ucfirst($status)) ?></span><?= $request['reviewed_at'] ? ' · ' . esc($request['reviewed_at']) : '' ?>
        <p class="mt-1"><?= esc($request['review_remarks'] ?: 'No review remarks recorded.') ?></p>
        <?php if ($request['notification_email_status'] !== 'sent'): ?>
        <form method="post" action="<?= base_url('executive/fund-requests/' . $requestId . '/retry-email') ?>" class="mt-1">
          <input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>">
          <button class="fund-link" type="submit">Retry decision email</button>
        </form>
        <?php endif ?>
      </div>
      <?php endif ?>
    </article>
    <?php endforeach ?>
  </div>
  <div class="flex flex-wrap items-center justify-between gap-2 border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">
    <span id="fund-result-count">Showing <?= count($requests) ?> of <?= count($requests) ?> pending requests</span>
    <span>Decided requests move to the Archive.</span>
  </div>
</section>
<script>
  const fundCards = Array.from(document.querySelectorAll('[data-fund-card]'));
  const fundSearch = document.getElementById('fund-search');
  const fundEvent = document.getElementById('fund-event');
  const fundResultCount = document.getElementById('fund-result-count');
  const fundNoMatch = document.getElementById('fund-no-match');

  function filterFundRequests() {
    const query = fundSearch.value.trim().toLowerCase();
    const event = fundEvent.value;
    let shown = 0;
    for (const card of fundCards) {
      const visible = (!query || card.dataset.search.includes(query))
        && (!event || card.dataset.event === event);
      card.hidden = !visible;
      if (visible) shown += 1;
    }
    fundNoMatch.hidden = shown > 0 || fundCards.length === 0;
    fundResultCount.textContent = `Showing ${shown} of ${fundCards.length} pending requests`;
  }

  fundSearch.addEventListener('input', filterFundRequests);
  fundEvent.addEventListener('change', filterFundRequests);
  filterFundRequests();
</script>

<section class="grid gap-5 lg:grid-cols-[1.2fr_.8fr]">
  <article class="panel p-5 sm:p-6">
    <span class="eyebrow">Review workflow</span>
    <h2 class="mt-3 text-lg font-semibold">Open a request before you decide</h2>
    <p class="mt-2 max-w-2xl text-xs leading-relaxed text-slate-400">Each card links to the resolution PDF, the project head's e-signature, and a printable summary. Open the request, confirm the amount and event details, then release it or reject it with remarks. The submitting officer is emailed the decision automatically.</p>
    <button type="button" data-mechanism="fund" class="action-button is-warm mt-5"><i class="fa-solid fa-file-signature" aria-hidden="true"></i>Open the fund request form</button>
  </article>
  <article class="panel p-5 sm:p-6">
    <span class="eyebrow">Access and scope</span>
    <h2 class="mt-3 text-lg font-semibold">Who can review</h2>
    <p class="mt-2 text-xs leading-relaxed text-slate-400">Advisers, executives, the Finance Officer and Deputy Finance Officer, and every CommFIMA member can open this queue. Other officers only see their own confirmation page after submitting. Every action records the reviewer and is limited to requests that are still pending.</p>
    <a href="<?= esc($backHref) ?>" class="mt-5 inline-flex items-center gap-2 text-xs font-semibold text-brandCyan hover:text-white">Back to dashboard <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
  </article>
</section>
<?= $this->endSection() ?>
