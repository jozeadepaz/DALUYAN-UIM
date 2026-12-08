(() => {
  const page = document.querySelector('[data-attendance-page]');
  if (!page) return;

  const byId = id => document.getElementById(id);
  const attendanceEventFilter = byId('attendance-event-filter');
  const reportPeriod = byId('attendance-report-period');
  const attendanceSearch = byId('attendance-search');
  const attendanceExport = byId('attendance-export');
  const eventModal = byId('event-modal');
  const eventForm = byId('event-form');
  const eventImportModal = byId('event-import-modal');
  const eventImportForm = byId('event-import-form');
  // Column names double as the workbook headers of the downloadable template.
  // The schedule window is optional, so a file without the two time columns
  // still imports its events as all-day schedules.
  const eventImportColumns = ['eventName', 'eventDate', 'venue', 'startTime', 'endTime'];
  const eventImportRequiredColumns = ['eventName', 'eventDate', 'venue'];
  const dutyLabels = { check_in: 'Check-In', check_out: 'Check-Out', on_call: 'On-Call' };
  const attendanceStatusLabels = { checked_in: 'Checked In', complete: 'Complete', on_call: 'On Call' };
  const pageParameters = new URLSearchParams(window.location.search);
  const initialEvent = pageParameters.get('event') || '';
  const initialDays = pageParameters.get('days');
  if (reportPeriod && ['7', '30', '90', '365'].includes(initialDays)) reportPeriod.value = initialDays;
  let attendanceRecords = [];
  let visibleAttendanceRecords = [];
  let attendanceEvents = [];
  let pendingApprovals = [];
  let loadSequence = 0;

  function setText(id, value) {
    const element = byId(id);
    if (element) element.textContent = value;
  }

  function formatEventDate(value) {
    if (!value) return '—';
    const date = new Date(`${String(value).slice(0, 10)}T00:00:00`);
    return Number.isNaN(date.getTime())
      ? window.execDashboardEscape(value)
      : window.execDashboardEscape(date.toLocaleDateString('en-PH', { year: 'numeric', month: 'long', day: 'numeric' }));
  }

  // Event times are stored as HH:MM:SS; the cards and the member clock only show
  // hours and minutes.
  function formatClockTime(value) {
    if (!value) return '';
    const [hours, minutes] = String(value).slice(0, 5).split(':').map(Number);
    if (Number.isNaN(hours) || Number.isNaN(minutes)) return window.execDashboardEscape(value);
    const suffix = hours >= 12 ? 'PM' : 'AM';
    const display = hours % 12 === 0 ? 12 : hours % 12;
    return `${display}:${String(minutes).padStart(2, '0')} ${suffix}`;
  }

  function formatEventWindow(item) {
    if (!item.startTime || !item.endTime) return 'All day';
    return `${formatClockTime(item.startTime)} – ${formatClockTime(item.endTime)}`;
  }

  function updateEventFilterOptions(events) {
    if (!attendanceEventFilter) return;
    const selectedEvent = attendanceEventFilter.value;
    const options = events.map(event =>
      `<option value="${window.execDashboardEscape(event)}">${window.execDashboardEscape(event)}</option>`
    ).join('');
    attendanceEventFilter.innerHTML = `<option value="">All events</option>${options}`;
    if (events.includes(selectedEvent)) attendanceEventFilter.value = selectedEvent;
  }

  function renderAttendanceRecords() {
    const rowsContainer = byId('attendance-rows');
    const query = attendanceSearch ? attendanceSearch.value.trim().toLowerCase() : '';
    const filtered = attendanceRecords.filter(item =>
      [item.name, item.email, item.position, item.committee, item.event, item.venue, item.status]
        .join(' ').toLowerCase().includes(query)
    );
    visibleAttendanceRecords = filtered;
    if (attendanceExport) attendanceExport.disabled = filtered.length === 0;

    if (rowsContainer) {
      const rows = filtered.map(item => {
        const status = String(item.status);
        const statusClass = status === 'checked_in' ? ' is-pending' : status === 'complete' ? ' is-complete' : '';
        return `<tr>
          <td><strong class="font-medium text-slate-100">${window.execDashboardEscape(item.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${window.execDashboardEscape(item.email)}</span></td>
          <td>${window.execDashboardEscape(item.committee)}<span class="mt-1 block text-[10px] text-slate-500">${window.execDashboardEscape(item.position)}</span></td>
          <td>${window.execDashboardEscape(item.event)}</td>
          <td>${window.execDashboardEscape(item.venue)}</td>
          <td class="whitespace-nowrap">${window.execDashboardDate(item.checkIn)}</td>
          <td class="whitespace-nowrap">${window.execDashboardDate(item.checkOut)}</td>
          <td><span class="status-tag${statusClass}">${window.execDashboardEscape(attendanceStatusLabels[status] || window.execDashboardStartCase(status))}</span></td>
          <td class="whitespace-nowrap">${Number(item.hours).toFixed(2)} hrs</td>
        </tr>`;
      }).join('');
      rowsContainer.innerHTML = rows || `<tr><td class="empty-state" colspan="8">${attendanceRecords.length ? 'No attendance records match this search.' : 'No attendance records are available for this event and period.'}</td></tr>`;
    }

    setText('attendance-count', `Showing ${filtered.length} of ${attendanceRecords.length} loaded records`);
  }

  function renderEvents() {
    const grid = byId('event-grid');
    if (!grid) return;
    const queryInput = byId('event-search');
    const query = queryInput ? queryInput.value.trim().toLowerCase() : '';
    const filtered = attendanceEvents.filter(item =>
      [item.name, item.venue].join(' ').toLowerCase().includes(query)
    );
    const cards = filtered.map(item => {
      const attendanceUrl = new URL('/executive/attendance', window.location.origin);
      attendanceUrl.searchParams.set('event', item.name);
      attendanceUrl.searchParams.set('days', '365');
      return `<article class="panel attendance-event-card${item.isActive ? ' is-active' : ''}">
        <div class="flex items-start justify-between gap-3">
          <div><span class="status-tag${item.isActive ? ' is-active-event' : ''}">${item.isActive ? 'Active Event' : 'Event'}</span><h3 class="mt-4 text-sm font-semibold text-slate-100">${window.execDashboardEscape(item.name)}</h3></div>
          ${item.managed ? `<button type="button" class="event-edit-button" data-event-edit="${item.id}" aria-label="Edit ${window.execDashboardEscape(item.name)}"><i class="fa-solid fa-pen" aria-hidden="true"></i></button>` : ''}
        </div>
        <div class="attendance-event-meta">
          <span><i class="fa-regular fa-calendar" aria-hidden="true"></i>${formatEventDate(item.eventDate)}</span>
          <span><i class="fa-regular fa-clock" aria-hidden="true"></i>${formatEventWindow(item)}</span>
          <span><i class="fa-solid fa-location-dot" aria-hidden="true"></i>${window.execDashboardEscape(item.venue || 'Venue not recorded')}</span>
        </div>
        <div class="attendance-event-footer">
          <span>${item.assigned} assigned · <span title="Checked-in and completed attendance entries">${item.presentLate} present/late</span></span>
          <a href="${window.execDashboardEscape(attendanceUrl.href)}">View attendance <span aria-hidden="true">→</span></a>
        </div>
      </article>`;
    }).join('');
    grid.innerHTML = cards || `<p class="empty-state">${attendanceEvents.length ? 'No events match this search.' : 'No events have been created or recorded in this access scope.'}</p>`;
    setText('event-count', `Showing ${filtered.length} of ${attendanceEvents.length} loaded events`);
  }

  function openEventModal(eventId = null) {
    if (!eventModal || !eventForm) return;
    const selectedEvent = eventId === null
      ? null
      : attendanceEvents.find(item => Number(item.id) === Number(eventId) && item.managed);
    if (eventId !== null && !selectedEvent) return;
    eventForm.reset();
    byId('event-id').value = selectedEvent ? selectedEvent.id : '';
    byId('event-name').value = selectedEvent ? selectedEvent.name : '';
    byId('event-date').value = selectedEvent ? selectedEvent.eventDate : '';
    byId('event-start-time').value = selectedEvent ? (selectedEvent.startTime || '') : '';
    byId('event-end-time').value = selectedEvent ? (selectedEvent.endTime || '') : '';
    byId('event-venue').value = selectedEvent ? selectedEvent.venue : '';
    byId('event-modal-title').textContent = selectedEvent ? 'Edit Event' : 'Create Event';
    byId('event-modal-error').textContent = '';
    byId('event-modal-error').classList.add('hidden');
    byId('event-save').innerHTML = `<i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>${selectedEvent ? 'Save Changes' : 'Create Event'}`;
    eventModal.classList.remove('hidden');
    eventModal.classList.add('flex');
    byId('event-name').focus();
  }

  function closeEventModal() {
    if (!eventModal) return;
    eventModal.classList.add('hidden');
    eventModal.classList.remove('flex');
  }

  async function saveEvent(event) {
    event.preventDefault();
    const saveButton = byId('event-save');
    const errorBox = byId('event-modal-error');
    const eventId = byId('event-id').value;
    saveButton.disabled = true;
    errorBox.textContent = '';
    errorBox.classList.add('hidden');
    try {
      await window.execDashboardRequest('event-save', {
        method: 'POST',
        body: JSON.stringify({
          id: eventId ? Number(eventId) : null,
          name: byId('event-name').value,
          date: byId('event-date').value,
          startTime: byId('event-start-time').value,
          endTime: byId('event-end-time').value,
          venue: byId('event-venue').value
        })
      });
      closeEventModal();
      // A saved event changes the schedule, so the page reloads with the saved
      // schedule instead of patching the rendered grid.
      window.execDashboardReload(eventId ? 'Event updated.' : 'Event created.');
    } catch (error) {
      errorBox.textContent = error.message || 'Unable to save this event.';
      errorBox.classList.remove('hidden');
    } finally {
      saveButton.disabled = false;
    }
  }

  function setEventImportFeedback(message, isError = false) {
    const feedback = byId('event-import-feedback');
    if (!feedback) return;
    feedback.textContent = message;
    feedback.className = isError
      ? 'rounded-lg border border-rose-400/20 bg-rose-400/5 px-3 py-2 text-xs text-rose-200'
      : 'rounded-lg border border-emerald-400/20 bg-emerald-400/5 px-3 py-2 text-xs text-emerald-200';
  }

  function openEventImport() {
    if (!eventImportModal || !eventImportForm) return;
    eventImportForm.reset();
    const feedback = byId('event-import-feedback');
    if (feedback) {
      feedback.textContent = '';
      feedback.classList.add('hidden');
    }
    eventImportModal.classList.remove('hidden');
    eventImportModal.classList.add('flex');
    byId('event-import-file')?.focus();
  }

  function closeEventImport() {
    if (!eventImportModal) return;
    eventImportModal.classList.add('hidden');
    eventImportModal.classList.remove('flex');
  }

  function downloadEventTemplate() {
    if (!window.XLSX) {
      setEventImportFeedback('Excel support is unavailable. Refresh the page and try again.', true);
      return;
    }
    try {
      const workbook = window.XLSX.utils.book_new();
      window.XLSX.utils.book_append_sheet(workbook, window.XLSX.utils.aoa_to_sheet([eventImportColumns]), 'Events');
      window.XLSX.writeFile(workbook, 'daluyan-events-import-template.xlsx');
    } catch (error) {
      setEventImportFeedback(error.message || 'The Excel template could not be created.', true);
    }
  }

  // Excel keeps a typed date as a serial number while the API reads
  // YYYY-MM-DD, so serial cells are converted and text cells are trimmed. A
  // typed time is a fraction of a day and is converted to HH:MM the same way.
  function eventImportCellValue(column, value) {
    if (typeof value === 'number' && column === 'eventDate') {
      const date = window.XLSX.SSF.parse_date_code(value);
      if (!date) return String(value);
      const pad = part => String(part).padStart(2, '0');
      return `${date.y}-${pad(date.m)}-${pad(date.d)}`;
    }
    if (typeof value === 'number' && (column === 'startTime' || column === 'endTime')) {
      const minutesOfDay = Math.round(value * 24 * 60) % (24 * 60);
      const pad = part => String(part).padStart(2, '0');
      return `${pad(Math.floor(minutesOfDay / 60))}:${pad(minutesOfDay % 60)}`;
    }
    return String(value ?? '').trim();
  }

  async function importEventsFile(event) {
    event.preventDefault();
    const submitButton = byId('event-import-submit');
    const file = byId('event-import-file')?.files[0];
    const feedback = byId('event-import-feedback');
    if (feedback) feedback.classList.remove('hidden');
    if (submitButton) submitButton.disabled = true;
    try {
      if (!window.XLSX) throw new Error('Excel support is unavailable. Refresh the page and try again.');
      if (!file) throw new Error('Choose an Excel file to import.');
      if (file.size > 5242880) throw new Error('Excel files must be 5 MB or smaller.');
      const workbook = window.XLSX.read(await file.arrayBuffer(), { type: 'array' });
      const sheet = workbook.Sheets[workbook.SheetNames[0]];
      if (!sheet) throw new Error('The workbook has no worksheets.');
      const range = sheet['!ref'] ? window.XLSX.utils.decode_range(sheet['!ref']) : null;
      if (!range) throw new Error('The first worksheet is empty.');
      if (range.e.r - range.s.r > 100) throw new Error('Import up to 100 data rows per file.');
      const data = window.XLSX.utils.sheet_to_json(sheet, { header: 1, raw: true, defval: '' });
      if (data.length < 2) throw new Error('The first worksheet must contain headers and at least one data row.');
      const headers = data[0].map(value => String(value ?? '').trim().toLowerCase());
      if (new Set(headers.filter(Boolean)).size !== headers.filter(Boolean).length) {
        throw new Error('The first worksheet contains duplicate column headers.');
      }
      const positions = new Map(headers.map((header, index) => [header, index]));
      const missing = eventImportRequiredColumns.filter(column => !positions.has(column.toLowerCase()));
      if (missing.length) throw new Error(`Missing required columns: ${missing.join(', ')}.`);
      // Only the columns the sheet actually carries are sent, so a file without
      // the optional time columns leaves an existing event window untouched.
      const rows = data.slice(1)
        .filter(cells => cells.some(value => String(value ?? '').trim() !== ''))
        .map(cells => {
          const row = {};
          for (const column of eventImportColumns) {
            const index = positions.get(column.toLowerCase());
            if (index === undefined) continue;
            row[column] = eventImportCellValue(column, cells[index]);
          }
          return row;
        });
      if (!rows.length) throw new Error('The worksheet has no data rows to import.');
      if (rows.length > 100) throw new Error('Import up to 100 data rows per file.');
      const result = await window.execDashboardRequest('import-events', {
        method: 'POST',
        body: JSON.stringify({ rows })
      });
      // The import changes the schedule, so the page reloads with the saved
      // events instead of patching the rendered grid.
      window.execDashboardReload(`Imported ${result.import.imported} events successfully.`);
    } catch (error) {
      setEventImportFeedback(error.message || 'The import could not be completed.', true);
    } finally {
      if (submitButton) submitButton.disabled = false;
    }
  }

  function renderApprovals() {
    const rowsContainer = byId('approval-rows');
    if (!rowsContainer) return;
    const search = byId('approval-search');
    const query = search ? search.value.trim().toLowerCase() : '';
    const filtered = pendingApprovals.filter(item =>
      [item.name, item.email, item.committee, item.event, item.venue, item.dutyAction].join(' ').toLowerCase().includes(query)
    );
    const rows = filtered.map(item => `<tr>
      <td><strong class="font-medium text-slate-100">${window.execDashboardEscape(item.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${window.execDashboardEscape(item.email)}</span></td>
      <td>${window.execDashboardEscape(item.committee)}</td>
      <td>${window.execDashboardEscape(item.event)}</td>
      <td>${window.execDashboardEscape(item.venue)}</td>
      <td><span class="status-tag">${window.execDashboardEscape(dutyLabels[item.dutyAction] || window.execDashboardStartCase(item.dutyAction))}</span></td>
      <td class="whitespace-nowrap">${window.execDashboardDate(item.createdAt)}</td>
      <td><div class="flex flex-wrap gap-2">
        <button type="button" class="action-button is-warm" data-attendance-review="${item.id}" data-decision="approved"><i class="fa-solid fa-check" aria-hidden="true"></i>Approve</button>
        <button type="button" class="action-button" data-attendance-review="${item.id}" data-decision="rejected"><i class="fa-solid fa-xmark" aria-hidden="true"></i>Reject</button>
      </div></td>
    </tr>`).join('');
    rowsContainer.innerHTML = rows || `<tr><td class="empty-state" colspan="7">${pendingApprovals.length ? 'No entries match this search.' : 'There are no attendance entries waiting for approval.'}</td></tr>`;
    setText('approval-result-count', `Showing ${filtered.length} of ${pendingApprovals.length} pending entries`);
    const committees = [...new Set(pendingApprovals.map(item => item.committee))];
    setText('approval-total', pendingApprovals.length);
    setText('approval-committees', committees.length);
    setText('approval-oldest', pendingApprovals.length ? window.execDashboardDate(pendingApprovals[0].createdAt) : '—');
  }

  function renderAttendanceReport(stats, days) {
    if (!byId('report-attendance-entries')) return;
    const report = stats.attendanceReport;
    setText('report-attendance-entries', stats.attendanceEntries);
    setText('report-active-officers', stats.activeOfficers);
    setText('report-duty-hours', Number(stats.dutyHours).toFixed(2));
    setText('report-completed-entries', report.completedEntries);
    setText('report-open-entries', `Checked In: ${report.openEntries}`);
    setText('report-on-call-entries', `On Call: ${report.onCallEntries}`);
    const eventLabel = attendanceEventFilter && attendanceEventFilter.value ? ` · ${attendanceEventFilter.value}` : ' · all events';
    setText('report-period-label', `Last ${days} days · access scope${eventLabel}`);

    const weekly = days > 14;
    setText('report-chart-description', weekly ? 'Duty hours grouped by week.' : 'Duty hours recorded by day.');
    const buckets = new Map();
    for (const item of report.byDay) {
      const date = new Date(`${item.date}T00:00:00Z`);
      if (Number.isNaN(date.getTime())) continue;
      if (weekly) date.setUTCDate(date.getUTCDate() - ((date.getUTCDay() + 6) % 7));
      const key = date.toISOString().slice(0, 10);
      const bucket = buckets.get(key) || { date: key, entries: 0, hours: 0 };
      bucket.entries += Number(item.entries);
      bucket.hours += Number(item.hours);
      buckets.set(key, bucket);
    }
    const chartData = [...buckets.values()];
    const maxHours = Math.max(0, ...chartData.map(item => item.hours));
    const chartRows = chartData.map(item => {
      const date = new Date(`${item.date}T00:00:00Z`);
      const label = new Intl.DateTimeFormat(undefined, {
        timeZone: 'UTC',
        ...(weekly ? { month: 'short', day: 'numeric' } : { weekday: 'short', day: 'numeric' })
      }).format(date);
      const height = maxHours > 0
        ? Math.max(item.hours > 0 ? 4 : 0, item.hours / maxHours * 100)
        : (item.entries > 0 ? 6 : 0);
      const prefix = weekly ? 'Week of ' : '';
      return `<div class="executive-attendance-chart-item" role="listitem" aria-label="${window.execDashboardEscape(`${prefix}${label}: ${item.hours.toFixed(2)} hours, ${item.entries} entries`)}">
        <span class="executive-attendance-chart-value">${item.hours.toFixed(1)}h</span>
        <div class="executive-attendance-chart-track"><span style="height:${height}%"></span></div>
        <span class="executive-attendance-chart-label">${window.execDashboardEscape(label)}</span>
      </div>`;
    }).join('');
    byId('attendance-hours-chart').innerHTML = chartRows || '<p class="empty-state">No attendance activity in this reporting period.</p>';

    // The committee rows carry the attendance count as `attendance`; `records`
    // there folds in DTN and leave activity, so it cannot divide duty hours.
    const committeeRows = stats.byCommittee.map(item => {
      const entries = Number(item.attendance) || 0;
      const hours = Number(item.hours) || 0;
      return `<tr>
      <td>${window.execDashboardEscape(item.committee || item.name)}</td>
      <td>${entries}</td>
      <td>${Number(item.officers) || 0}</td>
      <td>${hours.toFixed(2)} hrs</td>
      <td>${entries ? (hours / entries).toFixed(2) : '0.00'} hrs</td>
    </tr>`;
    }).join('');
    byId('attendance-committee-report').innerHTML = committeeRows
      ? `<table><thead><tr><th>Committee</th><th>Entries</th><th>Officers</th><th>Duty hours</th><th>Avg / entry</th></tr></thead><tbody>${committeeRows}</tbody></table>`
      : '<p class="empty-state">No committee attendance in this reporting period.</p>';

    const totalHours = Number(stats.dutyHours);
    const eventRows = report.topEvents.map(item => {
      const hours = Number(item.hours);
      const share = totalHours > 0 ? (hours / totalHours * 100).toFixed(1) : '0.0';
      return `<tr><td>${window.execDashboardEscape(item.event)}</td><td>${item.entries}</td><td>${item.officers}</td><td>${hours.toFixed(2)} hrs</td><td>${share}%</td></tr>`;
    }).join('');
    byId('attendance-event-report').innerHTML = eventRows
      ? `<table><thead><tr><th>Event / shift</th><th>Entries</th><th>Officers</th><th>Duty hours</th><th>Share</th></tr></thead><tbody>${eventRows}</tbody></table>`
      : '<p class="empty-state">No event attendance in this reporting period.</p>';
  }

  function renderReportError(message) {
    if (!byId('attendance-hours-chart')) return;
    const safeMessage = window.execDashboardEscape(message);
    byId('attendance-hours-chart').innerHTML = `<p class="empty-state">${safeMessage}</p>`;
    byId('attendance-committee-report').innerHTML = `<p class="empty-state">${safeMessage}</p>`;
    byId('attendance-event-report').innerHTML = `<p class="empty-state">${safeMessage}</p>`;
    for (const id of ['report-attendance-entries', 'report-active-officers', 'report-duty-hours', 'report-completed-entries']) {
      setText(id, '—');
    }
    setText('report-open-entries', 'Checked In: —');
    setText('report-on-call-entries', 'On Call: —');
    setText('report-period-label', 'Report unavailable');
  }

  function renderUnavailable(message) {
    const safeMessage = window.execDashboardEscape(message);
    attendanceRecords = [];
    attendanceEvents = [];
    pendingApprovals = [];
    const attendanceRows = byId('attendance-rows');
    if (attendanceRows) attendanceRows.innerHTML = `<tr><td class="empty-state" colspan="8">${safeMessage}</td></tr>`;
    const eventGrid = byId('event-grid');
    if (eventGrid) eventGrid.innerHTML = `<p class="empty-state">${safeMessage}</p>`;
    const approvalRows = byId('approval-rows');
    if (approvalRows) approvalRows.innerHTML = `<tr><td class="empty-state" colspan="7">${safeMessage}</td></tr>`;
    if (attendanceExport) attendanceExport.disabled = true;
    const createEventButton = byId('create-event');
    if (createEventButton) createEventButton.disabled = true;
    visibleAttendanceRecords = [];
    renderReportError(message);
  }

  function showApprovalFeedback(message, isError = false) {
    const feedback = byId('approval-feedback');
    if (!feedback) return;
    feedback.textContent = message;
    feedback.className = isError
      ? 'mx-5 mt-4 rounded-lg border border-rose-400/20 bg-rose-400/5 px-4 py-3 text-xs text-rose-200'
      : 'mx-5 mt-4 rounded-lg border border-emerald-400/20 bg-emerald-400/5 px-4 py-3 text-xs text-emerald-200';
  }

  function csvValue(value) {
    let text = String(value ?? '');
    if (/^[\t\r ]*[=+\-@]/.test(text)) text = `'${text}`;
    return `"${text.replace(/"/g, '""')}"`;
  }

  function exportAttendanceRecords() {
    const rows = [
      ['Officer', 'Email', 'Position', 'Committee', 'Event', 'Venue', 'Time in', 'Time out', 'Status', 'Duty hours'],
      ...visibleAttendanceRecords.map(item => [
        item.name, item.email, item.position, item.committee, item.event, item.venue,
        item.checkIn, item.checkOut, attendanceStatusLabels[item.status] || window.execDashboardStartCase(item.status), item.hours
      ])
    ];
    const csv = rows.map(row => row.map(csvValue).join(',')).join('\r\n');
    const url = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
    const link = document.createElement('a');
    link.href = url;
    link.download = 'attendance-records.csv';
    link.click();
    window.setTimeout(() => URL.revokeObjectURL(url), 0);
  }

  async function loadTracker() {
    const requestSequence = ++loadSequence;
    const days = Number(reportPeriod ? reportPeriod.value : 30);
    const params = new URLSearchParams({ days: String(days), includeTrackerData: '1' });
    const selectedEvent = attendanceEventFilter && attendanceEventFilter.value
      ? attendanceEventFilter.value
      : initialEvent;
    if (selectedEvent) params.set('event', selectedEvent);
    try {
      const { stats } = await window.execDashboardRequest('dashboard', {}, `&${params.toString()}`);
      if (requestSequence !== loadSequence) return;
      attendanceRecords = stats.attendanceRecordList;
      attendanceEvents = stats.eventList;
      pendingApprovals = stats.attendanceApprovals;
      updateEventFilterOptions(stats.eventOptions);
      if (attendanceEventFilter && selectedEvent && stats.eventOptions.includes(selectedEvent)) {
        attendanceEventFilter.value = selectedEvent;
      }
      const createEventButton = byId('create-event');
      if (createEventButton) createEventButton.disabled = false;
      const importEventsButton = byId('import-events');
      if (importEventsButton) importEventsButton.disabled = false;
      setText('sidebar-dtn-count', stats.dtnRequests);
      setText('sidebar-attendance-count', pendingApprovals.length);
      setText('attendance-total', stats.attendanceEntries);
      setText('attendance-officers', stats.activeOfficers);
      setText('attendance-hours', Number(stats.dutyHours).toFixed(2));
      setText('event-total', attendanceEvents.length);
      setText('event-entries', stats.attendanceEntries);
      setText('event-officers', stats.activeOfficers);
      renderAttendanceRecords();
      renderEvents();
      renderApprovals();
      renderAttendanceReport(stats, days);
      const status = byId('dashboard-status');
      if (status) status.classList.add('hidden');
    } catch (error) {
      if (requestSequence !== loadSequence) return;
      const message = error.message || 'Unable to load attendance data.';
      window.execDashboardShowStatus(message);
      const createEventButton = byId('create-event');
      if (createEventButton) createEventButton.disabled = true;
      const importEventsButton = byId('import-events');
      if (importEventsButton) importEventsButton.disabled = true;
      renderUnavailable(message);
      setText('attendance-count', 'Attendance data unavailable');
      setText('event-count', 'Event data unavailable');
      setText('approval-result-count', 'Approval data unavailable');
      throw error;
    }
  }

  async function reviewAttendance(event) {
    const button = event.target.closest('button[data-attendance-review]');
    if (!button || button.disabled) return;
    const decision = button.dataset.decision;
    const decisionLabel = decision === 'approved' ? 'approve' : 'reject';
    if (!window.confirm(`Are you sure you want to ${decisionLabel} this attendance entry?`)) return;
    document.querySelectorAll('#approval-rows button[data-attendance-review]').forEach(actionButton => { actionButton.disabled = true; });
    try {
      await window.execDashboardRequest('attendance-review', {
        method: 'POST',
        body: JSON.stringify({ id: Number(button.dataset.attendanceReview), decision })
      });
    } catch (error) {
      showApprovalFeedback(error.message || 'Unable to review this attendance entry.', true);
      renderApprovals();
      return;
    }
    // The decision is saved, so the page reloads with the refreshed queue,
    // totals, and sidebar badges.
    window.execDashboardReload(`Attendance entry ${decision === 'approved' ? 'approved' : 'rejected'} successfully.`);
  }

  if (attendanceSearch) attendanceSearch.addEventListener('input', renderAttendanceRecords);
  if (attendanceExport) attendanceExport.addEventListener('click', exportAttendanceRecords);
  if (byId('event-search')) byId('event-search').addEventListener('input', renderEvents);
  if (byId('create-event')) byId('create-event').addEventListener('click', () => openEventModal());
  if (byId('import-events')) byId('import-events').addEventListener('click', openEventImport);
  if (eventImportForm) eventImportForm.addEventListener('submit', importEventsFile);
  if (byId('event-import-template')) byId('event-import-template').addEventListener('click', downloadEventTemplate);
  if (eventImportModal) {
    eventImportModal.addEventListener('click', event => {
      if (event.target === eventImportModal || event.target.closest('[data-close-event-import]')) closeEventImport();
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !eventImportModal.classList.contains('hidden')) closeEventImport();
    });
  }
  if (byId('event-grid')) {
    byId('event-grid').addEventListener('click', event => {
      const button = event.target.closest('button[data-event-edit]');
      if (button) openEventModal(Number(button.dataset.eventEdit));
    });
  }
  if (eventForm) eventForm.addEventListener('submit', saveEvent);
  if (eventModal) {
    eventModal.addEventListener('click', event => {
      if (event.target === eventModal || event.target.closest('[data-close-event-modal]')) closeEventModal();
    });
    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !eventModal.classList.contains('hidden')) closeEventModal();
    });
  }
  if (byId('approval-search')) byId('approval-search').addEventListener('input', renderApprovals);
  if (byId('approval-rows')) byId('approval-rows').addEventListener('click', reviewAttendance);
  if (attendanceEventFilter) attendanceEventFilter.addEventListener('change', () => loadTracker().catch(() => {}));
  if (reportPeriod) reportPeriod.addEventListener('change', () => loadTracker().catch(() => {}));

  loadTracker().catch(() => {});
})();
