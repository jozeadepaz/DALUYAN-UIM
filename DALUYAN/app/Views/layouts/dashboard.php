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
$roleKey         = (string) ($user['role'] ?? 'officer');
$roleLabels      = [
    'adviser'           => 'Adviser',
    'executive'         => 'Executive',
    'higher_executive'  => 'Higher Executive',
    'committee_head'    => 'Committee Head',
    'committee_co_head' => 'Committee Co-Head',
    'committee_member'  => 'Committee Member',
    'governor'          => 'Governor',
    'officer'           => 'Council Officer',
];
$safeRole        = esc($roleLabels[$roleKey] ?? ucfirst(str_replace('_', ' ', $roleKey)));
// The header carries the signed-in officer the way the member dashboard does:
// their name over the seat they hold, falling back to the role label when the
// directory record has no seat for them yet.
$nameRaw         = trim((string) ($user['name'] ?? ''));
$displayName     = esc($nameRaw !== '' ? $nameRaw : 'Council officer');
$positionRaw     = trim((string) ($user['position'] ?? '')) !== ''
    ? trim((string) $user['position'])
    : trim((string) ($user['dtnPosition'] ?? ''));
$displayPosition = $positionRaw !== '' ? esc($positionRaw) : $safeRole;
$csrfJson        = json_encode((string) ($csrfToken ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

$hasFullDashboard = daluyan_is_executive_workspace_user($user);

// The Attendance group holds the duty tracker plus the queues that read it, so a
// reviewer moves between the clock-in log, events, reports, approvals, and leave
// without leaving the group. A row may carry its own badge id: leave keeps
// 'sidebar-leave-count' so its number reports that queue alone and never borrows
// the attendance badge.
$attendancePages = [
    ['attendance', 'executive/attendance', 'Attendance',        'fa-clipboard-user', null],
    ['events',     'executive/events',     'Events',            'fa-calendar-days',  null],
    ['reports',    'executive/reports',    'Reports & Export',  'fa-chart-column',   null],
    ['approvals',  'executive/approvals',  'Pending Approvals', 'fa-user-check',     null],
    ['leave',      'executive/leave',      'Leave Of Absence',  'fa-file-signature', 'sidebar-leave-count'],
];

$canReviewFundRequests = daluyan_can_review_fund_requests($user);
$canManageAccounts     = daluyan_can_manage_accounts($user);

// The member workspace mirrors the executive shell with one page per tab: the
// overview, the duty clock and attendance log, the DTN requests, the fund
// requests, and the leave requests. Committee heads sign in here too, and their
// committee scope is what limits the rows on each page. The accounts that decide
// duty entries but keep this workspace (the Secretariat on the executive role,
// and the CommAIRS head on the officer role) also get the approvals tab.
$memberPages = [
    ['overview',   'my-dashboard',            'Dashboard',        'fa-chart-pie',      null],
    ['attendance', 'my-dashboard/attendance', 'Attendance',       'fa-user-clock',     null],
];
if (daluyan_can_review_attendance($user)) {
    $memberPages[] = ['approvals', 'my-dashboard/approvals', 'Pending Approvals', 'fa-user-check', 'sidebar-attendance-count'];
}
$memberPages[] = ['dtn',   'my-dashboard/dtn',  'DTN Requests',     'fa-hashtag',            null];
$memberPages[] = ['fund',  'my-dashboard/fund', 'Fund Requests',    'fa-file-invoice-dollar', null];
$memberPages[] = ['leave', 'my-dashboard/leave', 'Leave Of Absence', 'fa-file-signature',    null];

$navigation = $hasFullDashboard ? [
    ['overview',   'executive/dashboard',  'Dashboard',         'fa-chart-pie',      null],
    ['dtn',        'executive/dtn',        'DTN Requests',      'fa-hashtag', 'sidebar-dtn-count'],
    ['fund-requests', 'executive/fund-requests', 'Fund Requests', 'fa-file-invoice-dollar', 'sidebar-fund-request-count'],
    ['approvals',  'executive/approvals',  'Attendance',        'fa-user-clock',     'sidebar-attendance-count'],
    ['committees', 'executive/committees', 'Activation',        'fa-toggle-on',      null],
    ['records',    'executive/records',    'Recent Records',    'fa-clock-rotate-left', null],
    ['archive',    'executive/archive',    'Archive',           'fa-box-archive',    null],
] : $memberPages;
// The fund queue is only reachable for accounts that may review fund requests,
// so the entry is removed instead of leading to a refused page. CommFIMA-only
// reviewers reach the queue from the Fund Requests tab of their own workspace,
// which also lists the requests they filed themselves.
// Activation stays with the adviser and the higher executives, and the fund
// queue with the finance seats and their oversight, so each entry is dropped
// for the accounts the page itself would refuse.
$navigation = array_values(array_filter(
    $navigation,
    static fn (array $item): bool => ($item[0] !== 'fund-requests' || $canReviewFundRequests)
        && ($item[0] !== 'committees' || $canManageAccounts)
));
// Every account owns a profile page, including CommFIMA-only reviewers. It sits
// in the header next to Sign Out rather than in the sidebar, so the navigation
// carries only the queues.

// Sidebar badges are resolved server-side so every request entry shows the
// number its queue reports, instead of a "--" placeholder that only the pages
// with a polling script replaced.
$sidebarCounts = daluyan_sidebar_request_counts($user);
$sidebarCountKeys = [
    'sidebar-dtn-count'           => 'dtn',
    'sidebar-leave-count'         => 'leave',
    'sidebar-fund-request-count'  => 'fund',
    'sidebar-attendance-count'    => 'attendance',
];

$brandHref = $hasFullDashboard ? base_url('executive/dashboard') : base_url('my-dashboard');

$attendancePageKeys = array_column($attendancePages, 0);
$isAttendancePage   = in_array($activePage, $attendancePageKeys, true);
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, interactive-widget=resizes-content">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#101a2b">
  <title><?= $safeTitle ?> | DALUYAN SSC-UIM</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/brand.css') ?>">
  <script src="<?= base_url('assets/js/page-buffer.js') ?>"></script>
  <script src="<?= base_url('assets/js/local-clock.js') ?>"></script>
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
            darkBase: '#101a2b',
            darkSurface: '#182437'
          },
          fontFamily: { poppins: ['Poppins', 'sans-serif'] }
        }
      }
    };
  </script>
  <script>
    window.execDashboardCsrf = <?= $csrfJson ?>;
    window.execDashboardRequest = async (action, options = {}, query = '') => {
      if (window.location.protocol === 'file:') throw new Error('Open DALUYAN through its PHP server to load dashboard data.');
      // Reads may sit behind the loading buffer when the server is slow; the
      // actions (POST) keep reporting through the page instead.
      const buffered = (options.method || 'GET').toUpperCase() === 'GET' && Boolean(window.daluyanBuffer);
      if (buffered) window.daluyanBuffer.start('Loading data\u2026');
      try {
        // A multipart post carries a file, so the browser sets its own boundary
        // and the JSON content type is only applied to plain payloads.
        const multipart = options.body instanceof FormData;
        const response = await fetch(`<?= base_url('api/') ?>${encodeURIComponent(action)}${query.replace(/^&/, '?')}`, {
          credentials: 'same-origin',
          ...options,
          headers: {
            ...(options.headers || {}),
            ...(options.method === 'POST' ? (multipart ? {} : { 'Content-Type': 'application/json' }) : {}),
            ...(options.method === 'POST' ? { 'X-CSRF-Token': window.execDashboardCsrf } : {})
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
      } finally {
        if (buffered) window.daluyanBuffer.stop();
      }
    };
    window.execDashboardEscape = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[c]);
    // Statuses and decisions are stored in lower case with underscores; every
    // label that shows one is read through this helper so it stays Start Case.
    window.execDashboardStartCase = value => String(value ?? '')
      .replace(/[_-]+/g, ' ')
      .replace(/\s+/g, ' ')
      .trim()
      .split(' ')
      .map(word => (word === word.toUpperCase() ? word : word.charAt(0).toUpperCase() + word.slice(1)))
      .join(' ');
    window.execDashboardDate = value => {
      if (!value) return '—';
      const ts = String(value).replace(' ', 'T');
      const nts = /(?:Z|[+-]\d{2}:\d{2})$/i.test(ts) ? ts : `${ts}Z`;
      const d = new Date(nts);
      return Number.isNaN(d.getTime()) ? window.execDashboardEscape(value) : window.execDashboardEscape(d.toLocaleString());
    };
    window.execDashboardShowStatus = (msg, tone) => {
      const s = document.getElementById('dashboard-status');
      if (!s) return;
      s.textContent = msg;
      s.classList.toggle('is-success', tone === 'success');
      s.classList.remove('hidden');
    };
    // Actions that file or record something reload the page once they finish,
    // so the queues, totals, and sidebar badges are drawn from the saved state
    // instead of leaving the officer to refresh by hand. The confirmation and
    // the scroll position travel through sessionStorage so the reload does not
    // lose either one.
    window.execDashboardReload = (message, tone = 'success') => {
      try {
        sessionStorage.setItem('daluyan:reload', JSON.stringify({
          message: message || '',
          tone,
          scroll: window.scrollY || 0
        }));
      } catch (error) {
        // Storage can be blocked; the page still reloads.
      }
      window.location.reload();
    };
    // The confirmation after a reload sits in its own strip because page
    // scripts clear #dashboard-status whenever they finish a data load.
    window.execDashboardFlash = (message, tone = 'success') => {
      const flash = document.getElementById('dashboard-flash');
      if (!flash) return;
      flash.textContent = message;
      flash.classList.toggle('is-error', tone === 'error');
      flash.classList.remove('hidden');
      window.setTimeout(() => flash.classList.add('hidden'), 8000);
    };
  </script>
</head>
<body class="min-h-screen antialiased">
  <div class="dashboard-app dashboard-surface min-h-screen">
    <div class="dashboard-topline">
      <span><i class="fa-solid fa-graduation-cap mr-2"></i><strong class="text-white">Batangas State University</strong> · ARASOF-Nasugbu Campus</span>
    </div>
    <div class="dashboard-layout">
      <aside id="dashboard-sidebar" class="dashboard-sidebar" aria-label="Dashboard navigation">
        <a href="<?= esc($brandHref) ?>" class="portal-brand dashboard-sidebar-brand" aria-label="Dashboard overview">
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
              <span id="<?= esc($countId) ?>" class="dashboard-sidebar-count is-pending"><?= (int) ($sidebarCounts[$sidebarCountKeys[$countId] ?? ''] ?? 0) ?></span>
              <i class="fa-solid fa-chevron-down dashboard-sidebar-caret" aria-hidden="true"></i>
            </summary>
            <div class="dashboard-sidebar-subnav">
              <?php foreach ($attendancePages as [$tabKey, $tabHref, $tabLabel, $tabIcon, $tabCountId]): ?>
              <a class="dashboard-sidebar-sublink" href="<?= base_url(esc($tabHref)) ?>"<?= $activePage === $tabKey ? ' aria-current="page"' : '' ?>>
                <i class="fa-solid <?= esc($tabIcon) ?>" aria-hidden="true"></i><?= esc($tabLabel) ?>
                <?php if ($tabCountId !== null): ?><span id="<?= esc($tabCountId) ?>" class="dashboard-sidebar-count"><?= (int) ($sidebarCounts[$sidebarCountKeys[$tabCountId] ?? ''] ?? 0) ?></span><?php endif; ?>
              </a>
              <?php endforeach; ?>
            </div>
          </details>
          <?php else: ?>
          <a class="dashboard-sidebar-link" href="<?= base_url(esc($href)) ?>"<?= $activePage === $key ? ' aria-current="page"' : '' ?>>
            <i class="fa-solid <?= esc($icon) ?>" aria-hidden="true"></i><?= esc($label) ?>
            <?php if ($countId !== null): ?><span id="<?= esc($countId) ?>" class="dashboard-sidebar-count"><?= (int) ($sidebarCounts[$sidebarCountKeys[$countId] ?? ''] ?? 0) ?></span><?php endif; ?>
          </a>
          <?php endif; ?>
          <?php endforeach; ?>
        </nav>
        <p class="dashboard-sidebar-foot">Council operations · <?= $safeRole ?> view</p>
      </aside>
      <button id="dashboard-overlay" class="dashboard-overlay" type="button" aria-label="Close navigation" hidden></button>
      <div class="dashboard-workspace">
        <header class="dashboard-header">
          <div class="flex min-w-0 items-center gap-3">
            <button id="dashboard-menu" class="dashboard-mobile-toggle" type="button" aria-label="Open navigation" aria-expanded="false" aria-controls="dashboard-sidebar"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
            <div class="min-w-0"><p class="dashboard-header-copy">Student Council Operations</p><p class="dashboard-header-title"><?= $safeHeaderTitle ?></p></div>
          </div>
          <div class="flex items-center gap-3 text-xs">
            <span class="dashboard-clock"><i class="fa-regular fa-clock" aria-hidden="true"></i><time data-local-clock><?= esc(date('D, M j, Y') . ' · ' . date('g:i:s A')) ?></time></span>
            <span class="hidden text-right leading-tight sm:block">
              <span class="block text-sm font-semibold text-white"><?= $displayName ?></span>
              <span class="block text-slate-400"><?= $displayPosition ?></span>
            </span>
            <a href="<?= base_url('profile') ?>" class="dashboard-header-action rounded-lg border border-white/15 px-3 py-2 text-slate-300 hover:text-white transition-colors" aria-label="My Profile" title="My Profile"><i class="fa-solid fa-id-badge mr-2" aria-hidden="true"></i><span class="hidden sm:inline">My Profile</span></a>
            <button id="sign-out" type="button" class="dashboard-header-action rounded-lg border border-white/15 px-3 py-2 text-slate-300 hover:text-white transition-colors" aria-label="Sign Out" title="Sign Out"><i class="fa-solid fa-arrow-right-from-bracket mr-2" aria-hidden="true"></i><span class="hidden sm:inline">Sign Out</span></button>
          </div>
        </header>
        <main class="dashboard-content stack">
          <div id="dashboard-status" class="hidden rounded-xl border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs leading-relaxed text-rose-200" role="alert" aria-live="assertive"></div>
          <div id="dashboard-flash" class="hidden rounded-xl px-4 py-3 text-xs leading-relaxed" role="status" aria-live="polite"></div>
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
      // On phones the drawer covers the page, so the workspace behind it keeps
      // its scroll position instead of moving under the thumb.
      document.body.classList.toggle('is-nav-locked', isOpen);
    }

    dashboardMenu.addEventListener('click', () => {
      setDashboardNavigationOpen(!dashboardSidebar.classList.contains('is-open'));
    });
    dashboardOverlay.addEventListener('click', () => setDashboardNavigationOpen(false));
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && dashboardSidebar.classList.contains('is-open')) {
        setDashboardNavigationOpen(false);
        dashboardMenu.focus();
      }
    });

    document.getElementById('sign-out').addEventListener('click', async () => {
      try {
        await window.execDashboardRequest('logout', { method: 'POST', body: JSON.stringify({}) });
        window.location.replace('<?= base_url('login') ?>');
      } catch (error) {
        window.execDashboardShowStatus(error.message || 'Unable to log out.');
      }
    });

    // A page that reloaded after an action leaves its confirmation and scroll
    // position here, so the officer lands on the refreshed page where they left.
    (() => {
      let pending = null;
      try {
        pending = JSON.parse(sessionStorage.getItem('daluyan:reload') || 'null');
        sessionStorage.removeItem('daluyan:reload');
      } catch (error) {
        pending = null;
      }
      if (!pending) return;
      if (pending.message) window.execDashboardFlash(pending.message, pending.tone);
      if (Number(pending.scroll) > 0) {
        window.addEventListener('load', () => window.scrollTo(0, Number(pending.scroll)));
      }
    })();
  </script>
  <?php if (isset($user) && is_array($user)): ?>
  <?= $this->include('partials/mechanism_dialogs', ['user' => $user]) ?>
  <?php endif ?>
</body>
</html>

