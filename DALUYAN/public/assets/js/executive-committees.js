(() => {
  const page = document.querySelector('[data-committee-page]');
  if (!page) return;

  const byId = id => document.getElementById(id);
  const committeeFilter = byId('committee-filter');
  const statusFilter = byId('account-status-filter');
  const search = byId('committee-search');
  const rows = byId('committee-member-rows');
  const errorBox = byId('committee-error');
  const feedback = byId('account-feedback');
  const safe = window.execDashboardEscape;

  // Hero actions and the add-account dialog. Every handler checks its own ref,
  // so a markup change removes a control without breaking the roster.
  const addButton = byId('account-add');
  const activateAllButton = byId('account-activate-all');
  const modal = byId('account-modal');
  const form = byId('account-form');
  const formError = byId('account-form-error');
  const modalTitle = byId('account-modal-title');
  const modalEyebrow = byId('account-modal-eyebrow');
  const nameField = byId('account-name');
  const emailField = byId('account-email');
  const roleField = byId('account-role');
  const positionField = byId('account-position');
  const committeeField = byId('account-committee-field');
  const committeeSelect = byId('account-committee');
  const adviserNote = byId('account-adviser-note');
  const selfNote = byId('account-self-note');
  const passwordField = byId('account-password');
  const passwordToggle = byId('account-password-toggle');
  const passwordLabel = byId('account-password-label');
  const passwordHint = byId('account-password-hint');
  const saveButton = byId('account-save');

  // The full committee roster arrives from the page so the filter can name a
  // seat that has no account yet; accounts add any key the roster omits.
  const committeeFilters = window.DALUYAN_COMMITTEE_FILTERS || {};
  // The adviser seat is a faculty appointment, not a committee, so the account
  // that carries it never becomes a filter choice.
  const ADVISER_SEAT = 'Adviser';

  let accounts = [];
  let currentAccountId = null;
  let canManage = page.dataset.canManage === '1';
  let feedbackTimer = null;
  // The dialog serves both writes: null creates an account, an id edits that
  // account's profile. The add form and the bulk switch each hold their own
  // write, so the page disables them one at a time instead of sharing the
  // per-row lock.
  let editingId = null;
  let creating = false;
  let activating = false;
  // The credential the edited account already carries. It fills the password
  // field so the adviser can reveal and re-share it, and it lets the dialog
  // tell an untouched value apart from a replacement.
  let issuedPassword = '';
  // Whether the account signs in at all. An account with a hash keeps a
  // credential the database cannot read back, while an account without one has
  // never been given a password; the dialog says which instead of one blank
  // sentence for both.
  let issuedCredentialExists = false;
  // Buttons stay disabled while their own request is in flight so a double
  // click cannot race two opposite writes for the same account.
  const saving = new Set();

  function setText(id, value) {
    const element = byId(id);
    if (element) element.textContent = value;
  }

  function setFeedback(message, tone) {
    if (!feedback) return;
    window.clearTimeout(feedbackTimer);
    if (!message) {
      feedback.textContent = '';
      feedback.classList.add('hidden');
      return;
    }
    feedback.textContent = message;
    feedback.classList.toggle('is-success', tone === 'success');
    feedback.classList.toggle('is-error', tone !== 'success');
    feedback.classList.remove('hidden');
    if (tone === 'success') feedbackTimer = window.setTimeout(() => setFeedback(''), 6000);
  }

  function showError(message) {
    if (!errorBox) return;
    errorBox.textContent = message;
    errorBox.classList.remove('hidden');
  }

  function updateCommitteeOptions() {
    const selected = committeeFilter.value;
    const options = Object.entries(committeeFilters).map(([value, label]) => ({ value, label }));
    for (const account of accounts) {
      const key = account.committeeKey || '';
      if (key === '' || key === ADVISER_SEAT) continue;
      if (!options.some(option => option.value === key)) {
        options.push({ value: key, label: account.committee || key });
      }
    }
    options.sort((left, right) => left.label.localeCompare(right.label));
    committeeFilter.innerHTML = '<option value="">All committees</option>' + options
      .map(option => `<option value="${safe(option.value)}">${safe(option.label)}</option>`)
      .join('');
    committeeFilter.value = options.some(option => option.value === selected) ? selected : '';
  }

  function editButton(account, busy) {
    return `<button type="button" class="action-button account-edit" data-account-edit
      data-account-id="${account.id}" aria-label="Edit profile for ${safe(account.name)}"${busy ? ' disabled' : ''}><i class="fa-solid fa-pen-to-square" aria-hidden="true"></i></button>`;
  }

  // The password column reads the same value the edit dialog opens, so an
  // operator on the activation tab can read a credential back without opening
  // the profile. Every row starts masked and reveals on its own, so a shared
  // screen never shows more than the one password being checked.
  function passwordCell(account) {
    if (typeof account.password !== 'string' || account.password === '') {
      return account.credentialed
        ? `<span class="roster-password-note" title="This password was set before it was recorded, so it cannot be read back. It appears here after the officer signs in.">Not Recorded</span>`
        : `<span class="roster-password-note">Not Set</span>`;
    }
    return `<span class="roster-password">
      <span class="roster-password-value" data-password-value>••••••••</span>
      <button type="button" class="roster-password-toggle" data-account-reveal
        data-account-id="${account.id}" aria-label="Show password for ${safe(account.name)}"
        aria-pressed="false" title="Show Password"><i class="fa-regular fa-eye" aria-hidden="true"></i></button>
    </span>`;
  }

  function toggleRowPassword(button) {
    const account = accounts.find(item => item.id === Number(button.dataset.accountId));
    const value = button.parentElement.querySelector('[data-password-value]');
    if (!account || !value) return;
    const visible = button.getAttribute('aria-pressed') === 'true';
    // Writing through textContent keeps a seeded or hand-set password from being
    // read as markup, and the label names the action the next click performs.
    value.textContent = visible ? '••••••••' : account.password;
    button.setAttribute('aria-pressed', String(!visible));
    const label = visible ? 'Show Password' : 'Hide Password';
    button.setAttribute('aria-label', `${label} for ${account.name}`);
    button.title = label;
    button.innerHTML = `<i class="fa-regular ${visible ? 'fa-eye' : 'fa-eye-slash'}" aria-hidden="true"></i>`;
  }

  function accessCell(account) {
    const tag = `<span class="status-tag${account.active ? ' is-complete' : ' is-pending'}">${account.active ? 'Active' : 'Inactive'}</span>`;
    if (!canManage) return tag;
    const busy = saving.has(account.id);
    // The signed-in account keeps its profile editable but offers no switch or
    // delete, so an operator cannot lock themselves out from this tab.
    if (account.id === currentAccountId) {
      return `${tag}${editButton(account, busy)}<span class="ml-2 text-[10px] text-slate-500">Signed-in account</span>`;
    }
    const label = busy
      ? 'Updating...'
      : `${account.active ? '<i class="fa-solid fa-toggle-on" aria-hidden="true"></i> Inactivate' : '<i class="fa-solid fa-toggle-off" aria-hidden="true"></i> Activate'}`;
    // Removing is a hard delete the server refuses once the account holds council
    // records, so it sits beside the switch rather than behind a menu.
    const remove = `<button type="button" class="action-button account-remove" data-account-remove
      data-account-id="${account.id}" aria-label="Remove ${safe(account.name)}"${busy ? ' disabled' : ''}><i class="fa-solid fa-trash-can" aria-hidden="true"></i></button>`;
    return `<button type="button" class="action-button activation-toggle ${account.active ? 'is-active' : 'is-inactive'}"
      data-account-toggle data-account-id="${account.id}" data-account-active="${account.active ? '1' : '0'}"${busy ? ' disabled' : ''}>${label}</button>${editButton(account, busy)}${remove}`;
  }

  function render() {
    const committee = committeeFilter.value;
    const status = statusFilter.value;
    const query = search.value.trim().toLowerCase();
    const filtered = accounts.filter(account => {
      const committeeKey = account.committeeKey || '';
      if (committee && committeeKey !== committee) return false;
      if (status === 'active' && !account.active) return false;
      if (status === 'inactive' && account.active) return false;
      if (!query) return true;
      return [account.name, account.email, account.roleLabel, account.position, account.committee]
        .join(' ').toLowerCase().includes(query);
    });

    rows.innerHTML = filtered.map(account => `<tr>
      <td><strong class="font-medium text-slate-100">${safe(account.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${safe(account.email)}</span></td>
      <td>${safe(account.committee)}</td>
      <td>${safe(account.position || account.roleLabel)}</td>
      <td>${passwordCell(account)}</td>
      <td class="text-right">${accessCell(account)}</td>
    </tr>`).join('') || `<tr><td class="empty-state" colspan="5">${accounts.length ? 'No accounts match these filters.' : 'No council accounts are listed.'}</td></tr>`;

    setText('committee-members-total', accounts.length);
    setText('committee-active-total', accounts.filter(account => account.active).length);
    setText('committee-pending-total', accounts.filter(account => !account.active).length);
    // The adviser seat is not a committee, so it never counts toward the roster.
    setText('committee-total', new Set(accounts
      .map(account => account.committeeKey || '')
      .filter(key => key !== '' && key !== ADVISER_SEAT)).size);
    setText('committee-member-count', `Showing ${filtered.length} of ${accounts.length} accounts`);
    // The bulk switch only makes sense while something is still closed.
    if (activateAllButton) {
      activateAllButton.disabled = !canManage || activating || !accounts.some(account => !account.active);
    }
  }

  async function loadAccounts() {
    try {
      const result = await window.execDashboardRequest('account-directory');
      if (!Array.isArray(result.accounts)) throw new Error('The account directory returned an invalid response.');
      accounts = result.accounts;
      const signedIn = Number(result.currentAccountId);
      currentAccountId = Number.isFinite(signedIn) ? signedIn : null;
      canManage = Boolean(result.canManageAccounts) && page.dataset.canManage === '1';
      updateCommitteeOptions();
      render();
      if (errorBox) errorBox.classList.add('hidden');
    } catch (error) {
      showError(error.message || 'Unable to load council accounts.');
      rows.innerHTML = '<tr><td class="empty-state" colspan="5">Council accounts could not be loaded.</td></tr>';
      setText('committee-member-count', 'Account data unavailable');
    }
  }

  function setFormError(message) {
    if (!formError) return;
    formError.textContent = message || '';
    formError.classList.toggle('hidden', !message);
  }

  function syncRoleFields() {
    if (!roleField || !committeeField || !adviserNote) return;
    // The faculty adviser holds the appointment itself rather than a committee,
    // so the seat follows the role and the committee choice steps aside.
    const adviser = roleField.value === 'adviser';
    committeeField.classList.toggle('hidden', adviser);
    adviserNote.classList.toggle('hidden', !adviser);
    if (committeeSelect) {
      committeeSelect.disabled = adviser;
      committeeSelect.required = !adviser;
    }
    if (adviser && positionField && positionField.value.trim() === '') {
      positionField.value = 'Adviser';
    }
  }

  // The eye button flips the field between its masked and readable state and
  // updates the label and icon so the next click is always announced.
  function setPasswordVisible(visible) {
    if (!passwordField || !passwordToggle) return;
    passwordField.type = visible ? 'text' : 'password';
    passwordToggle.setAttribute('aria-pressed', String(visible));
    const label = visible ? 'Hide Password' : 'Show Password';
    passwordToggle.setAttribute('aria-label', label);
    passwordToggle.title = label;
    passwordToggle.innerHTML = `<i class="fa-regular ${visible ? 'fa-eye-slash' : 'fa-eye'}" aria-hidden="true"></i>`;
  }

  function setSaveLabel(editing, busy = false) {
    if (!saveButton) return;
    const icon = busy ? 'fa-spinner fa-spin' : (editing ? 'fa-floppy-disk' : 'fa-user-plus');
    const text = busy ? (editing ? 'Saving...' : 'Creating...') : (editing ? 'Save Changes' : 'Create Account');
    saveButton.innerHTML = `<i class="fa-solid ${icon}" aria-hidden="true"></i>${text}`;
  }

  // The dialog carries its own copy per mode: the same fields add an account or
  // rewrite one, and only the create mode requires a password.
  function applyMode(editing) {
    if (modalEyebrow) modalEyebrow.textContent = editing ? 'Council profile' : 'Council roster';
    if (modalTitle) modalTitle.textContent = editing ? 'Edit Council Profile' : 'Add Council Account';
    if (passwordField) passwordField.required = !editing;
    if (passwordLabel) passwordLabel.textContent = editing ? 'Password' : 'Initial password';
    if (passwordHint) {
      passwordHint.textContent = !editing
        ? '12 to 72 characters. Share it with the officer so they can sign in.'
        : (issuedPassword !== ''
          ? 'The current password opens here masked. Reveal it to share, or type a new one; 12 to 72 characters.'
          : (issuedCredentialExists
            ? 'This account signs in with a password set before it was recorded, so it cannot be read back. It opens here once the officer signs in; type a new one to replace it now; 12 to 72 characters.'
            : 'No password is set for this account yet. Type one here to record and share it; 12 to 72 characters.'));
    }
    setSaveLabel(editing);
  }

  function openModal(account = null) {
    if (!modal || !form) return;
    form.reset();
    setFormError('');
    editingId = account ? account.id : null;
    const editing = editingId !== null;
    // The credential the account already carries opens in the field, so the
    // adviser can reveal and re-share it; typing over it replaces it.
    issuedPassword = editing && typeof account.password === 'string' ? account.password : '';
    issuedCredentialExists = editing && Boolean(account.credentialed);
    if (passwordField) passwordField.value = issuedPassword;
    setPasswordVisible(false);
    applyMode(editing);

    if (emailField) emailField.disabled = false;
    if (roleField) roleField.disabled = false;
    if (selfNote) selfNote.classList.add('hidden');

    if (account) {
      if (nameField) nameField.value = account.name;
      if (emailField) emailField.value = account.email;
      if (roleField) roleField.value = account.roleKey;
      if (positionField) positionField.value = account.position;
      if (committeeSelect) {
        const key = account.committeeKey || '';
        // A seat the page markup never offered still has to show as the
        // selected one, or saving the dialog would silently re-seat the officer.
        if (key && !Array.from(committeeSelect.options).some(option => option.value === key)) {
          const extra = document.createElement('option');
          extra.value = key;
          extra.textContent = account.committee || key;
          committeeSelect.appendChild(extra);
        }
        committeeSelect.value = key;
      }
      // The session is keyed by this account's email and role, so the server
      // refuses those two fields on the signed-in row; the form follows suit.
      if (account.id === currentAccountId) {
        if (emailField) emailField.disabled = true;
        if (roleField) roleField.disabled = true;
        if (selfNote) selfNote.classList.remove('hidden');
      }
    } else if (roleField) {
      const regular = Array.from(roleField.options).find(option => option.value !== 'adviser');
      if (regular) roleField.value = regular.value;
    }
    syncRoleFields();
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (nameField) window.setTimeout(() => nameField.focus(), 30);
  }

  function closeModal() {
    if (!modal) return;
    editingId = null;
    issuedPassword = '';
    issuedCredentialExists = false;
    // The dialog always reopens masked, so a shared screen never shows the
    // password the operator just closed.
    if (passwordField) passwordField.value = '';
    setPasswordVisible(false);
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  async function removeAccount(accountId) {
    const account = accounts.find(item => item.id === accountId);
    if (!account) return;
    const confirmed = window.confirm(`Remove ${account.name}? The account is deleted for good. An officer who already holds council records is kept for the audit trail and must be inactivated instead.`);
    if (!confirmed) return;

    saving.add(accountId);
    render();
    try {
      const result = await window.execDashboardRequest('account-remove', {
        method: 'POST',
        body: JSON.stringify({ id: accountId })
      });
      const removed = result.account;
      if (!removed || !removed.id) throw new Error('The account removal returned an invalid response.');
      // The roster, counters, and badges are server-rendered, so the page
      // reloads once the account is actually off it.
      window.execDashboardReload(`${removed.name} was removed from the council roster.`);
    } catch (error) {
      setFeedback(error.message || 'Unable to remove the account.', 'error');
    } finally {
      saving.delete(accountId);
      render();
    }
  }

  rows.addEventListener('click', async event => {
    const revealAction = event.target.closest('[data-account-reveal]');
    if (revealAction) {
      toggleRowPassword(revealAction);
      return;
    }
    const editAction = event.target.closest('[data-account-edit]');
    if (editAction) {
      if (editAction.disabled) return;
      const account = accounts.find(item => item.id === Number(editAction.dataset.accountId));
      if (account) openModal(account);
      return;
    }
    const removeButton = event.target.closest('[data-account-remove]');
    if (removeButton) {
      if (removeButton.disabled) return;
      await removeAccount(Number(removeButton.dataset.accountId));
      return;
    }
    const button = event.target.closest('[data-account-toggle]');
    if (!button || button.disabled) return;
    const accountId = Number(button.dataset.accountId);
    const account = accounts.find(item => item.id === accountId);
    if (!account) return;

    saving.add(accountId);
    render();
    try {
      const result = await window.execDashboardRequest('account-status', {
        method: 'POST',
        body: JSON.stringify({ id: accountId, active: !account.active })
      });
      const updated = result.account;
      if (!updated || typeof updated.active !== 'boolean') throw new Error('The account update returned an invalid response.');
      // The roster, counters, and badges are server-rendered, so the page
      // reloads once the new status is saved.
      window.execDashboardReload(`${updated.name} is now ${updated.active ? 'active and can sign in' : 'inactive and cannot sign in'}.`);
    } catch (error) {
      setFeedback(error.message || 'Unable to update the account status.', 'error');
    } finally {
      saving.delete(accountId);
      render();
    }
  });

  if (addButton) addButton.addEventListener('click', () => openModal());

  if (roleField) roleField.addEventListener('change', syncRoleFields);

  // The same toggle serves both modes: it reveals whatever the field holds,
  // whether that is the credential already issued or a new one being typed.
  if (passwordToggle) {
    passwordToggle.addEventListener('click', () => {
      setPasswordVisible(passwordField ? passwordField.type === 'password' : false);
    });
  }

  if (modal) {
    modal.addEventListener('click', event => {
      if (event.target === modal || event.target.closest('[data-close-account-modal]')) closeModal();
    });
  }

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
  });

  if (form) {
    form.addEventListener('submit', async event => {
      event.preventDefault();
      if (creating) return;
      const editing = editingId;
      if (!canManage) {
        setFormError(editing === null
          ? 'Only the adviser and the higher executives may add accounts.'
          : 'Only the adviser and the higher executives may edit accounts.');
        return;
      }
      const payload = {
        name: nameField ? nameField.value.trim() : '',
        email: emailField ? emailField.value.trim() : '',
        role: roleField ? roleField.value : '',
        position: positionField ? positionField.value.trim() : '',
        committee: committeeSelect && !committeeSelect.disabled ? committeeSelect.value : '',
        password: passwordField ? passwordField.value : ''
      };
      if (payload.name === '' || payload.email === '' || payload.position === '') {
        setFormError('Enter the full name, university email, and position.');
        return;
      }
      // The add form must carry a credential; an edit opens on the credential
      // already issued, so only a replacement is held to the length rule and
      // an untouched or cleared field keeps the password already stored.
      if (editing === null && payload.password.length < 12) {
        setFormError('The initial password must be 12 to 72 characters.');
        return;
      }
      if (editing !== null && payload.password !== issuedPassword && payload.password !== '' && payload.password.length < 12) {
        setFormError('A new password must be 12 to 72 characters.');
        return;
      }
      if (payload.role !== 'adviser' && payload.committee === '') {
        setFormError('Choose the committee the officer sits on.');
        return;
      }
      if (editing !== null) payload.id = editing;

      creating = true;
      setFormError('');
      if (saveButton) saveButton.disabled = true;
      setSaveLabel(editing !== null, true);
      try {
        const result = await window.execDashboardRequest(editing === null ? 'account-create' : 'account-update', {
          method: 'POST',
          body: JSON.stringify(payload)
        });
        const saved = result.account;
        if (!saved || !saved.id) throw new Error('The account form returned an invalid response.');
        closeModal();
        // The roster and counters are server-rendered, so the page reloads with
        // the saved account instead of patching the row in place.
        window.execDashboardReload(editing === null
          ? `${saved.name} was added to ${saved.committee} and can sign in.`
          : `${saved.name}'s profile was updated${saved.passwordChanged ? ' and the new password is ready to share' : ''}.`);
      } catch (error) {
        setFormError(error.message || (editing === null ? 'Unable to add the account.' : 'Unable to save the profile.'));
      } finally {
        creating = false;
        if (saveButton) saveButton.disabled = false;
        setSaveLabel(editing !== null);
      }
    });
  }

  if (activateAllButton) {
    activateAllButton.addEventListener('click', async () => {
      if (!canManage || activating) return;
      const inactive = accounts.filter(account => !account.active).length;
      if (inactive === 0) {
        setFeedback('Every council account is already active.', 'success');
        return;
      }
      const confirmed = window.confirm(`Activate ${inactive} account${inactive === 1 ? '' : 's'}? Each of them will be able to sign in.`);
      if (!confirmed) return;

      activating = true;
      render();
      try {
        const result = await window.execDashboardRequest('account-activate-all', {
          method: 'POST',
          body: JSON.stringify({})
        });
        // The roster, counters, and badges are server-rendered, so the page
        // reloads once the bulk activation is saved.
        window.execDashboardReload(`${result.activated} account${result.activated === 1 ? ' was' : 's were'} activated; all ${result.total} council accounts can now sign in.`);
      } catch (error) {
        setFeedback(error.message || 'Unable to activate the accounts.', 'error');
      } finally {
        activating = false;
        render();
      }
    });
  }

  committeeFilter.addEventListener('change', render);
  statusFilter.addEventListener('change', render);
  search.addEventListener('input', render);
  loadAccounts();
})();
