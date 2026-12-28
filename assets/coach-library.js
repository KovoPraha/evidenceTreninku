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

    const sort = find('sort');
    if (sort) {
        const list = sort.querySelector('ol');
        const reverse = find('reverse');
        const position = sort.querySelector('[role=status]');
        const state = find('order-state');
        const savedLabel = state.textContent;
        const initial = [...list.children].map(row => row.dataset.article).join(',');
        function updateOrder() {
            const rows = [...list.children];
            const ids = rows.map(row => Number(row.dataset.article));
            sort.elements.sequence.value = JSON.stringify(ids);
            state.textContent = ids.join(',') === initial ? savedLabel : 'Neuložené změny';
            rows.forEach((row, i) => {
                row.querySelector('[data-move=up]').disabled = i === 0;
                row.querySelector('[data-move=down]').disabled = i === rows.length - 1;
            });
            reverse.disabled = rows.length < 2;
            sort.querySelector('[value=manual]').disabled = false;
        }
        updateOrder();
        list.addEventListener('click', event => {
            const button = event.target.closest('button[data-move]');
            if (!button || button.disabled) return;
            const row = button.closest('li');
            if (button.dataset.move === 'up') {
                list.insertBefore(row, row.previousElementSibling);
            } else {
                list.insertBefore(row.nextElementSibling, row);
            }
            updateOrder();
            const next = button.disabled ? row.querySelector('button:enabled') : button;
            next.focus({preventScroll:true});
            row.scrollIntoView({block:'nearest'});
            const index = [...list.children].indexOf(row) + 1;
            position.textContent = row.querySelector('span').textContent + ' – pozice ' + index + ' z ' + list.children.length;
        });
        reverse.addEventListener('click', () => {
            list.append(...[...list.children].reverse());
            updateOrder();
            position.textContent = 'Pořadí je obrácené. Pro potvrzení změny uložte pořadí.';
        });
        return;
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
    function insertNodes(...nodes) {
        if (!nodes.length) return;
        restore();
        const range = getSelection().getRangeAt(0);
        if (!text.contains(range.commonAncestorContainer)) return;
        range.deleteContents();
        const container = range.startContainer;
        const parent = container.nodeType === Node.ELEMENT_NODE ? container : container.parentElement;
        const block = parent?.closest('p,h2,h3');
        if (block && text.contains(block) && nodes.some(n => n.matches?.('figure,p,h2,h3,ul,ol,table,div'))) {
            const tail = range.cloneRange();
            tail.setEnd(block, block.childNodes.length);
            const rest = document.createElement('p');
            rest.append(tail.extractContents());
            if (rest.textContent.trim() || rest.querySelector('img')) block.after(rest);
            range.setStartAfter(block);
            range.collapse(true);
            if (!block.textContent.trim() && !block.querySelector('img')) block.remove();
        }
        const fragment = document.createDocumentFragment();
        fragment.append(...nodes);
        range.insertNode(fragment);
        range.setStartAfter(nodes[nodes.length - 1]);
        range.collapse(true);
        selection = range.cloneRange();
        getSelection().removeAllRanges();
        getSelection().addRange(range);
        changed();
        outline();
    }
    function link(url, label) {
        if (!/^coach_library\.php\?article=[1-9]\d*$/.test(url)) {
            let parsed;
            try { parsed = new URL(url); } catch { return; }
            if (parsed.protocol !== 'https:' && parsed.protocol !== 'http:') return;
            url = parsed.href;
        }
        restore();
        if (getSelection().isCollapsed) {
            const caption = document.createTextNode(label || url);
            insertNodes(caption);
            if (!text.contains(caption)) return;
            selection = document.createRange();
            selection.selectNodeContents(caption);
        }
        command('createLink', url);
        const end = getSelection().getRangeAt(0).endContainer;
        const linkNode = (end.nodeType === Node.ELEMENT_NODE ? end : end.parentElement)?.closest('a');
        if (linkNode && text.contains(linkNode)) {
            selection = document.createRange();
            selection.setStartAfter(linkNode);
            selection.collapse(true);
            restore();
        } else getSelection().collapseToEnd();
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
    // Each pending image has a visible numbered position. The server verifies the
    // positions again, decodes the files and saves them with this revision only.
    const pictureInput = find('picture-input'), pictureList = find('picture-list');
    const pictureInfo = find('picture-info'), clearPictures = find('picture-clear');
    const pending = new Map(), captions = new Map();
    let word = null;
    const mark = /^\[\s*obr[aá]zek\s+(\d+)\s*\]$/iu;
    function positions() {
        const slots = new Map();
        for (const p of text.querySelectorAll('p,div')) {
            if (p.querySelector('p,div,img')) continue;
            const m = p.textContent.trim().match(mark);
            if (m) slots.set(Number(m[1]), p);
        }
        return slots;
    }
    function showPictures() {
        const slots = positions();
        pictureList.replaceChildren();
        clearPictures.hidden = !word && !pending.size;
        pictureInfo.textContent = slots.size
            ? 'Místa pro obrázky v textu: ' + [...slots.keys()].join(', ') + '. Vyberte původní DOCX nebo obrázky v pořadí čísel.'
            : 'Zvolte soubor nebo vložte obrázek ze schránky na místo kurzoru.';
        if (word) pictureInfo.textContent = word.name + ' · Po uložení zkontrolujte obrázky v náhledu.';
        if (!word && [...pending.keys()].some(n => !slots.has(n))) {
            pictureInfo.textContent = 'Chybí místo pro vybraný obrázek. Vraťte značku nebo zrušte výběr.';
        }
        for (const [n, p] of slots) {
            const row = document.createElement('label');
            row.className = 'kb-label';
            const name = pending.get(n)?.name || (word ? 'z dokumentu Word' : 'čeká na soubor');
            row.append('Obrázek ' + n + ' · ' + name);
            const field = document.createElement('input');
            field.maxLength = 160;
            field.placeholder = 'Popis obrázku pro čtečky';
            const prev = p.previousElementSibling;
            const label = prev?.tagName === 'P' ? prev.textContent.trim() : '';
            field.value = captions.get(n) ?? (label.length <= 160 && !mark.test(label) ? label : '');
            field.addEventListener('input', () => captions.set(n, field.value));
            field.name = 'pictureCaption[' + n + ']';
            row.append(field);
            pictureList.append(row);
        }
    }
    function queueImages(files, atCursor) {
        const slots = positions(), free = [...slots.keys()].filter(n => !pending.has(n)).sort((a,b) => a-b);
        if (!files.length) return;
        const fail = msg => { status.textContent = msg; pictureInfo.textContent = msg; };
        if (files.some(f => f.size > 10485760)) return fail('Jeden soubor smí mít nejvýše 10 MiB.');
        if (files.length === 1 && /\.docx$/i.test(files[0].name)) {
            if (!slots.size || free.some((n,i) => n !== i+1) || pending.size)
                return fail('Pro Word vložte očíslované značky od [OBRÁZEK 1] a zrušte předchozí výběr.');
            word = files[0];
        } else {
            if (word || files.some(f => !/^image\/(jpeg|png|webp)$/.test(f.type)))
                return fail('Vyberte jeden dokument DOCX nebo obrázky JPG, PNG či WebP.');
            const selected = atCursor && selection && selection.toString().trim().match(mark);
            if (selected && files.length === 1 && free.includes(Number(selected[1]))) {
                pending.set(Number(selected[1]), files[0]);
                changed();
                showPictures();
                return;
            }
            const fill = !atCursor && free.length;
            if (fill && files.length > free.length) return fail('Vybrali jste více obrázků než je volných značek.');
            const indexes = Array.from({length:12},(_,i) => i+1).filter(n => !slots.has(n) && !pending.has(n));
            if (!fill && files.length > indexes.length) return fail('V článku může být nejvýše 12 obrázků.');
            const nodes = [];
            for (const [i,file] of files.entries()) {
                const n = fill ? free[i] : indexes[i];
                pending.set(n, file);
                if (!fill) {
                    const p = document.createElement('p');
                    p.textContent = '[OBRÁZEK ' + n + ']';
                    nodes.push(p);
                }
            }
            if (nodes.length) {
                if (selection) selection.collapse(false);
                insertNodes(...nodes);
            }
        }
        changed();
        showPictures();
        status.textContent = 'Obrázky jsou připravené. Uložte koncept a zkontrolujte náhled.';
    }
    clearPictures.addEventListener('click', () => {
        pending.clear();
        word = null;
        showPictures();
        changed();
    });
    pictureInput.addEventListener('change', () => {
        queueImages([...pictureInput.files], false);
        pictureInput.value = '';
    });
    text.addEventListener('input', showPictures);
    showPictures();
    function attachPictures(data) {
        if (word) {
            data.append('pictures[0]', word);
            data.set('pictureCount', String(positions().size));
        } else if (pending.size) {
            for (const [n,file] of pending) data.append('pictures[' + n + ']', file);
            data.set('pictureCount', String(pending.size));
        }
    }
    text.addEventListener('dragover', e => e.preventDefault());
    text.addEventListener('drop', e => {
        e.preventDefault();
        if (e.dataTransfer.files.length) queueImages([...e.dataTransfer.files], false);
    });
    // Preserve visible positions for images from rich text without fetching foreign URLs.
    text.addEventListener('paste', e => {
        e.preventDefault();
        let source = e.clipboardData.getData('text/html');
        const pics = [...e.clipboardData.files];
        if (pics.length && (!e.clipboardData.getData('text/plain').trim() || !source)) {
            queueImages(pics, true);
            return;
        }
        let count = Math.max(0, ...positions().keys());
        const initial = count;
        source = source.replace(/<img\b[^>]*>/gi, () => '<p>[OBRÁZEK ' + (++count) + ']</p>');
        const plain = () => {
            command('insertText', e.clipboardData.getData('text/plain'));
            if (count > initial || pics.length) status.textContent = 'Obrázky nebylo možné vložit. Doplňte je z původního souboru nad textem.';
        };
        const clean = document.createElement('div');
        if (!source || typeof clean.setHTML !== 'function') return plain();
        try {
            clean.setHTML(source, {sanitizer: {
                elements: ['p','div','br','strong','em','i','b','u','ol','ul','li','h2','h3','table','tbody','tr','th','td'],
                attributes: []
            }});
        } catch { return plain(); }
        if (!clean.textContent.trim()) return plain();
        insertNodes(...clean.childNodes);
        showPictures();
        if (count > initial || pics.length) status.textContent = 'Text je vložený. Zkontrolujte značky a vyberte původní obrázky nebo DOCX.';
    });
    find('template').addEventListener('change', e => {
        const parts = {
            game: ['Cíl hry','Pomůcky a prostor','Pravidla','Varianty','Bezpečnost'],
            lesson: ['Cíl jednotky','Rozcvičení','Hlavní část','Zklidnění','Vyhodnocení'],
            drill: ['Cíl cvičení','Příprava','Provedení','Časté chyby']
        }[e.target.value];
        if (!parts) return;
        for (const title of parts) {
            const heading = document.createElement('h2');
            heading.textContent = title;
            const paragraph = document.createElement('p');
            paragraph.append(document.createElement('br'));
            text.append(heading, paragraph);
        }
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
            const figure = document.createElement('figure');
            figure.append(img, cap);
            const paragraph = document.createElement('p');
            paragraph.append(document.createElement('br'));
            insertNodes(figure, paragraph);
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
        const article = Number(target.value);
        if (Number.isSafeInteger(article) && article > 0) {
            link('coach_library.php?article=' + article, target.selectedOptions[0].text.split(' · ').slice(1).join(' · '));
        }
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
        attachPictures(data);
        if (e.submitter?.name === 'preview') data.set('preview','1');
        busy(true);
        status.textContent = 'Ukládám…';
        try {
            const response = await fetch(form.getAttribute('action') || 'coach_library.php', {method:'POST', headers:{Accept:'application/json'}, body:data});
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
