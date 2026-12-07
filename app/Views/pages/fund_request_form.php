<?php
/**
 * A signature saved from the profile page is attached automatically, so the
 * officer only uploads an image here when they want a different one for this
 * single request.
 */
$savedSignature = isset($user['id']) && function_exists('daluyan_user_signature')
    ? daluyan_user_signature((int) $user['id'])
    : null;
?>
<section id="fund-request" class="fund-form-section">
  <div class="fund-form-card">
    <span class="eyebrow">CommFIMA · Funding</span>
    <h2>Submit A Fund Request</h2>
    <p class="fund-form-intro">Attach the approved resolution and the project head’s e-signature. Your signed-in university email will be recorded automatically.</p>
    <?php if ($error = session()->getFlashdata('error')): ?><p class="fund-form-error" role="alert"><?= esc($error) ?></p><?php endif ?>
    <form action="<?= base_url('fund-requests') ?>" method="post" enctype="multipart/form-data" class="fund-form">
      <?= csrf_field() ?>
      <label>Requesting email<input class="field" type="email" value="<?= esc($user['email']) ?>" readonly></label>
      <label>Total amount (PHP)<input class="field" type="number" name="total_amount" min="0.01" step="0.01" required></label>
      <label>Event name<input class="field" type="text" name="event_name" maxlength="180" required></label>
      <label>Complete event name<input class="field" type="text" name="complete_event_name" maxlength="255" required></label>
      <label>Project head name<input class="field" type="text" name="project_head_name" maxlength="200" value="<?= esc($user['name'] ?? '') ?>" required></label>
      <label>Project head position<input class="field" type="text" name="project_head_position" maxlength="120" value="<?= esc($user['position'] ?? '') ?>" required></label>
      <label>Resolution PDF <span class="subtle">Up to 100 MB</span><input class="field" type="file" name="resolution_pdf" accept="application/pdf,.pdf" required></label>
      <?php if (is_array($savedSignature)): ?>
      <div class="fund-signature">
        <img src="<?= base_url('profile/signature') ?>?v=<?= rawurlencode((string) ($savedSignature['uploadedAt'] ?? '1')) ?>" alt="Your saved e-signature">
        <span class="fund-signature-copy">
          <strong>Saved e-signature on file</strong>
          <span>This request attaches your saved signature automatically. <a href="<?= base_url('profile') ?>">Manage e-signature</a></span>
        </span>
      </div>
      <input type="hidden" name="use_saved_signature" value="1">
      <label>Replace for this request only <span class="subtle">Optional · PNG, JPG, or WEBP up to 10 MB</span><input class="field" type="file" name="esignature" accept="image/png,image/jpeg,image/webp"></label>
      <label class="fund-consent fund-consent-inline"><input type="checkbox" name="remember_signature" value="1"><span>Also replace my saved e-signature with the image uploaded here.</span></label>
      <?php else: ?>
      <label>E-signature <span class="subtle">PNG, JPG, or WEBP up to 10 MB</span><input class="field" type="file" name="esignature" accept="image/png,image/jpeg,image/webp" required></label>
      <label class="fund-consent fund-consent-inline"><input type="checkbox" name="remember_signature" value="1"><span>Save this e-signature to <a class="fund-link" href="<?= base_url('profile') ?>">My Profile</a> so future requests attach it automatically.</span></label>
      <p class="fund-hint">Uploading the same signature on every request? Save it once in <a href="<?= base_url('profile') ?>">My Profile</a> instead.</p>
      <?php endif ?>
      <label class="fund-consent"><input type="checkbox" name="privacy_consent" value="1" required><span>I consent to the processing of these details and documents by the Supreme Student Council for fund request review, audit, and notification. Access is limited to authorized reviewers.</span></label>
      <button class="fund-button" type="submit">Submit Fund Request</button>
      <?php if (daluyan_can_review_fund_requests($user)): ?>
        <div class="fund-import-row">
          <span class="fund-import-copy">
            <strong>Filing already-approved requests?</strong>
            Import a spreadsheet of the council records instead of typing one form per project.
          </span>
          <button class="fund-button fund-button-secondary" type="button" data-mechanism-import="fund">
            <i class="fa-solid fa-file-import" aria-hidden="true"></i>
            <span>Import from Excel</span>
          </button>
        </div>
      <?php endif ?>
    </form>
  </div>
</section>
