(() => {
  const page = document.querySelector('main.app-product-grid');
  if (!page) return;
  const filter = page.querySelector('#shop-search')?.form;
  const route = document.getElementById('appAdminSidebar')?.dataset.route;
  if (!filter || !route) return;
  const products = route === 'eshop_produkt_admin.php';
  const prices = route === 'eshop_ceny_admin.php';
  const table = page.querySelector('table.table-striped');
  if (!table || !table.tHead || !table.tBodies[0]) return;
  const labels = Array.from(table.tHead.rows[0].cells, cell => cell.textContent.trim());
  for (const row of table.tBodies[0].rows) {
    if (row.cells.length !== labels.length) continue;
    Array.from(row.cells).forEach((cell, index) => {
      if (labels[index]) cell.dataset.journeyLabel = labels[index];
    });
    if (products) continue;
    const productLink = row.cells[0].querySelector('a');
    if (!productLink) continue;
    const product = new URL(productLink.href);
    const sku = row.cells[1].textContent.trim();
    const id = product.searchParams.get('id');
    if (!sku || !id) continue;
    const target = document.createElement('a');
    target.className = 'btn btn-sm btn-outline-secondary m-1';
    const url = new URL(prices ? 'eshop_sklad_admin.php' : 'eshop_ceny_admin.php', location.href);
    url.searchParams.set('q', sku);
    url.searchParams.set('status', 'all');
    target.href = url.href;
    target.textContent = prices ? 'Najít ve skladu' : 'Najít cenu';
    row.cells[row.cells.length - 1].appendChild(target);
  }
  table.classList.add('journey-cards','journey-catalog');
  const bar = document.createElement('nav');
  bar.className = 'd-flex flex-wrap gap-2 mb-3';
  bar.setAttribute('aria-label', 'Stejné hledání v katalogu');
  const views = { 'eshop_produkt_admin.php': 'Produkty', 'eshop_ceny_admin.php': 'Ceny', 'eshop_sklad_admin.php': 'Sklad' };
  for (const [view, name] of Object.entries(views)) {
    if (view === route) continue;
    const link = document.createElement('a');
    link.className = 'btn btn-sm btn-outline-primary';
    link.textContent = name + ' se stejným hledáním';
    const sync = () => {
      const url = new URL(view, location.href);
      for (const key of ['q', 'status', 'stock']) {
        const value = filter.elements.namedItem(key)?.value;
        if (value && (key !== 'stock' || view !== 'eshop_produkt_admin.php')) url.searchParams.set(key, value);
      }
      link.href = url.href;
    };
    sync();
    filter.addEventListener('input', sync);
    filter.addEventListener('change', sync);
    bar.appendChild(link);
  }
  filter.after(bar);
})();
