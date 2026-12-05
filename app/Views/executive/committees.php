<?php
/**
 * Account activation — adviser and higher executives toggle council accounts.
 *
 * The roster is read from api/account-directory and each row offers a single
 * activate/inactivate button. The flag the sign-in screen trusts is written by
 * api/account-status, which re-checks the oversight gate on the server.
 *
 * Variables expected from Executive::committees():
 *   $user — current user array
 */
$canManageAccounts = daluyan_can_manage_accounts($user);
?>
<?= $this->extend('layouts/dashboard') ?>
<?= $this->section('content') ?>
<style>
  .activation-toggle { min-width: 8.6rem; }
  .activation-toggle.is-active { border-color: rgba(244,63,94,.35); background: rgba(244,63,94,.08); color: #fda4af; }
  .activation-toggle.is-active:hover { border-color: rgba(244,63,94,.55); background: rgba(244,63,94,.14); color: #fecdd3; }
  .activation-toggle.is-inactive { border-color: rgba(52,211,153,.35); background: rgba(52,211,153,.08); color: #86efac; }
  .activation-toggle.is-inactive:hover { border-color: rgba(52,211,153,.55); background: rgba(52,211,153,.14); color: #bbf7d0; }
  .activation-toggle:disabled { cursor: not-allowed; opacity: .55; }
  .activation-feedback { margin: 0 1rem 1rem; border-radius: .7rem; padding: .55rem .8rem; font-size: .74rem; }
  .activation-feedback.is-success { border: 1px solid rgba(52,211,153,.25); background: rgba(52,211,153,.08); color: #86efac; }
  .activation-feedback.is-error { border: 1px solid rgba(244,63,94,.3); background: rgba(244,63,94,.08); color: #fda4af; }
</style>

<div class="stack" data-committee-page data-can-manage="<?= $canManageAccounts ? '1' : '0' ?>">
  <section class="hero">
    <div>
      <span class="eyebrow">Access control</span>
      <h1>Account <span class="grad-brand">activation</span></h1>
      <p class="muted"><?= $canManageAccounts
        ? 'Activate or inactivate a council account with one button. An inactive account cannot sign in or open the dashboard until it is activated again.'
        : 'Review which council accounts are active. Only the adviser and the higher executives can activate or inactivate an account.' ?></p>
    </div>
  </section>

  <section class="stats" aria-label="Council account overview">
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></span><div><div class="stat-label">Accounts</div><div id="committee-members-total" class="stat-value">--</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-user-check" aria-hidden="true"></i></span><div><div class="stat-label">Active accounts</div><div id="committee-active-total" class="stat-value">--</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-user-clock" aria-hidden="true"></i></span><div><div class="stat-label">Inactive accounts</div><div id="committee-pending-total" class="stat-value">--</div></div></article>
    <article class="stat panel"><span class="stat-icon"><i class="fa-solid fa-people-group" aria-hidden="true"></i></span><div><div class="stat-label">Committees</div><div id="committee-total" class="stat-value">--</div></div></article>
  </section>

  <section class="panel overflow-hidden">
    <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="text-sm font-semibold">Council accounts</h2>
        <p class="mt-1 text-[11px] text-slate-500">Every workspace account, ordered by committee.</p>
      </div>
      <div class="grid w-full gap-3 sm:max-w-3xl sm:grid-cols-3">
        <label class="period-control">Committee
          <select id="committee-filter" class="field" aria-label="Filter by committee">
            <option value="">All committees</option>
          </select>
        </label>
        <label class="period-control">Status
          <select id="account-status-filter" class="field" aria-label="Filter by account status">
            <option value="">All statuses</option>
            <option value="active">Active only</option>
            <option value="inactive">Inactive only</option>
          </select>
        </label>
        <label class="period-control">Search
          <input id="committee-search" class="field" type="search" placeholder="Search name, email, or role...">
        </label>
      </div>
    </div>
    <div id="committee-error" class="hidden mx-4 mt-4 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200" role="alert"></div>
    <div id="account-feedback" class="activation-feedback hidden" role="status" aria-live="polite"></div>
    <div class="table-shell">
      <table>
        <thead><tr><th>Member</th><th>Committee</th><th>Role / position</th><th class="text-right">Access</th></tr></thead>
        <tbody id="committee-member-rows"><tr><td class="empty-state" colspan="4">Loading council accounts...</td></tr></tbody>
      </table>
    </div>
    <div id="committee-member-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading council accounts...</div>
  </section>
</div>
<script src="<?= base_url('assets/js/executive-committees.js') ?>"></script>

<?= $this->endSection() ?>
