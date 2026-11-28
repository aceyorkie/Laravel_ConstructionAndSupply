(function () {
    'use strict';

    let state = CSStore.loadState();
    let filters = {
        search: '',
        supplierId: '',
        status: '',
        sortKey: 'requestDate',
        sortDir: 'desc',
        page: 1,
        pageSize: 8
    };
    let formItems = [];
    let viewingPrId = null;

    document.addEventListener('DOMContentLoaded', () => {
        populateSupplierDropdowns();
        bindEvents();
        renderAll();
    });

    function populateSupplierDropdowns() {
        const filterSel = document.getElementById('pr-filter-supplier');
        const formSel = document.getElementById('pr-supplier');
        filterSel.innerHTML = '<option value="">All Suppliers</option>';
        formSel.innerHTML = '';

        (state.suppliers || []).forEach((s) => {
            filterSel.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(s.id)}">${CSStore.escapeHtml(s.name)}</option>`);
            formSel.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(s.id)}">${CSStore.escapeHtml(s.name)} (${CSStore.escapeHtml(s.status)})</option>`);
        });
    }

    function bindEvents() {
        document.getElementById('pr-search').addEventListener('input', (e) => {
            filters.search = e.target.value.trim().toLowerCase();
            filters.page = 1;
            renderTable();
        });
        document.getElementById('pr-filter-supplier').addEventListener('change', (e) => {
            filters.supplierId = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('pr-filter-status').addEventListener('change', (e) => {
            filters.status = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('pr-reset-filters').addEventListener('click', () => {
            filters.search = '';
            filters.supplierId = '';
            filters.status = '';
            filters.page = 1;
            document.getElementById('pr-search').value = '';
            document.getElementById('pr-filter-supplier').value = '';
            document.getElementById('pr-filter-status').value = '';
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

        document.getElementById('btn-add-pr').addEventListener('click', openAddPrModal);
        document.getElementById('pr-add-item-btn').addEventListener('click', () => {
            formItems.push(defaultPrItem());
            renderFormItems();
            recalcFormTotal();
        });
        document.getElementById('pr-form').addEventListener('submit', handleFormSubmit);

        document.getElementById('pr-view-approve-btn').addEventListener('click', () => {
            const pr = state.purchaseRequests.find((r) => r.id === viewingPrId);
            if (!pr) return;
            pr.status = 'Approved';
            CSStore.saveState(state);
            CSStore.toast(`${pr.id} has been approved.`, 'success');
            openViewModal(pr.id);
            renderAll();
        });
    }

    function defaultPrItem() {
        const p = state.products[0] || { id: '', name: '', unit: 'Piece', unitCost: 0 };
        return {
            productId: p.id,
            name: p.name,
            unit: p.unit,
            quantity: 10,
            unitCost: Number(p.unitCost) || 0
        };
    }

    function openAddPrModal() {
        document.getElementById('pr-modal-title').textContent = 'Create Purchase Request';
        document.getElementById('pr-submit-btn').textContent = 'Submit Purchase Request';
        document.getElementById('pr-form').reset();
        document.getElementById('pr-edit-id').value = '';
        document.getElementById('pr-request-date').value = CSStore.todayISO();
        const nextWeek = new Date(Date.now() + 5 * 86400000).toISOString().slice(0, 10);
        document.getElementById('pr-expected-date').value = nextWeek;
        document.getElementById('pr-requested-by').value = 'Juan Dela Cruz (Operations Manager)';
        document.getElementById('pr-status').value = 'Pending Approval';
        formItems = [defaultPrItem()];
        renderFormItems();
        recalcFormTotal();
        CSStore.openModal('pr-form-modal');
    }

    function openEditPrModal(id) {
        const pr = state.purchaseRequests.find((r) => r.id === id);
        if (!pr) return;
        document.getElementById('pr-modal-title').textContent = `Edit Purchase Request (${pr.id})`;
        document.getElementById('pr-submit-btn').textContent = 'Save Changes';
        document.getElementById('pr-edit-id').value = pr.id;
        document.getElementById('pr-supplier').value = pr.supplierId;
        document.getElementById('pr-request-date').value = pr.requestDate;
        document.getElementById('pr-expected-date').value = pr.expectedDate;
        document.getElementById('pr-requested-by').value = pr.requestedBy;
        document.getElementById('pr-status').value = pr.status;
        document.getElementById('pr-notes').value = pr.notes || '';
        formItems = (pr.items || []).map((i) => Object.assign({}, i));
        if (!formItems.length) formItems = [defaultPrItem()];
        renderFormItems();
        recalcFormTotal();
        CSStore.openModal('pr-form-modal');
    }

    function renderFormItems() {
        const tbody = document.getElementById('pr-items-tbody');
        const products = state.products || [];

        tbody.innerHTML = formItems.map((item, idx) => {
            const options = products.map((p) => {
                const sel = p.id === item.productId ? 'selected' : '';
                return `<option value="${CSStore.escapeHtml(p.id)}" ${sel}>${CSStore.escapeHtml(p.name)} (${CSStore.escapeHtml(p.unit)})</option>`;
            }).join('');
            const sub = (Number(item.quantity) || 0) * (Number(item.unitCost) || 0);

            return `
                <tr>
                    <td class="px-3 py-2">
                        <select data-pr-field="product" data-idx="${idx}" class="w-full px-2.5 py-1.5 text-xs border border-slate-200 rounded-lg bg-white">
                            ${options}
                        </select>
                    </td>
                    <td class="px-3 py-2">
                        <input type="number" min="1" step="1" data-pr-field="quantity" data-idx="${idx}" value="${item.quantity}"
                               class="w-full px-2.5 py-1.5 text-xs text-right border border-slate-200 rounded-lg">
                    </td>
                    <td class="px-3 py-2">
                        <input type="number" min="0" step="0.01" data-pr-field="unitCost" data-idx="${idx}" value="${item.unitCost}"
                               class="w-full px-2.5 py-1.5 text-xs text-right border border-slate-200 rounded-lg">
                    </td>
                    <td class="px-3 py-2 text-right font-semibold text-slate-800 whitespace-nowrap" data-pr-sub="${idx}">
                        ${CSStore.formatCurrency(sub)}
                    </td>
                    <td class="px-3 py-2 text-center">
                        <button type="button" data-pr-remove="${idx}" ${formItems.length <= 1 ? 'disabled' : ''}
                                class="p-1 text-slate-400 hover:text-red-600 disabled:opacity-30">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('select[data-pr-field="product"]').forEach((sel) => {
            sel.addEventListener('change', (e) => {
                const idx = parseInt(sel.getAttribute('data-idx'), 10);
                const prod = products.find((p) => p.id === e.target.value);
                if (prod) {
                    formItems[idx].productId = prod.id;
                    formItems[idx].name = prod.name;
                    formItems[idx].unit = prod.unit;
                    formItems[idx].unitCost = Number(prod.unitCost) || 0;
                    renderFormItems();
                    recalcFormTotal();
                }
            });
        });

        tbody.querySelectorAll('input[data-pr-field]').forEach((inp) => {
            inp.addEventListener('input', () => {
                const idx = parseInt(inp.getAttribute('data-idx'), 10);
                const field = inp.getAttribute('data-pr-field');
                formItems[idx][field] = Math.max(0, parseFloat(inp.value) || 0);
                const sub = (Number(formItems[idx].quantity) || 0) * (Number(formItems[idx].unitCost) || 0);
                const cell = tbody.querySelector(`[data-pr-sub="${idx}"]`);
                if (cell) cell.textContent = CSStore.formatCurrency(sub);
                recalcFormTotal();
            });
        });

        tbody.querySelectorAll('button[data-pr-remove]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (formItems.length <= 1) return;
                const idx = parseInt(btn.getAttribute('data-pr-remove'), 10);
                formItems.splice(idx, 1);
                renderFormItems();
                recalcFormTotal();
            });
        });
        CSStore.refreshIcons();
    }

    function recalcFormTotal() {
        const total = CSStore.calcOrderSubtotal(formItems);
        document.getElementById('pr-total-estimated').textContent = CSStore.formatCurrency(total);
    }

    function handleFormSubmit(e) {
        e.preventDefault();
        const editId = document.getElementById('pr-edit-id').value.trim();
        const supplierId = document.getElementById('pr-supplier').value;
        const sup = state.suppliers.find((s) => s.id === supplierId);

        const payload = {
            requestDate: document.getElementById('pr-request-date').value,
            expectedDate: document.getElementById('pr-expected-date').value,
            supplierId,
            supplierName: sup ? sup.name : 'Unknown Supplier',
            requestedBy: document.getElementById('pr-requested-by').value.trim(),
            status: document.getElementById('pr-status').value,
            notes: document.getElementById('pr-notes').value.trim(),
            items: formItems.map((i) => ({
                productId: i.productId,
                name: i.name,
                unit: i.unit,
                quantity: Math.max(1, Number(i.quantity) || 1),
                unitCost: Math.max(0, Number(i.unitCost) || 0)
            }))
        };

        if (editId) {
            const idx = state.purchaseRequests.findIndex((r) => r.id === editId);
            if (idx !== -1) {
                state.purchaseRequests[idx] = Object.assign({}, state.purchaseRequests[idx], payload);
                CSStore.toast(`Purchase Request ${editId} updated.`, 'success');
            }
        } else {
            const newPr = Object.assign({ id: CSStore.nextId('PR-2026-', state.purchaseRequests, 4) }, payload);
            state.purchaseRequests.unshift(newPr);
            CSStore.toast(`Purchase Request ${newPr.id} created.`, 'success');
        }

        CSStore.saveState(state);
        CSStore.closeModal('pr-form-modal');
        renderAll();
    }

    function openViewModal(id) {
        const pr = state.purchaseRequests.find((r) => r.id === id);
        if (!pr) return;
        viewingPrId = id;
        const totalCost = CSStore.calcOrderSubtotal(pr.items);

        const approveBtn = document.getElementById('pr-view-approve-btn');
        approveBtn.classList.toggle('hidden', !['Draft', 'Pending Approval'].includes(pr.status));
        document.getElementById('pr-view-convert-po-btn').href = `/purchase-orders/create?pr=${encodeURIComponent(pr.id)}`;

        const rows = (pr.items || []).map((i) => `
            <tr class="border-b border-slate-100 last:border-b-0">
                <td class="py-2.5 px-3 font-medium text-slate-800">${CSStore.escapeHtml(i.name)}</td>
                <td class="py-2.5 px-2 text-slate-500">${CSStore.escapeHtml(i.unit)}</td>
                <td class="py-2.5 px-2 text-right">${CSStore.formatNumber(i.quantity)}</td>
                <td class="py-2.5 px-2 text-right text-slate-600">${CSStore.formatCurrency(i.unitCost)}</td>
                <td class="py-2.5 px-3 text-right font-semibold text-slate-800">${CSStore.formatCurrency(i.quantity * i.unitCost)}</td>
            </tr>
        `).join('');

        document.getElementById('pr-view-body').innerHTML = `
            <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-slate-200">
                <div>
                    <p class="text-xs font-semibold text-[#3B5B7A]">Purchase Request</p>
                    <h4 class="text-xl font-bold text-[#172B4D]">${CSStore.escapeHtml(pr.id)}</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Requested: ${CSStore.formatDate(pr.requestDate)} &bull; Expected: ${CSStore.formatDate(pr.expectedDate)}</p>
                </div>
                ${CSStore.statusBadge(pr.status)}
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-slate-400 uppercase font-semibold">Supplier</p>
                    <p class="text-sm font-bold text-slate-800 mt-1">${CSStore.escapeHtml(pr.supplierName)}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-slate-400 uppercase font-semibold">Requested By</p>
                    <p class="text-sm font-semibold text-slate-800 mt-1">${CSStore.escapeHtml(pr.requestedBy)}</p>
                </div>
            </div>
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="py-2.5 px-3">Product</th>
                            <th class="py-2.5 px-2">Unit</th>
                            <th class="py-2.5 px-2 text-right">Qty</th>
                            <th class="py-2.5 px-2 text-right">Est. Unit Cost</th>
                            <th class="py-2.5 px-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
            </div>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50 border border-slate-200 rounded-xl p-3.5">
                <p class="text-xs text-slate-600"><span class="font-semibold">Remarks:</span> ${CSStore.escapeHtml(pr.notes || 'None')}</p>
                <p class="text-base font-bold text-[#172B4D] shrink-0">Total: ${CSStore.formatCurrency(totalCost)}</p>
            </div>
        `;
        CSStore.openModal('pr-view-modal');
    }

    function renderAll() {
        renderKPIs();
        renderTable();
    }

    function renderKPIs() {
        const container = document.getElementById('purchasing-kpis');
        const suppliers = state.suppliers || [];
        const prs = state.purchaseRequests || [];

        const totalSuppliers = suppliers.length;
        const totalPrs = prs.length;
        const pending = prs.filter((r) => ['Draft', 'Pending Approval'].includes(r.status)).length;
        const approved = prs.filter((r) => ['Approved', 'Ordered', 'Received'].includes(r.status)).length;
        const totalAmount = prs
            .filter((r) => r.status !== 'Cancelled')
            .reduce((sum, r) => sum + CSStore.calcOrderSubtotal(r.items), 0);

        const cards = [
            { label: 'Total Suppliers', val: CSStore.formatNumber(totalSuppliers), icon: 'building-2', color: 'bg-blue-50 text-[#172B4D]' },
            { label: 'Total Purchase Requests', val: CSStore.formatNumber(totalPrs), icon: 'clipboard-list', color: 'bg-slate-100 text-[#3B5B7A]' },
            { label: 'Pending Purchases', val: CSStore.formatNumber(pending), icon: 'clock', color: 'bg-amber-50 text-amber-600' },
            { label: 'Approved Purchases', val: CSStore.formatNumber(approved), icon: 'check-circle-2', color: 'bg-emerald-50 text-emerald-600' },
            { label: 'Total Purchase Amount', val: CSStore.formatCurrency(totalAmount), icon: 'wallet', color: 'bg-emerald-50 text-emerald-700' }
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
        const tbody = document.getElementById('pr-tbody');
        const pagEl = document.getElementById('pr-pagination');

        let filtered = (state.purchaseRequests || []).filter((r) => {
            if (filters.supplierId && r.supplierId !== filters.supplierId) return false;
            if (filters.status && r.status !== filters.status) return false;
            if (filters.search) {
                const hay = `${r.id} ${r.supplierName} ${r.requestedBy}`.toLowerCase();
                if (!hay.includes(filters.search)) return false;
            }
            return true;
        });

        const sortMap = {
            itemCount: (r) => (r.items || []).length,
            estimatedCost: (r) => CSStore.calcOrderSubtotal(r.items)
        };
        filtered = CSStore.sortItems(filtered, sortMap[filters.sortKey] || filters.sortKey, filters.sortDir);

        document.querySelectorAll('th.sortable[data-sort]').forEach((th) => {
            const key = th.getAttribute('data-sort');
            th.querySelector('.sort-icon').textContent = key === filters.sortKey ? (filters.sortDir === 'asc' ? ' ▲' : ' ▼') : '';
        });

        const meta = CSStore.paginate(filtered, filters.page, filters.pageSize);
        filters.page = meta.page;

        if (!meta.items.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">No purchase requests found</p>
                        <p class="text-xs text-slate-500 mt-1">Clear filters or create a new purchase request.</p>
                    </td>
                </tr>
            `;
            pagEl.innerHTML = '';
            return;
        }

        tbody.innerHTML = meta.items.map((r) => {
            const estCost = CSStore.calcOrderSubtotal(r.items);
            const count = (r.items || []).length;
            return `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 font-semibold text-[#172B4D] whitespace-nowrap">${CSStore.escapeHtml(r.id)}</td>
                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.formatDate(r.requestDate)}</td>
                    <td class="px-4 py-3.5 font-medium text-slate-800">${CSStore.escapeHtml(r.supplierName)}</td>
                    <td class="px-4 py-3.5 text-slate-600">${CSStore.escapeHtml(r.requestedBy)}</td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">${count} ${count === 1 ? 'item' : 'items'}</span>
                    </td>
                    <td class="px-4 py-3.5 text-right font-bold text-slate-800 whitespace-nowrap">${CSStore.formatCurrency(estCost)}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">${CSStore.statusBadge(r.status)}</td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            <button type="button" data-action="view" data-id="${CSStore.escapeHtml(r.id)}" title="View Details"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                            <button type="button" data-action="edit" data-id="${CSStore.escapeHtml(r.id)}" title="Edit Request"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#3B5B7A] hover:bg-blue-50 transition">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </button>
                            <a href="/purchase-orders/create?pr=${encodeURIComponent(r.id)}" title="Convert to P.O."
                               class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition">
                                <i data-lucide="file-plus-2" class="w-4 h-4"></i>
                            </a>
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
                if (action === 'edit') openEditPrModal(id);
            });
        });

        CSStore.renderPagination(pagEl, meta, (nextPage) => {
            filters.page = nextPage;
            renderTable();
        });
        CSStore.refreshIcons();
    }
})();
