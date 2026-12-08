<?php
/**
 * Member attendance page — the duty clock, the CommAIRS duty entry form, and the
 * attendance log, all drawn from the workspace payload.
 *
 * The log is scoped by daluyan_scope_predicate(): a committee head reads the
 * co-heads and members of their own committees and never the executives' rows.
 */
$this->extend('layouts/dashboard');
$this->section('content');
$canManageCommAirs = daluyan_user_has_assignment($user, 'CommAIRS');
?>
<section class="hero">
  <div>
    <span class="eyebrow">Duty logs</span>
    <h1>Attendance <span class="grad-brand">Records</span></h1>
    <p class="muted">One click records your time in or time out. The entry shows in this log right away and becomes an official record once it is approved.</p>
  </div>
</section>

<section class="panel overflow-hidden">
  <div class="panel-head flex items-center gap-3">
    <span class="stat-icon"><i class="fa-solid fa-fingerprint" aria-hidden="true"></i></span>
    <div><h2 class="text-sm font-semibold">Duty Clock</h2><p class="mt-1 text-[11px] text-slate-500">Your open shift and the events running right now.</p></div>
  </div>
  <div class="grid gap-4 px-5 py-4 sm:grid-cols-[1fr_auto] sm:items-center">
    <div class="grid justify-items-start gap-2">
      <span id="duty-clock-badge" class="status-tag">Loading</span>
      <p id="duty-clock-detail" class="muted">Checking the schedule...</p>
      <div id="duty-clock-events" class="flex flex-wrap items-center gap-2"></div>
    </div>
    <div class="flex flex-wrap gap-2">
      <button id="duty-time-in" type="button" class="action-button is-warm" disabled><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>Time In</button>
      <button id="duty-time-out" type="button" class="action-button" disabled><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Time Out</button>
    </div>
  </div>
  <p id="duty-clock-note" class="px-5 pb-4 text-[11px] text-slate-500" role="status"></p>
</section>

<?php if ($canManageCommAirs): ?>
<section class="panel overflow-hidden">
  <div class="panel-head">
    <h2 class="text-sm font-semibold">Duty Entry For Approval</h2>
    <p class="mt-1 text-[11px] text-slate-500">CommAIRS files duty entries for the committee's officers. An adviser, higher executive, Secretariat officer, or CommAIRS reviewer approves each one before it becomes an official record.</p>
  </div>
  <form id="duty-form" class="grid gap-3 px-4 pt-4 pb-4 sm:grid-cols-2">
    <label class="period-control">Officer<select class="field" name="officerEmail" required></select></label>
    <label class="period-control">Event / shift<input class="field" name="event" required maxlength="200"></label>
    <label class="period-control">Venue<input class="field" name="venue" required maxlength="200"></label>
    <label class="period-control">Shift status
      <select class="field" name="status">
        <option value="check_in">Duty Check-In</option>
        <option value="check_out">Duty Check-Out</option>
        <option value="on_call">On-Call Duty</option>
      </select>
    </label>
    <div class="flex flex-wrap items-center gap-3 sm:col-span-2">
      <button class="action-button is-warm" type="submit">Submit For Approval</button>
      <p id="duty-status" class="text-[11px] text-emerald-300" role="status"></p>
    </div>
  </form>
</section>
<?php endif ?>

<section class="panel overflow-hidden">
  <div class="panel-head flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div><h2 class="text-sm font-semibold">Attendance Log</h2><p class="mt-1 text-[11px] text-slate-500">Latest 100 records within your access scope.</p></div>
    <label class="period-control">Reporting period
      <select id="attendance-report-period" class="field" aria-label="Attendance reporting period">
        <option value="7">Last 7 days</option>
        <option value="30" selected>Last 30 days</option>
        <option value="90">Last 90 days</option>
      </select>
    </label>
  </div>
  <div class="table-shell">
    <table>
      <thead><tr><th>Officer</th><th>Position</th><th>Event</th><th>Venue</th><th>Status</th><th>Approval</th><th>Time in</th><th>Hours</th></tr></thead>
      <tbody id="attendance-rows"><tr><td class="empty-state" colspan="8">Loading attendance records...</td></tr></tbody>
    </table>
  </div>
