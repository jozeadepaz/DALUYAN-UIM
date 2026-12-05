(() => {
  const page = document.querySelector('[data-committee-page]');
  if (!page) return;

  const byId = id => document.getElementById(id);
  const filter = byId('committee-filter');
  const search = byId('committee-search');
  const rows = byId('committee-member-rows');
  const errorBox = byId('committee-error');
  let committees = [];

  function setText(id, value) {
    const element = byId(id);
    if (element) element.textContent = value;
  }

  function updateCommitteeOptions() {
    const selected = filter.value;
    const options = committees.map(committee =>
      `<option value="${window.execDashboardEscape(committee.key)}">${window.execDashboardEscape(committee.name)}</option>`
    ).join('');
    filter.innerHTML = `<option value="">All committees</option>${options}`;
    if (committees.some(committee => committee.key === selected)) filter.value = selected;
  }

  function render() {
    const selectedKey = filter.value;
    const query = search.value.trim().toLowerCase();
    const visibleCommittees = committees.filter(committee => !selectedKey || committee.key === selectedKey);
    const members = visibleCommittees.flatMap(committee =>
      committee.members.map(member => ({ ...member, committee: committee.name }))
    );
    const uniqueMembers = new Map(members.map(member => [member.id, member]));
    const filtered = members.filter(member =>
      [member.name, member.email, member.position, member.committee].join(' ').toLowerCase().includes(query)
    );
    const safe = window.execDashboardEscape;

    rows.innerHTML = filtered.map(member => `<tr>
      <td><strong class="font-medium text-slate-100">${safe(member.name)}</strong><span class="mt-1 block text-[10px] text-slate-500">${safe(member.email)}</span></td>
      <td>${safe(member.committee)}</td>
      <td>${safe(member.position || 'Member')}</td>
      <td><span class="status-tag${member.active ? ' is-complete' : ' is-pending'}">${member.active ? 'Active' : 'Inactive'}</span></td>
    </tr>`).join('') || `<tr><td class="empty-state" colspan="4">${members.length ? 'No members match this search.' : 'No members are listed for this committee.'}</td></tr>`;

    setText('committee-total', committees.length);
    setText('committee-members-total', uniqueMembers.size);
    setText('committee-active-total', [...uniqueMembers.values()].filter(member => member.active).length);
    setText('committee-pending-total', [...uniqueMembers.values()].filter(member => !member.active).length);
    setText('committee-member-count', `Showing ${filtered.length} of ${members.length} committee assignments`);
  }

  async function loadCommittees() {
    try {
      const result = await window.execDashboardRequest('committees');
      if (!Array.isArray(result.committees)) throw new Error('The committee directory returned an invalid response.');
      committees = result.committees;
      updateCommitteeOptions();
      render();
      errorBox.classList.add('hidden');
    } catch (error) {
      errorBox.textContent = error.message || 'Unable to load committee members.';
      errorBox.classList.remove('hidden');
      rows.innerHTML = '<tr><td class="empty-state" colspan="4">Committee members could not be loaded.</td></tr>';
      setText('committee-member-count', 'Committee data unavailable');
    }
  }

  filter.addEventListener('change', render);
  search.addEventListener('input', render);
  loadCommittees();
})();
