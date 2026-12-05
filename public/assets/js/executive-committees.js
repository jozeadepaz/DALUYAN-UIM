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

  let accounts = [];
  let currentAccountId = null;
  let canManage = page.dataset.canManage === '1';
  let feedbackTimer = null;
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
    const keys = [...new Set(accounts.map(account => account.committee))]
      .sort((left, right) => left.localeCompare(right));
    committeeFilter.innerHTML = '<option value="">All committees</option>' + keys
      .map(key => `<option value="${safe(key)}">${safe(key)}</option>`)
      .join('');
    committeeFilter.value = keys.includes(selected) ? selected : '';
  }

  function accessCell(account) {
    const tag = `<span class="status-tag${account.active ? ' is-complete' : ' is-pending'}">${account.active ? 'Active' : 'Inactive'}</span>`;
    if (!canManage) return tag;
    if (account.id === currentAccountId) {
      return `${tag}<span class="ml-2 text-[10px] text-slate-500">Signed-in account</span>`;
    }
    const busy = saving.has(account.id);
    const label = busy
      ? 'Updating...'
      : `${account.active ? '<i class="fa-solid fa-toggle-on" aria-hidden="true"></i> Inactivate' : '<i class="fa-solid fa-toggle-off" aria-hidden="true"></i> Activate'}`;
    return `<button type="button" class="action-button activation-toggle ${account.active ? 'is-active' : 'is-inactive'}"
      data-account-toggle data-account-id="${account.id}" data-account-active="${account.active ? '1' : '0'}"${busy ? ' disabled' : ''}>${label}</button>`;
  }

  function render() {
    const committee = committeeFilter.value;
    const status = statusFilter.value;
    const query = search.value.trim().toLowerCase();
    const filtered = accounts.filter(account => {
      if (committee && account.committee !== committee) return false;
      if (status === 'active' && !account.active) return false;
      if (status === 'inactive' && account.active) return false;
      if (!query) return true;
      return [account.name, account.email, account.roleLabel, account.position, account.committee]
        .join(' ').toLowerCase().includes(query);
    });

    rows.innerHTML = filtered.map(account => `<tr>
      <td><strong class="font-medium text-slate-100">${safe(account.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${safe(account.email)}</span></td>
      <td>${safe(account.committee)}</td>
      <td>${safe(account.position ? `${account.roleLabel} · ${account.position}` : account.roleLabel)}</td>
      <td class="text-right">${accessCell(account)}</td>
    </tr>`).join('') || `<tr><td class="empty-state" colspan="4">${accounts.length ? 'No accounts match these filters.' : 'No council accounts are listed.'}</td></tr>`;

    setText('committee-members-total', accounts.length);
    setText('committee-active-total', accounts.filter(account => account.active).length);
    setText('committee-pending-total', accounts.filter(account => !account.active).length);
    setText('committee-total', new Set(accounts.map(account => account.committee)).size);
    setText('committee-member-count', `Showing ${filtered.length} of ${accounts.length} accounts`);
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
      rows.innerHTML = '<tr><td class="empty-state" colspan="4">Council accounts could not be loaded.</td></tr>';
      setText('committee-member-count', 'Account data unavailable');
    }
  }

  rows.addEventListener('click', async event => {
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
      accounts = accounts.map(item => item.id === updated.id ? { ...item, active: updated.active } : item);
      if (errorBox) errorBox.classList.add('hidden');
      setFeedback(`${updated.name} is now ${updated.active ? 'active and can sign in' : 'inactive and cannot sign in'}.`, 'success');
    } catch (error) {
      setFeedback(error.message || 'Unable to update the account status.', 'error');
    } finally {
      saving.delete(accountId);
      render();
    }
  });

  committeeFilter.addEventListener('change', render);
  statusFilter.addEventListener('change', render);
  search.addEventListener('input', render);
  loadAccounts();
})();
