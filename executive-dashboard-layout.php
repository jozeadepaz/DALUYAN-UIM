<?php
declare(strict_types=1);

require_once __DIR__ . DIRECTORY_SEPARATOR . 'database.php';

daluyan_session_start();
header('Cache-Control: no-store, private');
header('X-Content-Type-Options: nosniff');

$executiveDashboardUser = daluyan_current_user();
if ($executiveDashboardUser === null) {
    header('Location: login.html', true, 302);
    exit;
}
function executive_dashboard_attendance_pages(): array
{
    return [
        ['attendance', 'executive-attendance.php', 'Attendance', 'fa-clipboard-user'],
        ['events', 'executive-events.php', 'Events', 'fa-calendar-days'],
        ['reports', 'executive-attendance-reports.php', 'Reports & Export', 'fa-chart-column'],
        ['approvals', 'executive-approvals.php', 'Pending approvals', 'fa-user-check']
    ];
}

function executive_dashboard_attendance_tabs(string $activePage): void
{
    ?>
<nav class="attendance-tab-nav" aria-label="Attendance pages">
  <?php foreach (executive_dashboard_attendance_pages() as [$key, $href, $label, $icon]): ?>
  <a class="attendance-tab<?= $activePage === $key ? ' is-active' : '' ?>" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>>
    <i class="fa-solid <?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
  </a>
  <?php endforeach; ?>
</nav>
<?php
}

