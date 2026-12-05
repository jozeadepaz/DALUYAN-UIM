<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<section class="hero">
  <div><span class="eyebrow">CommFIMA</span><h1>Fund request <span class="grad-brand">review</span></h1><p class="muted">Review resolution files, approval amounts, and event details.</p></div>
</section>
<?php if ($message = session()->getFlashdata('message')): ?><div class="panel fund-notice" role="status"><?= esc($message) ?></div><?php endif ?>
<?php if ($error = session()->getFlashdata('error')): ?><div class="panel fund-notice fund-notice-error" role="alert"><?= esc($error) ?></div><?php endif ?>
<section class="panel overflow-hidden">
  <div class="table-shell"><table><thead><tr><th>Request</th><th>Event and project head</th><th>Amount</th><th>Submitted by</th><th>Status</th><th>Files / summary</th><th>Review</th></tr></thead><tbody>
  <?php if (!$requests): ?><tr><td colspan="7" class="empty-state">No fund requests have been submitted.</td></tr><?php endif ?>
  <?php foreach ($requests as $request): ?>
    <tr>
      <td><strong><?= esc($request['request_code']) ?></strong><br><span class="subtle"><?= esc($request['created_at']) ?></span></td>
      <td><?= esc($request['event_name']) ?><br><span class="subtle"><?= esc($request['complete_event_name']) ?> · <?= esc($request['project_head_name']) ?>, <?= esc($request['project_head_position']) ?></span></td>
      <td>₱<?= number_format((float) $request['total_amount'], 2) ?></td>
      <td><?= esc($request['submitter_email']) ?><br><?php if ($request['confirmation_email_status'] !== 'sent'): ?><form method="post" action="<?= base_url('executive/fund-requests/' . $request['id'] . '/retry-confirmation') ?>"><input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>"><button class="fund-link" type="submit">Retry confirmation</button></form><?php endif ?></td>
      <td><span class="status-tag"><?= esc(ucfirst($request['status'])) ?></span><br><span class="subtle">Email: <?= esc($request['notification_email_status']) ?></span></td>
      <td><a class="fund-link" target="_blank" rel="noopener" href="<?= base_url('executive/fund-requests/' . $request['id'] . '/file/resolution') ?>">Resolution PDF</a><br><a class="fund-link" target="_blank" rel="noopener" href="<?= base_url('executive/fund-requests/' . $request['id'] . '/file/signature') ?>">E-signature</a><br><a class="fund-link" target="_blank" rel="noopener" href="<?= base_url('executive/fund-requests/' . $request['id'] . '/summary') ?>">Print summary</a></td>
      <td><?php if ($request['status'] === 'pending'): ?><form method="post" action="<?= base_url('executive/fund-requests/' . $request['id'] . '/review') ?>" class="fund-review-form"><input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>"><label class="sr-only" for="remarks-<?= $request['id'] ?>">Review remarks</label><textarea id="remarks-<?= $request['id'] ?>" class="field" name="remarks" rows="2" placeholder="Remarks (required for rejection)"></textarea><div class="fund-review-actions"><button class="fund-button" name="decision" value="released">Release</button><button class="fund-button fund-button-secondary" name="decision" value="rejected">Reject</button></div></form><?php elseif ($request['notification_email_status'] !== 'sent'): ?><form method="post" action="<?= base_url('executive/fund-requests/' . $request['id'] . '/retry-email') ?>"><input type="hidden" name="<?= esc(csrf_token()) ?>" value="<?= esc(csrf_hash()) ?>"><button class="fund-link" type="submit">Retry email</button></form><?php else: ?><?= esc($request['review_remarks'] ?: '—') ?><?php endif ?></td>
    </tr>
  <?php endforeach ?>
  </tbody></table></div>
</section>
<?= $this->endSection() ?>
