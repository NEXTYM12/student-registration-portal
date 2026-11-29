document.addEventListener('DOMContentLoaded', () => {
  const stateSelect = document.getElementById('state_of_origin');
  const lgaSelect = document.getElementById('local_government');
  if (!stateSelect || !lgaSelect) return;

  const setOptions = (select, items, placeholder, selected = '') => {
    select.replaceChildren();
    const first = document.createElement('option');
    first.value = ''; first.textContent = placeholder; select.appendChild(first);
    items.forEach((item) => {
      const option = document.createElement('option');
      option.value = item; option.textContent = item;
      if (item === selected) option.selected = true;
      select.appendChild(option);
    });
  };

  fetch('data/states-localgovts.json')
    .then((response) => {
      if (!response.ok) throw new Error('Location data unavailable');
      return response.json();
    })
    .then((data) => {
      if (!Array.isArray(data.states)) throw new Error('Unexpected location data format');
      const locations = new Map();
      data.states.forEach((entry) => {
        if (entry.state && Array.isArray(entry.local)) {
          const current = locations.get(entry.state) || [];
          entry.local.forEach((name) => { if (!current.includes(name)) current.push(name); });
          locations.set(entry.state, current);
        }
      });
      const states = [...locations.keys()].sort((a, b) => a.localeCompare(b));
      setOptions(stateSelect, states, 'Select state', stateSelect.dataset.selected || '');

      const populateLgas = (selected = '') => {
        setOptions(lgaSelect, locations.get(stateSelect.value) || [],
          stateSelect.value ? 'Select local government' : 'Select a state first', selected);
        lgaSelect.disabled = !stateSelect.value;
      };
      populateLgas(lgaSelect.dataset.selected || '');
      stateSelect.addEventListener('change', () => populateLgas());
    })
    .catch(() => {
      setOptions(stateSelect, [], 'Location data unavailable');
      lgaSelect.disabled = true;
    });
});
