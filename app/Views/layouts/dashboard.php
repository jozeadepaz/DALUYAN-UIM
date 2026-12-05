<?php
/**
 * Executive dashboard layout shell.
 *
 * Variables expected from Executive controller:
 *   $user        — current user array
 *   $csrfToken   — escaped CSRF token string
 *   $activePage  — current page key (string)
 *   $title       — page <title> suffix
 *   $headerTitle — breadcrumb text in header
 *   $safeRole    — ucfirst role, already escaped
 *
 * Page content is injected via renderSection('content').
 */

$safeTitle       = esc($title ?? 'Dashboard');
$safeHeaderTitle = esc($headerTitle ?? 'Dashboard');
$safeRole        = esc(ucfirst((string) ($user['role'] ?? 'officer')));
$csrfJson        = json_encode((string) ($csrfToken ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

$hasFullDashboard = in_array($user['role'] ?? '', ['adviser', 'executive'], true);

$attendancePages = [
    ['attendance', 'executive/attendance', 'Attendance',       'fa-clipboard-user'],
    ['events',     'executive/events',     'Events',           'fa-calendar-days'],
    ['reports',    'executive/reports',    'Reports & Export', 'fa-chart-column'],
    ['approvals',  'executive/approvals',  'Pending approvals','fa-user-check'],
];

$navigation = $hasFullDashboard ? [
    ['overview',    'executive/dashboard',  'Dashboard',         'fa-chart-pie',      null],
    ['dtn',         'executive/dtn',        'DTN requests',      'fa-hashtag',        'sidebar-dtn-count'],
    ['approvals',   'executive/approvals',  'Attendance',        'fa-user-clock',     'sidebar-attendance-count'],
    ['committees',  'executive/committees', 'Committees',        'fa-people-group',   null],
    ['leave',       'executive/leave',      'Leave of absence',  'fa-file-signature', null],
    ['records',     'executive/records',    'Recent records',    'fa-clock-rotate-left', null],
    ['tools',       'executive/tools',      'Mechanism tools',   'fa-sitemap',        null],
] : [
    ['dtn', 'executive/dtn', 'DTN requests', 'fa-hashtag', 'sidebar-dtn-count'],
];

$brandHref = $hasFullDashboard ? base_url('executive/dashboard') : base_url('executive/dtn');

$attendancePageKeys = array_column($attendancePages, 0);
$isAttendancePage   = in_array($activePage, $attendancePageKeys, true);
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
  <link rel="stylesheet" href="<?= base_url('assets/css/brand.css') ?>">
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
    .executive-attendance-report { display: grid; gap: 1rem; padding: 1rem; }
    .executive-attendance-chart { display: flex; min-height: 190px; align-items: stretch; gap: .45rem; overflow-x: auto; padding: .8rem 1rem 1rem; }
    .executive-attendance-chart-item { display: grid; min-width: 2.8rem; flex: 1 0 2.8rem; grid-template-rows: auto 1fr auto; gap: .45rem; text-align: center; }
    .executive-attendance-chart-value { color: #cbd5e1; font-size: .58rem; font-variant-numeric: tabular-nums; }
    .executive-attendance-chart-track { display: flex; min-height: 125px; align-items: end; justify-content: center; border-bottom: 1px solid rgba(255,255,255,.08); background: linear-gradient(180deg,transparent 32%,rgba(255,255,255,.025) 32%,rgba(255,255,255,.025) 33%,transparent 33%,transparent 65%,rgba(255,255,255,.025) 65%,rgba(255,255,255,.025) 66%,transparent 66%); }
    .executive-attendance-chart-track span { display: block; width: min(100%,1.7rem); min-height: 3px; border-radius: .35rem .35rem 0 0; background: linear-gradient(180deg,#55CFF5,#0088B3); box-shadow: 0 0 14px rgba(85,207,245,.18); }
    .executive-attendance-chart-label { color: #64748b; font-size: .55rem; white-space: nowrap; }
    @media (max-width: 620px) {
      .hero { align-items: stretch; }
      .period-control { width: 100%; }
    }
    @media (prefers-reduced-motion: reduce) { *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; } }
  </style>
  <script>
    window.execDashboardCsrf = <?= $csrfJson ?>;
    window.execDashboardRequest = async (action, options = {}, query = '') => {
      if (window.location.protocol === 'file:') throw new Error('Open DALUYAN through its PHP server to load dashboard data.');
      const response = await fetch(`<?= base_url('api/') ?>${encodeURIComponent(action)}${query}`, {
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
      try { data = await response.json(); } catch { throw new Error('The dashboard service returned invalid JSON.'); }
      if (response.status === 401) { window.location.replace('<?= base_url('login') ?>'); throw new Error('Your session has ended. Log in again.'); }
      if (!response.ok) throw new Error(data.error || 'Unable to load dashboard data.');
      return data;
    };
    window.execDashboardEscape = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c]);
    window.execDashboardDate = value => {
      if (!value) return '—';
      const ts = String(value).replace(' ', 'T');
      const nts = /(?:Z|[+-]\d{2}:\d{2})$/i.test(ts) ? ts : `${ts}Z`;
      const d = new Date(nts);
      return Number.isNaN(d.getTime()) ? window.execDashboardEscape(value) : window.execDashboardEscape(d.toLocaleString());
    };
    window.execDashboardShowStatus = msg => {
      const s = document.getElementById('dashboard-status');
      if (!s) return;
      s.textContent = msg;
      s.classList.remove('hidden');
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
        <a href="<?= esc($brandHref) ?>" class="portal-brand dashboard-sidebar-brand" aria-label="Executive dashboard overview">
          <span class="portal-brand-mark" aria-hidden="true"><span><i class="fa-solid fa-shield-halved"></i></span></span>
          <span><span class="portal-brand-name">DALUYAN</span><span class="portal-brand-sub">SSC-UIM</span></span>
        </a>
        <p class="dashboard-sidebar-label">Workspace</p>
        <nav class="dashboard-sidebar-nav">
          <?php foreach ($navigation as [$key, $href, $label, $icon, $countId]): ?>
          <?php if ($key === 'approvals'): ?>
          <details class="dashboard-sidebar-dropdown"<?= $isAttendancePage ? ' open' : '' ?>>
            <summary class="dashboard-sidebar-link<?= $isAttendancePage ? ' is-active' : '' ?>">
              <i class="fa-solid <?= esc($icon) ?>" aria-hidden="true"></i><?= esc($label) ?>
              <span id="<?= esc($countId) ?>" class="dashboard-sidebar-count is-pending">--</span>
              <i class="fa-solid fa-chevron-down dashboard-sidebar-caret" aria-hidden="true"></i>
            </summary>
            <div class="dashboard-sidebar-subnav">
              <?php foreach ($attendancePages as [$tabKey, $tabHref, $tabLabel, $tabIcon]): ?>
              <a class="dashboard-sidebar-sublink" href="<?= base_url(esc($tabHref)) ?>"<?= $activePage === $tabKey ? ' aria-current="page"' : '' ?>>
                <i class="fa-solid <?= esc($tabIcon) ?>" aria-hidden="true"></i><?= esc($tabLabel) ?>
              </a>
              <?php endforeach; ?>
            </div>
          </details>
          <?php else: ?>
          <a class="dashboard-sidebar-link" href="<?= base_url(esc($href)) ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid <?= esc($icon) ?>" aria-hidden="true"></i><?= esc($label) ?>
            <?php if ($countId !== null): ?><span id="<?= esc($countId) ?>" class="dashboard-sidebar-count">--</span><?php endif; ?>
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
          <?php if ($isAttendancePage): ?>
          <nav class="attendance-tab-nav" aria-label="Attendance pages">
            <?php foreach ($attendancePages as [$tabKey, $tabHref, $tabLabel, $tabIcon]): ?>
            <a class="attendance-tab<?= $activePage === $tabKey ? ' is-active' : '' ?>" href="<?= base_url(esc($tabHref)) ?>"<?= $activePage === $tabKey ? ' aria-current="page"' : '' ?>>
              <i class="fa-solid <?= esc($tabIcon) ?>" aria-hidden="true"></i><?= esc($tabLabel) ?>
            </a>
            <?php endforeach; ?>
          </nav>
          <?php endif; ?>

          <?= $this->renderSection('content') ?>

        </main>
        <footer class="dashboard-content">Supreme Student Council · ARASOF-Nasugbu · Unified Internal Mechanism</footer>
      </div>
    </div>
  </div>
  <script>
    const dashboardSidebar = document.getElementById('dashboard-sidebar');
    const dashboardMenu    = document.getElementById('dashboard-menu');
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
        window.location.replace('<?= base_url('login') ?>');
      } catch (error) {
        window.execDashboardShowStatus(error.message || 'Unable to log out.');
      }
    });
  </script>
</body>
</html>
