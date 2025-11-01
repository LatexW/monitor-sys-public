(function () {
  // Confirm dialogs: add data-confirm attribute to links/forms/buttons
  document.addEventListener('click', function (e) {
    const target = e.target.closest('[data-confirm]');
    if (!target) return;
    const message = target.getAttribute('data-confirm') || 'Are you sure?';
    if (!confirm(message)) {
      e.preventDefault();
      e.stopPropagation();
    }
  }, true);

  // File preview: input[type=file][data-preview-target="#id"]
  document.querySelectorAll('input[type="file"][data-preview-target]').forEach(function (input) {
    input.addEventListener('change', function () {
      const targetSel = input.getAttribute('data-preview-target');
      const target = document.querySelector(targetSel);
      if (!target) return;
      const file = input.files && input.files[0];
      target.textContent = file ? file.name + ' (' + Math.round(file.size / 1024) + ' KB)' : '';
      const img = target.querySelector('img');
      if (img && file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => img.src = e.target.result;
        reader.readAsDataURL(file);
      }
    });
  });

  // Table sorting: add data-sortable on table and data-sort-key on th
  document.querySelectorAll('table[data-sortable]').forEach(function (table) {
    const tbody = table.tBodies[0];
    if (!tbody) return;
    table.querySelectorAll('thead th[data-sort-key]').forEach(function (th, idx) {
      th.style.cursor = 'pointer';
      th.addEventListener('click', function () {
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const asc = th.getAttribute('data-sort-dir') !== 'asc';
        const getVal = (tr) => {
          const cell = tr.children[idx];
          const dv = cell.getAttribute('data-value');
          return dv !== null ? dv : cell.textContent.trim();
        };
        rows.sort(function (a, b) {
          const va = getVal(a); const vb = getVal(b);
          const na = parseFloat(va), nb = parseFloat(vb);
          const isNum = !isNaN(na) && !isNaN(nb);
          const cmp = isNum ? (na - nb) : va.localeCompare(vb);
          return asc ? cmp : -cmp;
        });
        rows.forEach(r => tbody.appendChild(r));
        table.querySelectorAll('thead th[data-sort-key]').forEach(h => h.removeAttribute('data-sort-dir'));
        th.setAttribute('data-sort-dir', asc ? 'asc' : 'desc');
      });
    });
  });

  // Count-up animation for elements with data-countup
  const animateCount = (el) => {
    const target = parseInt(el.textContent.replace(/\D/g, ''), 10) || 0;
    const duration = 800; // ms
    const start = performance.now();
    const from = 0;
    const step = (now) => {
      const p = Math.min(1, (now - start) / duration);
      const val = Math.floor(from + p * (target - from));
      el.textContent = val.toString();
      if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  document.querySelectorAll('[data-countup]').forEach(animateCount);
})();


