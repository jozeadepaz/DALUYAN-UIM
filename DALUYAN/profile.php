<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';

daluyan_session_start();
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');

// Profile::index already resolved the signed-in account; the fallback keeps the
// page working if it is ever included without view data.
$currentUser = isset($user) && is_array($user) ? $user : daluyan_current_user();
if ($currentUser === null) {
    header('Location: login');
    exit;
}

$accountId = (int) $currentUser['id'];
$account = isset($profile) && is_array($profile) ? $profile : daluyan_user_profile($accountId);
if ($account === null) {
    http_response_code(404);
    echo 'Account not found.';
    exit;
}
$savedSignature = isset($signature) ? $signature : daluyan_user_signature($accountId);

$roleLabels = [
    'adviser'           => 'Adviser',
    'executive'         => 'Executive',
    'higher_executive'  => 'Higher Executive',
    'committee_head'    => 'Committee Head',
    'committee_co_head' => 'Committee Co-Head',
    'committee_member'  => 'Committee Member',
    'governor'          => 'Governor',
    'officer'           => 'Council Officer',
];
$roleKey = (string) ($account['role'] ?? 'officer');
$roleLabel = $roleLabels[$roleKey] ?? ucfirst(str_replace('_', ' ', $roleKey));
$workspaceHref = daluyan_is_executive_workspace_user($account) ? 'executive/dashboard' : 'my-dashboard';

$words = preg_split('/\s+/', trim((string) $account['name'])) ?: [];
$initials = '';
foreach (array_slice($words, 0, 2) as $word) {
    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
}
if ($initials === '') {
    $initials = 'SS';
}

$signatureDate = null;
if (is_array($savedSignature) && !empty($savedSignature['uploadedAt'])) {
    $timestamp = strtotime((string) $savedSignature['uploadedAt']);
    if ($timestamp !== false) {
        $signatureDate = date('M j, Y g:i A', $timestamp);
    }
}
$joinedDate = null;
if (!empty($account['joinedAt'])) {
    $timestamp = strtotime((string) $account['joinedAt']);
    if ($timestamp !== false) {
        $joinedDate = date('M j, Y', $timestamp);
    }
}