</section>

<div id="duty-event-modal" class="fixed inset-0 z-[120] grid place-items-center bg-black/70 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="duty-event-modal-title" hidden>
  <div class="grid w-full max-w-lg gap-3 rounded-xl border border-white/10 bg-darkSurface p-5">
    <h2 id="duty-event-modal-title" class="text-sm font-semibold">Which Events Are You On Duty For?</h2>
    <p class="muted">Several events are running at the same time. Tick every event you are assigned to for this shift.</p>
    <div id="duty-event-options" class="grid gap-2"></div>
    <p id="duty-event-modal-error" class="text-[11px] text-rose-300" role="alert" hidden></p>
    <div class="flex justify-end gap-2">
      <button type="button" class="action-button" data-close-duty-modal>Cancel</button>
      <button id="duty-event-confirm" type="button" class="action-button is-warm">Record Time In</button>
    </div>
  </div>
</div>

<script>
(() => {
  const request = window.execDashboardRequest;
  const escapeHtml = window.execDashboardEscape;
  const formatDate = window.execDashboardDate;
  const startCase = window.execDashboardStartCase;

  // Statuses arrive as database values (checked_in, on_call), so the badge maps
  // the ones the attendance log uses and falls back to the shared Start Case.
  const dutyLabels = { checked_in: 'Checked In', complete: 'Complete', on_call: 'On Call' };
  const statusBadge = value => {
    const status = String(value ?? '').toLowerCase();
    const variant = ['pending', 'submitted'].includes(status) ? ' is-pending'
      : ['complete', 'approved', 'released', 'checked_in'].includes(status) ? ' is-complete'
      : status === 'rejected' ? ' is-rejected' : '';
    return `<span class="status-tag${variant}">${escapeHtml(dutyLabels[status] || startCase(status))}</span>`;
  };

  // Every punch is logged at once, but only an approved row is official, so the
  // log marks the approval state beside the duty state.
  const approvalLabels = { pending: 'Pending Approval', approved: 'Approved', rejected: 'Rejected' };
  const approvalBadge = value => {
    const status = String(value ?? 'approved').toLowerCase();
    const variant = status === 'pending' ? ' is-pending' : status === 'rejected' ? ' is-rejected' : ' is-complete';
    return `<span class="status-tag${variant}">${escapeHtml(approvalLabels[status] || startCase(status))}</span>`;
  };

  const period = document.getElementById('attendance-report-period');
  const rowsBody = document.getElementById('attendance-rows');
  const dutyForm = document.getElementById('duty-form');
  const clockState = { state: null };
  const dutyEventModal = document.getElementById('duty-event-modal');
  const dutyEventOptions = document.getElementById('duty-event-options');
  const dutyEventError = document.getElementById('duty-event-modal-error');

  // The error line only holds space while it carries a message.
  function setDutyEventError(message) {
    dutyEventError.textContent = message;
    dutyEventError.hidden = !message;
  }

  // Event windows come back as HH:MM, so only the display format is built here.
  function clockLabel(value) {
    if (!value) return '';
    const [hour, minute] = String(value).slice(0, 5).split(':').map(Number);
    if (Number.isNaN(hour) || Number.isNaN(minute)) return escapeHtml(value);
    const suffix = hour >= 12 ? 'PM' : 'AM';
    const display = hour % 12 === 0 ? 12 : hour % 12;
    return `${display}:${String(minute).padStart(2, '0')} ${suffix}`;
  }

  function eventWindowText(item) {
    return item.startTime && item.endTime ? `${clockLabel(item.startTime)} – ${clockLabel(item.endTime)}` : 'All day';
  }

  function renderDutyClock(state) {
    clockState.state = state;
    const open = state.openShift;
    const pending = state.pendingCheckIn ? 'check_in' : (state.pendingCheckOut ? 'check_out' : '');
    const badge = document.getElementById('duty-clock-badge');
    badge.textContent = open ? 'On Duty' : pending === 'check_in' ? 'Time In Pending' : pending === 'check_out' ? 'Time Out Pending' : 'Off Duty';
    badge.className = `status-tag${open ? ' is-complete' : pending ? ' is-pending' : ''}`;
    document.getElementById('duty-clock-detail').textContent = open
      ? `Timed in ${formatDate(open.checkIn)} · ${open.event}`
      : pending
        ? `Your ${pending === 'check_in' ? 'time in' : 'time out'} is waiting for approval.`
        : 'You are not timed in. Time in to start your duty.';
    document.getElementById('duty-time-in').disabled = !state.canTimeIn;
    document.getElementById('duty-time-out').disabled = !state.canTimeOut;
    document.getElementById('duty-clock-events').innerHTML = state.activeEvents.length
      ? state.activeEvents.map(event => `<span class="status-tag is-active-event">${escapeHtml(event.name)} · ${escapeHtml(eventWindowText(event))} · ${escapeHtml(event.venue)}</span>`).join('')
      : '<span class="text-[11px] text-slate-500">No event is running right now, so a punch is logged as normal duty.</span>';
  }

  async function loadDutyClock() {
    const { state } = await request('attendance-clock');
    renderDutyClock(state);
  }

  function openDutyEventPicker() {
    if (!clockState.state) return;
    dutyEventOptions.innerHTML = clockState.state.activeEvents.map(event => `
      <label class="flex gap-2 rounded-lg border border-white/10 bg-white/[.03] p-3 text-xs">
        <input type="checkbox" name="dutyEvent" value="${Number(event.id)}" class="mt-1 accent-brandCyan">
        <span><strong class="block">${escapeHtml(event.name)}</strong><span class="text-[10px] text-slate-500">${escapeHtml(eventWindowText(event))} · ${escapeHtml(event.venue)}</span></span>
      </label>`).join('');
    setDutyEventError('');
    dutyEventModal.hidden = false;
    dutyEventOptions.querySelector('input[name="dutyEvent"]')?.focus();
  }

  function closeDutyEventPicker() {
    dutyEventModal.hidden = true;
  }

  async function sendDutyPunch(action, eventIds) {
    const note = document.getElementById('duty-clock-note');
    document.getElementById('duty-time-in').disabled = true;
    document.getElementById('duty-time-out').disabled = true;
    note.textContent = 'Recording...';
    try {
      const { message } = await request('duty-punch', { method: 'POST', body: JSON.stringify({ action, eventIds }) });
      // The clock, the log, and the totals are re-read from the server, so the
      // page reloads once the punch is saved.
      window.execDashboardReload(message || 'Attendance recorded.');
    } catch (error) {
      note.textContent = error.message || 'Unable to record attendance.';
      await loadDutyClock().catch(() => {});
    }
  }

  document.getElementById('duty-time-in').addEventListener('click', () => {
    const state = clockState.state;
    if (!state || !state.canTimeIn) return;
    // Simultaneous events need the officer to tick the ones they are on; with a
    // single event (or none) the punch records straight away.
    if (state.activeEvents.length > 1) {
      openDutyEventPicker();
      return;
    }
    sendDutyPunch('check_in', state.activeEvents.map(event => event.id));
  });

  document.getElementById('duty-time-out').addEventListener('click', () => {
    const state = clockState.state;
    if (!state || !state.canTimeOut) return;
    sendDutyPunch('check_out', []);
  });

  document.getElementById('duty-event-confirm').addEventListener('click', () => {
    const picked = [...dutyEventOptions.querySelectorAll('input[name="dutyEvent"]:checked')].map(input => Number(input.value));
    if (!picked.length) {
      setDutyEventError('Tick at least one event.');
      return;
    }
    closeDutyEventPicker();
    sendDutyPunch('check_in', picked);
  });

  // Ticking an event answers the error, so the line clears as soon as the
  // officer acts on it.
  dutyEventOptions.addEventListener('change', () => setDutyEventError(''));

  dutyEventModal.querySelectorAll('[data-close-duty-modal]').forEach(button => button.addEventListener('click', closeDutyEventPicker));
  dutyEventModal.addEventListener('click', event => {
    if (event.target === dutyEventModal) closeDutyEventPicker();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !dutyEventModal.hidden) closeDutyEventPicker();
  });

  function renderRows(rows) {
    if (!rows.length) {
      rowsBody.innerHTML = '<tr><td class="empty-state" colspan="8">No attendance records are available in this period.</td></tr>';
      return;
    }
    rowsBody.innerHTML = rows.map(item => `<tr><td>${escapeHtml(item.name)}</td><td>${escapeHtml(item.position)}</td><td>${escapeHtml(item.event)}</td><td>${escapeHtml(item.venue)}</td><td>${statusBadge(item.status)}</td><td>${approvalBadge(item.approvalStatus)}</td><td>${formatDate(item.checkIn)}</td><td>${Number(item.hours).toFixed(2)}</td></tr>`).join('');
  }

  // CommAIRS files for the committee's officers, so the picker lists them and
  // starts on the signed-in officer when they appear in the list.
  function fillOfficerPicker(officers) {
    const select = dutyForm?.querySelector('select[name="officerEmail"]');
    if (!select) return;
    const none = officers.length === 0;
    select.innerHTML = `<option value="">${none ? 'No active CommAIRS officers available' : 'Select a CommAIRS officer'}</option>${officers.map(member => `<option value="${escapeHtml(member.email)}">${escapeHtml(member.name)} — ${escapeHtml(member.position)}</option>`).join('')}`;
    select.disabled = none;
    dutyForm.querySelector('button[type="submit"]').disabled = none;
    const self = officers.find(member => String(member.email).toLowerCase() === String(currentUserEmail).toLowerCase());
    if (self) select.value = self.email;
  }

  const currentUserEmail = <?= json_encode((string) ($user['email'] ?? ''), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

  async function loadWorkspace() {
    try {
      const { workspace } = await request('workspace', {}, `&days=${Number(period.value)}`);
      renderRows(workspace.attendance);
      fillOfficerPicker(workspace.commAirsMembers);
    } catch (error) {
      rowsBody.innerHTML = `<tr><td class="empty-state" colspan="8">${escapeHtml(error.message || 'Unable to load attendance records.')}</td></tr>`;
    }
  }

  if (dutyForm) {
    dutyForm.addEventListener('submit', async event => {
      event.preventDefault();
      const payload = Object.fromEntries(new FormData(dutyForm).entries());
      const officer = dutyForm.elements.officerEmail.selectedOptions[0]?.textContent || payload.officerEmail;
      const shift = dutyForm.elements.status.selectedOptions[0]?.textContent || payload.status;
      if (!window.confirm(`Submit this duty entry for approval?\n\nOfficer: ${officer}\nEvent: ${payload.event}\nVenue: ${payload.venue}\nShift: ${shift}`)) return;
      const message = document.getElementById('duty-status');
      try {
        await request('duty', { method: 'POST', body: JSON.stringify(payload) });
        window.execDashboardReload('Duty entry submitted for approval.');
      } catch (error) {
        message.textContent = error.message || 'Unable to save duty record.';
      }
    });
  }

  period.addEventListener('change', loadWorkspace);
  loadWorkspace();
  loadDutyClock().catch(error => {
    document.getElementById('duty-clock-note').textContent = error.message || 'Unable to load the duty clock.';
  });
})();
</script>

<?= $this->endSection() ?>