function executive_dashboard_page_start(string $activePage, string $title, string $headerTitle): void
{
    global $executiveDashboardUser;
    $hasFullDashboard = in_array($executiveDashboardUser['role'], ['adviser', 'executive'], true);
    if (!$hasFullDashboard && ($activePage !== 'dtn' || !daluyan_user_can_review_dtn($executiveDashboardUser))) {
        header('Location: my-dashboard.php', true, 302);
        exit;
    }
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeHeaderTitle = htmlspecialchars($headerTitle, ENT_QUOTES, 'UTF-8');
    $safeRole = htmlspecialchars(ucfirst((string) $executiveDashboardUser['role']), ENT_QUOTES, 'UTF-8');
    $navigation = $hasFullDashboard ? [
        ['overview', 'executive-dashboard.php', 'Dashboard', 'fa-chart-pie', null],
        ['dtn', 'executive-dtn.php', 'DTN requests', 'fa-hashtag', 'sidebar-dtn-count'],
        ['approvals', 'executive-approvals.php', 'Attendance', 'fa-user-clock', 'sidebar-attendance-count'],
        ['committees', 'executive-committees.php', 'Committees', 'fa-people-group', null],
        ['leave', 'executive-leave.php', 'Leave of absence', 'fa-file-signature', null],
        ['records', 'executive-records.php', 'Recent records', 'fa-clock-rotate-left', null],
        ['tools', 'executive-tools.php', 'Mechanism tools', 'fa-sitemap', null]
    ] : [
        ['dtn', 'executive-dtn.php', 'DTN requests', 'fa-hashtag', 'sidebar-dtn-count']
    ];
    $brandHref = $hasFullDashboard ? 'executive-dashboard.php' : 'executive-dtn.php';
    ?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#060a12">
  <title><?= $safeTitle ?> | DALUYAN SSC-UIM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="brand.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            brandCyan: '#55CFF5',
            brandTeal: '#0088B3',
            brandOrange: '#FF6F32',
            brandAmber: '#EEA61C',
            darkBase: '#060a12',
            darkSurface: '#0b1322'
          },
          fontFamily: { poppins: ['Poppins', 'sans-serif'] }
        }
      }
    };
  </script>
  <style>
    * { box-sizing: border-box; }
    html { color-scheme: dark; -webkit-text-size-adjust: 100%; }
    body { min-height: 100vh; margin: 0; overflow-x: hidden; font-family: Poppins, sans-serif; background: #060a12; color: #f3f4f6; line-height: 1.6; }
    a { color: inherit; text-decoration: none; }
    button, select, input { font: inherit; color: inherit; }
    button { cursor: pointer; }
    .dashboard-surface { background: radial-gradient(ellipse at 10% 8%, rgba(85,207,245,.14), transparent 34rem), radial-gradient(ellipse at 92% 38%, rgba(0,136,179,.14), transparent 38rem), #060a12; }
    .stack { display: grid; gap: clamp(1.1rem, 2.4vw, 1.7rem); }
    .hero { display: flex; align-items: end; justify-content: space-between; gap: 1.4rem; flex-wrap: wrap; padding-bottom: 1.3rem; }
    .eyebrow { display: inline-flex; align-items: center; gap: .5rem; color: #55CFF5; font-size: .62rem; font-weight: 600; letter-spacing: .16em; text-transform: uppercase; }
    .eyebrow::before { width: .4rem; height: .4rem; border-radius: 50%; background: #55CFF5; box-shadow: 0 0 10px rgba(85,207,245,.8); content: ''; }
    h1 { margin: .7rem 0 .45rem; font-size: clamp(2rem, 4.5vw, 3.2rem); font-weight: 800; letter-spacing: -.035em; line-height: 1.08; }
    .grad-brand { background: linear-gradient(120deg,#55CFF5,#FF6F32 58%,#EEA61C); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .muted { color: #94a3b8; font-size: .76rem; line-height: 1.75; }
    .period-control { display: grid; min-width: 10rem; gap: .4rem; color: #94a3b8; font-size: .64rem; }
    .panel { border: 1px solid rgba(255,255,255,.12); border-radius: 1rem; background: rgba(255,255,255,.05); box-shadow: 0 14px 36px rgba(0,0,0,.24), inset 0 1px 1px rgba(255,255,255,.08); backdrop-filter: blur(18px); }
    .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr)); gap: .9rem; }
    .stat { position: relative; display: flex; min-height: 6rem; align-items: center; gap: .9rem; padding: 1rem 1.15rem; overflow: hidden; transition: background-color .2s ease, border-color .2s ease, transform .2s ease; }
    .stat:hover { transform: translateY(-2px); border-color: rgba(85,207,245,.36); background: rgba(255,255,255,.07); }
    .stat > div { min-width: 0; }
    .stat-icon { display: grid; width: 2.5rem; height: 2.5rem; flex: 0 0 auto; place-items: center; border: 1px solid rgba(85,207,245,.3); border-radius: .75rem; background: rgba(85,207,245,.1); color: #55CFF5; }
    .stat:nth-child(2) .stat-icon { border-color: rgba(255,111,50,.3); background: rgba(255,111,50,.1); color: #FF6F32; }
    .stat:nth-child(3) .stat-icon { border-color: rgba(238,166,28,.3); background: rgba(238,166,28,.1); color: #EEA61C; }
    .stat:nth-child(4) .stat-icon { border-color: rgba(52,211,153,.3); background: rgba(52,211,153,.1); color: #6ee7b7; }
    .stat-label { color: #94a3b8; font-size: .65rem; }
    .stat-value { margin-top: .12rem; font-size: 1.55rem; font-weight: 700; line-height: 1.2; }
    .subtle { color: #64748b; font-size: .59rem; }
    .panel-head { padding: 1rem 1.2rem; border-bottom: 1px solid rgba(255,255,255,.08); }
    .field { width: 100%; padding: .65rem .8rem; border: 1px solid rgba(255,255,255,.16); border-radius: .7rem; outline: none; background: rgba(255,255,255,.06); color: #f3f4f6; font-size: .75rem; }
    .field:focus { border-color: #55CFF5; box-shadow: 0 0 16px rgba(85,207,245,.13); }
    .field option { background: #0b1322; }
    .status-tag { display: inline-flex; align-items: center; padding: .22rem .55rem; border: 1px solid rgba(85,207,245,.2); border-radius: 999px; background: rgba(85,207,245,.07); color: #9de6fb; font-size: .6rem; white-space: nowrap; }
    .status-tag.is-pending { border-color: rgba(238,166,28,.25); background: rgba(238,166,28,.08); color: #f5cd7a; }
    .status-tag.is-complete { border-color: rgba(52,211,153,.25); background: rgba(52,211,153,.08); color: #86efac; }
    .data-bar { height: 7px; overflow: hidden; border-radius: 999px; background: rgba(255,255,255,.08); }
    .data-bar > span { display: block; height: 100%; border-radius: inherit; }
    .executive-attendance-report { display: grid; gap: 1rem; padding: 1rem; }
    .executive-attendance-chart { display: flex; min-height: 190px; align-items: stretch; gap: .45rem; overflow-x: auto; padding: .8rem 1rem 1rem; }
    .executive-attendance-chart-item { display: grid; min-width: 2.8rem; flex: 1 0 2.8rem; grid-template-rows: auto 1fr auto; gap: .45rem; text-align: center; }
    .executive-attendance-chart-value { color: #cbd5e1; font-size: .58rem; font-variant-numeric: tabular-nums; }
    .executive-attendance-chart-track { display: flex; min-height: 125px; align-items: end; justify-content: center; border-bottom: 1px solid rgba(255,255,255,.08); background: linear-gradient(180deg,transparent 32%,rgba(255,255,255,.025) 32%,rgba(255,255,255,.025) 33%,transparent 33%,transparent 65%,rgba(255,255,255,.025) 65%,rgba(255,255,255,.025) 66%,transparent 66%); }
    .executive-attendance-chart-track span { display: block; width: min(100%,1.7rem); min-height: 3px; border-radius: .35rem .35rem 0 0; background: linear-gradient(180deg,#55CFF5,#0088B3); box-shadow: 0 0 14px rgba(85,207,245,.18); }
    .executive-attendance-chart-label { color: #64748b; font-size: .55rem; white-space: nowrap; }
    .table-shell { overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; text-align: left; font-size: .7rem; }
    th, td { padding: .85rem 1rem; border-bottom: 1px solid rgba(255,255,255,.055); vertical-align: top; }
    th { background: rgba(255,255,255,.025); color: #64748b; font-size: .57rem; font-weight: 600; letter-spacing: .09em; text-transform: uppercase; white-space: nowrap; }
    td { color: #cbd5e1; }
    tbody tr:hover { background: rgba(255,255,255,.025); }
    tbody tr:last-child td { border-bottom: 0; }
    .empty-state { padding: 1.5rem; color: #64748b; font-size: .75rem; }
    .action-button { display: inline-flex; align-items: center; justify-content: center; gap: .45rem; border: 1px solid rgba(255,255,255,.15); border-radius: .65rem; padding: .55rem .75rem; background: rgba(255,255,255,.05); color: #cbd5e1; font-size: .7rem; font-weight: 600; transition: background-color .2s ease, border-color .2s ease, color .2s ease; }
    .action-button:hover { border-color: rgba(85,207,245,.45); background: rgba(85,207,245,.1); color: #55CFF5; }
    .action-button.is-warm { border-color: transparent; background: linear-gradient(135deg,#FF6F32,#EEA61C); color: #111827; }
    .action-button.is-warm:hover { filter: brightness(1.08); color: #111827; }
    @media (max-width: 620px) {
      .hero { align-items: stretch; }
      .period-control { width: 100%; }
      .stats { grid-template-columns: 1fr; }
      .stat { min-height: 5.2rem; }
    }
    @media (max-width: 620px) { th, td { padding: .7rem .75rem; } }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
  </style>
  <script>
    window.execDashboardCsrf = <?= json_encode((string) $_SESSION['csrf'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    window.execDashboardRequest = async (action, options = {}, query = '') => {
      if (window.location.protocol === 'file:') throw new Error('Open DALUYAN through its PHP server to load dashboard data.');
      const response = await fetch(`api.php?action=${encodeURIComponent(action)}${query}`, {
        credentials: 'same-origin',
        ...options,
        headers: {
          ...(options.headers || {}),
          ...(options.method === 'POST' ? { 'Content-Type': 'application/json', 'X-CSRF-Token': window.execDashboardCsrf } : {})
        }
      });
      if (!(response.headers.get('Content-Type') || '').toLowerCase().includes('application/json')) {
        throw new Error('The dashboard service returned an unexpected response. Open DALUYAN through its PHP server.');
      }
      let data;
      try {
        data = await response.json();
      } catch {
        throw new Error('The dashboard service returned invalid JSON.');
      }
      if (response.status === 401) {
        window.location.replace('login.html');
        throw new Error('Your session has ended. Log in again.');
      }
      if (!response.ok) throw new Error(data.error || 'Unable to load dashboard data.');
      return data;
    };
    window.execDashboardEscape = value => String(value ?? '').replace(/[&<>"']/g, character => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    })[character]);
    window.execDashboardDate = value => {
      if (!value) return '—';
      const timestamp = String(value).replace(' ', 'T');
      const normalizedTimestamp = /(?:Z|[+-]\d{2}:\d{2})$/i.test(timestamp) ? timestamp : `${timestamp}Z`;
      const date = new Date(normalizedTimestamp);
      return Number.isNaN(date.getTime()) ? window.execDashboardEscape(value) : window.execDashboardEscape(date.toLocaleString());
    };
    window.execDashboardShowStatus = message => {
      const status = document.getElementById('dashboard-status');
      if (!status) return;
      status.textContent = message;
      status.classList.remove('hidden');
    };
  </script>
</head>
<body class="min-h-screen antialiased">
  <div class="dashboard-app dashboard-surface min-h-screen">
    <div class="dashboard-topline">
      <span><i class="fa-solid fa-graduation-cap mr-2"></i><strong class="text-white">Batangas State University</strong> · ARASOF-Nasugbu Campus</span>
      <span><i class="fa-solid fa-shield-halved mr-2"></i><?= $safeRole ?> workspace</span>
    </div>
    <div class="dashboard-layout">
      <aside id="dashboard-sidebar" class="dashboard-sidebar" aria-label="Executive dashboard navigation">
        <a href="<?= htmlspecialchars($brandHref, ENT_QUOTES, 'UTF-8') ?>" class="portal-brand dashboard-sidebar-brand" aria-label="Executive dashboard overview">
          <span class="portal-brand-mark" aria-hidden="true"><span><i class="fa-solid fa-shield-halved"></i></span></span>
          <span><span class="portal-brand-name">DALUYAN</span><span class="portal-brand-sub">SSC-UIM</span></span>
        </a>
        <p class="dashboard-sidebar-label">Workspace</p>
        <nav class="dashboard-sidebar-nav">
          <?php foreach ($navigation as [$key, $href, $label, $icon, $countId]): ?>
          <?php if ($key === 'approvals'): ?>
          <?php $isAttendancePage = in_array($activePage, array_column(executive_dashboard_attendance_pages(), 0), true); ?>
          <details class="dashboard-sidebar-dropdown"<?= $isAttendancePage ? ' open' : '' ?>>
            <summary class="dashboard-sidebar-link<?= $isAttendancePage ? ' is-active' : '' ?>">
              <i class="fa-solid <?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
              <span id="<?= htmlspecialchars($countId, ENT_QUOTES, 'UTF-8') ?>" class="dashboard-sidebar-count is-pending">--</span>
              <i class="fa-solid fa-chevron-down dashboard-sidebar-caret" aria-hidden="true"></i>
            </summary>
            <div class="dashboard-sidebar-subnav">
              <?php foreach (executive_dashboard_attendance_pages() as [$tabKey, $tabHref, $tabLabel, $tabIcon]): ?>
              <a class="dashboard-sidebar-sublink" href="<?= htmlspecialchars($tabHref, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $tabKey ? ' aria-current="page"' : '' ?>>
                <i class="fa-solid <?= htmlspecialchars($tabIcon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i><?= htmlspecialchars($tabLabel, ENT_QUOTES, 'UTF-8') ?>
              </a>
              <?php endforeach; ?>
            </div>
          </details>
          <?php else: ?>
          <a class="dashboard-sidebar-link" href="<?= htmlspecialchars($href, ENT_QUOTES, 'UTF-8') ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid <?= htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') ?>" aria-hidden="true"></i><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
            <?php if ($countId !== null): ?><span id="<?= htmlspecialchars($countId, ENT_QUOTES, 'UTF-8') ?>" class="dashboard-sidebar-count">--</span><?php endif; ?>
          </a>
          <?php endif; ?>
          <?php endforeach; ?>
        </nav>
        <div class="dashboard-sidebar-help">
          <strong><i class="fa-solid fa-circle-info mr-2" aria-hidden="true"></i>Quick guide</strong>
          <p>Expand Attendance to view records, events, reports, and pending approvals.</p>
        </div>
        <p class="dashboard-sidebar-foot">Council operations · <?= $safeRole ?> view</p>
      </aside>
      <button id="dashboard-overlay" class="dashboard-overlay" type="button" aria-label="Close navigation" hidden></button>
      <div class="dashboard-workspace">
        <header class="dashboard-header">
          <div class="flex min-w-0 items-center gap-3">
            <button id="dashboard-menu" class="dashboard-mobile-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="dashboard-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
            <div class="min-w-0"><p class="dashboard-header-copy">Student Council Operations</p><p class="dashboard-header-title">Workspace / <?= $safeHeaderTitle ?></p></div>
          </div>
          <div class="flex items-center gap-3 text-xs">
            <span class="hidden sm:inline-flex items-center gap-2 rounded-full border border-brandAmber/30 bg-brandAmber/10 px-3 py-1.5 text-brandAmber"><i class="fa-solid fa-user-shield" aria-hidden="true"></i><?= $safeRole ?> view</span>
            <button id="sign-out" type="button" class="rounded-lg border border-white/15 px-3 py-2 text-slate-300 hover:text-white transition-colors"><i class="fa-solid fa-arrow-right-from-bracket mr-2" aria-hidden="true"></i>Sign Out</button>
          </div>
        </header>
        <main class="dashboard-content stack">
          <div id="dashboard-status" class="hidden rounded-xl border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs leading-relaxed text-rose-200" role="alert" aria-live="assertive"></div>
<?php if (in_array($activePage, array_column(executive_dashboard_attendance_pages(), 0), true)): ?>
          <?php executive_dashboard_attendance_tabs($activePage); ?>
<?php endif; ?>
<?php
}

function executive_dashboard_page_end(): void
{
    ?>
        </main>
        <footer class="dashboard-content">Supreme Student Council · ARASOF-Nasugbu · Unified Internal Mechanism</footer>
      </div>
    </div>
  </div>
  <script>
    const dashboardSidebar = document.getElementById('dashboard-sidebar');
    const dashboardMenu = document.getElementById('dashboard-menu');
    const dashboardOverlay = document.getElementById('dashboard-overlay');

    function setDashboardNavigationOpen(isOpen) {
      dashboardSidebar.classList.toggle('is-open', isOpen);
      dashboardOverlay.hidden = !isOpen;
      dashboardMenu.setAttribute('aria-expanded', String(isOpen));
    }

    dashboardMenu.addEventListener('click', () => {
      setDashboardNavigationOpen(!dashboardSidebar.classList.contains('is-open'));
    });
    dashboardOverlay.addEventListener('click', () => setDashboardNavigationOpen(false));

    document.getElementById('sign-out').addEventListener('click', async () => {
      try {
        await window.execDashboardRequest('logout', { method: 'POST', body: JSON.stringify({}) });
        window.location.replace('login.html');
      } catch (error) {
        window.execDashboardShowStatus(error.message || 'Unable to log out.');
      }
    });
  </script>
</body>
</html>
<?php
}
