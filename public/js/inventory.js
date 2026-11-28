(function () {
    'use strict';

    let state = CSStore.loadState();
    let filters = {
        search: '',
        category: '',
        status: '',
        sortKey: 'id',
        sortDir: 'asc',
        page: 1,
        pageSize: 8
    };
    let deleteTargetId = null;
    let viewingProductId = null;

    document.addEventListener('DOMContentLoaded', () => {
        populateSelects();
        bindEvents();

        // Handle URL query params (?q=..., ?action=add)
        const params = new URLSearchParams(window.location.search);
        if (params.get('q')) {
            filters.search = params.get('q');
            document.getElementById('inv-search').value = filters.search;
        }
        if (params.get('action') === 'add') {
            openAddModal();
        }

        renderAll();
    });

    function populateSelects() {
        const filterCat = document.getElementById('inv-filter-category');
        const formCat = document.getElementById('prod-category');
        const formUnit = document.getElementById('prod-unit');

        CSStore.PRODUCT_CATEGORIES.forEach((cat) => {
            filterCat.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(cat)}">${CSStore.escapeHtml(cat)}</option>`);
            formCat.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(cat)}">${CSStore.escapeHtml(cat)}</option>`);
        });

        CSStore.UNITS_OF_MEASUREMENT.forEach((unit) => {
            formUnit.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(unit)}">${CSStore.escapeHtml(unit)}</option>`);
        });
    }

    function bindEvents() {
        document.getElementById('inv-search').addEventListener('input', (e) => {
            filters.search = e.target.value.trim().toLowerCase();
            filters.page = 1;
            renderTable();
        });

        document.getElementById('inv-filter-category').addEventListener('change', (e) => {
            filters.category = e.target.value;
            filters.page = 1;
            renderTable();
        });

        document.getElementById('inv-filter-status').addEventListener('change', (e) => {
            filters.status = e.target.value;
            filters.page = 1;
            renderTable();
        });

        document.getElementById('inv-reset-filters').addEventListener('click', () => {
            filters.search = '';
            filters.category = '';
            filters.status = '';
            filters.page = 1;
            document.getElementById('inv-search').value = '';
            document.getElementById('inv-filter-category').value = '';
            document.getElementById('inv-filter-status').value = '';
            renderTable();
        });

        document.querySelectorAll('th.sortable[data-sort]').forEach((th) => {
            th.addEventListener('click', () => {
                const key = th.getAttribute('data-sort');
                if (filters.sortKey === key) {
                    filters.sortDir = filters.sortDir === 'asc' ? 'desc' : 'asc';
                } else {
                    filters.sortKey = key;
                    filters.sortDir = 'asc';
                }
                renderTable();
            });
        });

        document.getElementById('btn-add-product').addEventListener('click', openAddModal);

        // Live margin preview
        ['prod-cost', 'prod-price'].forEach((id) => {
            document.getElementById(id).addEventListener('input', updateMarginPreview);
        });

        document.getElementById('product-form').addEventListener('submit', handleFormSubmit);

        document.getElementById('view-modal-edit-btn').addEventListener('click', () => {
            if (!viewingProductId) return;
            CSStore.closeModal('product-view-modal');
            openEditModal(viewingProductId);
        });

        document.getElementById('confirm-delete-product-btn').addEventListener('click', () => {
            if (!deleteTargetId) return;
            const deleted = state.products.find((p) => p.id === deleteTargetId);
            state.products = state.products.filter((p) => p.id !== deleteTargetId);
            CSStore.saveState(state);
            CSStore.closeModal('product-delete-modal');
            CSStore.toast(`Deleted "${deleted ? deleted.name : deleteTargetId}".`, 'info');
            deleteTargetId = null;
            renderAll();
        });
    }

    function updateMarginPreview() {
        const cost = parseFloat(document.getElementById('prod-cost').value) || 0;
        const price = parseFloat(document.getElementById('prod-price').value) || 0;
        const diff = price - cost;
        const pct = cost > 0 ? ((diff / cost) * 100).toFixed(1) : '0.0';
        const el = document.getElementById('prod-margin-preview');
        el.textContent = `${CSStore.formatCurrency(diff)} (${pct}% markup)`;
        el.className = `font-semibold ${diff >= 0 ? 'text-emerald-700' : 'text-red-600'}`;
    }

    function openAddModal() {
        document.getElementById('product-modal-title').textContent = 'Add New Product';
        document.getElementById('prod-submit-btn').textContent = 'Add Product';
        document.getElementById('product-form').reset();
        document.getElementById('prod-edit-id').value = '';
        document.getElementById('prod-min-stock').value = 20;
        updateMarginPreview();
        CSStore.openModal('product-form-modal');
    }

    function openEditModal(id) {
        const p = state.products.find((item) => item.id === id);
        if (!p) return;
        document.getElementById('product-modal-title').textContent = `Edit Product (${p.id})`;
        document.getElementById('prod-submit-btn').textContent = 'Save Changes';
        document.getElementById('prod-edit-id').value = p.id;
        document.getElementById('prod-name').value = p.name;
        document.getElementById('prod-sku').value = p.sku;
        document.getElementById('prod-category').value = p.category;
        document.getElementById('prod-unit').value = p.unit;
        document.getElementById('prod-qty').value = p.quantity;
        document.getElementById('prod-min-stock').value = p.minStock;
        document.getElementById('prod-cost').value = p.unitCost;
        document.getElementById('prod-price').value = p.sellingPrice;
        document.getElementById('prod-desc').value = p.description || '';
        updateMarginPreview();
        CSStore.openModal('product-form-modal');
    }

    function handleFormSubmit(e) {
        e.preventDefault();
        const editId = document.getElementById('prod-edit-id').value.trim();
        const payload = {
            name: document.getElementById('prod-name').value.trim(),
            sku: document.getElementById('prod-sku').value.trim().toUpperCase(),
            category: document.getElementById('prod-category').value,
            unit: document.getElementById('prod-unit').value,
            quantity: Math.max(0, parseInt(document.getElementById('prod-qty').value, 10) || 0),
            minStock: Math.max(0, parseInt(document.getElementById('prod-min-stock').value, 10) || 0),
            unitCost: Math.max(0, parseFloat(document.getElementById('prod-cost').value) || 0),
            sellingPrice: Math.max(0, parseFloat(document.getElementById('prod-price').value) || 0),
            description: document.getElementById('prod-desc').value.trim()
        };

        if (editId) {
            const idx = state.products.findIndex((p) => p.id === editId);
            if (idx !== -1) {
                state.products[idx] = Object.assign({}, state.products[idx], payload);
                CSStore.toast(`Updated "${payload.name}" successfully.`, 'success');
            }
        } else {
            const newProduct = Object.assign({ id: CSStore.nextId('PRD-', state.products, 4) }, payload);
            state.products.unshift(newProduct);
            CSStore.toast(`Added "${payload.name}" (${newProduct.id}).`, 'success');
        }

        CSStore.saveState(state);
        CSStore.closeModal('product-form-modal');
        renderAll();
    }

    function openViewModal(id) {
        const p = state.products.find((item) => item.id === id);
        if (!p) return;
        viewingProductId = id;
        const status = CSStore.getStockStatus(p);
        const totalValue = Number(p.quantity) * Number(p.unitCost);

        document.getElementById('product-view-body').innerHTML = `
            <div class="flex items-start justify-between gap-4 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs font-semibold text-[#3B5B7A]">${CSStore.escapeHtml(p.id)} &bull; SKU: ${CSStore.escapeHtml(p.sku)}</span>
                    <h4 class="text-lg font-bold text-[#172B4D] mt-0.5">${CSStore.escapeHtml(p.name)}</h4>
                    <p class="text-xs text-slate-500 mt-0.5">${CSStore.escapeHtml(p.category)}</p>
                </div>
                ${CSStore.statusBadge(status)}
            </div>
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Available Stock</p>
                    <p class="font-bold text-slate-800 mt-0.5">${CSStore.formatNumber(p.quantity)} ${CSStore.escapeHtml(p.unit)}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Minimum Stock Level</p>
                    <p class="font-bold text-slate-800 mt-0.5">${CSStore.formatNumber(p.minStock)} ${CSStore.escapeHtml(p.unit)}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Unit Cost</p>
                    <p class="font-bold text-slate-800 mt-0.5">${CSStore.formatCurrency(p.unitCost)}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Selling Price</p>
                    <p class="font-bold text-[#172B4D] mt-0.5">${CSStore.formatCurrency(p.sellingPrice)}</p>
                </div>
            </div>
            <div class="bg-blue-50/60 border border-blue-100 rounded-xl px-4 py-3 flex items-center justify-between">
                <span class="text-xs font-medium text-slate-600">Total Stock Valuation (at Cost)</span>
                <span class="text-sm font-bold text-[#172B4D]">${CSStore.formatCurrency(totalValue)}</span>
            </div>
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Description</p>
                <p class="text-sm text-slate-700 leading-relaxed">${CSStore.escapeHtml(p.description || 'No description provided.')}</p>
            </div>
        `;
        CSStore.openModal('product-view-modal');
    }

    function openDeleteModal(id) {
        const p = state.products.find((item) => item.id === id);
        if (!p) return;
        deleteTargetId = id;
        document.getElementById('delete-product-name').textContent = `${p.name} (${p.id})`;
        CSStore.openModal('product-delete-modal');
    }

    function renderAll() {
        renderKPIs();
        renderTable();
    }

    function renderKPIs() {
        const container = document.getElementById('inventory-kpis');
        const products = state.products || [];
        const totalProducts = products.length;
        const totalUnits = products.reduce((s, p) => s + (Number(p.quantity) || 0), 0);
        const lowStock = products.filter((p) => CSStore.getStockStatus(p) === 'Low Stock').length;
        const outStock = products.filter((p) => CSStore.getStockStatus(p) === 'Out of Stock').length;
        const totalVal = products.reduce((s, p) => s + (Number(p.quantity) * Number(p.unitCost)), 0);

        const cards = [
            { label: 'Total Products', val: CSStore.formatNumber(totalProducts), icon: 'package', color: 'bg-blue-50 text-[#172B4D]' },
            { label: 'Total Stock Items', val: CSStore.formatNumber(totalUnits), icon: 'layers', color: 'bg-slate-100 text-[#3B5B7A]' },
            { label: 'Low Stock Items', val: CSStore.formatNumber(lowStock), icon: 'alert-triangle', color: 'bg-amber-50 text-amber-600' },
            { label: 'Out of Stock Items', val: CSStore.formatNumber(outStock), icon: 'package-x', color: 'bg-red-50 text-red-600' },
            { label: 'Total Inventory Value', val: CSStore.formatCurrency(totalVal), icon: 'wallet', color: 'bg-emerald-50 text-emerald-700' }
        ];

        container.innerHTML = cards.map((c) => `
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">${c.label}</p>
                    <p class="text-xl font-bold text-[#172B4D] mt-1 truncate">${CSStore.escapeHtml(c.val)}</p>
                </div>
                <div class="w-10 h-10 rounded-xl ${c.color} flex items-center justify-center shrink-0">
                    <i data-lucide="${c.icon}" class="w-5 h-5"></i>
                </div>
            </div>
        `).join('');
        CSStore.refreshIcons();
    }

    function renderTable() {
        const tbody = document.getElementById('inventory-tbody');
        const pagEl = document.getElementById('inventory-pagination');

        let filtered = (state.products || []).filter((p) => {
            const st = CSStore.getStockStatus(p);
            if (filters.category && p.category !== filters.category) return false;
            if (filters.status && st !== filters.status) return false;
            if (filters.search) {
                const hay = `${p.id} ${p.sku} ${p.name} ${p.category}`.toLowerCase();
                if (!hay.includes(filters.search)) return false;
            }
            return true;
        });

        const sortKeyFn = filters.sortKey === 'status'
            ? (p) => CSStore.getStockStatus(p)
            : filters.sortKey;
        filtered = CSStore.sortItems(filtered, sortKeyFn, filters.sortDir);

        // Update sort indicators
        document.querySelectorAll('th.sortable[data-sort]').forEach((th) => {
            const icon = th.querySelector('.sort-icon');
            const key = th.getAttribute('data-sort');
            icon.textContent = key === filters.sortKey ? (filters.sortDir === 'asc' ? ' ▲' : ' ▼') : '';
        });

        const meta = CSStore.paginate(filtered, filters.page, filters.pageSize);
        filters.page = meta.page;

        if (!meta.items.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center max-w-sm mx-auto">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                <i data-lucide="package-search" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">No matching products found</p>
                            <p class="text-xs text-slate-500 mt-1">Try adjusting your search keywords or clear the category/status filters.</p>
                        </div>
                    </td>
                </tr>
            `;
            pagEl.innerHTML = '';
            CSStore.refreshIcons();
            return;
        }

        tbody.innerHTML = meta.items.map((p) => {
            const st = CSStore.getStockStatus(p);
            const qtyClass = st === 'Out of Stock'
                ? 'text-red-600 font-bold'
                : (st === 'Low Stock' ? 'text-amber-700 font-bold' : 'text-slate-800 font-semibold');
            const rowBg = st === 'Out of Stock' ? 'bg-red-50/20' : '';

            return `
                <tr class="hover:bg-slate-50/80 transition ${rowBg}">
                    <td class="px-4 py-3.5 font-semibold text-[#172B4D] whitespace-nowrap">${CSStore.escapeHtml(p.id)}</td>
                    <td class="px-4 py-3.5">
                        <p class="font-semibold text-slate-800">${CSStore.escapeHtml(p.name)}</p>
                        <p class="text-xs text-slate-400">SKU: ${CSStore.escapeHtml(p.sku)}</p>
                    </td>
                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.escapeHtml(p.category)}</td>
                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.escapeHtml(p.unit)}</td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <span class="${qtyClass}">${CSStore.formatNumber(p.quantity)}</span>
                        <span class="block text-[11px] text-slate-400">Min: ${p.minStock}</span>
                    </td>
                    <td class="px-4 py-3.5 text-right text-slate-600 whitespace-nowrap">${CSStore.formatCurrency(p.unitCost)}</td>
                    <td class="px-4 py-3.5 text-right font-semibold text-slate-800 whitespace-nowrap">${CSStore.formatCurrency(p.sellingPrice)}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">${CSStore.statusBadge(st)}</td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            <button type="button" data-action="view" data-id="${CSStore.escapeHtml(p.id)}" title="View Details"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                            <button type="button" data-action="edit" data-id="${CSStore.escapeHtml(p.id)}" title="Edit Product"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#3B5B7A] hover:bg-blue-50 transition">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <button type="button" data-action="delete" data-id="${CSStore.escapeHtml(p.id)}" title="Delete Product"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('button[data-action]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                const id = btn.getAttribute('data-id');
                if (action === 'view') openViewModal(id);
                if (action === 'edit') openEditModal(id);
                if (action === 'delete') openDeleteModal(id);
            });
        });

        CSStore.renderPagination(pagEl, meta, (nextPage) => {
            filters.page = nextPage;
            renderTable();
        });
        CSStore.refreshIcons();
    }
})();
