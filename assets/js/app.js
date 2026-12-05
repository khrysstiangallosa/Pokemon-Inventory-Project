(() => {
  'use strict';
  const API = 'api/products.php';
  const OPTIONS_API = 'api/options.php';
  const $ = (selector, root = document) => root.querySelector(selector);
  const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];
  const state = { products: [], categories: [], suppliers: [], deleteId: null, lowOnly: false };
  const els = {
    body: $('#productsBody'), search: $('#searchInput'), categoryFilter: $('#categoryFilter'),
    stockFilter: $('#stockFilter'), modal: $('#productModal'), confirm: $('#confirmModal'),
    form: $('#productForm'), formError: $('#formError'), toast: $('#toast')
  };

  const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, ch => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  })[ch]);
  const money = value => '$' + Number(value || 0).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
  const number = value => Number(value || 0).toLocaleString('en-US');
  const stockState = quantity => Number(quantity) === 0 ? 'out' : Number(quantity) <= 5 ? 'low' : 'good';
  const stockLabel = quantity => stockState(quantity) === 'out' ? 'Out of stock' : stockState(quantity) === 'low' ? `Low stock · ${number(quantity)}` : `In stock · ${number(quantity)}`;
  const initial = (name) => Array.from(String(name || '?'))[0] || '?';

  async function request(url, options = {}) {
    const response = await fetch(url, {
      ...options,
      headers: { 'Content-Type': 'application/json', ...(options.headers || {}) }
    });
    let payload;
    try { payload = await response.json(); }
    catch { throw new Error('The server returned an unreadable response. Check that PHP is running.'); }
    if (!response.ok || payload.success === false) throw new Error(payload.message || `Request failed (${response.status}).`);
    return payload;
  }

  function showToast(message, type = 'success') {
    els.toast.className = `alert alert-${type}`;
    els.toast.textContent = message;
    els.toast.style.display = 'block';
    window.clearTimeout(showToast.timer);
    showToast.timer = window.setTimeout(() => { els.toast.style.display = 'none'; }, 4000);
  }

  function renderProducts() {
    const query = els.search.value.trim().toLowerCase();
    const categoryId = els.categoryFilter.value;
    const stockFilter = state.lowOnly ? 'low' : els.stockFilter.value;
    const filtered = state.products.filter(p => {
      const haystack = [p.product_name, p.category_name, p.product_type, p.supplier_name, p.product_id].join(' ').toLowerCase();
      const matchesQuery = !query || haystack.includes(query);
      const matchesCategory = !categoryId || String(p.category_id ?? '') === categoryId;
      const status = stockState(p.quantity);
      const matchesStock = !stockFilter || (stockFilter === 'in' && Number(p.quantity) > 0) ||
        (stockFilter === 'low' && status === 'low') || (stockFilter === 'out' && status === 'out');
      return matchesQuery && matchesCategory && matchesStock;
    });
    if (!filtered.length) {
      els.body.innerHTML = `<tr><td colspan="8" class="empty-state"><span>⌕</span><strong>No matching products</strong><p>Try another search or change your filters.</p></td></tr>`;
    } else {
      els.body.innerHTML = filtered.map(p => {
        const status = stockState(p.quantity);
        return `<tr>
          <td><input type="checkbox" aria-label="Select product ${Number(p.product_id)}"></td>
          <td><div class="product-cell"><span class="product-thumb">${escapeHtml(initial(p.product_name))}</span><div><strong title="${escapeHtml(p.product_name)}">${escapeHtml(p.product_name)}</strong><small>#${Number(p.product_id)}</small></div></div></td>
          <td>${escapeHtml(p.category_name || 'Uncategorized')}</td>
          <td>${escapeHtml(p.product_type || '—')}</td>
          <td>${escapeHtml(p.supplier_name || '—')}</td>
          <td><span class="stock-badge ${status === 'out' ? 'stock-out' : status === 'low' ? 'stock-low' : 'stock-good'}">${escapeHtml(stockLabel(p.quantity))}</span></td>
          <td class="price-cell">${money(p.price)}</td>
          <td><button class="icon-button edit-product" data-id="${Number(p.product_id)}" aria-label="Edit ${escapeHtml(p.product_name)}">✎</button><button class="icon-button delete-product" data-id="${Number(p.product_id)}" aria-label="Delete ${escapeHtml(p.product_name)}">×</button></td>
        </tr>`;
      }).join('');
    }
    $('#tableCount').textContent = `${number(filtered.length)} ${filtered.length === 1 ? 'product' : 'products'}`;
    $('#footerCount').textContent = filtered.length ? `Showing 1–${filtered.length} of ${state.products.length} products` : `Showing 0 of ${state.products.length} products`;
    $('#totalProducts').textContent = number(state.products.length);
    $('#totalUnits').textContent = number(state.products.reduce((sum, p) => sum + Number(p.quantity || 0), 0));
    $('#stockValue').textContent = money(state.products.reduce((sum, p) => sum + Number(p.quantity || 0) * Number(p.price || 0), 0));
    const lowCount = state.products.filter(p => Number(p.quantity) > 0 && Number(p.quantity) <= 5).length;
    $('#lowStock').textContent = number(lowCount);
    $('.nav-count.warning').textContent = number(lowCount);
    $('.nav-link .nav-count:not(.warning)').textContent = number(state.products.length);
    $('#selectAll').checked = false;
    $('#selectAll').indeterminate = false;
  }

  function fillSelect(select, items, placeholder, selected = '') {
    select.innerHTML = `<option value="">${placeholder}</option>` + items.map(item =>
      `<option value="${Number(item.id)}"${String(item.id) === String(selected) ? ' selected' : ''}>${escapeHtml(item.name)}</option>`
    ).join('');
  }

  async function loadOptions() {
    const data = await request(OPTIONS_API);
    state.categories = data.categories || [];
    state.suppliers = data.suppliers || [];
    fillSelect(els.categoryFilter, state.categories, 'All eras');
    fillSelect($('#productCategory'), state.categories, 'Choose era');
    fillSelect($('#productSupplier'), state.suppliers, 'Choose supplier');
  }

  async function loadProducts() {
    const data = await request(API);
    state.products = data.products || [];
    renderProducts();
  }

  function openModal(product = null) {
    els.form.reset();
    els.formError.textContent = '';
    els.formError.classList.remove('visible');
    $('#productId').value = product?.product_id ?? '';
    $('#modalTitle').textContent = product ? 'Edit product' : 'Add product';
    $('#saveProductBtn').innerHTML = product ? 'Save changes <span>→</span>' : 'Save product <span>→</span>';
    $('#productName').value = product?.product_name ?? '';
    $('#productCategory').value = product?.category_id ?? '';
    $('#productSupplier').value = product?.supplier_id ?? '';
    $('#productType').value = product?.product_type ?? '';
    $('#productQuantity').value = product?.quantity ?? 0;
    $('#productPrice').value = product?.price ?? '';
    $('#productDescription').value = product?.description ?? '';
    els.modal.classList.add('open');
    els.modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    window.setTimeout(() => $('#productName').focus(), 50);
  }

  function closeModal() {
    els.modal.classList.remove('open');
    els.modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
  }

  function closeConfirm() {
    els.confirm.classList.remove('open');
    els.confirm.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    state.deleteId = null;
  }

  function confirmDelete(product) {
    state.deleteId = Number(product.product_id);
    $('#confirmTitle').textContent = `Delete "${product.product_name}"?`;
    els.confirm.classList.add('open');
    els.confirm.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  async function saveProduct(event) {
    event.preventDefault();
    els.formError.classList.remove('visible');
    const id = $('#productId').value;
    const payload = {
      product_id: id ? Number(id) : undefined,
      product_name: $('#productName').value.trim(),
      category_id: $('#productCategory').value || null,
      supplier_id: $('#productSupplier').value || null,
      product_type: $('#productType').value.trim(),
      quantity: $('#productQuantity').value,
      price: $('#productPrice').value,
      description: $('#productDescription').value.trim()
    };
    const save = $('#saveProductBtn');
    save.disabled = true;
    save.classList.add('saving');
    try {
      const result = await request(API, { method: id ? 'PUT' : 'POST', body: JSON.stringify(payload) });
      closeModal();
      await loadProducts();
      showToast(result.message || (id ? 'Product updated.' : 'Product added.'));
    } catch (error) {
      els.formError.textContent = error.message;
      els.formError.classList.add('visible');
    } finally {
      save.disabled = false;
      save.classList.remove('saving');
    }
  }

  async function deleteProduct() {
    if (!state.deleteId) return;
    const button = $('#confirmDelete');
    button.disabled = true;
    try {
      const result = await request(API, { method: 'DELETE', body: JSON.stringify({ product_id: state.deleteId }) });
      closeConfirm();
      await loadProducts();
      showToast(result.message || 'Product deleted.');
    } catch (error) {
      closeConfirm();
      showToast(error.message, 'error');
    } finally {
      button.disabled = false;
    }
  }

  function exportCsv() {
    const query = els.search.value.trim().toLowerCase();
    const categoryId = els.categoryFilter.value;
    const stockFilter = state.lowOnly ? 'low' : els.stockFilter.value;
    const rows = state.products.filter(p => {
      const text = [p.product_name, p.category_name, p.product_type, p.supplier_name, p.product_id].join(' ').toLowerCase();
      const status = stockState(p.quantity);
      return (!query || text.includes(query)) &&
        (!categoryId || String(p.category_id ?? '') === categoryId) &&
        (!stockFilter || (stockFilter === 'in' && Number(p.quantity) > 0) ||
          (stockFilter === 'low' && status === 'low') || (stockFilter === 'out' && status === 'out'));
    });
    const columns = ['ID','Product Name','Era','Product Type','Supplier','Quantity','Unit Price USD','Description'];
    const values = rows.map(p => [p.product_id,p.product_name,p.category_name,p.product_type,p.supplier_name,p.quantity,p.price,p.description]);
    const csvCell = value => `"${String(value ?? '').replace(/"/g, '""')}"`;
    const csv = [columns, ...values].map(row => row.map(csvCell).join(',')).join('\r\n');
    const blob = new Blob(['\ufeff', csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = `poke-inv-products-${new Date().toISOString().slice(0,10)}.csv`;
    document.body.appendChild(link); link.click(); link.remove(); URL.revokeObjectURL(url);
    showToast(`Exported ${rows.length} products to CSV.`);
  }

  function bindEvents() {
    $('#addProductBtn').addEventListener('click', () => openModal());
    $('#addProductBtn2').addEventListener('click', () => openModal());
    $('#closeModal').addEventListener('click', closeModal);
    $('#cancelModal').addEventListener('click', closeModal);
    els.modal.addEventListener('click', e => { if (e.target === els.modal) closeModal(); });
    els.confirm.addEventListener('click', e => { if (e.target === els.confirm) closeConfirm(); });
    $('#cancelDelete').addEventListener('click', closeConfirm);
    $('#confirmDelete').addEventListener('click', deleteProduct);
    els.form.addEventListener('submit', saveProduct);
    els.search.addEventListener('input', renderProducts);
    els.categoryFilter.addEventListener('change', renderProducts);
    els.stockFilter.addEventListener('change', () => { state.lowOnly = false; renderProducts(); });
    $('#viewLowStock').addEventListener('click', () => {
      state.lowOnly = true; els.stockFilter.value = ''; renderProducts();
      $('#inventory').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    $('#navLowStock').addEventListener('click', () => {
      state.lowOnly = true; els.stockFilter.value = ''; renderProducts();
      $('#inventory').scrollIntoView({ behavior: 'smooth', block: 'start' });
      $('#sidebar').classList.remove('open');
    });
    els.stockFilter.addEventListener('change', () => { state.lowOnly = false; renderProducts(); });
    $('#exportBtn').addEventListener('click', exportCsv);
    $('#selectAll').addEventListener('change', e => {
      $$('tbody input[type="checkbox"]', els.body).forEach(box => { box.checked = e.target.checked; });
    });
    els.body.addEventListener('change', e => {
      if (e.target.matches('input[type="checkbox"]')) {
        const boxes = $$('input[type="checkbox"]', els.body);
        $('#selectAll').checked = boxes.length > 0 && boxes.every(box => box.checked);
        $('#selectAll').indeterminate = boxes.some(box => box.checked) && !$('#selectAll').checked;
      }
    });
    els.body.addEventListener('click', e => {
      const edit = e.target.closest('.edit-product');
      const del = e.target.closest('.delete-product');
      if (edit) {
        const product = state.products.find(p => Number(p.product_id) === Number(edit.dataset.id));
        if (product) openModal(product);
      }
      if (del) {
        const product = state.products.find(p => Number(p.product_id) === Number(del.dataset.id));
        if (product) confirmDelete(product);
      }
    });
    $('#mobileMenu').addEventListener('click', () => $('#sidebar').classList.toggle('open'));
    $$('.nav-link[href^="#"]').forEach(link => link.addEventListener('click', () => $('#sidebar').classList.remove('open')));
    document.addEventListener('keydown', e => {
      if (e.key === 'Escape') { closeModal(); closeConfirm(); $('#sidebar').classList.remove('open'); }
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); els.search.focus(); }
    });
  }

  async function init() {
    bindEvents();
    try {
      await loadOptions();
      await loadProducts();
    } catch (error) {
      showToast(error.message, 'error');
    }
  }
  document.addEventListener('DOMContentLoaded', init);
})();
