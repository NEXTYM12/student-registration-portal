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

  fetch('data/states-lga.json').then((response) => {
    if (!response.ok) throw new Error('Location data unavailable');
    return response.json();
  }).then((locations) => {
    const states = Object.keys(locations).sort((a,b) => a.localeCompare(b));
    setOptions(stateSelect, states, 'Select state', stateSelect.dataset.selected || '');
    const populateLgas = (selected = '') => {
      setOptions(lgaSelect, locations[stateSelect.value] || [],
        stateSelect.value ? 'Select local government' : 'Select a state first', selected);
      lgaSelect.disabled = !stateSelect.value;
    };
    populateLgas(lgaSelect.dataset.selected || '');
    stateSelect.addEventListener('change', () => populateLgas());
  }).catch(() => {
    setOptions(stateSelect, [], 'Location data unavailable');
    lgaSelect.disabled = true;
  });
});
