<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';

daluyan_session_start();
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');

$currentUser = daluyan_current_user();
if (!is_array($currentUser)) {
    $currentUser = [];
}
$csrfToken = htmlspecialchars((string) $_SESSION['csrf'], ENT_QUOTES, 'UTF-8');

// The page describes the signed-in officer and only offers the services their
// account actually reaches. The identity line comes from the directory record,
// and the elevated rows follow the same role and committee permissions the API
// enforces, so nobody is pointed at a queue their account cannot open.
$roleLabels = [
    'adviser' => 'Council adviser',
    'higher_executive' => 'Higher executive',
    'executive' => 'Executive officer',
    'committee_head' => 'Committee head',
    'committee_co_head' => 'Committee co-head',
    'committee_member' => 'Committee member',
    'governor' => 'College governor',
];
$roleLabel = $roleLabels[(string) ($currentUser['role'] ?? '')] ?? 'Council officer';
$positionLabel = trim((string) ($currentUser['position'] ?? ''));
// `Executives` marks council-wide oversight rather than a committee seat, so
// the identity line lists only the committees the officer actually sits in.
$committeeNames = [];
foreach (daluyan_user_committee_options($currentUser) as $committee) {
    if ($committee['key'] !== 'Executives') {
        $committeeNames[] = $committee['name'];
    }
}

$isExecutiveWorkspace = $currentUser !== [] && daluyan_is_executive_workspace_user($currentUser);
$canReviewDtn = $currentUser !== [] && daluyan_user_can_review_dtn($currentUser);
$canReviewFunds = $currentUser !== [] && daluyan_can_review_fund_requests($currentUser);
$canImportMechanisms = $currentUser !== [] && daluyan_user_can($currentUser, 'reports.view_all');

// The mechanism forms open as dialogs on the workspace dashboards, so every
// row links to the dashboard that hosts the dialog for this account.
$mechanismHost = $isExecutiveWorkspace ? 'executive/dashboard' : 'my-dashboard';

$councilServices = [
    [
        'title' => 'Document Tracking Number',
        'tag' => 'CommAIRS',
        'desc' => 'File a tracking request for council communications; it enters the Secretariat review queue before an official DTN is released.',
        'href' => base_url($mechanismHost . '?tool=dtn'),
    ],
    [
        'title' => 'Event Duty Tracker',
        'tag' => 'Operations',
        'desc' => 'Time in when your shift starts and time out when it ends; both punches close in one click and wait for adviser or executive approval.',
        'href' => base_url($mechanismHost . '?tool=duty'),
    ],
    [
        'title' => 'Leave Of Absence',
        'tag' => 'Administrative',
        'desc' => 'File a formal LOA with your committee, inclusive dates, and justification for head review.',
        'href' => base_url($mechanismHost . '?tool=leave'),
    ],
    [
        'title' => 'Fund Request',
        'tag' => 'CommFIMA',
        'desc' => 'Submit a project funding request with the approved resolution and project head e-signature for Finance Officer review.',
        'href' => base_url($mechanismHost . '?tool=fund'),
    ],
    [
        'title' => 'Attendance Report',
        'tag' => 'Council-wide',
        'desc' => 'Review weekly duty hours and participation for the committees your account covers; approved duty imports are included automatically.',
        'href' => $isExecutiveWorkspace ? base_url('executive/reports') : base_url('my-dashboard#attendance-overview'),
    ],
];

$elevatedServices = [];
if ($isExecutiveWorkspace) {
    $elevatedServices[] = [
        'title' => 'Executive Workspace',
        'tag' => 'Oversight',
        'desc' => 'Council-wide approvals, committee monitoring, leave decisions, and consolidated records for your scope.',
        'href' => base_url('executive/dashboard'),
    ];
}
// The queue lives inside the executive workspace, so it only gets a card for
// accounts that still hold that workspace: a rejected DTN review link has to be
// closed here too, not only in the navigation.
if ($isExecutiveWorkspace && $canReviewDtn) {
    $elevatedServices[] = [
        'title' => 'DTN Review Queue',
        'tag' => 'Secretariat',
        'desc' => 'Release or reject pending document tracking requests and assign the official DTN number.',
        'href' => base_url('executive/dtn'),
    ];
}
if ($canReviewFunds) {
    $elevatedServices[] = [
        'title' => 'Fund Request Review',
        'tag' => 'CommFIMA',
        'desc' => 'Review funding submissions, verify the resolution and signature attachments, and approve or return requests.',
        'href' => base_url('executive/fund-requests'),
    ];
}
if ($canImportMechanisms) {
    $elevatedServices[] = [
        'title' => 'Mechanism Imports',
        'tag' => 'Records',
        'desc' => 'Load validated Excel workbooks into the DTN, duty, or leave registers without retyping the entries.',
        'href' => base_url('executive/dashboard?import=dtn'),
    ];
}

$availableCount = count($councilServices) + count($elevatedServices);

