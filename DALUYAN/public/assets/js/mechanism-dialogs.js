/**
 * Mechanism dialogs — shared by every workspace page.
 *
 * The DTN, duty, leave, and fund forms plus the four Excel imports live in one
 * modal that any page can open through a data attribute:
 *
 *   <button type="button" data-mechanism="dtn">Request DTN</button>
 *   <button type="button" data-mechanism-import="dtn">Import Excel</button>
 *   <button type="button" data-mechanism-close>Cancel</button>
 *
 * The dialog markup and the fund request form are rendered by
 * app/Views/partials/mechanism_dialogs.php, so the forms open in place instead
 * of sending the officer to a separate page.
 */
(() => {
  const modal = document.getElementById('tool-modal');
  if (!modal) return;

  const modalTitle = document.getElementById('modal-title');
  const modalSubtitle = document.getElementById('modal-subtitle');
  const modalBody = document.getElementById('modal-body');
  const toast = document.getElementById('toast');

  const fieldClass = 'field';
  const labelClass = 'dlg-label';
  const primaryButton = 'action-button is-warm';
  const secondaryButton = 'action-button';

  const escapeHtml = value => String(value ?? '').replace(
    /[&<>"']/g,
    character => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[character]
  );

  let currentUser = null;
  let sessionPromise = null;
  // A completed submission sets this, and the dialog reloads the page once it
  // closes so the queue, totals, and sidebar badges read the saved state.
  let reloadAfterClose = null;

  function showToast(message, duration = 3600) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('is-open');
    window.setTimeout(() => toast.classList.remove('is-open'), duration);
  }

  function openDialog() {
    modal.classList.add('is-open');
  }

  async function ensureSession() {
    if (currentUser) return currentUser;
    if (!sessionPromise) {
      sessionPromise = (async () => {
        const session = await window.execDashboardRequest('session');
        if (!session.user) throw new Error('Sign in to continue.');
        currentUser = session.user;
        return currentUser;
      })();
    }
    return sessionPromise;
  }

  const committeeChoices = Array.isArray(window.DALUYAN_COMMITTEES) && window.DALUYAN_COMMITTEES.length
    ? window.DALUYAN_COMMITTEES
    : [];

  function ownCommittees() {
    const assigned = Array.isArray(currentUser?.committees) ? currentUser.committees : [];
    if (assigned.length) return assigned;
    const keys = Array.isArray(currentUser?.assignments) ? currentUser.assignments : [];
    return committeeChoices.filter(choice => keys.includes(choice.key));
  }

  function committeeOptionsHtml(committees) {
    return committees
      .map(choice => `<option value="${escapeHtml(choice.key)}">${escapeHtml(choice.name)}</option>`)
      .join('');
  }

  // ------------------------------------------------------------------
  // Fund request form (server-rendered, moved into the dialog)
  // ------------------------------------------------------------------
  function openFundForm() {
    const holder = document.getElementById('fund-request-holder');
    const section = holder?.firstElementChild;
    if (!holder || !section) {
      showToast('The fund request form is unavailable. Refresh the page and try again.');
      return;
    }
    modalSubtitle.textContent = 'CommFIMA · Funding';
    modalTitle.textContent = 'Submit A Fund Request';
    // The section is moved, not copied, so the form keeps its values when the
    // dialog is closed and reopened and no element id is duplicated.
    modalBody.replaceChildren(section);
    openDialog();
    modalBody.querySelector('input:not([readonly])')?.focus();
  }

  function parkFundForm() {
    const holder = document.getElementById('fund-request-holder');
    const fundForm = modalBody.querySelector('.fund-form-section');
    if (holder && fundForm) holder.appendChild(fundForm);
  }

  // ------------------------------------------------------------------
  // Tool forms
  // ------------------------------------------------------------------
  // Every seat the DTN register knows belongs to one classification, so the
  // form only asks for the requestor's position and derives the classification
  // from it. College Governors hold no seat name, so their single entry submits
  // an empty position.
  const dtnPositionGroups = [
    {
      classification: 'Executive Officers',
      positions: [
        'President', 'VPIA (Vice President for Internal Affairs)', 'VPEA (Vice President for External Affairs)',
        'Secretary General', 'Deputy Secretary General', 'Finance Officer', 'Deputy Finance Officer',
        'Auditor', 'Public Relations Officer', 'Business Manager'
      ]
    },
    {
      classification: 'Executive Committee',
      positions: [
        'CommCAP Head', 'CommCAP Co Head', 'CommCAP Member',
        'CommVIDTO Head', 'CommVIDTO Co-head', 'CommVIDTO Member',
        'CommCREL Head', 'CommCREL Member',
        'CommAACE Head', 'CommAACE Co-Head', 'CommAACE Member',
        'CommPROL Head', 'CommPROL Member',
        'CommFIMA Head', 'CommFIMA Co Head', 'CommFIMA Member',
        'CommAIRS Head', 'CommAIRS Member',
        'CommSSG Head', 'CommSSG Member',
        'CommDRRM Head', 'CommDRRM Co Head', 'CommDRRM Member',
        'CommSDG Head', 'CommSDG Co Head', 'CommSDG Member'
      ]
    },
    {
      classification: 'College Governors',
      positions: [{ value: '__governor', label: 'College Governor (no position)' }]
    }
  ];

  // The seat the signed-in officer holds, spelled the way the DTN list spells
  // it, so the requestor block can open on their own record instead of blank.
  function dtnSeatValue(position) {
    const wanted = String(position ?? '').trim().toLocaleLowerCase();
    if (!wanted) return '';
    for (const group of dtnPositionGroups) {
      for (const seat of group.positions) {
        const value = typeof seat === 'string' ? seat : seat.value;
        if (value !== '__governor' && value.trim().toLocaleLowerCase() === wanted) return value;
      }
    }
    return '';
  }

  function dtnPositionOptionsHtml(selected) {
    return dtnPositionGroups.map(group => `<optgroup label="${escapeHtml(group.classification)}">${group.positions
      .map(seat => {
        const value = typeof seat === 'string' ? seat : seat.value;
        const label = typeof seat === 'string' ? seat : seat.label;
        return `<option value="${escapeHtml(value)}" data-dtn-classification="${escapeHtml(group.classification)}"${value === selected ? ' selected' : ''}>${escapeHtml(label)}</option>`;
      })
      .join('')}</optgroup>`).join('');
  }

  // ------------------------------------------------------------------
  // Duty punch — Time in and Time out
  // ------------------------------------------------------------------
  // A punch is one click. Time in reads the events running right now: with a
  // single event (or none, which logs normal duty) the click records straight
  // away, while simultaneous events need the officer to tick the ones they are
  // on. Time out never asks for an event, because the closing punch reuses the
  // shift that is already open.
  function dutyWindowText(event) {
    if (!event.startTime) return 'All day';
    return event.endTime ? `${event.startTime}\u2013${event.endTime}` : event.startTime;
  }

  function dutySummaryText(state) {
    if (state.openShift) return `Timed in \u00b7 ${state.openShift.event} at ${state.openShift.venue}`;
    if (state.pendingCheckIn) return `Your time in for ${state.pendingCheckIn} is waiting for approval.`;
    if (state.pendingCheckOut) return `Your time out for ${state.pendingCheckOut} is waiting for approval.`;
    if (state.activeEvents.length === 0) return 'You are not timed in. No event is running, so a punch is logged as normal duty.';
    return `You are not timed in. ${state.activeEvents.length === 1 ? 'One event is' : state.activeEvents.length + ' events are'} running now.`;
  }

  async function submitDutyPunch(action, eventIds) {
    try {
      const result = await window.execDashboardRequest('duty-punch', {
        method: 'POST',
        body: JSON.stringify({ action, eventIds })
      });
      reloadAfterClose = { message: result.message || (action === 'check_in' ? 'Time in recorded.' : 'Time out recorded.') };
      closeTool();
    } catch (error) {
      showToast(error.message || 'The punch could not be recorded.');
    }
  }

  async function dutyPunch(action) {
    let state;
    try {
      state = (await window.execDashboardRequest('attendance-clock')).state;
    } catch (error) {
      showToast(error.message || 'The duty clock is unavailable.');
      return;
    }

    if (action === 'check_in') {
      if (state.pendingCheckIn) {
        showToast('Your time in is already waiting for approval.');
        return;
      }
      if (state.openShift) {
        showToast('You are already timed in. Time out first.');
        return;
      }
      if (state.activeEvents.length > 1) {
        openDutyEventChoice(state.activeEvents);
        return;
      }
      await submitDutyPunch('check_in', state.activeEvents.map(event => event.id));
      return;
    }

    // A time out is only meaningful for a shift that was timed in.
    if (state.pendingCheckOut) {
      showToast('Your time out is already waiting for approval.');
      return;
    }
    if (!state.openShift) {
      showToast(state.pendingCheckIn
        ? 'Your time in is still waiting for approval, so there is no shift to close yet.'
        : 'You have not timed in yet. Time in first.', 5200);
      return;
    }
    await submitDutyPunch('check_out', []);
  }

  function openDutyEventChoice(activeEvents) {
    modalSubtitle.textContent = 'Council Operations Protocol';
    modalTitle.textContent = 'Which Events Are You On Duty For?';
    modalBody.innerHTML = `<form data-duty-choice class="dlg-form">
      <p class="dlg-copy">Several events are running at the same time. Tick every event you are on duty for, then record your time in.</p>
      <div class="dlg-check-grid">${activeEvents.map(event => `<label class="dlg-check-option"><input type="checkbox" name="dutyEvent" value="${event.id}"><span><strong>${escapeHtml(event.name)}</strong><span class="dlg-option-meta">${escapeHtml(dutyWindowText(event))} \u00b7 ${escapeHtml(event.venue)}</span></span></label>`).join('')}</div>
      <p class="dlg-feedback is-error" data-duty-choice-error hidden></p>
      <div class="dlg-actions"><button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button><button type="submit" class="${primaryButton}">Record Time In</button></div>
    </form>`;
    openDialog();
    modalBody.querySelector('input[name="dutyEvent"]')?.focus();
  }

  async function openTool(type) {
    if (type === 'fund') {
      openFundForm();
      return;
    }
    try {
      await ensureSession();
    } catch (error) {
      showToast(error.message || 'The service is unavailable.');
      return;
    }

    // The DTN form only offers the manual requestor fields to accounts with a
    // submit_any/committee permission; a self-filing account sees its own record.
    const selfOnlyDtn = currentUser?.canFileForOthers !== true;
    // The requestor block opens on the signed-in officer's own record, so an
    // account that may file for others only edits it when filing for a peer.
    const ownDtnSeat = dtnSeatValue(currentUser?.dtnPosition)
      || (currentUser?.dtnClassification === 'College Governors' ? '__governor' : '');
    const committees = ownCommittees();
    const lockedCommitteeField = `<input class="${fieldClass}" value="${escapeHtml(committees[0]?.name ?? '')}" readonly><input type="hidden" name="committee" value="${escapeHtml(committees[0]?.key ?? '')}">`;
    const ownCommitteeSelect = `<select class="${fieldClass}" name="committee">${committeeOptionsHtml(committees)}</select>`;
    // Advisers hold no committee seat of their own but still file on behalf of
    // the council, so they pick from the full list instead of a locked field.
    const anyCommitteeSelect = `<select class="${fieldClass}" name="committee">${committeeOptionsHtml(committeeChoices)}</select><p class="dlg-note">Your account has no committee seat, so choose the committee the leave belongs to.</p>`;
    const committeeField = committees.length === 0
      ? anyCommitteeSelect
      : committees.length === 1 ? lockedCommitteeField : ownCommitteeSelect;
    // A self-filing account sees its own identity as plain text; an account
    // that files for others picks the seat, and the API derives the
    // classification from it, so neither value travels as a form field.
    const requestorFields = selfOnlyDtn
      ? `<div class="dlg-row">
          <div><label class="${labelClass}">Classification</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.dtnClassification ?? '')}" readonly></div>
          <div><label class="${labelClass}">Position</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.dtnPosition ?? '')}" readonly></div>
        </div>`
      : `<div class="dlg-row">
          <div><label class="${labelClass}">Classification</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.dtnClassification ?? '')}" readonly aria-live="polite" data-dtn-classification></div>
          <div><label class="${labelClass}">Requestor position</label><select class="${fieldClass}" name="position" required>
            <option value=""${ownDtnSeat === '' ? ' selected' : ''} disabled>Select a position</option>
            ${dtnPositionOptionsHtml(ownDtnSeat)}
          </select></div>
        </div>`;

    const forms = {
      dtn: {
        subtitle: 'SSC Secretariat · A.Y. 2026–2027',
        title: 'Document Tracking Number Request',
        content: `<form data-tool="dtn" data-self-filing="${selfOnlyDtn}">
          <section data-dtn-step="consent" class="dlg-form">
            <p class="dlg-step">Step 1 of 3 · Data privacy and consent</p>
            <p class="dlg-box">Your institutional email is recorded with this request. The information is used by the SSC Secretariat to process and track council documents under the Data Privacy Act of 2012 (RA 10173).</p>
            <label class="dlg-check"><input name="privacyConsent" type="checkbox" value="true" required><span>I acknowledge the data privacy notice and consent to the collection and processing of the information provided in this request.</span></label>
            <div class="dlg-actions"><button type="button" data-dtn-next class="${primaryButton}">Continue</button></div>
          </section>
          <section data-dtn-step="details" class="dlg-form" hidden>
            <p class="dlg-step">Step 2 of 3 · Requestor information</p>
            <div class="dlg-row">
              <div><label class="${labelClass}">Requestor email</label><input class="${fieldClass}" type="email" readonly value="${escapeHtml(currentUser?.email ?? '')}"></div>
              <div><label class="${labelClass}">Requestor name</label>${selfOnlyDtn
                ? `<input class="${fieldClass}" value="${escapeHtml(currentUser?.registerName ?? '')}" readonly>`
                : `<input class="${fieldClass}" name="requestorName" required maxlength="200" autocomplete="off" value="${escapeHtml(currentUser?.registerName ?? '')}" placeholder="Full name of the requestor">`}</div>
            </div>
            ${requestorFields}
            <p class="dlg-step dlg-divider">Step 3 of 3 · Document information</p>
            <div><span class="${labelClass}">Document types</span>
              <div class="dlg-check-grid" role="group" aria-label="Document types">
                ${dtnDocumentTypesHtml()}
              </div><p data-dtn-type-help class="dlg-help">Select every document this tracking number covers.</p></div>
            <div><label class="${labelClass}">Project / activity title</label><input class="${fieldClass}" name="projectTitle" required maxlength="200" placeholder="Full official project or activity title"></div>
            <div><label class="${labelClass}">Document purpose</label><textarea class="${fieldClass} dlg-textarea" name="purpose" rows="3" required maxlength="2000" placeholder="State the specific purpose or tracking category"></textarea></div>
            <div class="dlg-actions"><button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button><button type="submit" class="${primaryButton}">Submit Request</button></div>
          </section>
        </form>
        <div id="dtn-result" class="dlg-result" hidden><p class="dlg-result-lead">Request submitted · pending Secretariat review</p><p id="dtn-code" class="dlg-result-code"></p><p class="dlg-result-note">Request reference only; the official DTN is assigned after release.</p><p class="dlg-result-foot">This window closes after the confirmation.</p></div>`
      },
      duty: {
        subtitle: 'Council Operations Protocol',
        title: 'Event Duty Tracker',
        // The duty mechanism is the punch, not a form: Time in records the
        // running events and Time out closes the open shift, both in one click.
        content: `<div class="dlg-form">
          <p class="dlg-copy" data-duty-summary>Reading your duty clock\u2026</p>
          <p class="dlg-help">A punch names the events running right now, and it stays pending until an approver accepts it.</p>
          <div class="dlg-actions">
            <button type="button" class="${secondaryButton}" data-duty-punch-button="check_out"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i>Time Out</button>
            <button type="button" class="${primaryButton}" data-duty-punch-button="check_in"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i>Time In</button>
          </div>
        </div>`
      },
      leave: {
        subtitle: 'SSC Leave Protocol',
        title: 'Leave Of Absence',
        content: `<form data-tool="leave" class="dlg-form">
          <div class="dlg-row">
            <div><label class="${labelClass}">Filing officer</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.name ?? '')}" readonly></div>
            <div><label class="${labelClass}">Position</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.position ?? '')}" readonly></div>
          </div>
          <div class="dlg-row">
            <div><label class="${labelClass}">Filing officer email</label><input class="${fieldClass}" name="email" type="email" required value="${escapeHtml(currentUser?.email ?? '')}" readonly></div>
            <div><label class="${labelClass}">Committee</label>${committeeField}</div>
          </div>
          <div class="dlg-row">
            <div><label class="${labelClass}">Start Date</label><input class="${fieldClass}" name="start" type="date" required></div>
            <div><label class="${labelClass}">End Date</label><input class="${fieldClass}" name="end" type="date" required></div>
          </div>
          <div><label class="${labelClass}">Reason for Absence</label><textarea class="${fieldClass} dlg-textarea" name="reason" rows="3" required placeholder="Specify academic or personal justification"></textarea></div>
          <div class="dlg-actions"><button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button><button type="submit" class="${secondaryButton}">Submit Application</button></div>
        </form>`
      }
    };

    const form = forms[type];
    if (!form) return;
    modalSubtitle.textContent = form.subtitle;
    modalTitle.textContent = form.title;
    modalBody.innerHTML = form.content;
    openDialog();

    const dutyPanel = modalBody.querySelector('[data-duty-summary]');
    if (dutyPanel) {
      window.execDashboardRequest('attendance-clock')
        .then(({ state }) => { dutyPanel.textContent = dutySummaryText(state); })
        .catch(error => { dutyPanel.textContent = error.message || 'The duty clock is unavailable.'; });
      modalBody.querySelector('[data-duty-punch-button]')?.focus();
    } else {
      modalBody.querySelector('input, button')?.focus();
    }
  }

  // ------------------------------------------------------------------
  // Excel imports
  // ------------------------------------------------------------------
  const importSpecs = {
    dtn: {
      title: 'DTN Requests',
      sheet: 'DTN Requests',
      filename: 'daluyan-dtn-import-template.xlsx',
      headers: ['requestorName', 'classification', 'position', 'requesterEmail', 'privacyConsent', 'documentType', 'projectTitle', 'purpose'],
      guidance: 'All imported DTN requests enter the pending review queue; no number is assigned and no email is sent. privacyConsent must be true. Classification: Executive Officers, College Governors, or Executive Committee. Leave position blank for College Governors.'
    },
    duty: {
      title: 'Duty Entries',
      sheet: 'Duty Entries',
      filename: 'daluyan-duty-import-template.xlsx',
      headers: ['officerEmail', 'event', 'venue', 'action', 'approvalStatus', 'createdAt'],
      guidance: 'Action: check_in, check_out, or on_call. approvalStatus: pending, approved, or rejected. createdAt uses UTC YYYY-MM-DD HH:MM:SS.'
    },
    leave: {
      title: 'Leave Requests',
      sheet: 'Leave Requests',
      filename: 'daluyan-leave-import-template.xlsx',
      headers: ['officerEmail', 'committee', 'startDate', 'endDate', 'reason', 'status'],
      guidance: `Status: pending, approved, or rejected. Dates use YYYY-MM-DD. Committee: ${committeeChoices.map(choice => choice.key).join(', ')}.`
    },
    fund: {
      title: 'Fund Requests',
      sheet: 'Fund Requests',
      filename: 'daluyan-fund-requests-import-template.xlsx',
      headers: ['submittedAt', 'submitterEmail', 'totalAmount', 'eventName', 'completeEventName', 'projectHeadName', 'projectHeadPosition', 'resolutionFile', 'esignatureFile'],
      // The filing timestamp may be left blank; those rows are filed at import.
      optionalHeaders: ['submittedAt'],
      guidance: 'totalAmount is a plain number in PHP (no commas or currency sign). submittedAt uses YYYY-MM-DD HH:MM:SS and may be left blank. resolutionFile must name a .pdf and esignatureFile a .png, .jpg, .webp, or .pdf file already on record; give the file name only, without a folder path. Requests already filed for the same submitter and event are skipped.'
    }
  };

  async function openImport(mechanism) {
    const spec = importSpecs[mechanism];
    if (!spec) return;
    try {
      await ensureSession();
    } catch (error) {
      showToast(error.message || 'The service is unavailable.');
      return;
    }
    const allowed = mechanism === 'fund' ? currentUser?.canImportFundRequests : currentUser?.canImportMechanisms;
    if (!allowed) {
      showToast('Your account cannot import these records.');
      return;
    }
    // The dialog body holds the fund request form while it is open, so the form
    // is parked back in its holder before the import form replaces the body.
    parkFundForm();
    modalSubtitle.textContent = 'Excel Data Import';
    modalTitle.textContent = `Import ${spec.title}`;
    modalBody.innerHTML = `<form data-import-mechanism="${mechanism}" class="dlg-form">
      <p class="dlg-copy">Choose an Excel workbook with a header row on its first worksheet. The file is parsed in your browser, and the whole import is validated before rows are saved. ${mechanism === 'dtn'
        ? 'Imported requests enter the pending queue and do not send requestor emails.'
        : mechanism === 'fund'
          ? 'Imported requests enter the CommFIMA review queue as pending, no notification email is sent, and the file names in the sheet are recorded as the attachments on record.'
          : 'Status values in the file are retained.'} Every email must belong to a registered council account; inactive accounts are accepted so past records can still be filed.</p>
      <label class="${labelClass}">Excel file
        <input class="${fieldClass} dlg-file" name="file" type="file" accept=".xlsx,.xls" required>
      </label>
      <p class="dlg-guidance">${spec.guidance}<br>Required columns: ${spec.headers.join(', ')}</p>
      <p data-import-feedback class="dlg-feedback" hidden role="status" aria-live="polite"></p>
      <div class="dlg-actions">
        <button type="button" data-import-template="${mechanism}" class="${secondaryButton}"><i class="fa-solid fa-download" aria-hidden="true"></i>Download Template</button>
        <button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button>
        <button type="submit" class="${primaryButton}"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import Rows</button>
      </div>
    </form>`;
    openDialog();
    modalBody.querySelector('input[type="file"]')?.focus();
  }

  function downloadImportTemplate(mechanism) {
    const spec = importSpecs[mechanism];
    if (!spec || !window.XLSX) {
      showToast('Excel support is unavailable. Refresh the page and try again.');
      return;
    }
    try {
      const workbook = XLSX.utils.book_new();
      XLSX.utils.book_append_sheet(workbook, XLSX.utils.aoa_to_sheet([spec.headers]), spec.sheet);
      XLSX.writeFile(workbook, spec.filename);
    } catch (error) {
      showToast(error.message || 'The Excel template could not be created.');
    }
  }

  function importCellValue(header, value) {
    if (typeof value === 'number' && ['startDate', 'endDate', 'createdAt', 'submittedAt'].includes(header)) {
      const date = XLSX.SSF.parse_date_code(value);
      if (!date) return String(value);
      const pad = part => String(part).padStart(2, '0');
      const day = `${date.y}-${pad(date.m)}-${pad(date.d)}`;
      return header === 'createdAt' ? `${day} ${pad(date.H)}:${pad(date.M)}:${pad(Math.floor(date.S))}` : day;
    }
    return String(value ?? '').trim();
  }

  async function importMechanismFile(form) {
    const mechanism = form.dataset.importMechanism;
    const spec = importSpecs[mechanism];
    const feedback = form.querySelector('[data-import-feedback]');
    const file = form.elements.file.files[0];
    const submitButton = form.querySelector('button[type="submit"]');
    const setFeedback = (message, isError = false) => {
      feedback.textContent = message;
      feedback.className = isError ? 'dlg-feedback is-error' : 'dlg-feedback is-ok';
      feedback.hidden = false;
    };

    submitButton.disabled = true;
    try {
      if (!window.XLSX) throw new Error('Excel support is unavailable. Refresh the page and try again.');
      if (!file) throw new Error('Choose an Excel file to import.');
      if (file.size > 5242880) throw new Error('Excel files must be 5 MB or smaller.');
      const workbook = XLSX.read(await file.arrayBuffer(), { type: 'array' });
      const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
      if (!firstSheet) throw new Error('The workbook has no worksheets.');
      const range = firstSheet['!ref'] ? XLSX.utils.decode_range(firstSheet['!ref']) : null;
      if (!range) throw new Error('The first worksheet is empty.');
      if (range.e.r - range.s.r > 100) throw new Error('Import up to 100 data rows per file.');
      if (range.e.c - range.s.c > 49) throw new Error('The first worksheet has too many columns.');
      const data = XLSX.utils.sheet_to_json(firstSheet, { header: 1, raw: true, defval: '' });
      if (data.length < 2) throw new Error('The first worksheet must contain headers and at least one data row.');
      const headers = data[0].map(value => String(value ?? '').trim().toLowerCase());
      if (new Set(headers.filter(Boolean)).size !== headers.filter(Boolean).length) {
        throw new Error('The first worksheet contains duplicate column headers.');
      }
      const positions = new Map(headers.map((header, index) => [header, index]));
      // Optional columns may be absent from the workbook; when present they are
      // still read from their own position.
      const optionalHeaders = spec.optionalHeaders || [];
      const missing = spec.headers.filter(header => !optionalHeaders.includes(header) && !positions.has(header.toLowerCase()));
      if (missing.length) throw new Error(`Missing required columns: ${missing.join(', ')}.`);
      const rows = data.slice(1)
        .filter(cells => cells.some(value => String(value ?? '').trim() !== ''))
        .map(cells => Object.fromEntries(spec.headers.map(header => [
          header,
          positions.has(header.toLowerCase()) ? importCellValue(header, cells[positions.get(header.toLowerCase())]) : ''
        ])));
      if (!rows.length) throw new Error('The worksheet has no data rows to import.');
      if (rows.length > 100) throw new Error('Import up to 100 data rows per file.');
      const result = await window.execDashboardRequest(`import-${mechanism}`, {
        method: 'POST',
        body: JSON.stringify({ rows })
      });
      const skipped = Number(result.import.skipped) || 0;
      const summary = `Imported ${result.import.imported} ${spec.title.toLowerCase()} successfully.`;
      setFeedback(`${summary}${skipped ? ` Skipped ${skipped} already on file.` : ''}`);
      // The summary stays on screen briefly; closing the dialog reloads the
      // page so every queue and total shows the imported rows.
      reloadAfterClose = { message: `${summary}${skipped ? ` Skipped ${skipped} already on file.` : ''}` };
      window.setTimeout(closeTool, 1200);
    } catch (error) {
      setFeedback(error.message || 'The import could not be completed.', true);
    } finally {
      submitButton.disabled = false;
    }
  }

  // ------------------------------------------------------------------
  // Dialog wiring
  // ------------------------------------------------------------------
  function closeTool() {
    parkFundForm();
    modalBody.replaceChildren();
    modal.classList.remove('is-open');
    if (reloadAfterClose) {
      const pending = reloadAfterClose;
      reloadAfterClose = null;
      window.execDashboardReload(pending.message, pending.tone || 'success');
    }
  }

  // One listener on the dialog frame closes it for the backdrop and for every
  // Cancel button, including the frame's own close icon.
  modal.addEventListener('click', event => {
    if (event.target === modal || event.target.closest('[data-mechanism-close]')) closeTool();
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && modal.classList.contains('is-open')) closeTool();
  });

  const dtnTypeDescriptions = {
    'Executive/Board Resolution': 'A formal decision or action agreed upon by executive officers or board members.',
    'Joint Resolution': 'A resolution agreed upon and issued by two or more organizations or offices.',
    Memorandum: 'An internal document for important information, decisions, or reminders.',
    'Endorsement Letter': 'A letter expressing official support or recommendation.',
    'Request Letter': 'A letter requesting an action, approval, assistance, or consideration.',
    'Minutes of the Meeting': 'A written summary of meeting discussions, decisions, and assignments.',
    'Copy of the Approved Plan of Activity': 'An approved plan outlining objectives, implementation, schedule, and related details.',
    'Narrative Report': 'A written account of an activity’s implementation, highlights, and results.',
    'Evaluation Report': 'An assessment of the success, effectiveness, and impact of a project, program, or event.',
    'In-Campus Conduct of Activity': 'A request or documentation for an activity held within the university campus.',
    'Off-Campus Conduct of Activity': 'A request or documentation for an activity held outside the university campus.',
    'CHED Memorandum No. 63, Series of 2017 Requirements': 'Documents and compliance procedures under CHED Memorandum No. 63 for off-campus student activities.'
  };

  // The checkboxes list exactly the types the API validates, so one tracking
  // number can cover several documents without the two lists drifting apart.
  function dtnDocumentTypesHtml() {
    return Object.keys(dtnTypeDescriptions).map(type =>
      `<label class="dlg-check-option"><input type="checkbox" name="documentType" value="${escapeHtml(type)}"><span>${escapeHtml(type)}</span></label>`
    ).join('');
  }

  modalBody.addEventListener('click', event => {
    const templateButton = event.target.closest('[data-import-template]');
    if (templateButton) {
      downloadImportTemplate(templateButton.dataset.importTemplate);
      return;
    }
    const nextButton = event.target.closest('[data-dtn-next]');
    if (!nextButton) return;
    const form = nextButton.closest('form');
    const consent = form.elements.privacyConsent;
    if (!consent.checked) {
      consent.reportValidity();
      return;
    }
    form.querySelector('[data-dtn-step="consent"]').hidden = true;
    form.querySelector('[data-dtn-step="details"]').hidden = false;
    // Self-filing accounts have no editable requestor name, so the first
    // editable control of the details step takes the focus instead.
    const nextField = form.elements.requestorName
      || form.querySelector('[data-dtn-step="details"] input:not([readonly]), [data-dtn-step="details"] select');
    nextField?.focus();
  });

  modalBody.addEventListener('change', event => {
    const form = event.target.closest('form[data-tool="dtn"]');
    if (!form) return;
    if (event.target.name === 'position' && form.dataset.selfFiling !== 'true') {
      // The classification is never typed: it follows the seat that was picked.
      const seat = event.target.selectedOptions[0];
      const classification = form.querySelector('[data-dtn-classification]');
      if (seat && classification) classification.value = seat.dataset.dtnClassification || '';
    }
    if (event.target.name === 'documentType') {
      const checked = [...form.querySelectorAll('[name="documentType"]:checked')].map(input => input.value);
      form.querySelector('[data-dtn-type-help]').textContent = checked.length === 1
        ? (dtnTypeDescriptions[checked[0]] || 'Choose the closest matching document category.')
        : (checked.length > 1
          ? `${checked.length} document types selected for this tracking number.`
          : 'Select every document this tracking number covers.');
    }
  });

  modalBody.addEventListener('submit', async event => {
    const choiceForm = event.target.closest('form[data-duty-choice]');
    if (choiceForm) {
      event.preventDefault();
      const picked = [...choiceForm.querySelectorAll('input[name="dutyEvent"]:checked')].map(input => Number(input.value));
      if (picked.length === 0) {
        const error = choiceForm.querySelector('[data-duty-choice-error]');
        error.textContent = 'Tick at least one event.';
        error.hidden = false;
        return;
      }
      await submitDutyPunch('check_in', picked);
      return;
    }
    const importForm = event.target.closest('form[data-import-mechanism]');
    if (importForm) {
      event.preventDefault();
      await importMechanismFile(importForm);
      return;
    }
    const form = event.target.closest('form[data-tool]');
    if (!form) return;
    event.preventDefault();
    const payload = Object.fromEntries(new FormData(form).entries());
    if (form.dataset.tool === 'dtn') {
      payload.privacyConsent = form.elements.privacyConsent.checked;
      // Every checked document type is filed under the same tracking number.
      delete payload.documentType;
      payload.documentTypes = [...form.querySelectorAll('[name="documentType"]:checked')].map(input => input.value);
      if (payload.documentTypes.length === 0) {
        showToast('Select at least one document type.');
        form.querySelector('[name="documentType"]')?.focus();
        return;
      }
      // The API words the requestor name from the signed-in account or from
      // the seat below, so the payload carries the seat alone. College
      // Governors file without a seat name.
      delete payload.classification;
      const seat = form.elements.position;
      if (seat && form.dataset.selfFiling !== 'true') {
        if (!seat.value) {
          showToast('Select the requestor position.');
          seat.focus();
          return;
        }
        payload.position = seat.value === '__governor' ? '' : seat.value;
      }
    }
    try {
      const result = await window.execDashboardRequest(form.dataset.tool, {
        method: 'POST',
        body: JSON.stringify(payload)
      });
      if (form.dataset.tool === 'dtn') {
        document.getElementById('dtn-code').textContent = result.request.code;
        document.getElementById('dtn-result').hidden = false;
        form.querySelector('button[type="submit"]').disabled = true;
        // The reference is shown for a moment, then the dialog closes and the
        // page reloads with the same reference in the confirmation strip. The
        // timer only closes the dialog if it still shows this submission, so
        // reopening a tool is safe.
        const submittedCode = result.request.code;
        reloadAfterClose = { message: `Request ${submittedCode} was filed and is now in the queue.` };
        window.setTimeout(() => {
          if (document.getElementById('dtn-code')?.textContent === submittedCode) closeTool();
        }, 3000);
        return;
      }
      // Leave is the only other tool here; the fund form posts natively.
      reloadAfterClose = { message: form.dataset.tool === 'leave' ? 'Leave request saved.' : 'Request saved.' };
      closeTool();
    } catch (error) {
      showToast(error.message || 'The request could not be completed.');
    }
  });

  // Pages open the dialogs through data attributes so the same button markup
  // works on the dashboard and on every review queue.
  document.addEventListener('click', event => {
    const punchButton = event.target.closest('[data-duty-punch]');
    if (punchButton) {
      event.preventDefault();
      dutyPunch(punchButton.dataset.dutyPunch);
      return;
    }
    const dialogPunch = event.target.closest('[data-duty-punch-button]');
    if (dialogPunch) {
      event.preventDefault();
      dutyPunch(dialogPunch.dataset.dutyPunchButton);
      return;
    }
    const toolButton = event.target.closest('[data-mechanism]');
    if (toolButton) {
      event.preventDefault();
      openTool(toolButton.dataset.mechanism);
      return;
    }
    const importButton = event.target.closest('[data-mechanism-import]');
    if (importButton) {
      event.preventDefault();
      openImport(importButton.dataset.mechanismImport);
    }
  });

  (async () => {
    try {
      if (window.DALUYAN_PENDING_IMPORT) {
        await openImport(window.DALUYAN_PENDING_IMPORT);
      } else if (window.DALUYAN_PENDING_TOOL) {
        await openTool(window.DALUYAN_PENDING_TOOL);
      } else if (window.location.hash === '#fund-request' || window.DALUYAN_FUND_FORM_ERROR) {
        openFundForm();
      }
    } catch (error) {
      showToast(error.message || 'The service is unavailable.');
    }
  })();
})();
