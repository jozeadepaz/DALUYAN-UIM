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
  let directoryMembers = [];
  let sessionPromise = null;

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

  async function ensureDirectory() {
    if (directoryMembers.length) return;
    const directory = await window.execDashboardRequest('directory');
    const ownEmail = String(currentUser?.email ?? '').toLowerCase();
    directoryMembers = (directory.officers || []).filter(person =>
      currentUser?.role !== 'officer' || String(person.email ?? '').toLowerCase() === ownEmail
    );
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

  function mayFileForOthers() {
    return currentUser?.canFileForOthers === true
      || (Array.isArray(currentUser?.assignments) && currentUser.assignments.includes('CommAIRS'));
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
    modalTitle.textContent = 'Submit a fund request';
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
  async function openTool(type) {
    if (type === 'fund') {
      openFundForm();
      return;
    }
    try {
      await ensureSession();
      if (type === 'duty' && mayFileForOthers()) await ensureDirectory();
    } catch (error) {
      showToast(error.message || 'The service is unavailable.');
      return;
    }

    // Two different gates: the DTN form only offers the manual requestor fields
    // to accounts with a submit_any/committee permission, while the duty form
    // also accepts the CommAIRS assignment as the right to log for a peer.
    const selfOnlyDtn = currentUser?.canFileForOthers !== true;
    const canLogForOthers = mayFileForOthers();
    const committees = ownCommittees();
    const lockedCommitteeField = `<input class="${fieldClass}" value="${escapeHtml(committees[0]?.name ?? '')}" readonly><input type="hidden" name="committee" value="${escapeHtml(committees[0]?.key ?? '')}"><p class="dlg-note">From your signed-in account.</p>`;
    const ownCommitteeSelect = `<select class="${fieldClass}" name="committee">${committeeOptionsHtml(committees)}</select><p class="dlg-note">Only the committees assigned to your account.</p>`;
    // Advisers hold no committee seat of their own but still file on behalf of
    // the council, so they pick from the full list instead of a locked field.
    const anyCommitteeSelect = `<select class="${fieldClass}" name="committee">${committeeOptionsHtml(committeeChoices)}</select><p class="dlg-note">Your account has no committee seat, so choose the committee the leave belongs to.</p>`;
    const committeeField = committees.length === 0
      ? anyCommitteeSelect
      : committees.length === 1 ? lockedCommitteeField : ownCommitteeSelect;
    const requestorFields = selfOnlyDtn
      ? `<div class="dlg-row">
          <div><label class="${labelClass}">Classification</label><input class="${fieldClass}" name="classification" value="${escapeHtml(currentUser?.dtnClassification ?? '')}" readonly></div>
          <div><label class="${labelClass}">Position</label><input class="${fieldClass}" name="position" value="${escapeHtml(currentUser?.dtnPosition ?? '')}" readonly></div>
        </div>
        <p class="dlg-note">Classification and position are taken from your officer record.</p>`
      : `<div><label class="${labelClass}">Classification</label><select class="${fieldClass}" name="classification" required>
          <option value="">Select a classification</option><option>Executive Officers</option><option>College Governors</option><option>Executive Committee</option>
        </select></div>
        <div data-dtn-position-group="Executive Officers" hidden><label class="${labelClass}">Executive officer position</label><select class="${fieldClass}" name="execPosition" disabled>
          <option value="">Select a position</option>
          <option>President</option><option>VPIA (Vice President for Internal Affairs)</option><option>VPEA (Vice President for External Affairs)</option>
          <option>Secretary General</option><option>Deputy Secretary General</option><option>Finance Officer</option><option>Deputy Finance Officer</option>
          <option>Auditor</option><option>Public Relations Officer</option><option>Business Manager</option>
        </select></div>
        <div data-dtn-position-group="Executive Committee" hidden><label class="${labelClass}">Committee position</label><select class="${fieldClass}" name="committeePosition" disabled>
          <option value="">Select a committee position</option>
          <option>CommCAP Head</option><option>CommCAP Co Head</option><option>CommCAP Member</option>
          <option>CommVIDTO Head</option><option>CommVIDTO Co-head</option><option>CommVIDTO Member</option>
          <option>CommCREL Head</option><option>CommCREL Member</option>
          <option>CommAACE Head</option><option>CommAACE Co-Head</option><option>CommAACE Member</option>
          <option>CommPROL Head</option><option>CommPROL Member</option>
          <option>CommFIMA Head</option><option>CommFIMA Co Head</option><option>CommFIMA Member</option>
          <option>CommAIRS Head</option><option>CommAIRS Member</option>
          <option>CommSSG Head</option><option>CommSSG Member</option>
          <option>CommDRRM Head</option><option>CommDRRM Co Head</option><option>CommDRRM Member</option>
          <option>CommSDG Head</option><option>CommSDG Co Head</option><option>CommSDG Member</option>
        </select></div>
        <p class="dlg-note">College Governors do not have a position dropdown.</p>`;
    const dutyOfficerField = canLogForOthers
      ? `<input class="${fieldClass}" name="officerName" type="text" required autocomplete="off" value="${escapeHtml(currentUser?.name ?? '')}" placeholder="Enter officer name"><input type="hidden" name="officerEmail" value="${escapeHtml(currentUser?.email ?? '')}"><p class="dlg-note">Defaults to your account; replace the name to log for another officer.</p>`
      : `<input class="${fieldClass}" name="officerName" type="text" value="${escapeHtml(currentUser?.name ?? '')}" readonly><input type="hidden" name="officerEmail" value="${escapeHtml(currentUser?.email ?? '')}"><p class="dlg-note">From your signed-in account.</p>`;
    const dutyPosition = escapeHtml(currentUser?.position ?? '');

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
              <div><label class="${labelClass}">Requestor email</label><input class="${fieldClass}" type="email" readonly value="${escapeHtml(currentUser?.email ?? '')}"><p class="dlg-note">Captured from your signed-in university account.</p></div>
              <div><label class="${labelClass}">Requestor name</label><input class="${fieldClass}" name="requestorName" required maxlength="200" value="${escapeHtml(currentUser?.name ?? '')}" ${selfOnlyDtn ? 'readonly' : ''} placeholder="Last Name, First Name, Middle Name"><p class="dlg-note">${selfOnlyDtn ? 'From your signed-in account.' : 'Enter the name as Last Name, First Name, Middle Name.'}</p></div>
            </div>
            ${requestorFields}
            <p class="dlg-step dlg-divider">Step 3 of 3 · Document information</p>
            <div><label class="${labelClass}">Document type</label><select class="${fieldClass}" name="documentType" required>
              <option value="">Select a document type</option>
              <option>Executive/Board Resolution</option><option>Joint Resolution</option><option>Memorandum</option>
              <option>Endorsement Letter</option><option>Request Letter</option><option>Minutes of the Meeting</option>
              <option>Copy of the Approved Plan of Activity</option><option>Narrative Report</option><option>Evaluation Report</option>
              <option>In-Campus Conduct of Activity</option><option>Off-Campus Conduct of Activity</option>
              <option>CHED Memorandum No. 63, Series of 2017 Requirements</option>
            </select><p data-dtn-type-help class="dlg-help">Choose the closest matching document category.</p></div>
            <div><label class="${labelClass}">Project / activity title</label><input class="${fieldClass}" name="projectTitle" required maxlength="200" placeholder="Full official project or activity title"></div>
            <div><label class="${labelClass}">Document purpose</label><textarea class="${fieldClass} dlg-textarea" name="purpose" rows="3" required maxlength="2000" placeholder="State the specific purpose or tracking category"></textarea></div>
            <div class="dlg-actions"><button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button><button type="submit" class="${primaryButton}">Submit Request</button></div>
          </section>
        </form>
        <div id="dtn-result" class="dlg-result" hidden><p class="dlg-result-lead">Request submitted · pending Secretariat review</p><p id="dtn-code" class="dlg-result-code"></p><p class="dlg-result-note">Request reference only; the official DTN is assigned after release.</p><p id="dtn-email-status" class="dlg-result-note"></p><p class="dlg-result-foot">This window closes after the confirmation.</p></div>`
      },
      duty: {
        subtitle: 'Council Operations Protocol',
        title: 'Event Duty Tracker',
        content: `<form data-tool="duty" data-locked="${!canLogForOthers}" class="dlg-form">
          <div class="dlg-row">
            <div><label class="${labelClass}">Name</label>${dutyOfficerField}</div>
            <div><label class="${labelClass}">Position</label><input class="${fieldClass}" type="text" readonly aria-live="polite" value="${dutyPosition}" placeholder="Filled from officer database"></div>
          </div>
          <div class="dlg-row">
            <div><label class="${labelClass}">Event / Shift Name</label><input class="${fieldClass}" name="event" required placeholder="Event or shift"></div>
            <div><label class="${labelClass}">Duty Venue</label><input class="${fieldClass}" name="venue" required placeholder="Venue"></div>
          </div>
          <div><label class="${labelClass}">Shift Status</label><select class="${fieldClass}" name="status"><option value="check_in">Duty Check-In (Time In)</option><option value="check_out">Duty Check-Out (Time Out)</option><option value="on_call">On-Call Emergency Duty</option></select></div>
          <div class="dlg-actions"><button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button><button type="submit" class="${primaryButton}">Log Attendance</button></div>
        </form>`
      },
      leave: {
        subtitle: 'SSC Leave Protocol',
        title: 'Leave of Absence',
        content: `<form data-tool="leave" class="dlg-form">
          <div class="dlg-row">
            <div><label class="${labelClass}">Filing officer</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.name ?? '')}" readonly><p class="dlg-note">From your signed-in account.</p></div>
            <div><label class="${labelClass}">Position</label><input class="${fieldClass}" value="${escapeHtml(currentUser?.position ?? '')}" readonly></div>
          </div>
          <div class="dlg-row">
            <div><label class="${labelClass}">Filing officer email</label><input class="${fieldClass}" name="email" type="email" required value="${escapeHtml(currentUser?.email ?? '')}" readonly><p class="dlg-note">Captured from your signed-in account.</p></div>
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

    const dutyForm = modalBody.querySelector('form[data-tool="duty"]');
    if (dutyForm && dutyForm.dataset.locked === 'true') {
      // The officer is the signed-in account, so the first editable field is
      // the event name.
      modalBody.querySelector('[name="event"]')?.focus();
    } else if (dutyForm) {
      const officerNameInput = dutyForm.querySelector('[name="officerName"]');
      const officerEmailInput = dutyForm.querySelector('[name="officerEmail"]');
      const positionInput = dutyForm.querySelector('input[readonly]');
      officerNameInput.addEventListener('input', () => {
        const officer = directoryMembers.find(person => person.name.trim().toLocaleLowerCase() === officerNameInput.value.trim().toLocaleLowerCase());
        officerEmailInput.value = officer?.email ?? '';
        positionInput.value = officer?.role ?? '';
        officerNameInput.setCustomValidity(officerNameInput.value.trim() && !officer ? 'Enter a name from the officer database.' : '');
      });
      officerNameInput.focus();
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
    modalSubtitle.textContent = 'Excel data import';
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
        <button type="button" data-import-template="${mechanism}" class="${secondaryButton}"><i class="fa-solid fa-download" aria-hidden="true"></i>Download template</button>
        <button type="button" data-mechanism-close class="${secondaryButton}">Cancel</button>
        <button type="submit" class="${primaryButton}"><i class="fa-solid fa-file-import" aria-hidden="true"></i>Import rows</button>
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
      showToast(`${result.import.imported} ${spec.title.toLowerCase()} imported.`);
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
    form.elements.requestorName.focus();
  });

  modalBody.addEventListener('change', event => {
    const form = event.target.closest('form[data-tool="dtn"]');
    if (!form) return;
    if (event.target.name === 'classification') {
      for (const group of form.querySelectorAll('[data-dtn-position-group]')) {
        const visible = group.dataset.dtnPositionGroup === event.target.value;
        group.hidden = !visible;
        const select = group.querySelector('select');
        select.disabled = !visible;
        select.required = visible;
      }
    }
    if (event.target.name === 'documentType') {
      form.querySelector('[data-dtn-type-help]').textContent = dtnTypeDescriptions[event.target.value] || 'Choose the closest matching document category.';
    }
  });

  modalBody.addEventListener('submit', async event => {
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
      if (form.dataset.selfFiling === 'true') {
        // The server fills these from the signed-in account as well; sending
        // them keeps the two sides identical.
        payload.requestorName = currentUser?.name ?? '';
        payload.classification = currentUser?.dtnClassification ?? '';
        payload.position = currentUser?.dtnPosition ?? '';
      } else {
        payload.position = payload.classification === 'Executive Officers'
          ? payload.execPosition
          : payload.classification === 'Executive Committee' ? payload.committeePosition : '';
        delete payload.execPosition;
        delete payload.committeePosition;
      }
    }
    if (form.dataset.tool === 'duty' && !payload.officerEmail) {
      form.elements.officerName.setCustomValidity('Enter a name from the officer database.');
      form.elements.officerName.reportValidity();
      form.elements.officerName.focus();
      return;
    }
    try {
      const result = await window.execDashboardRequest(form.dataset.tool, {
        method: 'POST',
        body: JSON.stringify(payload)
      });
      if (form.dataset.tool === 'dtn') {
        document.getElementById('dtn-code').textContent = result.request.code;
        document.getElementById('dtn-email-status').textContent = result.request.confirmationSent
          ? `Confirmation sent to ${result.request.email}.`
          : 'Request saved, but confirmation email was not sent. Contact the Secretariat or ask them to retry notification.';
        document.getElementById('dtn-result').hidden = false;
        form.querySelector('button[type="submit"]').disabled = true;
        // The confirmation is shown for a moment, then the dialog closes and
        // the reference stays in the toast. The timer only closes the dialog
        // if it still shows this submission, so reopening a tool is safe.
        const submittedCode = result.request.code;
        showToast(`Request submitted: ${submittedCode}`, 6000);
        window.setTimeout(() => {
          if (document.getElementById('dtn-code')?.textContent === submittedCode) closeTool();
        }, 3000);
        return;
      }
      showToast(form.dataset.tool === 'duty' ? 'Attendance record saved.' : 'Leave request saved.');
      closeTool();
    } catch (error) {
      showToast(error.message || 'The request could not be completed.');
    }
  });

  // Pages open the dialogs through data attributes so the same button markup
  // works on the dashboard and on every review queue.
  document.addEventListener('click', event => {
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
