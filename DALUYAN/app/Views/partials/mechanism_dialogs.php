<?php
/**
 * Mechanism dialogs — the DTN, duty, leave, and fund forms plus the Excel
 * imports, rendered once per workspace page.
 *
 * The buttons that open them only carry a data attribute:
 *
 *   <button type="button" data-mechanism="dtn">Request DTN</button>
 *   <button type="button" data-mechanism-import="dtn">Import Excel</button>
 *
 * public/assets/js/mechanism-dialogs.js wires the dialog, so a form opens in
 * place instead of sending the officer to another page. The fund form is
 * server-rendered inside a hidden holder because it posts files and keeps its
 * CSRF field.
 *
 * Expected from the caller: $user.
 */

// The leave form and the leave import guidance list every committee in the
// officer directory. The Adviser seat is a faculty role rather than a
// committee, so daluyan_committee_keys() leaves it out.
$committeeKeys = daluyan_committee_keys();
$committees = [];
foreach (daluyan_committee_options() as $committee) {
    if (in_array((string) $committee['key'], $committeeKeys, true)) {
        $committees[] = [
            'key'  => (string) $committee['key'],
            'name' => (string) $committee['name'],
        ];
    }
}
$jsonFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;

// SheetJS is only fetched where a page can actually import, so plain review
// pages keep their original payload.
$canImport = daluyan_user_can($user, 'reports.view_all') || daluyan_can_review_fund_requests($user);
// A refused fund submission redirects back here; the dialog reopens with the
// error the form already rendered.
$fundFormError = session()->getFlashdata('error') ? 'true' : 'false';
?>
<div id="tool-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title">
  <div class="dlg-panel">
    <button type="button" class="dlg-close" data-mechanism-close aria-label="Close dialog"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
    <p id="modal-subtitle" class="dlg-eyebrow"></p>
    <h2 id="modal-title" class="dlg-title"></h2>
    <div id="modal-body"></div>
  </div>
</div>

<div id="toast" class="dlg-toast" role="status" aria-live="polite"></div>

<div id="fund-request-holder" hidden><?= view('pages/fund_request_form', ['user' => $user]) ?></div>

