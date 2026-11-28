(function () {
    'use strict';

    let state = CSStore.loadState();
    let filters = {
        search: '',
        status: '',
        sortKey: 'id',
        sortDir: 'asc',
        page: 1,
        pageSize: 8
    };
    let viewingSupplierId = null;

    document.addEventListener('DOMContentLoaded', () => {
        bindEvents();
        renderTable();
    });

    function bindEvents() {
        document.getElementById('sup-search').addEventListener('input', (e) => {
            filters.search = e.target.value.trim().toLowerCase();
            filters.page = 1;
            renderTable();
        });
        document.getElementById('sup-filter-status').addEventListener('change', (e) => {
            filters.status = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('sup-reset-filters').addEventListener('click', () => {
            filters.search = '';
            filters.status = '';
            filters.page = 1;
            document.getElementById('sup-search').value = '';
            document.getElementById('sup-filter-status').value = '';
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

        document.getElementById('btn-add-supplier').addEventListener('click', openAddModal);
        document.getElementById('supplier-form').addEventListener('submit', handleFormSubmit);
        document.getElementById('sup-view-edit-btn').addEventListener('click', () => {
            if (!viewingSupplierId) return;
            CSStore.closeModal('supplier-view-modal');
            openEditModal(viewingSupplierId);
        });
    }

    function openAddModal() {
        document.getElementById('supplier-modal-title').textContent = 'Add New Supplier';
        document.getElementById('sup-submit-btn').textContent = 'Add Supplier';
        document.getElementById('supplier-form').reset();
        document.getElementById('sup-edit-id').value = '';
        document.getElementById('sup-status').value = 'Active';
        CSStore.openModal('supplier-form-modal');
    }

    function openEditModal(id) {
        const s = state.suppliers.find((item) => item.id === id);
        if (!s) return;
        document.getElementById('supplier-modal-title').textContent = `Edit Supplier (${s.id})`;
        document.getElementById('sup-submit-btn').textContent = 'Save Changes';
        document.getElementById('sup-edit-id').value = s.id;
        document.getElementById('sup-name').value = s.name;
        document.getElementById('sup-contact-person').value = s.contactPerson;
        document.getElementById('sup-phone').value = s.phone;
        document.getElementById('sup-email').value = s.email;
        document.getElementById('sup-status').value = s.status;
        document.getElementById('sup-address').value = s.address;
        CSStore.openModal('supplier-form-modal');
    }

    function handleFormSubmit(e) {
        e.preventDefault();
        const editId = document.getElementById('sup-edit-id').value.trim();
        const payload = {
            name: document.getElementById('sup-name').value.trim(),
            contactPerson: document.getElementById('sup-contact-person').value.trim(),
            phone: document.getElementById('sup-phone').value.trim(),
            email: document.getElementById('sup-email').value.trim(),
            status: document.getElementById('sup-status').value,
            address: document.getElementById('sup-address').value.trim()
        };

        if (editId) {
            const idx = state.suppliers.findIndex((s) => s.id === editId);
            if (idx !== -1) {
                state.suppliers[idx] = Object.assign({}, state.suppliers[idx], payload);
                CSStore.toast(`Updated supplier "${payload.name}".`, 'success');
            }
        } else {
            const newSup = Object.assign({ id: CSStore.nextId('SUP-', state.suppliers, 3) }, payload);
            state.suppliers.unshift(newSup);
            CSStore.toast(`Added supplier "${payload.name}" (${newSup.id}).`, 'success');
        }

        CSStore.saveState(state);
        CSStore.closeModal('supplier-form-modal');
        renderTable();
    }

    function openViewModal(id) {
        const s = state.suppliers.find((item) => item.id === id);
        if (!s) return;
        viewingSupplierId = id;
        const poCount = (state.purchaseOrders || []).filter((po) => po.supplierId === s.id).length;
        const prCount = (state.purchaseRequests || []).filter((pr) => pr.supplierId === s.id).length;

        document.getElementById('supplier-view-body').innerHTML = `
            <div class="flex items-start justify-between gap-3 pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs font-semibold text-[#3B5B7A]">${CSStore.escapeHtml(s.id)}</span>
                    <h4 class="text-lg font-bold text-[#172B4D] mt-0.5">${CSStore.escapeHtml(s.name)}</h4>
                </div>
                ${CSStore.statusBadge(s.status)}
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Contact Person</p>
                    <p class="font-semibold text-slate-800 mt-0.5">${CSStore.escapeHtml(s.contactPerson)}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Contact Number</p>
                    <p class="font-semibold text-slate-800 mt-0.5">${CSStore.escapeHtml(s.phone)}</p>
                </div>
                <div class="sm:col-span-2 bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Email Address</p>
                    <p class="font-semibold text-slate-800 mt-0.5">${CSStore.escapeHtml(s.email)}</p>
                </div>
                <div class="sm:col-span-2 bg-slate-50 rounded-xl p-3">
                    <p class="text-xs text-slate-500">Business Address</p>
                    <p class="text-slate-700 mt-0.5">${CSStore.escapeHtml(s.address)}</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3 text-center">
                <div class="border border-slate-200 rounded-xl p-3">
                    <p class="text-xl font-bold text-[#172B4D]">${prCount}</p>
                    <p class="text-xs text-slate-500">Purchase Requests</p>
                </div>
                <div class="border border-slate-200 rounded-xl p-3">
                    <p class="text-xl font-bold text-[#172B4D]">${poCount}</p>
                    <p class="text-xs text-slate-500">Purchase Orders</p>
                </div>
            </div>
        `;
        CSStore.openModal('supplier-view-modal');
    }

    function renderTable() {
        const tbody = document.getElementById('suppliers-tbody');
        const pagEl = document.getElementById('suppliers-pagination');

        let filtered = (state.suppliers || []).filter((s) => {
            if (filters.status && s.status !== filters.status) return false;
            if (filters.search) {
                const hay = `${s.id} ${s.name} ${s.contactPerson} ${s.email} ${s.address}`.toLowerCase();
                if (!hay.includes(filters.search)) return false;
            }
            return true;
        });

        filtered = CSStore.sortItems(filtered, filters.sortKey, filters.sortDir);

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
                        <p class="text-sm font-semibold text-slate-700">No suppliers match your search</p>
                        <p class="text-xs text-slate-500 mt-1">Try another search term or add a new supplier.</p>
                    </td>
                </tr>
            `;
            pagEl.innerHTML = '';
            return;
        }

        tbody.innerHTML = meta.items.map((s) => `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="px-4 py-3.5 font-semibold text-[#172B4D] whitespace-nowrap">${CSStore.escapeHtml(s.id)}</td>
                <td class="px-4 py-3.5 font-semibold text-slate-800">${CSStore.escapeHtml(s.name)}</td>
                <td class="px-4 py-3.5 text-slate-700 whitespace-nowrap">${CSStore.escapeHtml(s.contactPerson)}</td>
                <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.escapeHtml(s.phone)}</td>
                <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.escapeHtml(s.email)}</td>
                <td class="px-4 py-3.5 text-slate-600 max-w-xs truncate" title="${CSStore.escapeHtml(s.address)}">${CSStore.escapeHtml(s.address)}</td>
                <td class="px-4 py-3.5 whitespace-nowrap">${CSStore.statusBadge(s.status)}</td>
                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                    <div class="inline-flex items-center gap-1">
                        <button type="button" data-action="view" data-id="${CSStore.escapeHtml(s.id)}" title="View Supplier"
                                class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                        <button type="button" data-action="edit" data-id="${CSStore.escapeHtml(s.id)}" title="Edit Supplier"
                                class="p-1.5 rounded-lg text-slate-500 hover:text-[#3B5B7A] hover:bg-blue-50 transition">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');

        tbody.querySelectorAll('button[data-action]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const action = btn.getAttribute('data-action');
                const id = btn.getAttribute('data-id');
                if (action === 'view') openViewModal(id);
                if (action === 'edit') openEditModal(id);
            });
        });

        CSStore.renderPagination(pagEl, meta, (nextPage) => {
            filters.page = nextPage;
            renderTable();
        });
        CSStore.refreshIcons();
    }
})();
