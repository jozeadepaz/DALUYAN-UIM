<?php
/**
 * Account activation — adviser and higher executives manage council accounts.
 *
 * The roster is read from api/account-directory and each row offers a single
 * activate/inactivate button, an edit action, and a remove action. The hero adds
 * an account through api/account-create and opens the whole council through
 * api/account-activate-all. Editing reuses the same dialog, prefilled from the
 * row, and posts to api/account-update; the password field is optional there so
 * a profile correction does not force a new credential. Every write re-checks
 * the oversight gate on the server, so the page gate is a convenience rather
 * than the rule.
 *
 * Variables expected from Executive::committees():
 *   $user — current user array
 */
$canManageAccounts = daluyan_can_manage_accounts($user);
// The add form offers the roles and seats the workspace itself recognises. The
// adviser seat is left out of the committee list: choosing the Adviser role
// seats the account there, because the faculty adviser holds no committee.
$accountRoles = daluyan_account_role_choices();
$accountCommittees = [];
foreach (daluyan_committee_options() as $committee) {
    if ((string) $committee['key'] === 'Adviser') {
        continue;
    }
    $accountCommittees[] = $committee;
}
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
  .account-remove { margin-left: .5rem; color: #fda4af; }
  .account-remove:hover { border-color: rgba(244,63,94,.45); background: rgba(244,63,94,.12); color: #fecdd3; }
  .account-remove:disabled { cursor: not-allowed; opacity: .55; }
  .account-edit { margin-left: .5rem; border-color: rgba(85,207,245,.35); background: rgba(85,207,245,.08); color: #7dd3fc; }
  .account-edit:hover { border-color: rgba(85,207,245,.55); background: rgba(85,207,245,.14); color: #bae6fd; }
  .account-edit:disabled { cursor: not-allowed; opacity: .55; }
  /* The roster reads the same credential the edit dialog opens, so the operator
     never has to open a profile just to read a password back. Each row reveals
     on its own and starts masked. */
  .roster-password { display: inline-flex; align-items: center; gap: .35rem; }
  .roster-password-value { max-width: 13rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: .72rem; line-height: 1.35; color: #a9b8cc; word-break: break-all; }
  .roster-password-note { font-size: .68rem; color: #8b9ab0; }
  .roster-password-toggle { display: inline-flex; align-items: center; justify-content: center; width: 1.8rem; height: 1.8rem; padding: 0; border: 0; border-radius: .45rem; background: transparent; color: #a9b8cc; font-size: .8rem; cursor: pointer; transition: color .2s ease, background-color .2s ease; }
  .roster-password-toggle:hover, .roster-password-toggle:focus-visible { background: rgba(255,255,255,.08); color: #e2e8f0; }
  .roster-password-toggle[aria-pressed="true"] { color: #55CFF5; }
  .activation-feedback { margin: 0 1rem 1rem; border-radius: .7rem; padding: .55rem .8rem; font-size: .74rem; }
  .activation-feedback.is-success { border: 1px solid rgba(52,211,153,.25); background: rgba(52,211,153,.08); color: #86efac; }
  .activation-feedback.is-error { border: 1px solid rgba(244,63,94,.3); background: rgba(244,63,94,.08); color: #fda4af; }
</style>

<div class="stack" data-committee-page data-can-manage="<?= $canManageAccounts ? '1' : '0' ?>">
  <section class="hero">
    <div>
      <span class="eyebrow">Access control</span>
      <h1>Account <span class="grad-brand">Activation</span></h1>
    </div>
    <div class="flex flex-wrap gap-2">
      <button id="account-add" type="button" class="action-button is-warm"<?= $canManageAccounts ? '' : ' disabled' ?>><i class="fa-solid fa-user-plus" aria-hidden="true"></i>Add Account</button>
      <button id="account-activate-all" type="button" class="action-button"<?= $canManageAccounts ? '' : ' disabled' ?>><i class="fa-solid fa-toggle-on" aria-hidden="true"></i>Activate All</button>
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
        <h2 class="text-sm font-semibold">Council Accounts</h2>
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
            <option value="">All Statuses</option>
            <option value="active">Active Only</option>
            <option value="inactive">Inactive Only</option>
          </select>
        </label>
        <label class="period-control">Search
          <input id="committee-search" class="field" type="search" placeholder="Search name, email, or position...">
        </label>
      </div>
    </div>
    <div id="committee-error" class="hidden mx-4 mt-4 rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200" role="alert"></div>
    <div id="account-feedback" class="activation-feedback hidden" role="status" aria-live="polite"></div>
    <div class="table-shell">
      <table>
        <thead><tr><th>Member</th><th>Committee</th><th>Position</th><th>Password</th><th class="text-right">Access</th></tr></thead>
        <tbody id="committee-member-rows"><tr><td class="empty-state" colspan="5">Loading council accounts...</td></tr></tbody>
      </table>
    </div>
    <div id="committee-member-count" class="border-t border-white/5 px-5 py-3 text-[10px] text-slate-500">Loading council accounts...</div>
  </section>

  <div id="account-modal" class="hidden fixed inset-0 z-[100] items-center justify-center bg-black/70 p-4" role="dialog" aria-modal="true" aria-labelledby="account-modal-title">
    <div class="panel w-full max-w-xl overflow-hidden">
      <div class="panel-head flex items-center justify-between gap-4">
        <div><span id="account-modal-eyebrow" class="eyebrow">Council roster</span><h2 id="account-modal-title" class="mt-2 text-base font-semibold">Add Council Account</h2></div>
        <button type="button" class="action-button" data-close-account-modal aria-label="Close account form"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
      </div>
      <form id="account-form" class="grid gap-4 p-5">
        <label class="period-control">Full name
          <input id="account-name" class="field" type="text" maxlength="160" required autocomplete="off">
        </label>
        <label class="period-control">University email
          <input id="account-email" class="field" type="email" maxlength="254" placeholder="24-00000@g.batstate-u.edu.ph" required autocomplete="off">
        </label>
        <div class="grid gap-4 sm:grid-cols-2">
          <label class="period-control">Role
            <select id="account-role" class="field" required>
              <?php foreach ($accountRoles as $roleKey => $roleLabel): ?>
              <option value="<?= esc($roleKey) ?>"><?= esc($roleLabel) ?></option>
              <?php endforeach ?>
            </select>
          </label>
          <label class="period-control">Position
            <input id="account-position" class="field" type="text" maxlength="160" placeholder="Member, Head, Finance Officer..." required autocomplete="off">
          </label>
        </div>
        <p id="account-self-note" class="hidden text-[11px] leading-relaxed text-slate-500">This is the account you are signed in with, so its role and email stay locked in this dialog. Use another oversight account to change them.</p>
        <label id="account-committee-field" class="period-control">Committee
          <select id="account-committee" class="field">
            <?php foreach ($accountCommittees as $committee): ?>
            <option value="<?= esc($committee['key']) ?>"><?= esc($committee['name']) ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <p id="account-adviser-note" class="hidden text-[11px] leading-relaxed text-slate-500">The adviser is seated on the SSC Faculty Adviser seat rather than a committee, so the committee choice does not apply.</p>
        <div class="period-control">
          <label id="account-password-label" for="account-password">Initial password</label>
          <div class="password-field">
            <input id="account-password" class="field" type="password" minlength="12" maxlength="72" required autocomplete="new-password" aria-describedby="account-password-hint">
            <button id="account-password-toggle" type="button" class="password-toggle" aria-label="Show password" aria-pressed="false" title="Show password"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
          </div>
          <span id="account-password-hint" class="text-[10px] text-slate-500">12 to 72 characters. Share it with the officer so they can sign in.</span>
        </div>
        <div id="account-form-error" class="hidden rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200" role="alert"></div>
        <div class="flex justify-end gap-2">
          <button type="button" class="action-button" data-close-account-modal>Cancel</button>
          <button id="account-save" type="submit" class="action-button is-warm"><i class="fa-solid fa-user-plus" aria-hidden="true"></i>Create Account</button>
        </div>
      </form>
    </div>
  </div>
</div>
<script>
  // Every committee the council seats, so the activation filter offers the full
  // roster instead of only the committees that already hold an account.
  window.DALUYAN_COMMITTEE_FILTERS = <?= json_encode(daluyan_committee_filter_choices(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="<?= base_url('assets/js/executive-committees.js') ?>"></script>

<?= $this->endSection() ?>
