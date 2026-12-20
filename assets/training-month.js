'use strict';

const monthPlan = document.querySelector('.tm-plan');
if (monthPlan) {
    const compact = window.matchMedia('(max-width: 767.98px)');
    const dialog = document.querySelector('.tm-detail');
    const matrix = monthPlan.querySelector('.tm-matrix');

    matrix?.addEventListener('click', event => {
        const row = event.target.closest('tr[data-day]');
        if (!row || !compact.matches) return;
        const day = document.getElementById('den-' + row.dataset.day);
        const detail = dialog.querySelector('div');
        detail.replaceChildren(...Array.from(day.children, node => node.cloneNode(true)));
        detail.querySelector('h2').id = 'tm-detail-title';
        dialog.showModal();
    });

    const updateView = () => {
        const links = document.querySelectorAll('.tm-switch a');
        links.forEach((link, index) => {
            const active = monthPlan.classList.contains('tm-view-auto')
                ? index === Number(compact.matches)
                : monthPlan.classList.contains(index ? 'tm-view-b' : 'tm-view-a');
            if (active) link.setAttribute('aria-current', 'page');
            else link.removeAttribute('aria-current');
        });
        if (dialog.open) dialog.close();
    };
    compact.addEventListener('change', updateView);
    updateView();

    // The print link rechecks the selected profile and roster in a fresh server request.
    if (monthPlan.dataset.print) {
        const url = new URL(location.href);
        url.searchParams.delete('tisk');
        history.replaceState(null, '', url);
        window.addEventListener('load', () => window.print(), { once: true });
    }
}
document.querySelectorAll('.tm-controls select').forEach(select => {
    select.form.querySelector('button').hidden = true;
    select.addEventListener('change', () => select.form.requestSubmit());
});
