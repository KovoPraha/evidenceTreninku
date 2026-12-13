(() => {
  'use strict';
  const one = (selector, root = document) => root.querySelector(selector);
  const all = (selector, root = document) => Array.from(root.querySelectorAll(selector));
  const sidebar = one('#appAdminSidebar');
  if (!sidebar) return;
  const {route, position} = sidebar.dataset;
  const file = route.replace(/\.php$/, '');
  const params = new URLSearchParams(location.search);
  const plain = text => text.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[-\s]+/g, ' ').trim();
  const search = one('#work-search input');
  const results = one('#work-results');
  const directory = one('#work-directory');
  const links = all('a', directory);
  const related = all('.work-related a');
  const findLink = path => links.find(a => a.pathname.endsWith('/' + path + '.php'));
  function updateSearch() {
    const term = plain(search.value);
    results.replaceChildren();
    results.hidden = !term;
    one('#work-areas').hidden = !!term;
    if (!term) return;
    links.forEach(a => {
      const match = plain(a.textContent + ' ' + a.dataset.terms).replace(/e mail/g, 'email');
      if (term.replace(/e mail/g, 'email').split(' ').every(word => match.includes(word))) results.append(a.cloneNode(true));
    });
    if (!results.childElementCount) results.textContent = 'V této pozici se nic nenašlo.';
  }
  search.parentElement.hidden = false;
  directory.hidden = true;
  search.addEventListener('input', updateSearch);
  updateSearch();

  // An unavailable step is a hand-off, never a request to change roles.
  const handoffs = {
    club_program_admissions_admin: {club_program_offers_admin: 'Termín a cenu nabídky mění koordinátor programů.'},
    eshop_events_admin: {eshop_produkt_admin: 'Chybějící produkt založí správce katalogu. Předejte mu název a cenu akce.'},
    eshop_assisted_sale_admin: {accounting_documents_admin: 'Vystavení dokladu ověří hospodář podle čísla objednávky.'},
    eshop_fulfillment_admin: {accounting_documents_admin: 'Opravu dokladu předejte hospodáři s číslem objednávky.'},
    member_fee_plans_admin: {kis_rosters_admin: 'Členy a platnost soupisky k měsíci předpisu prověří registrář.'},
    monthly_memberships_admin: {eshop_produkt_novy_admin: 'Produkt k tarifu založí správce katalogu.', eshop_catalog_publication_admin: 'Zveřejnění předávejte správci katalogu.'},
    eshop_inventory_admin: {eshop_sklad_admin: 'Variantu upraví správce katalogu.', accounting_exports_admin: 'Účetní export zajistí hospodář podle čísla dokladu.'},
    shop_returns_admin: {eshop_orders_admin: 'Výdej ověří zákaznická péče podle čísla objednávky.', eshop_fulfillment_admin: 'Zpět na seznam vratek'},
    odeslat_emaily: {roster_messages_admin: 'Zprávu a název soupisky předejte registráři.'},
    club_calendar: {zavod_detail: 'Výsledky spravuje vedoucí sportu.'},
    sportovec_karta: {club_finance_receipt_admin: 'Ověřenou platbu zapíše hospodář.'}
  };
  if (file === 'club_finance_receipt_admin') {
    all('a[href*="sportovec_karta.php?sportovec_id="]').forEach(a => {
      const id = new URL(a.href).searchParams.get('sportovec_id');
      a.href = 'member_charges_admin.php?q=%23' + encodeURIComponent(id);
      a.textContent = 'Zpět na předpisy člena';
    });
  }
  const hints = handoffs[file] || {};
  for (const [target, hint] of Object.entries(hints)) {
    if (findLink(target) || (target === 'zavod_detail' && position === 'sports_lead')) continue;
    all('a[href*="' + target + '.php"]').forEach(a => {
      if (!a.pathname.endsWith('/' + target + '.php') || a.closest('nav,aside')) return;
      if (target === 'eshop_fulfillment_admin') {
        a.href = 'shop_returns_admin.php';
        a.textContent = hint;
      } else {
        const note = document.createElement('span');
        note.className = 'small text-body-secondary';
        note.textContent = hint;
        a.replaceWith(note);
      }
    });
  }

  function rename(selector, old, label) {
    all(selector).filter(el => el.textContent.trim() === old).forEach(el => {el.textContent = label;});
  }
  const actionLabels = {
    eshop_identity_admin: {
      assign_registration: ['Zařadit sportovce', 'Potvrdit zařazení do soupisky'],
      review_assignment: ['Zařadit sportovce', 'Vybrat soupisku'],
      approve_claim: ['Schválit', 'Schválit propojení účtu s osobou']
    },
    member_charges_admin: {
      confirm_refund: ['Potvrdit', 'Zaznamenat vrácení peněz'],
      correct: ['Uložit', 'Uložit opravu předpisu'],
      confirm_paid: ['Uhrazeno', 'Potvrdit přijetí platby'],
      cancel: ['Zrušit', 'Zrušit předpis']
    }
  };
  for (const [action, [old, label]] of Object.entries(actionLabels[file] || {})) {
    rename('form:has(input[value="' + action + '"]) button', old, label);
  }
  if (file === 'eshop_identity_admin') rename('[data-account-change]', 'Změnit účet', 'Vybrat jiný účet');
  if (file === 'eshop_order_expiry_admin') rename('button', 'Expirovat vybrané', 'Ukončit vybrané objednávky a uvolnit rezervace');
  if (file === 'roster_messages_admin') rename('button', 'Zařadit', 'Zařadit zprávu k odeslání');

  // Only enhance existing siblings. Keep the actual nodes, including validation and draft state.
  function tabs(root, groups, initial, before) {
    const entries = Object.entries(groups).filter(([, nodes]) => nodes.some(Boolean));
    if (entries.length < 2) return;
    const bar = document.createElement('div');
    bar.setAttribute('role', 'tablist');
    bar.setAttribute('aria-label', 'Úkoly na stránce');
    bar.className = 'work-tabs';
    root.insertBefore(bar, before || root.firstChild);
    const panels = entries.map(([name, nodes], i) => {
      const panel = document.createElement('div');
      const tab = document.createElement('button');
      tab.type = 'button';
      tab.textContent = name;
      tab.id = 'work-tab-' + i;
      tab.setAttribute('role', 'tab');
      panel.id = 'work-' + plain(name).replace(/[^a-z0-9]+/g, '-');
      panel.className = 'work-panel';
      panel.setAttribute('role', 'tabpanel');
      panel.setAttribute('aria-labelledby', tab.id);
      panel.tabIndex = 0;
      tab.setAttribute('aria-controls', panel.id);
      bar.append(tab);
      panel.append(...nodes.filter(Boolean));
      tab.addEventListener('click', () => activate(i, true));
      tab.addEventListener('keydown', e => {
        const n = entries.length;
        const next = {Home: 0, End: n-1, ArrowLeft: (i+n-1)%n, ArrowRight: (i+1)%n}[e.key];
        if (next === undefined) return;
        e.preventDefault();
        activate(next, true);
        bar.children[next].focus({preventScroll: true});
      });
      return panel;
    });
    bar.after(...panels);
    function activate(index, remember) {
      if (index < 0) index = 0;
      const top = bar.getBoundingClientRect().top;
      if (remember) root.style.minHeight = Math.max(0, window.innerHeight - root.getBoundingClientRect().top) + 'px';
      panels.forEach((panel, i) => {
        panel.hidden = i !== index;
        bar.children[i].setAttribute('aria-selected', String(i === index));
        bar.children[i].tabIndex = i === index ? 0 : -1;
      });
      if (remember) {
        history.replaceState(history.state, '', '#' + panels[index].id);
        const delta = bar.getBoundingClientRect().top - top;
        if (delta) window.scrollBy({top: delta, behavior:'instant'});
      }
    }
    const locate = hash => panels.findIndex(panel => panel.contains(document.getElementById(hash.slice(1))));
    const error = panels.findIndex(panel => one('.alert-danger,.is-invalid,[aria-invalid="true"]', panel));
    const hashIndex = locate(location.hash);
    activate(error >= 0 ? error : hashIndex >= 0 ? hashIndex : entries.findIndex(([title]) => title === initial), false);
    window.addEventListener('hashchange', () => {
      const i = locate(location.hash);
      if (i >= 0) activate(i, false);
    });
    document.addEventListener('invalid', e => {
      const i = panels.findIndex(panel => panel.contains(e.target));
      if (i >= 0) activate(i, false);
    }, true);
    document.addEventListener('click', e => {
      const a = e.target.closest('a[href^="#"]');
      if (!a || e.ctrlKey || e.metaKey || e.shiftKey) return;
      const i = locate(a.hash);
      if (i < 0) return;
      e.preventDefault();
      activate(i, true);
      bar.children[i].focus({preventScroll:true});
    });
    const dirty = new Set();
    root.addEventListener('input', e => {
      if (e.target.form?.method === 'post') dirty.add(e.target.form);
    });
    root.addEventListener('submit', e => {
      if (e.defaultPrevented) return;
      if ([...dirty].some(form => form !== e.target) && !confirm('Jiný formulář obsahuje neuložené údaje. Opustit stránku a zahodit je?')) {
        e.preventDefault();
        return;
      }
      dirty.clear();
    });
    window.addEventListener('beforeunload', e => {
      if (dirty.size) { e.preventDefault(); e.returnValue = true; }
    });
  }

  function choices(...paths) {
    const list = document.createElement('div');
    list.className = 'work-choices';
    paths.forEach(path => {
      const link = findLink(path);
      if (!link) return;
      const a = link.cloneNode(true);
      a.className = 'btn btn-outline-primary';
      list.append(a);
    });
    return list.childElementCount ? list : null;
  }

  if (file === 'sprava_sportovcu') {
    const create = one('#create-card'), edit = one('#edit-card');
    if (!create || !edit) return;
    const root = create.parentElement;
    const children = [...root.children];
    const list = children.slice(children.indexOf(create)+1, children.indexOf(edit));
    const selected = !!one('form', edit);
    const groups = {'Seznam lidí': list, 'Přidat osobu':[create],
      'K prověření':[choices('medical_clearance_admin','identity_reviews_admin','person_lifecycle_admin','member_engagement_admin','kis_account_activation_admin','kis_child_access_admin','person_audit_admin')]};
    if (selected) groups['Upravit osobní údaje'] = [edit];
    else edit.hidden = true;
    const stats = one(':scope > .row.g-3', root);
    if (stats) list.unshift(stats);
    tabs(root, groups, selected ? 'Upravit osobní údaje' : 'Seznam lidí', stats || create);
    all('a[href="#create-card"]',root).forEach(a => {a.hidden = true;});
    all('a[href*="sportovec_karta.php?"]',root).forEach(a => {
      if (!a.closest('td')) return;
      if (one('.bi-person-vcard', a)) {a.remove();return;}
      const u = new URL(a.href);
      for (const [k,v] of params) if (!['edit_id','sportovec_id'].includes(k)) u.searchParams.set('list_' + k, v);
      a.href = u;
    });
    all('.edit-btn',root).forEach(a => {
      a.textContent = a.title = 'Upravit osobní údaje';
      a.removeAttribute('aria-label');
    });
    return;
  }
  if (file === 'sportovec_karta') {
    const back = one('a[href^="sprava_sportovcu.php"]:not([href*="edit_id"])');
    if (back) {
      const url = new URL(back.href);
      for (const [k,v] of params) if (k.startsWith('list_')) url.searchParams.set(k.slice(5), v);
      back.href = url;
      back.textContent = 'Zpět na seznam';
    }
    const nav = one('.nav-tabs[role="tablist"]');
    if (nav) nav.classList.add('work-tabs');
    return;
  }
  if (file === 'kis_roster_hierarchy_admin') {
    const members = one('#clenove');
    if (!members) return;
    const root = members.parentElement;
    const create = one('input[name="action"][value="create"]')?.closest('section');
    const attach = one('[name="parent_team_id"]')?.closest('section');
    const other = all(':scope > .row.mt-1 > section', root);
    if (!create || !attach || other.length !== 2) return;
    const closing = all(':scope > section:not(#clenove)', root);
    const first = create.parentElement;
    [create,attach,...other].forEach(section => {section.classList.remove('col-lg-5','col-lg-7');});
    const assign = 'Zařadit soupisku do skupiny';
    tabs(root, {'Přehled':[members,other[0],choices('roster_messages_admin','roster_whatsapp_admin')],
      'Nová skupina či soupiska':[create], [assign]:[attach], 'Historie':[...closing,other[1]]},
      closing.length ? 'Historie' : params.has('parent_team_id') ? assign : 'Přehled',first);
    return;
  }

  const root = one('main.container,main.container-fluid,body > .container.py-4,body > .container.mt-4');
  if (!root || one(':scope > .work-tabs', root)) return;
  const blocks = [...root.children].filter(el => !el.matches('script,style,template,.modal,.alert,link'));
  const starts = (re) => blocks.find(el => re.test(el.textContent.trim()));
  const after = el => blocks.slice(blocks.indexOf(el)+1);
  if (file === 'eshop_identity_admin') {
    const searchCard = starts(/^Vyhledat osobu/);
    const records = starts(/^Vazby účtů a osob/);
    const history = starts(/^Audit rozhodnutí/);
    if (searchCard && records && history) {
      const active = blocks.slice(blocks.indexOf(searchCard),blocks.indexOf(records));
      tabs(root, {'K vyřízení':active,'Papírové přihlášky':[choices('paper_registrations_admin','club_program_admissions_admin')],
        'První návštěvy':[choices('program_first_visit_admin')],'Propojené účty':[records,choices('mail_admin')],'Historie':[history]},'',searchCard);
    }
    return;
  }
  if (file === 'sprava_pracovnich_pozic') {
    const create = one('#trener-form',root);
    const edit = one('#uprava-pristupu',root);
    const list = one('form[method="get" i]',root);
    if (!list || !create || !edit) return;
    const row = edit.parentElement;
    const rules = document.createElement('p');
    rules.textContent = 'Pracovní pozice určují dostupné agendy. Svěřence a soupisky trenérovi přiděluje vedoucí sportu. Vlastní spotřebu baru povoluje samostatně superadministrátor.';
    const groups = {'Seznam pracovníků':blocks.slice(blocks.indexOf(list), blocks.indexOf(row)), 'Přidat účet':[create],
      'Pravidla přístupu':[rules,choices('nastaveni_opravneni','bar/permissions')]};
    if (one('form', edit)) groups['Upravit přístupy'] = [row];
    tabs(root,groups,'Upravit přístupy',list);
    return;
  }
  // Start and end markers are explicit. A changed or incomplete template stays expanded.
  const layouts = {
    member_charges_admin: ['Předpisy','Nový předpis',/^Nový členský předpis/,/^Hledat sportovce/],
    member_fee_plans_admin: ['Plány','Nový plán',/^Nový měsíční/,/^Aktivní plány/],
    sprava_sportovist: ['Sportoviště','Přidat sportoviště',/^Přidat sportoviště/,/^Kód\s*Název/],
    sprava_segmentu: ['Segmenty','Nový segment',/^Nový segment/,/^Hledat/],
    cviky: ['Seznam cviků','Přidat cvik',/^(➕\s*)?Přidat cvik/,/^Hledat/],
    identity_reviews_admin: ['Případy','Založit případ',/^Založit případ/,/^Čeká na ověření/],
    paper_registrations_admin: ['Přihlášky','Nová přihláška',/^Nový papírový/,/^Posledních/],
    kis_child_access_admin: ['Přístupy','Vytvořit přístup',/^Vytvořit příst/,/^Existující př/],
    roster_messages_admin: ['Historie zpráv','Nová zpráva',/^Nová zpráva/,/^Hledat/],
    shop_returns_admin: ['Případy a další kroky','Založit požadavek',/^Založit požadavek/,/^Případy a další/],
    tv_programs_admin: ['Programy','Nový program',/^Nový program/,/^Název nebo adresa/],
    accounting_exports_admin: ['Archiv','Připravit export',/^Od\s*Do/,/^Archiv revizí/],
    coach_scope_admin: ['Přidělení','Přidělit svěřence',/^Přidělit:/,/^Nejnovějších/],
    financial_decisions_admin: ['Rozhodnutí','Zapsat podklad',/^Zapsat podklad/,/^Posledních/],
    club_cutover_admin: ['Přehled','Nová příprava',/^Nová příprava/,/^Hledat/],
    sprava_skupin: ['Skupiny','Přidat skupinu',/^Přidat novou skupinu/,/^ID\s*Název/],
    sprava_podskupin: ['Podskupiny','Přidat podskupinu',/^Přidat podskup/,/^Skupina\s*Podsku/],
    eshop_payments_admin: ['Platby objednávek','Rezervace velodromu',/^Placené rezervace/,/^Najít platbu/],
    club_expenses_admin: ['Případy','Založit případ',/^Založit finanč/,/^Hledat/],
    club_program_admissions_admin: ['Přihlášky','Přihlásit osobu',/^Vyhledat osobu/,/^Poslední osobn/]
  };
  if (layouts[file]) {
    const [main,title,pattern,second] = layouts[file];
    const edit = starts(pattern), list = starts(second);
    if (!edit || !list || edit === list) return;
    const first = blocks.indexOf(edit) < blocks.indexOf(list) ? edit : list;
    const part = (a,b) => blocks.indexOf(a) < blocks.indexOf(b) ? blocks.slice(blocks.indexOf(a), blocks.indexOf(b)) : [a,...after(a)];
    const groups = {[main]:part(list,edit), [title]:part(edit,list)};
    if (file === 'member_charges_admin') {
      groups['Plány a tarify'] = [choices('member_fee_plans_admin','monthly_memberships_admin','member_fee_annual_admin')];
      groups['Upomínky'] = [choices('member_charge_reminders_admin')];
    }
    if (edit.matches('details')) edit.open = true;
    const hasError = one('.alert-danger',root) || one('input[name="preview_fingerprint"]',root);
    const posted = sidebar.dataset.post;
    tabs(root,groups,hasError || posted === 'new' ? title : main,first);
  }
})();