$noticeMessage = session()->getFlashdata('message');
$noticeError = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#101a2b">
  <title>My Profile | DALUYAN SSC-UIM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/brand.css') ?>">
  <style>
    :root {
      color-scheme: dark;
      --cyan: #55CFF5;
      --teal: #0088B3;
      --orange: #FF6F32;
      --amber: #EEA61C;
      --base: #101a2b;
      --surface: #182437;
      --muted: #a9b8cc;
      --muted-dim: #8b9ab0;
      --line: rgba(255,255,255,.14);
      --line-soft: rgba(255,255,255,.10);
      font-family: Poppins, sans-serif;
      background: var(--base);
      color: #f3f4f6;
    }
    * { box-sizing: border-box; }
    body { min-height: 100vh; margin: 0; background: var(--base); line-height: 1.6; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
    a { color: inherit; text-decoration: none; }
    button, input { font: inherit; color: inherit; }
    button { cursor: pointer; }
    :focus-visible { outline: 2px solid var(--cyan); outline-offset: 3px; }
    .ambient { position: fixed; inset: 0; z-index: 0; overflow: hidden; pointer-events: none; }
    .ambient span { position: absolute; display: block; border-radius: 50%; filter: blur(130px); opacity: .32; }
    .ambient span:nth-child(1) { top: -12rem; left: -10rem; width: 30rem; height: 30rem; background: rgba(85,207,245,.35); }
    .ambient span:nth-child(2) { top: 26%; right: -14rem; width: 30rem; height: 30rem; background: rgba(0,136,179,.3); }
    .ambient span:nth-child(3) { bottom: -16rem; left: 26%; width: 26rem; height: 26rem; background: rgba(255,111,50,.2); }
    .profile-shell { position: relative; z-index: 1; min-height: 100vh; background: linear-gradient(135deg,rgba(85,207,245,.045),transparent 46%); }
    .wrap { width: min(100% - 2.5rem, 1040px); margin-inline: auto; }
    .topbar { position: sticky; top: 0; z-index: 30; border-bottom: 1px solid var(--line-soft); background: rgba(16,26,43,.88); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
    .topbar-inner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: .8rem; min-height: 4.5rem; }
    .brand { display: inline-flex; align-items: center; gap: .7rem; }
    .brand-mark { display: grid; place-items: center; width: 2.35rem; height: 2.35rem; border: 1px solid rgba(85,207,245,.35); border-radius: .7rem; background: rgba(85,207,245,.12); color: var(--cyan); }
    .brand-name { display: block; font-size: .82rem; font-weight: 700; letter-spacing: .1em; }
    .brand-sub { display: block; color: var(--muted-dim); font-size: .55rem; letter-spacing: .18em; text-transform: uppercase; }
    .topbar-actions { display: flex; align-items: center; gap: .5rem; }
    main { padding: clamp(2rem, 5vw, 3.4rem) 0 2rem; }
    .hero { margin-bottom: 1.4rem; }
    .eyebrow { display: inline-flex; align-items: center; gap: .5rem; color: var(--cyan); font-size: .62rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; }
    .eyebrow::before { content: ''; width: .4rem; height: .4rem; border-radius: 50%; background: var(--cyan); box-shadow: 0 0 10px rgba(85,207,245,.8); }
    h1 { margin: .65rem 0 .35rem; font-size: clamp(1.9rem, 4.2vw, 2.7rem); font-weight: 800; letter-spacing: -.03em; line-height: 1.1; }
    .grad-brand { background: linear-gradient(120deg,var(--cyan),var(--orange) 58%,var(--amber)); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .muted { margin: 0; color: var(--muted); font-size: .76rem; line-height: 1.75; max-width: 46rem; }
    .subtle { color: var(--muted-dim); font-size: .6rem; font-weight: 400; }
    .grid { display: grid; grid-template-columns: minmax(0,.92fr) minmax(0,1.08fr); gap: 1.1rem; align-items: start; }
    .card { overflow: hidden; border: 1px solid var(--line); border-radius: 1.1rem; background: rgba(23,35,57,.72); box-shadow: 0 14px 36px rgba(0,0,0,.24), inset 0 1px 1px rgba(255,255,255,.07); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
    .card-head { display: flex; align-items: center; gap: .8rem; padding: 1rem 1.2rem; border-bottom: 1px solid var(--line-soft); }
    .card-icon { display: grid; place-items: center; flex: 0 0 auto; width: 2.3rem; height: 2.3rem; border: 1px solid rgba(85,207,245,.3); border-radius: .7rem; background: rgba(85,207,245,.1); color: var(--cyan); }
    .card-head h2 { margin: 0; font-size: .88rem; font-weight: 600; }
    .card-head p { margin: .2rem 0 0; color: var(--muted-dim); font-size: .63rem; line-height: 1.6; }
    .card-body { padding: 1.1rem 1.2rem 1.25rem; }
    .identity { display: flex; align-items: center; gap: .95rem; padding-bottom: 1.1rem; border-bottom: 1px solid var(--line-soft); }
    .avatar { display: grid; flex: 0 0 auto; place-items: center; width: 3.9rem; height: 3.9rem; border: 1px solid rgba(85,207,245,.35); border-radius: 1rem; background: linear-gradient(135deg,rgba(0,136,179,.55),rgba(85,207,245,.25)); color: #fff; font-size: 1.2rem; font-weight: 700; letter-spacing: .02em; }
    .identity-name { margin: 0; font-size: 1rem; font-weight: 700; line-height: 1.3; }
    .identity-role { margin: .2rem 0 0; color: var(--cyan); font-size: .64rem; font-weight: 600; }
    .kv { display: grid; gap: .8rem; margin-top: 1.05rem; }
    .kv-row { display: grid; gap: .15rem; }
    .kv-label { color: var(--muted-dim); font-size: .55rem; font-weight: 600; letter-spacing: .12em; text-transform: uppercase; }
    .kv-value { color: #e2e8f0; font-size: .72rem; overflow-wrap: anywhere; }
    .chips { display: flex; flex-wrap: wrap; gap: .4rem; }
    .chip { display: inline-flex; align-items: center; gap: .35rem; padding: .25rem .55rem; border: 1px solid rgba(85,207,245,.22); border-radius: 999px; background: rgba(85,207,245,.07); color: #cdeffa; font-size: .58rem; }
    .status-tag { display: inline-flex; align-items: center; gap: .35rem; padding: .22rem .55rem; border: 1px solid rgba(52,211,153,.28); border-radius: 999px; background: rgba(52,211,153,.08); color: #86efac; font-size: .56rem; }
    .status-tag i { font-size: .4rem; }
    .status-tag.is-inactive { border-color: rgba(251,113,133,.3); background: rgba(251,113,133,.08); color: #fda4af; }
    .button { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; padding: .62rem .95rem; border: 1px solid rgba(255,255,255,.18); border-radius: .75rem; background: rgba(255,255,255,.07); color: #e2e8f0; font-size: .7rem; font-weight: 600; transition: transform .2s ease, border-color .2s ease, background-color .2s ease; }
    .button:hover { transform: translateY(-1px); border-color: rgba(85,207,245,.5); background: rgba(255,255,255,.12); }
    .button-primary { border-color: transparent; background: linear-gradient(135deg,var(--teal),var(--cyan)); color: #06121a; }
    .button-primary:hover { filter: brightness(1.07); }
    .button-danger { border-color: rgba(251,113,133,.35); background: rgba(251,113,133,.1); color: #fecdd3; }
    .form { display: grid; gap: 1.05rem; }
    .field-label { display: grid; gap: .4rem; color: #cbd5e1; font-size: .66rem; font-weight: 600; }
    .field { width: 100%; padding: .68rem .78rem; border: 1px solid rgba(255,255,255,.16); border-radius: .65rem; outline: none; background: rgba(255,255,255,.06); color: #f3f4f6; font-size: .72rem; transition: border-color .2s ease, box-shadow .2s ease; }
    .field:focus { border-color: var(--cyan); box-shadow: 0 0 0 3px rgba(85,207,245,.14); }
    .field[type=file] { padding: .5rem .6rem; font-size: .66rem; }
    .signature-box { display: grid; gap: .65rem; padding: .9rem; border: 1px dashed var(--line); border-radius: .85rem; background: rgba(255,255,255,.025); }
    .signature-preview { display: grid; place-items: center; min-height: 7.5rem; padding: .75rem; border: 1px solid var(--line-soft); border-radius: .7rem; background: #f8fafc; background-image: linear-gradient(45deg,#eef2f7 25%,transparent 25%,transparent 75%,#eef2f7 75%),linear-gradient(45deg,#eef2f7 25%,transparent 25%,transparent 75%,#eef2f7 75%); background-size: 18px 18px; background-position: 0 0,9px 9px; }
    .signature-preview img { max-width: 100%; max-height: 6.5rem; object-fit: contain; }
    .empty-signature { display: grid; justify-items: center; gap: .45rem; margin: 0; color: #8b9ab0; font-size: .65rem; text-align: center; }
    .empty-signature i { font-size: 1.5rem; color: #a9b8cc; }
    .hint { margin: 0; color: var(--muted-dim); font-size: .62rem; line-height: 1.6; }
    .actions { display: flex; flex-wrap: wrap; align-items: center; gap: .6rem; padding-top: .15rem; }
    .notice { margin: 0 0 1.1rem; padding: .75rem .95rem; border: 1px solid rgba(52,211,153,.25); border-radius: .75rem; background: rgba(52,211,153,.08); color: #a7f3d0; font-size: .68rem; }
    .notice.is-error { border-color: rgba(251,113,133,.3); background: rgba(251,113,133,.08); color: #fecaca; }
    .usage-card { margin-top: 1.1rem; }
    .usage-list { display: grid; gap: .55rem; margin: 0; padding-left: 1.1rem; }
    .usage-list li { color: var(--muted); font-size: .68rem; line-height: 1.7; }
    .usage-list strong { color: #e2e8f0; font-weight: 600; }
    footer { padding: 1.6rem 0 2rem; color: var(--muted-dim); font-size: .58rem; letter-spacing: .06em; text-align: center; }
    @media (max-width: 880px) { .grid { grid-template-columns: 1fr; } }
    @media (max-width: 620px) {
      .wrap { width: min(100% - 1.5rem, 1040px); }
      .topbar-inner { padding-block: .7rem; }
      .card-body, .card-head { padding-inline: .9rem; }
      .actions .button { flex: 1 1 100%; }
    }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { transition-duration: .01ms !important; } }
  </style>
</head>
<body>
  <div class="profile-shell">
    <div class="ambient" aria-hidden="true"><span></span><span></span><span></span></div>
    <header class="topbar">
      <div class="wrap topbar-inner">
        <a class="brand" href="<?= base_url($workspaceHref) ?>" aria-label="Back to workspace">
          <span class="brand-mark" aria-hidden="true"><i class="fa-solid fa-shield-halved"></i></span>
          <span><span class="brand-name">DALUYAN</span><span class="brand-sub">SSC-UIM</span></span>
        </a>
        <div class="topbar-actions">
          <a class="button" href="<?= base_url($workspaceHref) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i>Workspace</a>
          <form action="<?= base_url('logout') ?>" method="post">
            <?= csrf_field() ?>
            <button class="button" type="submit"><i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>Sign Out</button>
          </form>
        </div>
      </div>
    </header>
    <main class="wrap">
      <div class="hero">
        <span class="eyebrow">Account</span>
        <h1>My <span class="grad-brand">Profile</span></h1>
        <p class="muted">Your name, position, and committee seats come from the SSC directory. The contact number and e-signature below belong to your account, so you maintain them yourself.</p>
      </div>

      <?php if ($noticeMessage): ?><p class="notice" role="status"><?= esc($noticeMessage) ?></p><?php endif ?>
      <?php if ($noticeError): ?><p class="notice is-error" role="alert"><?= esc($noticeError) ?></p><?php endif ?>

      <div class="grid">
        <section class="card" aria-labelledby="identity-title">
          <div class="card-head">
            <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-id-card"></i></span>
            <div><h2 id="identity-title">Account Details</h2><p>Managed by the officer directory</p></div>
          </div>
          <div class="card-body">
            <div class="identity">
              <span class="avatar" aria-hidden="true"><?= esc($initials) ?></span>
              <div>
                <p class="identity-name"><?= esc($account['name']) ?></p>
                <p class="identity-role"><?= esc($roleLabel) ?><?= $account['position'] !== '' ? ' · ' . esc($account['position']) : '' ?></p>
              </div>
            </div>
            <div class="kv">
              <div class="kv-row"><span class="kv-label">University email</span><span class="kv-value"><?= esc($account['email']) ?></span></div>
              <?php if (!empty($account['committees'])): ?>
              <div class="kv-row"><span class="kv-label">Committee seats</span>
                <span class="chips">
                  <?php foreach ($account['committees'] as $committee): ?>
                  <span class="chip"><i class="fa-solid fa-users" aria-hidden="true"></i><?= esc($committee['name']) ?><?= (int) ($committee['isPrimary'] ?? 0) === 1 ? ' · primary' : '' ?></span>
                  <?php endforeach ?>
                </span>
              </div>
              <?php endif ?>
              <div class="kv-row"><span class="kv-label">Account status</span>
                <span><span class="status-tag<?= $account['active'] ? '' : ' is-inactive' ?>"><i class="fa-solid fa-circle" aria-hidden="true"></i><?= $account['active'] ? 'Active' : 'Inactive' ?></span></span>
              </div>
              <?php if ($joinedDate !== null): ?>
              <div class="kv-row"><span class="kv-label">Joined the council</span><span class="kv-value"><?= esc($joinedDate) ?></span></div>
              <?php endif ?>
            </div>
          </div>
        </section>

        <section class="card" aria-labelledby="signature-title">
          <div class="card-head">
            <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-signature"></i></span>
            <div><h2 id="signature-title">Profile &amp; E-Signature</h2><p>Upload once, reuse on every form</p></div>
          </div>
          <div class="card-body">
            <form class="form" action="<?= base_url('profile') ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <label class="field-label">Contact number <span class="subtle">optional, e.g. 0917 000 0000</span>
                <input class="field" type="tel" name="contact_number" maxlength="32" inputmode="tel" autocomplete="tel" value="<?= esc((string) ($account['contactNumber'] ?? '')) ?>" placeholder="0917 000 0000">
              </label>

              <div class="signature-box">
                <div class="signature-preview" id="signature-preview">
                  <?php if (is_array($savedSignature)): ?>
                  <img src="<?= base_url('profile/signature') ?>?v=<?= rawurlencode((string) ($savedSignature['uploadedAt'] ?? '1')) ?>" alt="Your saved e-signature">
                  <?php else: ?>
                  <p class="empty-signature"><i class="fa-solid fa-signature" aria-hidden="true"></i>No e-signature saved yet.</p>
                  <?php endif ?>
                </div>
                <?php if (is_array($savedSignature)): ?>
                <p class="hint">Saved <?= esc($signatureDate ?? 'previously') ?>. Every fund request attaches this image automatically; uploading a new file replaces it everywhere. Requests already filed keep the copy captured when you submitted them.</p>
                <?php else: ?>
                <p class="hint">Once saved, fund requests attach this image for you instead of asking for a fresh upload each time. A PNG with a transparent background looks best.</p>
                <?php endif ?>
                <label class="field-label">Upload or replace e-signature <span class="subtle">PNG, JPG, or WEBP up to 10 MB</span>
                  <input class="field" type="file" name="esignature" id="esignature-input" accept="image/png,image/jpeg,image/webp">
                </label>
              </div>

              <div class="actions">
                <button class="button button-primary" type="submit"><i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>Save profile</button>
                <?php if (is_array($savedSignature)): ?>
                <button class="button button-danger" type="submit" name="remove_signature" value="1" formnovalidate id="remove-signature"><i class="fa-solid fa-trash-can" aria-hidden="true"></i>Remove saved e-signature</button>
                <?php endif ?>
              </div>
            </form>
          </div>
        </section>
      </div>

      <section class="card usage-card" aria-labelledby="usage-title">
        <div class="card-head">
          <span class="card-icon" aria-hidden="true"><i class="fa-solid fa-circle-info"></i></span>
          <div><h2 id="usage-title">Where Your E-Signature Is Used</h2><p>One saved image, reused across the system</p></div>
        </div>
        <div class="card-body">
          <ul class="usage-list">
            <li><strong>Fund requests.</strong> The submit form attaches your saved signature automatically. Upload a different image there to use it for that one request only.</li>
            <li><strong>Reviewer copies.</strong> CommFIMA reviewers open the signature stored with each request, so replacing your saved image never changes a request that is already filed.</li>
            <li><strong>Privacy.</strong> Your signature is visible only to you and to reviewers of requests you submitted.</li>
          </ul>
        </div>
      </section>
    </main>
    <footer class="wrap">Supreme Student Council · ARASOF-Nasugbu · Unified Internal Mechanism</footer>
  </div>
  <script>
    const signatureInput = document.getElementById('esignature-input');
    const signaturePreview = document.getElementById('signature-preview');
    signatureInput.addEventListener('change', () => {
      const file = signatureInput.files && signatureInput.files[0];
      if (!file || !file.type.startsWith('image/')) return;
      const image = new Image();
      image.alt = 'Preview of the selected e-signature';
      image.onload = () => { URL.revokeObjectURL(image.src); };
      image.src = URL.createObjectURL(file);
      signaturePreview.replaceChildren(image);
    });
    const removeSignature = document.getElementById('remove-signature');
    if (removeSignature) {
      removeSignature.addEventListener('click', event => {
        if (!window.confirm('Remove your saved e-signature? Fund requests will ask for an image again.')) {
          event.preventDefault();
        }
      });
    }
  </script>
</body>
</html>
