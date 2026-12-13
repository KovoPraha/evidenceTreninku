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

  if (file === 'sprava_treneru' || file === 'sprava_pracovnich_pozic') {
    const form = one('#trener-form form');
    if (form) {
      const role = one('select[name=role]',form);
      const changed = document.createElement('p');
      changed.className = 'col-12 mb-0';
      changed.setAttribute('aria-live','polite');
      const labels = JSON.parse(form.dataset.labels);
      const original = form.dataset.current.split(',').filter(Boolean);
      const save = one('[type=submit]',form);
      const isNew = one('[name=id]',form).value === '0';
      save.parentElement.before(changed);
      function describe() {
        const selected = role?.selectedOptions[0];
        const change = selected && !selected.defaultSelected;
        const password = !!one('[name=heslo]',form).value;
        const email = one('[name=email]',form);
        const parts = [];
        save.textContent = isNew ? 'Vytvořit pracovní účet' : change ? 'Potvrdit změnu role' : 'Uložit údaje účtu';
        if (isNew || change) {
          const grants = new Set((selected?.dataset.grants || 'coach').split(','));
          all('[name="retain_positions[]"]:checked', form).forEach(node => grants.add(node.value));
          const plus = [...grants].filter(code => !original.includes(code));
          const minus = original.filter(code => !grants.has(code));
          if (plus.length) parts.push('Přibude ' + plus.map(key=>labels[key]).join(', ') + '.');
          if (minus.length) parts.push('Odeberete ' + minus.map(key=>labels[key]).join(', ') + '.');
        }
        if (!isNew && password) parts.push('Změníte také heslo.');
        if (!isNew && (change || password || email.value !== email.defaultValue)) parts.push('Pracovník se bude muset znovu přihlásit.');
        parts.push('Svěřence a soupisky trenérovi přiděluje vedoucí sportu.');
        changed.textContent = parts.join(' ');
      }
      form.addEventListener('input',describe);
      describe();
    }
  }
  if (file === 'club_program_offers_admin') rename('a','Doplnit celý rok','Doplnit celý rok ke stávajícímu kroužku');
  if (file === 'eshop_order_expiry_admin') {
    const expire = all('button').find(b=>b.textContent.includes('Ukončit vybrané objednávky'));
    if (expire?.form) {
      const count = () => {
        const n = all('input[name="order_ids[]"]:checked',expire.form).length;
        expire.textContent = 'Ukončit vybrané objednávky (' + n + ') a uvolnit rezervace';
      };
      expire.form.addEventListener('change',count);
      count();
    }
  }
  if (file === 'member_charges_admin') {
    all('input[value="confirm_refund"]').forEach(el => {
      if (el.form) el.form.insertAdjacentText('beforebegin','Peníze už musí být odeslané z banky.');
    });
  }
  if (file === 'eshop_orders_admin') {
    all('a[href*="eshop_fulfillment_admin.php?order_id="]').forEach(a => {
      const row = a.closest('tr');
      if (!row || !a.textContent.includes('Položkový výdej')) return;
      const label = one('input[value=dispatch_ppl]',row) ? 'Předání PPL' :
        one('input[value=prepare_packeta],input[value=deposit_packeta]',row) ? 'Zásilkovna' : 'Výdej a doručení';
      a.textContent = label + ' po položkách';
    });
  }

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
      if (target === 'eshop_produkt_admin' && a.parentElement.matches('.small.text-muted')) {
        a.parentElement.textContent = 'Vyberte produkt stejného typu. Pokud chybí, předejte název a cenu správci katalogu. Po propojení požádejte o zveřejnění produktu před otevřením registrace.';
      } else if (target === 'eshop_produkt_admin' && one('strong',a)) {
        a.replaceWith(...a.childNodes);
      } else if (target === 'eshop_fulfillment_admin') {
        a.href = 'shop_returns_admin.php';
        a.textContent = hint;
      } else {
        const note = document.createElement('span');
        note.className = 'small text-body-secondary';
        note.textContent = target === 'accounting_documents_admin' && sidebar.dataset.document ?
          sidebar.dataset.document + ' Případnou opravu předejte hospodáři s číslem objednávky.' : hint;
        a.replaceWith(note);
      }
    });
  }

  function rename(selector, old, label) {
    all(selector).filter(el => el.textContent.trim() === old).forEach(el => {el.textContent = label;});
  }
  const actionLabels = {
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
  if (file === 'eshop_order_expiry_admin') rename('button', 'Expirovat vybrané', 'Ukončit vybrané objednávky a uvolnit rezervace');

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
    let latest = null;
    window.addEventListener('pagehide', () => {
      if (latest) history.replaceState({...history.state, workPanel: latest}, '');
    });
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
        latest = panels[index].id;
        const delta = bar.getBoundingClientRect().top - top;
        if (delta) window.scrollBy({top: delta, behavior:'instant'});
      }
    }
    const locate = hash => panels.findIndex(panel => panel.contains(document.getElementById(hash.slice(1))));
    const error = panels.findIndex(panel => one('.alert-danger,.is-invalid,[aria-invalid="true"],.alert-warning[role="alert"]', panel));
    const hashIndex = locate(history.state?.workPanel ? '#' + history.state.workPanel : location.hash);
    activate(error >= 0 ? error : hashIndex >= 0 ? hashIndex : entries.findIndex(([title]) => title === initial), false);
    window.addEventListener('hashchange', () => {
      const i = locate(location.hash);
      if (i >= 0) { latest = panels[i].id; activate(i, false); }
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
      const link = findLink(path) ||
        (['eshop_produkt_novy_admin','jizdy/seznam'].includes(path) ? one('a[href$="' + path + '.php"]') : null);
      if (!link) return;
      const a = link.cloneNode(true);
      a.className = 'btn btn-outline-primary';
      const entry = document.createElement('div');
      if (a.dataset.description) {
        const description = document.createElement('p');
        description.textContent = a.dataset.description;
        entry.append(description);
      }
      entry.append(a);
      list.append(entry);
    });
    return list.childElementCount ? list : null;
  }

  if (file === 'sprava_sportovcu') {
    const create = one('#create-card'), edit = one('#edit-card');
    if (!create || !edit) return;
    const root = create.parentElement;
    const children = [...root.children];
    const list = children.slice(children.indexOf(create)+1, children.indexOf(edit));
    const selected = !!one('form,.alert-danger', edit);
    const groups = {'Seznam lidí': list, 'Přidat osobu':[create],
      'K prověření':[choices('medical_clearance_admin','identity_reviews_admin','person_lifecycle_admin','member_engagement_admin','kis_account_activation_admin','kis_child_access_admin','person_audit_admin')]};
    const review = groups['K prověření'][0];
    const medical = findLink('medical_clearance_admin');
    if (medical && review) {
      const shortcut = medical.cloneNode(true);
      const horizon = new Date();
      horizon.setDate(horizon.getDate()+30);
      const cutoff = [horizon.getFullYear(), String(horizon.getMonth()+1).padStart(2,'0'), String(horizon.getDate()).padStart(2,'0')].join('-');
      shortcut.href += '?medical_to=' + cutoff;
      shortcut.className = 'btn btn-outline-primary';
      shortcut.textContent = 'Prohlídky ke kontrole do 30 dnů';
      review.prepend(shortcut);
    }
    if (selected) groups['Upravit osobní údaje'] = [edit];
    else edit.hidden = true;
    const stats = one(':scope > .row.g-3', root);
    if (stats) list.unshift(stats);
    tabs(root, groups, selected ? 'Upravit osobní údaje' : one('.alert',create) ? 'Přidat osobu' : 'Seznam lidí', stats || create);
    all('a[href="#create-card"]',root).forEach(a => {a.hidden = true;});
    all('a[href*="sportovec_karta.php?"]',root).forEach(a => {
      if (!a.closest('td')) return;
      const u = new URL(a.href);
      for (const [k,v] of params) if (!['edit_id','sportovec_id'].includes(k)) u.searchParams.set('list_' + k, v);
      a.href = u;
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
    if (nav) {
      nav.addEventListener('show.bs.tab', () => {
        const container = nav.parentElement;
        container.style.minHeight = Math.max(0,innerHeight-container.getBoundingClientRect().top) + 'px';
      });
      nav.classList.add('work-tabs');
      const previous = all('button',nav).find(t=>t.dataset.bsTarget===history.state?.memberTab);
      if (previous && window.bootstrap?.Tab) window.bootstrap.Tab.getOrCreateInstance(previous).show();
      window.addEventListener('pagehide', () => {
        const memberTab = one('button.active',nav)?.dataset.bsTarget;
        if (memberTab) history.replaceState({...history.state, memberTab}, '');
      });
    }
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
      closing.length ? 'Historie' : params.has('parent_team_id') ? assign : sidebar.dataset.post === 'new' ? 'Nová skupina či soupiska' : 'Přehled',first);
    return;
  }

  // Secondary PHP screens can have their own permissions, paging or audit requirements.
  // Show their purpose here. Only the explicit link follows them.
  const tasks = {
    planovac: ['Plán', {'Zapsat trénink':['formular'], 'Docházka':['training_closure_admin'], 'Historie':['moje_treninky','cviky']}],
    moje_soupisky: ['Svěřené soupisky', {'Moji sportovci':['prehled_sportovcu','medical_activity_admin','sports_activity_admin','zatezovy_test_form'], 'Historie tréninků':['moje_skupiny']}],
    club_calendar: ['Klubové akce', {'Sportoviště':['kalendar_sportovist'], 'Individuální lekce':['individualni_lekce_sprava']}],
    vypis_vykazu: ['Přehled', {'Zapsat činnost':['nova_cinnost'], 'Odměny':['club_rewards_admin']}],
    sprava_vsech_treninku: ['Uzavřené tréninky', {'Plán':['planovac'], 'Docházka':['training_closure_admin']}],
    coach_scope_admin: ['Svěření sportovci', {'K dořešení':['provozni_prehled_admin']}],
    sprava_zavodu: ['Závody', {'Měření':['sprava_segmentu','zatezovy_test_form'], 'Kontrola údajů':['sports_data_quality_admin','sports_import_review_admin','sports_activity_admin']}],
    prehled_vsech_vykazu: ['Výkazy', {'Odměny':['club_rewards_admin']}],
    registration_texts_admin: ['Souhlasy', {'Importy':['kis_sync_center','kis_person_import_admin','sync_evidence'], 'Starší evidence':['sprava_skupin','sprava_podskupin']}],
    club_program_offers_admin: ['Nabídky', {'Vypsat kroužek':['club_program_wizard_admin','club_program_storefront_admin'], 'Omluvy a náhrady':['club_makeup_policies_admin'], 'Podmínky':['club_program_settings_admin','club_programs_admin']}],
    sprava_sportovist: ['Sportoviště', {'Kalendář':['kalendar_sportovist'], 'Kurzy a lekce':['bookable_services_admin','individualni_lekce_sprava','verejny_velodrom_admin']}],
    eshop_produkt_admin: ['Seznam', {'Přidat produkt':['eshop_produkt_novy_admin'], 'Hromadné úpravy':['eshop_catalog_admin','eshop_catalog_publication_admin','eshop_categories_admin','eshop_attributes_admin']}],
    eshop_ceny_admin: ['Ceník', {'Ceny pro soupisky':['eshop_member_prices_admin'], 'Kupóny':['eshop_coupons_admin']}],
    eshop_sklad_admin: ['Zásoby', {'Skladové doklady a inventura':['eshop_inventory_admin'], 'Vratky':['shop_returns_admin']}],
    eshop_orders_admin: ['Seznam', {'K výdeji':['eshop_fulfillment_admin'], 'Po splatnosti':['eshop_order_expiry_admin'], 'K dořešení':['provozni_prehled_admin','shop_product_interests_admin']}],
    eshop_payments_admin: ['Přehled', {'Párování s bankou':['eshop_fio_admin','member_payer_receipts_admin'], 'Platby mimo KIS':['club_finance_receipt_admin','club_program_external_payments_admin'], 'K dořešení':['provozni_prehled_admin']}],
    accounting_documents_admin: ['Doklady', {'Opravy a vratky':['accounting_adjustments_admin','shop_returns_admin'], 'Pokladna':['accounting_ledger_admin','bar/accounting','uctenky/seznam'], 'Exporty':['accounting_exports_admin']}],
    club_expenses_admin: ['Výdaje', {'Výkazy a odměny':['club_rewards_admin','hromadne_odmeny'],'Kredity':['prehled_kreditu','sprava_sportovec_obdobi']}],
    'vozidla/seznam': ['Vozidla', {'Jízdy':['jizdy/seznam'], 'Události':['udalosti/seznam']}],
    accounting_settings_admin: ['Klub a banka', {'Způsoby platby':['eshop_payment_methods_admin','eshop_bank_admin'], 'Číselné řady':['eshop_number_series_admin'], 'Podmínky přihlášek':['club_finance_admin']}],
    'bar/stock': ['Zásoby', {'Faktury':['bar/invoices'], 'Účetní podklady':['bar/accounting']}],
    'bar/catalog': ['Položky', {'Nabídky':['bar/offers'], 'Kategorie':['bar/categories'], 'Nastavení':['bar/settings']}],
    'bar/operations': ['Směny', {'Pokladna':['bar/checkout'], 'Moje kasa':['bar/cashbox'], 'Vlastní spotřeba':['bar/consumption']}],
    kis_manual_access_admin: ['Vyhledat účet', {'Historie e-mailů':['mail_admin']}],
    provozni_prehled_admin: ['K řešení', {'Odesílání':['club_communication_admin'], 'Historie změn':['auditlog/seznam'], 'Diagnostika':['diagnostika_site_admin','uat_readiness_admin','club_cutover_admin']}]
  };
  function addTasks(groups) {
    const linksByTab = tasks[file]?.[1] || {};
    for (const [label,paths] of Object.entries(linksByTab)) {
      const linksForTask = choices(...paths);
      if (linksForTask) groups[label] = [linksForTask];
    }
    return groups;
  }

  const root = one('main.container,main.container-fluid,main.app-page,body > .container,body > .container-fluid.mt-3') ||
    (file === 'accounting_documents_admin' ? document.body : null);
  if (!root || one(':scope > .work-tabs', root)) return;
  const blocks = [...root.children].filter(el => !el.matches('script,style,template,.modal,.alert,link'));
  const starts = (re) => blocks.find(el => re.test(el.textContent.trim()));
  const after = el => blocks.slice(blocks.indexOf(el)+1);
  if (file === 'eshop_identity_admin') {
    all('input[value="review_assignment"],input[value="assign_registration"]',root).forEach(input => {
      const row = input.closest('tr');
      if (!row) return;
      const progress = document.createElement('p');
      progress.className = 'fw-semibold mb-2';
      progress.textContent = 'Vazba schválena. Zkontrolujte zařazení do soupisky a podle potřeby předpis.';
      input.form.before(progress);
      const team = one('select[name=team_id]',input.form);
      const date = one('input[type=date]',input.form);
      const button = one('button[type=submit],button:not([type])',input.form);
      if (team && date && button) {
        const describe = () => {
          button.textContent = 'Potvrdit zařazení do soupisky' + (team.value ? ' ' + team.selectedOptions[0].textContent.trim() : '') +
            (date.value ? ' od ' + date.value.split('-').reverse().join('. ') : '');
        };
        input.form.addEventListener('change',describe);
        describe();
      }
    });
    const searchCard = starts(/^Vyhledat osobu/);
    const records = starts(/^Vazby účtů a osob/);
    const history = starts(/^Audit rozhodnutí/);
    if (searchCard && records && history) {
      const stats = one(':scope > .row.g-3',root);
      const active = blocks.slice(blocks.indexOf(searchCard),blocks.indexOf(records));
      if (stats) active.unshift(stats);
      tabs(root, {'K vyřízení':active,'Papírové přihlášky':[choices('paper_registrations_admin','club_program_admissions_admin')],
        'První návštěvy':[choices('program_first_visit_admin')],'Propojené účty':[records,choices('mail_admin')],'Historie':[history]},'',stats || searchCard);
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
      all('form input[name=action][value=confirm_paid]',root).forEach(input => {
        const row = input.closest('tr');
        const code = row && one('code',row)?.textContent;
        const amount = one('[name=amount_czk]',input.form)?.value;
        const button = one('button',input.form);
        if (button && amount && code) button.textContent = 'Potvrdit přijetí platby ' + amount + ' Kč · ' + code;
        const due = row && one('input[name=due_on]',row)?.value;
        const reminders = findLink('member_charge_reminders_admin');
        if (due && new Date(due+'T23:59:59') < new Date() && reminders) {
          const link = reminders.cloneNode(true);
          link.textContent = 'Prověřit upomínky po splatnosti';
          link.className = 'd-block mt-2';
          input.form.after(link);
        }
      });
      groups['Plány a tarify'] = [choices('member_fee_plans_admin','monthly_memberships_admin','member_fee_annual_admin')];
      groups['Upomínky'] = [choices('member_charge_reminders_admin')];
    }
    if (file === 'kis_child_access_admin') {
      const audit = starts(/^Historie změn/);
      if (audit) {
        groups[main] = groups[main].filter(block=>block!==audit);
        groups['Historie změn'] = [audit];
      }
    }
    if (edit.matches('details')) edit.open = true;
    const hasError = one('.alert-danger',root) || one('input[name="preview_fingerprint"]',root);
    const posted = sidebar.dataset.post;
    tabs(root,addTasks(groups),(hasError && file !== 'kis_child_access_admin') || posted === 'new' ? title : main,first);
    return;
  }
  if (file === 'eshop_events_admin') {
    const create = starts(/^Založit pracovní akci/);
    const filter = one(':scope > form[method=get]',root);
    if (!create || !filter) return;
    const schedule = starts(/^Upravit nebo zrušit termíny/);
    const list = [filter,...after(filter)].filter(el=>el!==schedule);
    tabs(root,{'Přehled':list,'Přidat akci':[create], 'Termíny':[schedule]},'',create);
    return;
  }
  if (file === 'eshop_inventory_admin') {
    const searchForm = one(':scope > form',root);
    const action = starts(/^(Skladový úkon|Ocenění a schválení)/);
    const inventory = starts(/^Otevřené inventurní/);
    if (!searchForm || !action || !inventory) return;
    tabs(root,{'Zásoby':blocks.slice(blocks.indexOf(searchForm),blocks.indexOf(action)),
      [position === 'finance_manager' ? 'Ocenění a schválení' : 'Skladový úkon']:blocks.slice(blocks.indexOf(action),blocks.indexOf(inventory)),
      'Inventura a doklady':[inventory,...after(inventory)]},params.has('variant_id') ? action.textContent.trim() : '',searchForm);
    return;
  }
  if (tasks[file]) {
    const heading = blocks.find(el => el.matches('h1') || one('h1',el));
    const first = root.matches('.app-page') ? one('.app-page-paper', root) : heading && after(heading)[0];
    if (file === 'moje_soupisky' && !first && heading?.nextElementSibling?.matches('.alert-info')) {
      const empty = heading.nextElementSibling;
      tabs(root,addTasks({'Svěřené soupisky':[empty]}),'',empty);
      return;
    }
    if (!first || !blocks.includes(first)) return;
    const content = [first,...after(first)].filter(el => !el.matches('footer,.offcanvas,#bar-request-recovery'));
    const groups = {[tasks[file][0]]:content};
    if (file === 'club_calendar' && content.some(e=>e.id==='editor')) {
      groups['Nová nebo vybraná akce'] = content.splice(content.findIndex(e=>e.id==='editor'),1);
    }
    addTasks(groups);
    if (file === 'club_program_offers_admin' && groups['Vypsat kroužek'] && groups['Podmínky']) {
      const annual = one('a[href="club_program_year_offer_admin.php"]',heading);
      if (annual) {
        const tools = annual.parentElement;
        groups['Vypsat kroužek'][0].append(annual);
        if (tools.matches('div.d-flex') && !one('form',tools) &&
            all('a',tools).every(a=>Object.values(groups).flat().some(node=>all('a',node).some(link=>link.href===a.href)))) {
          tools.remove();
        }
      }
    }
    if (file === 'eshop_orders_admin') {
      const controls = one(':scope > div.d-flex',heading);
      if (controls && one('a[href="eshop_ppl_admin.php"]',controls) && !one('form',controls)) {
        const settings = document.createElement('details');
        const summary = document.createElement('summary');
        summary.textContent = 'Dopravci, stavy a e-maily';
        settings.append(summary);
        controls.before(settings);
        const tools = document.createElement('div');
        tools.className = 'work-choices';
        all('a',controls).forEach(a=>tools.append(a));
        settings.append(tools);
        controls.remove();
      }
      const ready = document.createElement('div');
      ready.className = 'list-group';
      all('a[href*="eshop_fulfillment_admin.php?order_id="]',root).forEach(a => {
        const row = a.closest('tr');
        if (!row || !a.textContent.includes('po položkách')) return;
        const action = one('[name=action][value=ready],[name=action][value=complete],[name=action][value=dispatch_ppl],[name=action][value=prepare_packeta],[name=action][value=deposit_packeta]',row);
        if (!action && !one('.alert-info a[href*="eshop_fulfillment_admin"]',row)) return;
        const link = a.cloneNode(true);
        link.className = 'list-group-item list-group-item-action';
        link.textContent = (one('code',row)?.textContent || 'Objednávka') + ' · ' + a.textContent;
        ready.append(link);
      });
      if (!ready.childElementCount) ready.textContent = 'V načteném seznamu nejsou objednávky k přípravě ani výdeji. Rozsah změníte hledáním na záložce Seznam.';
      groups['K výdeji'] = [ready];
    }
    tabs(root,groups,'',first);
  }
})();
