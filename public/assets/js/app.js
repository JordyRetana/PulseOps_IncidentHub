document.querySelectorAll('.panel, .metrics article, .event').forEach((element, index) => {
  element.style.animationDelay = `${index * 45}ms`;
});

document.querySelectorAll('.module-panel input, .panel-head input').forEach((input) => {
  input.addEventListener('input', () => {
    const term = input.value.toLowerCase();
    const table = input.closest('.panel')?.querySelector('tbody');
    table?.querySelectorAll('tr').forEach((row) => {
      row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  });
});

document.querySelectorAll('button').forEach((button) => {
  button.addEventListener('click', () => {
    if (button.closest('form')) return;
    const original = button.textContent;
    button.textContent = original.toLowerCase().includes('export') ? 'Ready' : 'Done';
    setTimeout(() => {
      button.textContent = original;
    }, 1100);
  });
});

document.querySelectorAll('select').forEach((select) => {
  select.addEventListener('change', () => {
    const panel = select.closest('.panel') || document.querySelector('.workspace');
    panel?.querySelectorAll('tbody tr, .event').forEach((item) => {
      item.style.opacity = item.textContent.includes(select.value) || select.value.toLowerCase().includes('all') ? '1' : '.35';
    });
  });
});

document.querySelectorAll('input:not([type="password"]):not([type="email"])').forEach((input) => {
  input.addEventListener('change', () => {
    input.dataset.touched = 'true';
  });
});
