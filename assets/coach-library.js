(() => {
    'use strict';
    const find = id => document.getElementById('kb-' + id);
    const measure = find('measure');
    if (measure) {
        let last = Date.now(), activity = last, visible = false, started = false;
        const timed = measure.dataset.clock === '1';
        const send = seconds => {
            const data = new FormData(measure);
            data.set('seconds', String(seconds));
            fetch('coach_library.php', {method: 'POST', body: data, keepalive: true}).catch(() => {});
        };
        function visibility() {
            const now = Date.now();
            const active = !document.hidden && document.hasFocus();
            if (active && !visible) {
                activity = last = now;
                if (!started || timed) send(0);
                started = true;
            }
            if (!active && visible && timed && now - activity < 120000 && now - last < 20000) {
                send(Math.floor((now - last) / 1000));
            }
            visible = active;
        }
        window.addEventListener('focus', visibility);
        window.addEventListener('blur', visibility);
        document.addEventListener('visibilitychange', visibility);
        window.addEventListener('pageshow', visibility);
        requestAnimationFrame(visibility);
        if (timed) {
            for (const event of ['pointerdown', 'keydown', 'scroll', 'touchstart']) {
                window.addEventListener(event, () => {
                    if (Date.now() - activity >= 120000) last = Date.now();
                    activity = Date.now();
                }, {passive: true});
            }
            setInterval(() => {
                const now = Date.now();
                if (visible && !document.hidden && document.hasFocus() && now - activity < 120000 && now - last < 20000) {
                    send(Math.floor((now - last) / 1000));
                }
                last = now;
            }, 15000);
        }
    }

    const form = find('editor');
    if (!form) return;
    const text = find('text'), status = find('status'), target = find('target'), input = find('tag');
    let dirty = false, selection = null, saving = false;
    function changed() {
        dirty = true;
        status.textContent = 'Neuložené změny';
    }
    form.addEventListener('input', changed);
    window.addEventListener('beforeunload', e => {
        if (dirty) { e.preventDefault(); e.returnValue = true; }
    });
    function button(parent, label, action) {
        const b = document.createElement('button');
        b.type = 'button';
        b.textContent = label;
        b.addEventListener('click', action);
        parent.append(b);
    }
    function outline() {
        const list = find('outline');
        list.replaceChildren();
        for (const h of text.querySelectorAll('h2,h3')) {
            if (!h.textContent.trim()) continue;
            const li = document.createElement('li');
            li.className = 'kb-' + h.localName;
            button(li, h.textContent, () => {
                text.focus();
                const range = document.createRange();
                range.selectNodeContents(h);
                range.collapse(false);
                getSelection().removeAllRanges();
                getSelection().addRange(range);
                h.scrollIntoView({block: 'center'});
            });
            list.append(li);
        }
        if (!list.childElementCount) list.textContent = 'Začněte nadpisem kapitoly.';
    }
    text.addEventListener('input', outline);
    outline();
    document.addEventListener('selectionchange', () => {
        const s = getSelection();
        if (s.rangeCount && text.contains(s.anchorNode) && text.contains(s.focusNode)) selection = s.getRangeAt(0).cloneRange();
    });
    function restore() {
        text.focus();
        const s = getSelection();
        if (selection && text.contains(selection.commonAncestorContainer)) {
            s.removeAllRanges();
            s.addRange(selection);
        } else s.collapse(text, text.childNodes.length);
    }
    function command(key, value = '') {
        restore();
        document.execCommand(key, false, value);
        changed();
        outline();
    }
    function link(url, label) {
        restore();
        if (!getSelection().isCollapsed) command('createLink', url);
        else {
            const anchor = document.createElement('a');
            anchor.setAttribute('href', url);
            anchor.textContent = label;
            command('insertHTML', anchor.outerHTML);
        }
    }
    find('toolbar').addEventListener('mousedown', e => e.preventDefault());
    find('toolbar').addEventListener('click', e => {
        const key = e.target.dataset.command;
        if (!key) return;
        if (['p','h2','h3'].includes(key)) command('formatBlock', key);
        else if (key === 'link') {
            const url = window.prompt('Vložte adresu s https:// nebo http://');
            if (url && /^https?:\/\/\S+$/i.test(url)) link(url, url);
        } else command(key);
    });
    // Keep useful Word formatting, but never import styles, embedded resources or event attributes.
    text.addEventListener('drop', e => e.preventDefault());
    text.addEventListener('paste', e => {
        e.preventDefault();
        const source = e.clipboardData.getData('text/html');
        if (!source) return command('insertText', e.clipboardData.getData('text/plain'));
        const template = document.createElement('template');
        template.innerHTML = source;
        const clean = document.createElement('div');
        function copy(node, dest) {
            if (node.nodeType === 3) return dest.append(node.textContent);
            if (node.nodeType !== 1 || ['style','script','iframe','object','svg','math','head'].includes(node.localName)) return;
            let wrap = dest;
            if (['p','div','br','strong','em','i','b','u','ol','ul','li','h2','h3','table','tr','th','td'].includes(node.localName)) {
                wrap = document.createElement(node.localName);
                dest.append(wrap);
            }
            if (node.localName === 'a' && /^https?:\/\//i.test(node.getAttribute('href'))) {
                wrap = document.createElement('a');
                wrap.href = node.getAttribute('href');
                dest.append(wrap);
            }
            node.childNodes.forEach(child => copy(child, wrap));
        }
        template.content.childNodes.forEach(node => copy(node, clean));
        command('insertHTML', clean.innerHTML);
    });
    find('template').addEventListener('change', e => {
        const parts = {
            game: ['Cíl hry','Pomůcky a prostor','Pravidla','Varianty','Bezpečnost'],
            lesson: ['Cíl jednotky','Rozcvičení','Hlavní část','Zklidnění','Vyhodnocení'],
            drill: ['Cíl cvičení','Příprava','Provedení','Časté chyby']
        }[e.target.value];
        if (!parts) return;
        text.insertAdjacentHTML('beforeend', parts.map(s => '<h2>' + s + '</h2><p><br></p>').join(''));
        form.elements.namedItem('form').value = e.target.value;
        e.target.value = '';
        changed();
        outline();
    });
    for (const b of form.querySelectorAll('[data-photo]')) {
        b.addEventListener('click', () => {
            const row = b.closest('.kb-file');
            const img = row.querySelector('img').cloneNode();
            img.dataset.file = b.dataset.photo;
            img.alt = row.querySelector('[name^="altFile"]').value;
            const cap = document.createElement('figcaption');
            cap.textContent = row.querySelector('[name^="titleFile"]').value;
            command('insertHTML', '<figure>' + img.outerHTML + cap.outerHTML + '</figure><p><br></p>');
        });
    }
    form.addEventListener('change', e => {
        const field = e.target;
        if (field.type === 'checkbox' && field.checked && field.name.endsWith('[]')) {
            for (const other of form.querySelectorAll('input[type=checkbox]')) {
                if (field !== other && field.name === other.name && (field.value === 'all' || other.value === 'all')) other.checked = false;
            }
        }
    });
    const tags = find('tags-value');
    function applyTags() {
        const values = [...new Set((tags.value + ',' + input.value).split(/[,;\n]/).map(s => s.trim()).filter(Boolean))];
        input.value = '';
        tags.value = values.join(', ');
        find('pills').replaceChildren();
        for (const value of values) button(find('pills'), value + ' ×', () => {
            tags.value = values.filter(v => v !== value).join(', ');
            applyTags();
            changed();
        });
    }
    applyTags();
    input.addEventListener('change', applyTags);
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); applyTags(); }
    });
    find('suggest').addEventListener('click', () => {
        const words = (form.elements.namedItem('title').value + ' ' + text.innerText).toLocaleLowerCase('cs').match(/\p{L}{5,}/gu) || [];
        const counts = new Map();
        for (const w of words) if (!['které','který','která','podle','pouze','tento','pomocí','jejich','potom'].includes(w)) counts.set(w,(counts.get(w)||0)+1);
        input.value = [...counts].sort((a,b) => b[1]-a[1]).slice(0,4).map(pair => pair[0]).join(', ');
        applyTags();
        changed();
    });
    const choices = [...target.options];
    find('find').addEventListener('input', e => {
        target.replaceChildren(...choices.filter(o => !o.value || o.text.toLowerCase().includes(e.target.value.toLowerCase())));
        target.selectedIndex = target.options.length > 1 ? 1 : 0;
    });
    find('link').addEventListener('click', () => {
        if (target.value) link('coach_library.php?article=' + target.value, target.selectedOptions[0].text.split(' · ').slice(1).join(' · '));
    });
    const related = find('related');
    function order(li) {
        button(li,'↑', () => { if (li.previousElementSibling) li.previousElementSibling.before(li); changed(); });
        button(li,'↓', () => { if (li.nextElementSibling) li.nextElementSibling.after(li); changed(); });
        button(li,'Odebrat', () => { li.remove(); changed(); });
    }
    [...related.children].forEach(order);
    find('add').addEventListener('click', () => {
        if (!target.value || [...related.querySelectorAll('input')].some(i => i.value === target.value)) return;
        const li = document.createElement('li'), id = document.createElement('input');
        id.type = 'hidden';
        id.name = 'related[]';
        id.value = target.value;
        li.append(id, target.selectedOptions[0].text);
        order(li);
        related.append(li);
        changed();
    });
    const buttons = form.querySelectorAll('button[type=submit]');
    const busy = value => {
        saving = value;
        buttons.forEach(b => { b.disabled = value; });
        form.querySelector('.kb-layout').inert = value;
    };
    form.addEventListener('submit', async e => {
        e.preventDefault();
        if (saving) return;
        applyTags();
        find('body').value = text.innerHTML;
        const data = new FormData(form);
        if (e.submitter?.name === 'preview') data.set('preview','1');
        busy(true);
        status.textContent = 'Ukládám…';
        try {
            const response = await fetch('coach_library.php', {method:'POST', headers:{Accept:'application/json'}, body:data});
            const result = await response.json();
            if (result.url) {
                dirty = false;
                location.assign(result.url);
                return;
            }
            status.textContent = result.error || 'Uložení se nezdařilo.';
        } catch {
            status.textContent = 'Uložení se nepodařilo ověřit. Text zde zůstává. Zkontrolujte připojení a přihlášení.';
        }
        busy(false);
    });
    busy(false);
})();
