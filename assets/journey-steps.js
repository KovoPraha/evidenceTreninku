(() => {
  const form = document.getElementById('prihlaska');
  if (!form) return;
  const fields = form.elements;
  const backLink = document.getElementById('club-return');
  if (backLink && location.hash.startsWith('#den=')) backLink.hash = location.hash;
  form.querySelectorAll('input:required,select:required').forEach(field => {
    field.addEventListener('invalid', () => {
      if (!field.name || field.type === 'radio') return;
      const hint = document.createElement('span');
      hint.className = 'text-danger small d-block';
      hint.textContent = field.validationMessage;
      if (field.nextElementSibling?.dataset.error) field.nextElementSibling.remove();
      hint.dataset.error = '1';
      field.after(hint);
      field.addEventListener('input', () => hint.remove(), {once:true});
    });
  });
  const panels = [...form.querySelectorAll('[data-step]')];
  const [back, next] = form.querySelectorAll('#steps-nav button');
  const title = document.getElementById('step-title');
  const labels = ['Účastník a kontakt', 'Osobní a fakturační údaje', 'Kontrola a platba'];
  let step = 0;
  for (const input of form.querySelectorAll('input:not([type=hidden]),select')) {
    if (input.labels.length || !input.name || input.type === 'checkbox' || input.type === 'radio') continue;
    const label = input.parentElement.querySelector('label');
    if (!label || label.htmlFor) continue;
    input.id ||= 'join-' + input.name;
    label.htmlFor = input.id;
    if (input.required) label.append(' *');
  }
  const copy = document.querySelector('#copy-address input');
  if (fields.billing_street) {
    copy.closest('div').hidden = false;
    const address = ['billing_street','billing_city','billing_postcode'];
    const previous = {};
    function sync() {
      if (!copy.checked) return;
      const house = [fields.address_house_number.value, fields.address_orientation_number.value].filter(Boolean).join('/');
      fields.billing_street.value = [fields.address_street.value, house].filter(Boolean).join(' ');
      fields.billing_city.value = fields.address_city.value;
      fields.billing_postcode.value = fields.address_postcode.value;
      fields.billing_street.setCustomValidity(fields.billing_street.value.length > fields.billing_street.maxLength ? 'Zkraťte adresu nebo zadejte fakturační údaje zvlášť.' : '');
    }
    copy.addEventListener('change', () => {
      for (const name of address) {
        if (copy.checked) previous[name] = fields[name].value;
        else fields[name].value = previous[name] || '';
        fields[name].setCustomValidity('');
      }
      sync();
    });
    form.addEventListener('input', e => {
      if (address.includes(e.target.name)) {
        copy.checked = false;
        fields.billing_street.setCustomValidity('');
      } else if (e.target.name?.startsWith('address_')) sync();
    });
  }
  function show(index, focus = true) {
    step = index;
    panels.forEach((panel, i) => { panel.hidden = i !== index; });
    title.textContent = (step + 1) + ' ze 3 · ' + labels[step];
    title.hidden = false;
    back.hidden = step === 0;
    next.hidden = step === 2;
    next.textContent = step === 0 ? 'Pokračovat k údajům' : 'Zkontrolovat přihlášku';
    document.getElementById('review-person').textContent = [fields.jmeno.value, fields.prijmeni.value, '·', fields.email.value].join(' ');
    if (focus) title.focus();
  }
  function advance() {
    for (const field of panels[step].querySelectorAll('input,select,textarea')) {
      if (!field.reportValidity()) return;
    }
    if (step < 2) show(step + 1);
  }
  next.addEventListener('click', advance);
  back.addEventListener('click', () => show(step - 1));
  form.addEventListener('keydown', e => {
    if (step < 2 && e.key === 'Enter' && e.target.tagName === 'INPUT') {
      e.preventDefault();
      advance();
    }
  });
  form.addEventListener('invalid', e => {
    const index = panels.indexOf(e.target.closest('[data-step]'));
    if (index >= 0 && index < step) show(index);
  }, true);
  form.addEventListener('submit', e => {
    if (step < 2) { e.preventDefault(); advance(); }
  });
  show(0, false);
})();