<style>
  /* The dialog carries its own styles instead of Tailwind utilities, so it can
     be mounted on any workspace page, including the legacy member dashboard. */
  #tool-modal { position: fixed; inset: 0; z-index: 60; display: none; align-items: center; justify-content: center; padding: 1rem; background: rgba(0, 0, 0, .75); backdrop-filter: blur(4px); -webkit-backdrop-filter: blur(4px); overflow-y: auto; }
  #tool-modal.is-open { display: flex; }
  #tool-modal [hidden] { display: none !important; }
  .dlg-panel { position: relative; width: 100%; max-width: 42rem; margin: 2rem 0; padding: 2rem; border: 1px solid rgba(255,255,255,.14); border-radius: 1.1rem; background: rgba(23,35,57,.97); box-shadow: 0 24px 60px rgba(0,0,0,.45); color: #f3f4f6; }
  .dlg-close { position: absolute; top: 1rem; right: 1rem; width: 2.25rem; height: 2.25rem; display: grid; place-items: center; border: 0; border-radius: .6rem; background: transparent; color: #94a3b8; cursor: pointer; }
  .dlg-close:hover { background: rgba(255,255,255,.08); color: #fff; }
  .dlg-eyebrow { margin: 0 0 .55rem; color: #55CFF5; font-size: .76rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
  .dlg-title { margin: 0 0 1.5rem; padding-right: 2.5rem; color: #fff; font-size: 1.5rem; font-weight: 700; line-height: 1.3; }
  #modal-body .dlg-form { display: grid; gap: 1rem; }
  #modal-body .dlg-row { display: grid; gap: 1rem; }
  #modal-body .dlg-label { display: block; margin-bottom: .4rem; color: #cbd5e1; font-size: .9rem; font-weight: 600; }
  #modal-body .dlg-copy { margin: 0; color: #94a3b8; font-size: .92rem; line-height: 1.65; }
  #modal-body .dlg-note,
  #modal-body .dlg-help { margin: .4rem 0 0; color: #94a3b8; font-size: .82rem; line-height: 1.55; }
  #modal-body .dlg-guidance { margin: 0; color: #94a3b8; font-size: .84rem; line-height: 1.6; }
  #modal-body .dlg-step { margin: 0; color: #cbd5e1; font-size: .9rem; line-height: 1.6; }
  #modal-body .dlg-divider { padding-top: 1rem; border-top: 1px solid rgba(255,255,255,.1); }
  #modal-body .dlg-box { margin: 0; padding: .9rem 1rem; border: 1px solid rgba(255,255,255,.1); border-radius: .7rem; background: rgba(255,255,255,.05); color: #cbd5e1; font-size: .92rem; line-height: 1.7; }
  #modal-body .dlg-check { display: flex; align-items: flex-start; gap: .7rem; color: #cbd5e1; font-size: .92rem; line-height: 1.65; }
  #modal-body .dlg-check input { margin-top: .25rem; }
  #modal-body .dlg-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: .7rem; }
  #modal-body .dlg-actions .action-button i { margin-right: .4rem; }
  #modal-body .dlg-textarea { resize: vertical; }
  /* The second line of a checkable option, used by the duty event picker. */
  #modal-body .dlg-option-meta { display: block; margin-top: .12rem; color: #7c8aa0; font-size: .76rem; }
  #modal-body .dlg-file { margin-top: .45rem; }
  /* Document types are a checkbox grid: one tracking number may cover several. */
  #modal-body .dlg-check-grid { display: grid; gap: .5rem; margin-top: .5rem; }
  #modal-body .dlg-check-option { display: flex; align-items: flex-start; gap: .6rem; padding: .6rem .7rem; border: 1px solid rgba(255,255,255,.1); border-radius: .55rem; background: rgba(255,255,255,.04); color: #cbd5e1; font-size: .88rem; line-height: 1.5; cursor: pointer; }
  #modal-body .dlg-check-option:hover { border-color: rgba(85,207,245,.32); background: rgba(85,207,245,.07); }
  #modal-body .dlg-check-option:has(input:checked) { border-color: rgba(85,207,245,.5); background: rgba(85,207,245,.12); color: #e2f7fd; }
  #modal-body .dlg-check-option input { margin-top: .2rem; accent-color: #55CFF5; }
  @media (min-width: 560px) { #modal-body .dlg-check-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  #modal-body .dlg-feedback { margin: 0; padding: .65rem .9rem; border: 1px solid rgba(255,255,255,.12); border-radius: .6rem; font-size: .88rem; }
  #modal-body .dlg-feedback.is-error { border-color: rgba(251,113,133,.35); background: rgba(251,113,133,.1); color: #fecdd3; }
  #modal-body .dlg-feedback.is-ok { border-color: rgba(52,211,153,.35); background: rgba(52,211,153,.1); color: #a7f3d0; }
  #dtn-result { margin-top: 1rem; padding: 1rem; border: 1px solid rgba(16,185,129,.4); border-radius: .8rem; background: rgba(16,185,129,.1); text-align: center; }
  #dtn-result .dlg-result-lead { margin: 0; color: #cbd5e1; font-size: .9rem; }
  #dtn-code { margin: .3rem 0 0; color: #6ee7b7; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 1.45rem; font-weight: 700; }
  #dtn-result .dlg-result-note { margin: .55rem 0 0; color: #94a3b8; font-size: .82rem; }
  #dtn-result .dlg-result-foot { margin: .55rem 0 0; color: #7c8aa0; font-size: .8rem; }
  .dlg-toast { position: fixed; right: 1.25rem; bottom: 1.25rem; z-index: 70; display: none; max-width: 24rem; padding: .85rem 1.1rem; border: 1px solid rgba(255,255,255,.14); border-radius: .8rem; background: #182437; color: #f3f4f6; font-size: .88rem; box-shadow: 0 18px 40px rgba(0,0,0,.45); }
  .dlg-toast.is-open { display: block; }
  @media (min-width: 560px) { #modal-body .dlg-row { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  /* The fund form is built for a page section; inside the dialog it borrows the
     dialog frame instead of drawing a second card. */
  #modal-body .fund-form-section { max-width: none; margin: 0; padding: 0; }
  #modal-body .fund-form-card { padding: 0; border: 0; background: transparent; box-shadow: none; }
  #modal-body .fund-form-card > .eyebrow,
  #modal-body .fund-form-card > h2 { display: none; }
  #modal-body .fund-form { margin-top: 1rem; }
  #modal-body .fund-button { grid-column: 1 / -1; }
  /* Phones: the panel fills the width, scrolls inside the screen, and keeps the
     close button and the toast clear of the notch and the rounded edges. */
  @media (max-width: 640px) {
    #tool-modal { align-items: flex-start; padding: calc(.75rem + env(safe-area-inset-top)) .75rem calc(.75rem + env(safe-area-inset-bottom)); }
    .dlg-panel { margin: .5rem 0 1.5rem; padding: 1.4rem 1.15rem 1.5rem; border-radius: .9rem; }
    .dlg-title { margin-bottom: 1.1rem; font-size: 1.25rem; }
    .dlg-close { top: .6rem; right: .6rem; width: 2.6rem; height: 2.6rem; }
    .dlg-toast { left: .9rem; right: .9rem; bottom: calc(.9rem + env(safe-area-inset-bottom)); max-width: none; }
  }
</style>

<script>
  window.DALUYAN_COMMITTEES = <?= json_encode($committees, $jsonFlags) ?>;
  window.DALUYAN_FUND_FORM_ERROR = <?= $fundFormError ?>;
  // The member dashboard predates the shared layout and carries its own fetch
  // helper, so the dialog brings the workspace helper when the layout has not
  // already defined it.
  if (typeof window.execDashboardRequest !== 'function') {
    window.execDashboardCsrf = <?= json_encode((string) (session()->get('csrf') ?? ''), $jsonFlags) ?>;
    window.execDashboardRequest = async (action, options = {}, query = '') => {
      // Reads may sit behind the loading buffer when the server is slow; the
      // actions (POST) keep reporting through the page instead.
      const buffered = (options.method || 'GET').toUpperCase() === 'GET' && Boolean(window.daluyanBuffer);
      if (buffered) window.daluyanBuffer.start('Loading data\u2026');
      try {
        // A multipart post carries a file, so the browser sets its own boundary
        // and the JSON content type is only applied to plain payloads.
        const multipart = options.body instanceof FormData;
        const response = await fetch(`<?= base_url('api/') ?>${encodeURIComponent(action)}${(query || '').replace(/^&/, '?')}`, {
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
  }
  // Links elsewhere in the council point at ?tool=dtn or ?import=duty so a
  // button on any page can land here with the right dialog already open.
  (() => {
    const query = new URLSearchParams(window.location.search);
    window.DALUYAN_PENDING_TOOL = query.get('tool') || '';
    window.DALUYAN_PENDING_IMPORT = query.get('import') || '';
  })();
</script>
<?php if ($canImport): ?>
<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>
<?php endif ?>
<script src="<?= base_url('assets/js/mechanism-dialogs.js') ?>"></script>