// Both groups share one row layout, so the markup lives in one place.
$renderService = static function (array $service, int $number): string {
    return '<a class="service-row" href="' . esc($service['href']) . '">'
        . '<span class="service-num">' . str_pad((string) $number, 2, '0', STR_PAD_LEFT) . '</span>'
        . '<div><h2 class="service-title">' . esc($service['title']) . ' <span class="service-tag">' . esc($service['tag']) . '</span></h2>'
        . '<p class="service-desc">' . esc($service['desc']) . '</p></div>'
        . '<span class="service-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>'
        . '</a>';
};
?>
<!DOCTYPE html>
<html lang="en" class="dark scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <title>Council Services | DALUYAN SSC-UIM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/brand.css">
  <script src="assets/js/page-buffer.js"></script>
  <style>
    :root {
      color-scheme: dark;
      --cyan: #55CFF5;
      --orange: #FF6F32;
      --amber: #EEA61C;
      --base: #060a12;
      --muted: #94a3b8;
      --line: rgba(255,255,255,.12);
      font-family: Poppins, sans-serif;
      background: var(--base);
      color: #f3f4f6;
    }
    * { box-sizing: border-box; }
    body { min-height: 100vh; margin: 0; background: radial-gradient(ellipse at top right, rgba(0,136,179,.12), transparent 40%), var(--base); }
    a { color: inherit; text-decoration: none; }
    .wrap { width: min(1200px, calc(100% - 2rem)); margin: 0 auto; }
    .site-header { border-bottom: 1px solid var(--line); background: rgba(6,10,18,.84); }
    .nav { min-height: 4.5rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
    .nav-links { display: flex; align-items: center; gap: 1rem; font-size: .72rem; font-weight: 600; color: #cbd5e1; }
    .nav-links a:hover { color: var(--cyan); }
    .signout { padding: .55rem .8rem; border: 1px solid var(--line); border-radius: .65rem; background: rgba(255,255,255,.05); color: #cbd5e1; font: inherit; cursor: pointer; }
    .signout:hover { border-color: rgba(85,207,245,.45); color: #fff; }
    main { padding: clamp(2.5rem, 7vw, 5rem) 0; }
    .eyebrow { color: var(--amber); font-size: .65rem; font-weight: 700; letter-spacing: .16em; text-transform: uppercase; }
    h1 { margin: .65rem 0 .45rem; font-size: clamp(2rem, 5vw, 3rem); line-height: 1.1; letter-spacing: -.03em; }
    .intro { max-width: 42rem; margin: 0; color: var(--muted); font-size: .84rem; line-height: 1.8; }
    .workspace-count { margin: 1.8rem 0 .5rem; color: var(--cyan); font-size: .65rem; font-weight: 700; letter-spacing: .1em; text-align: right; text-transform: uppercase; }
    .service-list { border-top: 1px solid var(--line); }
    .service-row { display: grid; grid-template-columns: 3rem 1fr 2.4rem; align-items: start; gap: .8rem 1.3rem; padding: 1.15rem .8rem; border-bottom: 1px solid var(--line); border-radius: .8rem; transition: background-color .2s ease, padding-left .2s ease; }
    .service-row:hover { padding-left: 1.15rem; background: rgba(255,255,255,.05); }
    .service-num { padding-top: .5rem; color: var(--orange); font-size: .6rem; letter-spacing: .1em; }
    .service-title { margin: 0; font-size: clamp(1rem, 2.1vw, 1.2rem); line-height: 1.35; }
    .service-tag { display: inline-block; margin-left: .5rem; padding: .14rem .4rem; border: 1px solid rgba(85,207,245,.3); border-radius: 999px; background: rgba(85,207,245,.1); color: var(--cyan); font-size: .48rem; letter-spacing: .1em; text-transform: uppercase; vertical-align: middle; white-space: nowrap; }
    .service-desc { margin: .35rem 0 0; color: var(--muted); font-size: .75rem; font-weight: 300; line-height: 1.7; }
    .service-arrow { width: 2.2rem; height: 2.2rem; display: grid; place-items: center; border: 1px solid var(--line); border-radius: .7rem; background: rgba(255,255,255,.05); color: var(--cyan); font-size: .65rem; }
    .service-row:hover .service-arrow { border-color: var(--cyan); background: var(--cyan); color: var(--base); }
    .service-note { display: flex; flex-wrap: wrap; gap: .6rem 1.3rem; margin-top: 1.2rem; color: #64748b; font-size: .56rem; letter-spacing: .07em; text-transform: uppercase; }
    .service-note i { margin-right: .3rem; color: var(--cyan); }
    .identity { display: flex; flex-wrap: wrap; align-items: center; gap: .7rem 1.4rem; margin-top: 1.7rem; padding: .95rem 1.15rem; border: 1px solid var(--line); border-radius: .9rem; background: rgba(255,255,255,.04); }
    .identity-main { font-size: .82rem; font-weight: 600; line-height: 1.4; }
    .identity-meta { margin-top: .15rem; color: var(--muted); font-size: .64rem; line-height: 1.7; }
    .identity-role { margin-left: auto; padding: .32rem .68rem; border: 1px solid rgba(85,207,245,.3); border-radius: 999px; background: rgba(85,207,245,.1); color: var(--cyan); font-size: .55rem; font-weight: 600; letter-spacing: .09em; text-transform: uppercase; white-space: nowrap; }
    .group-label { margin: 1.9rem 0 .1rem; color: #64748b; font-size: .58rem; font-weight: 600; letter-spacing: .14em; text-transform: uppercase; }
    .locked-note { margin-top: 1.1rem; color: #64748b; font-size: .62rem; line-height: 1.8; }
    .status { margin-top: 1rem; color: #fca5a5; font-size: .75rem; }
    @media (max-width: 640px) {
      .nav { flex-wrap: wrap; padding-block: .65rem; }
      .nav-links { width: 100%; flex-wrap: wrap; gap: .45rem .9rem; font-size: .66rem; }
      .service-row { grid-template-columns: 2rem 1fr 2.2rem; gap: .7rem; padding-inline: .35rem; }
      .service-row:hover { padding-left: .65rem; }
      .service-tag { margin: .35rem 0 0; }
      .identity-role { margin-left: 0; }
    }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
  </style>
</head>
<body>
  <header class="site-header">
    <div class="wrap nav">
      <a href="<?= base_url('my-dashboard') ?>" class="portal-brand" aria-label="My dashboard">
        <span class="portal-brand-mark" aria-hidden="true"><span><i class="fa-solid fa-shield-halved"></i></span></span>
        <span><span class="portal-brand-name">DALUYAN</span><span class="portal-brand-sub">SSC-UIM</span></span>
      </a>
      <nav class="nav-links" aria-label="Council navigation">
        <a href="<?= base_url('my-dashboard') ?>">My Dashboard</a>
        <?php if ($isExecutiveWorkspace): ?>
        <a href="<?= base_url('executive/dashboard') ?>">Executive Workspace</a>
        <?php endif ?>
        <?php if ($canReviewFunds): ?>
        <a href="<?= base_url('executive/fund-requests') ?>">Fund Review</a>
        <?php endif ?>
        <button class="signout" type="button" id="signout">Sign Out</button>
      </nav>
    </div>
  </header>
  <main>
    <div class="wrap">
      <span class="eyebrow"><i class="fa-solid fa-circle" aria-hidden="true"></i> Internal mechanism protocols</span>
      <h1>Council Services</h1>
      <p class="intro">Automated forms, live attendance logging, document tracking, and fund review for every committee.</p>
      <div class="identity">
        <div>
          <p class="identity-main"><?= esc((string) ($currentUser['name'] ?? 'Signed-in officer')) ?></p>
          <p class="identity-meta">
            <?= esc($positionLabel !== '' ? $positionLabel : $roleLabel) ?>
            <?php if ($committeeNames !== []): ?>
            · <?= esc(implode(' · ', $committeeNames)) ?>
            <?php endif ?>
          </p>
        </div>
        <span class="identity-role"><?= esc($roleLabel) ?></span>
      </div>
      <p class="workspace-count">Workspace · <?= $availableCount ?> active protocol<?= $availableCount === 1 ? '' : 's' ?></p>
      <div class="service-list">
        <?php foreach ($councilServices as $offset => $service): ?>
        <?= $renderService($service, $offset + 1) ?>
        <?php endforeach ?>
      </div>
      <?php if ($elevatedServices !== []): ?>
      <p class="group-label">Elevated access</p>
      <div class="service-list">
        <?php foreach ($elevatedServices as $offset => $service): ?>
        <?= $renderService($service, count($councilServices) + $offset + 1) ?>
        <?php endforeach ?>
      </div>
      <?php else: ?>
      <p class="locked-note"><i class="fa-solid fa-lock" aria-hidden="true"></i> Review queues and imports open for advisers, higher executives, committee executives, and the Finance Officers. Ask the Secretariat to raise your access.</p>
      <?php endif ?>
      <p class="service-note">
        <span><i class="fa-solid fa-lock" aria-hidden="true"></i> Services follow the role and committees of your account</span>
        <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i> R. Martinez St., Brgy. Bucana, Nasugbu, Batangas 4231</span>
      </p>
      <p class="status" id="status" role="status" aria-live="polite" hidden></p>
    </div>
  </main>
  <script>
    const csrfToken = '<?= $csrfToken ?>';
    const signoutButton = document.getElementById('signout');
    const status = document.getElementById('status');

    signoutButton.addEventListener('click', async () => {
      signoutButton.disabled = true;
      status.hidden = true;
      try {
        const response = await fetch('<?= base_url('api/logout') ?>', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
          body: '{}'
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.error || 'Unable to sign out.');
        window.location.replace('<?= base_url('login') ?>');
      } catch (error) {
        status.textContent = error.message || 'Unable to sign out.';
        status.hidden = false;
        signoutButton.disabled = false;
      }
    });
  </script>
</body>
</html>
