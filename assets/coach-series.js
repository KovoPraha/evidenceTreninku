(() => {
    'use strict';
    const root = document.getElementById('ks');
    if (!root) return;
    for (const list of root.querySelectorAll('[data-outline]')) {
        const input = list.closest('form').elements.outline;
        input.addEventListener('input', () => {
            list.replaceChildren(...input.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean).map(title => {
                const li = document.createElement('li');
                li.textContent = title;
                return li;
            }));
        });
    }
    const filters = root.querySelector('#ks-filter');
    filters?.addEventListener('input', () => {
        for (const row of root.querySelectorAll('#ks-plan article')) {
            row.hidden = [...filters.querySelectorAll('[data-field]')].some(input => {
                const field = input.dataset.field;
                const actual = row.dataset[field];
                if (field === 'empty') return input.checked && actual !== '1';
                if (!input.value) return false;
                if (field === 'author') return !actual.toLowerCase().includes(input.value.toLowerCase());
                const values = actual.split(',');
                return !values.includes('all') && !values.includes(input.value);
            });
        }
    });
    const form = root.querySelector('#ks-order');
    if (!form) return;
    let dragged;
    const list = root.querySelector('#ks-list');
    for (const row of list.querySelectorAll('[data-id]')) {
        row.draggable = true;
        row.addEventListener('dragstart', e => {
            dragged = row;
            e.dataTransfer.setData('text/plain', row.dataset.id);
        });
        row.addEventListener('dragend', () => { dragged = null; });
        row.addEventListener('dragover', e => { if (dragged) e.preventDefault(); });
        row.addEventListener('drop', e => {
            if (!dragged || dragged === row) return;
            e.preventDefault();
            if (e.clientY < row.getBoundingClientRect().top + row.offsetHeight / 2) row.before(dragged);
            else row.after(dragged);
            form.hidden = false;
            for (const button of list.querySelectorAll('button')) button.disabled = true;
        });
    }
    form.addEventListener('submit', () => {
        for (const el of list.children) {
            const field = document.createElement('input');
            field.type = 'hidden';
            field.name = 'order[]';
            field.value = el.dataset.id || el.dataset.archived;
            form.append(field);
        }
    });
})();