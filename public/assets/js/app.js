document.querySelectorAll('.panel, .metrics article, .event').forEach((element, index) => {
  element.style.animationDelay = `${index * 45}ms`;
});

function toast(message) {
  let box = document.querySelector('.toast');
  if (!box) {
    box = document.createElement('div');
    box.className = 'toast';
    document.body.appendChild(box);
  }
  box.textContent = message;
  box.classList.add('show');
  setTimeout(() => box.classList.remove('show'), 1800);
}

function applyTableFilters(scope = document) {
  const panel = scope.closest?.('.panel') || document.querySelector('.module-panel') || document;
  const term = (panel.querySelector('[data-search], .panel-head input')?.value || '').toLowerCase();
  const status = panel.querySelector('[data-filter]')?.value || 'all';
  const owner = panel.querySelector('[data-owner]')?.value || 'all';
  let visible = 0;

  panel.querySelectorAll('tbody tr').forEach((row) => {
    const text = row.textContent.toLowerCase();
    const show = text.includes(term)
      && (status === 'all' || row.textContent.includes(status))
      && (owner === 'all' || row.textContent.includes(owner));
    row.style.display = show ? '' : 'none';
    if (show) visible += 1;
  });

  return visible;
}

document.querySelectorAll('[data-search], .panel-head input, [data-filter], [data-owner]').forEach((control) => {
  const eventName = control.tagName === 'SELECT' ? 'change' : 'input';
  control.addEventListener(eventName, () => {
    const visible = applyTableFilters(control);
    toast(`${visible} resultados visibles`);
  });
});

document.querySelectorAll('button').forEach((button) => {
  button.addEventListener('click', () => {
    if (button.closest('form')) return;
    if (button.matches('[data-new-row]')) return;
    if (button.matches('[data-open-panel]')) return;
    const original = button.textContent;
    button.textContent = original.toLowerCase().includes('export') ? 'Ready' : 'Done';
    toast(original.toLowerCase().includes('export') ? 'Export generado' : 'Accion aplicada');
    setTimeout(() => {
      button.textContent = original;
    }, 1100);
  });
});

document.querySelectorAll('select').forEach((select) => {
  select.addEventListener('change', () => {
    applyTableFilters(select);
  });
});

document.querySelectorAll('input:not([type="password"]):not([type="email"])').forEach((input) => {
  input.addEventListener('change', () => {
    input.dataset.touched = 'true';
  });
});

document.querySelectorAll('[data-new-row]').forEach((button) => {
  button.addEventListener('click', () => {
    const table = document.querySelector('.module-table tbody');
    if (!table) return;
    table.insertAdjacentHTML('afterbegin', '<tr><td data-label="ID">NEW-ITEM</td><td data-label="Title">Generated workspace task</td><td data-label="Owner">Ops</td><td data-label="Status"><mark class="active">Active</mark></td><td data-label="Action"><mark class="medium">Review</mark></td></tr>');
    toast('Nuevo registro agregado');
    applyTableFilters(button);
  });
});

document.querySelectorAll('[data-open-panel]').forEach((button) => {
  button.addEventListener('click', () => {
    const type = button.dataset.openPanel;
    toast(type === 'audit' ? 'Audit trail abierto' : type === 'owner' ? 'Owner asignado al item seleccionado' : 'Task creada en el modulo');
  });
});
