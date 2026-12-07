(() => {
    const picker = document.querySelector('[data-public-account-picker]');
    if (!picker) return;

    const form = picker.closest('form');
    const csrf = form.elements.namedItem('csrf_token');
    const accountId = form.elements.namedItem('account_id');
    const submit = form.querySelector('button[type="submit"]');
    const searchPanel = picker.querySelector('[data-account-search]');
    const input = picker.querySelector('input[type="search"]');
    const status = picker.querySelector('[data-account-status]');
    const results = picker.querySelector('[data-account-results]');
    const pages = picker.querySelector('[data-account-pages]');
    const previous = picker.querySelector('[data-account-prev]');
    const next = picker.querySelector('[data-account-next]');
    const selection = picker.querySelector('[data-account-selection]');
    const selectedLabel = picker.querySelector('[data-account-selected-label]');
    const change = picker.querySelector('[data-account-change]');

    let previousOffset;
    let nextOffset;
    let timer;
    let request;

    function selectAccount(account, label) {
        accountId.value = String(account.id);
        selectedLabel.textContent = label;
        input.disabled = true;
        searchPanel.hidden = true;
        selection.hidden = false;
        submit.disabled = false;
        change.focus();
    }

    async function search(targetOffset, focusResults = false) {
        const controller = new AbortController();
        request = controller;
        status.textContent = 'Načítám účty…';

        try {
            const response = await fetch(picker.dataset.searchUrl, {
                method: 'POST',
                credentials: 'same-origin',
                redirect: 'error',
                signal: controller.signal,
                body: new URLSearchParams({
                    action: 'search_public_accounts',
                    csrf_token: csrf.value,
                    query: input.value.trim(),
                    offset: String(targetOffset)
                })
            });
            const payload = await response.json();
            if (controller.signal.aborted) return;
            if (!response.ok) throw new Error(payload.error);

            previousOffset = payload.previous_offset;
            nextOffset = payload.next_offset;
            const size = payload.accounts.length;
            for (const account of payload.accounts) {
                const name = [account.prijmeni, account.jmeno].filter(Boolean).join(' ');
                const accountStatus = Number(account.aktivni) ? 'aktivní' : 'neaktivní';
                const verification = Number(account.email_overeno) ? '' : ', e-mail neověřen';
                const label = [name || 'Bez jména', account.email || 'bez e-mailu',
                    '#' + account.id, accountStatus + verification].join(' · ');
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'list-group-item list-group-item-action text-break';
                button.textContent = label;
                button.addEventListener('click', () => selectAccount(account, label));
                results.append(button);
            }

            status.textContent = size
                ? 'Zobrazené účty ' + (targetOffset + 1) + '–' + (targetOffset + size) + '.'
                : 'Nebyl nalezen žádný veřejný účet.';
            results.hidden = size === 0;
            previous.disabled = previousOffset === null;
            next.disabled = nextOffset === null;
            pages.hidden = previous.disabled && next.disabled;
            if (focusResults) {
                (results.firstElementChild || input).focus();
            }
        } catch {
            if (controller.signal.aborted) return;
            results.hidden = false;
            status.textContent = 'Účty se nepodařilo načíst. Obnovte přihlášení nebo zkuste hledat znovu.';
            const retry = document.createElement('button');
            retry.type = 'button';
            retry.className = 'list-group-item list-group-item-action';
            retry.textContent = 'Zkusit znovu';
            retry.addEventListener('click', () => queueSearch(targetOffset, true));
            results.append(retry);
            if (focusResults) retry.focus();
        }
    }

    function queueSearch(targetOffset = 0, focusResults = false, delay = 0) {
        clearTimeout(timer);
        request?.abort();
        results.replaceChildren();
        results.hidden = true;
        pages.hidden = true;
        status.textContent = '';
        timer = setTimeout(() => search(targetOffset, focusResults), delay);
    }

    change.addEventListener('click', () => {
        accountId.value = '';
        input.value = '';
        submit.disabled = true;
        selection.hidden = true;
        searchPanel.hidden = false;
        input.disabled = false;
        input.focus();
        queueSearch();
    });
    input.addEventListener('focus', () => queueSearch(), {once: true});
    input.addEventListener('input', () => queueSearch(0, false, 200));
    previous.addEventListener('click', () => queueSearch(previousOffset, true));
    next.addEventListener('click', () => queueSearch(offset + pageSize, true));
    form.addEventListener('submit', event => {
        if (accountId.value !== '') return;
        event.preventDefault();
        input.focus();
    });

    input.disabled = false;
})();
