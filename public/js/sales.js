(function () {
    'use strict';

    let state = CSStore.loadState();
    let filters = {
        search: '',
        customer: '',
        date: '',
        orderStatus: '',
        paymentStatus: '',
        sortKey: 'orderDate',
        sortDir: 'desc',
        page: 1,
        pageSize: 8
    };
    let cancelTargetId = null;
    let viewingOrderId = null;

    document.addEventListener('DOMContentLoaded', () => {
        populateCustomerFilter();
        bindEvents();

        const params = new URLSearchParams(window.location.search);
        if (params.get('view')) {
            openViewModal(params.get('view'));
        }

        renderAll();
    });

    function populateCustomerFilter() {
        const sel = document.getElementById('so-filter-customer');
        const current = sel.value;
        sel.innerHTML = '<option value="">All Customers</option>';
        const names = [...new Set((state.salesOrders || []).map((o) => o.customerName))].sort();
        names.forEach((name) => {
            sel.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(name)}">${CSStore.escapeHtml(name)}</option>`);
        });
        sel.value = current;
    }

    function bindEvents() {
        document.getElementById('so-search').addEventListener('input', (e) => {
            filters.search = e.target.value.trim().toLowerCase();
            filters.page = 1;
            renderTable();
        });
        document.getElementById('so-filter-customer').addEventListener('change', (e) => {
            filters.customer = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('so-filter-date').addEventListener('change', (e) => {
            filters.date = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('so-filter-order-status').addEventListener('change', (e) => {
            filters.orderStatus = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('so-filter-payment-status').addEventListener('change', (e) => {
            filters.paymentStatus = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('so-reset-filters').addEventListener('click', () => {
            filters.search = '';
            filters.customer = '';
            filters.date = '';
            filters.orderStatus = '';
            filters.paymentStatus = '';
            filters.page = 1;
            document.getElementById('so-search').value = '';
            document.getElementById('so-filter-customer').value = '';
            document.getElementById('so-filter-date').value = '';
            document.getElementById('so-filter-order-status').value = '';
            document.getElementById('so-filter-payment-status').value = '';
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

        document.getElementById('sales-modal-print-btn').addEventListener('click', () => {
            const order = state.salesOrders.find((o) => o.id === viewingOrderId);
            if (!order) return;
            CSStore.printHtml(buildPrintableOrderHtml(order));
        });

        document.getElementById('confirm-cancel-so-btn').addEventListener('click', () => {
            if (!cancelTargetId) return;
            const order = state.salesOrders.find((o) => o.id === cancelTargetId);
            if (order) {
                order.orderStatus = 'Cancelled';
                CSStore.saveState(state);
                CSStore.toast(`Sales Order ${order.id} has been cancelled.`, 'warning');
            }
            CSStore.closeModal('sales-cancel-modal');
            cancelTargetId = null;
            renderAll();
        });
    }

    function buildPrintableOrderHtml(order) {
        const subtotal = CSStore.calcOrderSubtotal(order.items);
        const discount = Number(order.discount) || 0;
        const grandTotal = CSStore.calcSalesOrderTotal(order);
        const company = state.company || CSStore.DEFAULT_COMPANY;

        const rows = (order.items || []).map((item, idx) => `
            <tr>
                <td style="padding:8px 10px;border-bottom:1px solid #E2E8F0;">${idx + 1}</td>
                <td style="padding:8px 10px;border-bottom:1px solid #E2E8F0;font-weight:600;">${CSStore.escapeHtml(item.name)}</td>
                <td style="padding:8px 10px;border-bottom:1px solid #E2E8F0;">${CSStore.escapeHtml(item.unit)}</td>
                <td style="padding:8px 10px;border-bottom:1px solid #E2E8F0;text-align:right;">${CSStore.formatNumber(item.quantity)}</td>
                <td style="padding:8px 10px;border-bottom:1px solid #E2E8F0;text-align:right;">${CSStore.formatCurrency(item.unitPrice)}</td>
                <td style="padding:8px 10px;border-bottom:1px solid #E2E8F0;text-align:right;font-weight:600;">${CSStore.formatCurrency(item.quantity * item.unitPrice)}</td>
            </tr>
        `).join('');

        return `
            <div style="font-family:Inter,sans-serif;color:#1E293B;max-width:780px;margin:0 auto;">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;border-bottom:2px solid #172B4D;padding-bottom:14px;margin-bottom:18px;">
                    <div>
                        <h1 style="margin:0;font-size:20px;font-weight:700;color:#172B4D;">${CSStore.escapeHtml(company.name)}</h1>
                        <p style="margin:4px 0 0;font-size:12px;color:#475569;">${CSStore.escapeHtml(company.address)}</p>
                        <p style="margin:2px 0 0;font-size:12px;color:#475569;">Tel: ${CSStore.escapeHtml(company.phone)} | TIN: ${CSStore.escapeHtml(company.tin)}</p>
                    </div>
                    <div style="text-align:right;">
                        <p style="margin:0;font-size:18px;font-weight:700;color:#172B4D;">SALES ORDER</p>
                        <p style="margin:4px 0 0;font-size:13px;font-weight:700;color:#3B5B7A;">${CSStore.escapeHtml(order.id)}</p>
                        <p style="margin:2px 0 0;font-size:12px;color:#475569;">Date: ${CSStore.formatDate(order.orderDate)}</p>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;font-size:12px;">
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:12px;">
                        <p style="margin:0 0 4px;font-weight:700;color:#475569;text-transform:uppercase;font-size:10px;">Customer Details</p>
                        <p style="margin:0;font-weight:700;font-size:13px;color:#0F172A;">${CSStore.escapeHtml(order.customerName)}</p>
                        <p style="margin:3px 0 0;color:#475569;">Contact: ${CSStore.escapeHtml(order.contactNumber)}</p>
                        <p style="margin:3px 0 0;color:#475569;">${CSStore.escapeHtml(order.address)}</p>
                    </div>
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:12px;">
                        <p style="margin:0 0 4px;font-weight:700;color:#475569;text-transform:uppercase;font-size:10px;">Order &amp; Payment Info</p>
                        <p style="margin:0;color:#334155;">Payment Method: <strong>${CSStore.escapeHtml(order.paymentMethod)}</strong></p>
                        <p style="margin:4px 0 0;color:#334155;">Payment Status: <strong>${CSStore.escapeHtml(order.paymentStatus)}</strong></p>
                        <p style="margin:4px 0 0;color:#334155;">Order Status: <strong>${CSStore.escapeHtml(order.orderStatus)}</strong></p>
                    </div>
                </div>
                <table style="width:100%;border-collapse:collapse;font-size:12px;margin-bottom:16px;">
                    <thead>
                        <tr style="background:#172B4D;color:#FFFFFF;">
                            <th style="padding:8px 10px;text-align:left;">#</th>
                            <th style="padding:8px 10px;text-align:left;">Item Description</th>
                            <th style="padding:8px 10px;text-align:left;">Unit</th>
                            <th style="padding:8px 10px;text-align:right;">Qty</th>
                            <th style="padding:8px 10px;text-align:right;">Unit Price</th>
                            <th style="padding:8px 10px;text-align:right;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:20px;font-size:12px;">
                    <div style="flex:1;">
                        <p style="margin:0;font-weight:700;color:#475569;font-size:11px;">ORDER NOTES</p>
                        <p style="margin:4px 0 0;color:#334155;">${CSStore.escapeHtml(order.notes || 'None')}</p>
                    </div>
                    <div style="width:240px;border:1px solid #E2E8F0;border-radius:8px;padding:10px 12px;background:#F8FAFC;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                            <span>Subtotal:</span><span>${CSStore.formatCurrency(subtotal)}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
                            <span>Discount:</span><span>-${CSStore.formatCurrency(discount)}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;border-top:1px solid #CBD5E1;padding-top:6px;font-weight:700;font-size:14px;color:#172B4D;">
                            <span>Grand Total:</span><span>${CSStore.formatCurrency(grandTotal)}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function openViewModal(id) {
        const order = state.salesOrders.find((o) => o.id === id);
        if (!order) return;
        viewingOrderId = id;
        const subtotal = CSStore.calcOrderSubtotal(order.items);
        const discount = Number(order.discount) || 0;
        const grandTotal = CSStore.calcSalesOrderTotal(order);

        document.getElementById('sales-modal-edit-link').href = `/sales/create?edit=${encodeURIComponent(order.id)}`;

        const rows = (order.items || []).map((item) => `
            <tr class="border-b border-slate-100 last:border-b-0">
                <td class="py-2.5 pr-3 font-medium text-slate-800">${CSStore.escapeHtml(item.name)}</td>
                <td class="py-2.5 px-2 text-slate-500">${CSStore.escapeHtml(item.unit)}</td>
                <td class="py-2.5 px-2 text-right font-medium text-slate-700">${CSStore.formatNumber(item.quantity)}</td>
                <td class="py-2.5 px-2 text-right text-slate-600">${CSStore.formatCurrency(item.unitPrice)}</td>
                <td class="py-2.5 pl-2 text-right font-semibold text-slate-800">${CSStore.formatCurrency(item.quantity * item.unitPrice)}</td>
            </tr>
        `).join('');

        document.getElementById('sales-view-body').innerHTML = `
            <div class="flex flex-wrap items-start justify-between gap-4 pb-4 border-b border-slate-200 mb-4">
                <div>
                    <p class="text-xs font-semibold text-[#3B5B7A]">Order Number</p>
                    <h4 class="text-xl font-bold text-[#172B4D]">${CSStore.escapeHtml(order.id)}</h4>
                    <p class="text-xs text-slate-500 mt-0.5">Order Date: ${CSStore.formatDate(order.orderDate)}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    ${CSStore.statusBadge(order.paymentStatus)}
                    ${CSStore.statusBadge(order.orderStatus)}
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-5">
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Customer Information</p>
                    <p class="text-sm font-bold text-slate-800 mt-1">${CSStore.escapeHtml(order.customerName)}</p>
                    <p class="text-xs text-slate-600 mt-0.5">${CSStore.escapeHtml(order.contactNumber)}</p>
                    <p class="text-xs text-slate-500 mt-0.5">${CSStore.escapeHtml(order.address)}</p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Payment &amp; Notes</p>
                    <p class="text-xs text-slate-700 mt-1">Method: <span class="font-semibold">${CSStore.escapeHtml(order.paymentMethod)}</span></p>
                    <p class="text-xs text-slate-600 mt-1.5">${CSStore.escapeHtml(order.notes || 'No order notes added.')}</p>
                </div>
            </div>

            <div class="border border-slate-200 rounded-xl overflow-hidden mb-4">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="py-2.5 px-3">Product</th>
                            <th class="py-2.5 px-2">Unit</th>
                            <th class="py-2.5 px-2 text-right">Qty</th>
                            <th class="py-2.5 px-2 text-right">Unit Price</th>
                            <th class="py-2.5 px-3 text-right">Line Total</th>
                        </tr>
                    </thead>
                    <tbody class="px-3">${rows}</tbody>
                </table>
            </div>

            <div class="flex justify-end">
                <div class="w-full sm:w-64 bg-slate-50 border border-slate-200 rounded-xl p-3.5 space-y-1.5 text-sm">
                    <div class="flex justify-between text-slate-600">
                        <span>Subtotal</span>
                        <span>${CSStore.formatCurrency(subtotal)}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Discount</span>
                        <span class="text-red-600">-${CSStore.formatCurrency(discount)}</span>
                    </div>
                    <div class="flex justify-between pt-2 border-t border-slate-200 font-bold text-[#172B4D] text-base">
                        <span>Grand Total</span>
                        <span>${CSStore.formatCurrency(grandTotal)}</span>
                    </div>
                </div>
            </div>
        `;
        CSStore.openModal('sales-view-modal');
    }

    function openCancelModal(id) {
        const order = state.salesOrders.find((o) => o.id === id);
        if (!order) return;
        cancelTargetId = id;
        document.getElementById('cancel-so-number').textContent = `${order.id} (${order.customerName})`;
        CSStore.openModal('sales-cancel-modal');
    }

    function renderAll() {
        renderKPIs();
        renderTable();
    }

    function renderKPIs() {
        const container = document.getElementById('sales-kpis');
        const orders = state.salesOrders || [];
        const totalOrders = orders.length;
        const pending = orders.filter((o) => o.orderStatus === 'Pending').length;
        const processing = orders.filter((o) => o.orderStatus === 'Processing' || o.orderStatus === 'Ready for Pickup').length;
        const completed = orders.filter((o) => o.orderStatus === 'Completed' || o.orderStatus === 'Delivered').length;
        const totalSales = orders
            .filter((o) => o.orderStatus !== 'Cancelled')
            .reduce((sum, o) => sum + CSStore.calcSalesOrderTotal(o), 0);

        const cards = [
            { label: 'Total Sales Orders', val: CSStore.formatNumber(totalOrders), icon: 'shopping-bag', color: 'bg-blue-50 text-[#172B4D]' },
            { label: 'Pending Orders', val: CSStore.formatNumber(pending), icon: 'clock', color: 'bg-amber-50 text-amber-600' },
            { label: 'Processing Orders', val: CSStore.formatNumber(processing), icon: 'loader', color: 'bg-sky-50 text-sky-600' },
            { label: 'Completed Orders', val: CSStore.formatNumber(completed), icon: 'check-circle-2', color: 'bg-emerald-50 text-emerald-600' },
            { label: 'Total Sales Amount', val: CSStore.formatCurrency(totalSales), icon: 'banknote', color: 'bg-emerald-50 text-emerald-700' }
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
        const tbody = document.getElementById('sales-tbody');
        const pagEl = document.getElementById('sales-pagination');

        let filtered = (state.salesOrders || []).filter((o) => {
            if (filters.customer && o.customerName !== filters.customer) return false;
            if (filters.date && o.orderDate !== filters.date) return false;
            if (filters.orderStatus && o.orderStatus !== filters.orderStatus) return false;
            if (filters.paymentStatus && o.paymentStatus !== filters.paymentStatus) return false;
            if (filters.search) {
                const hay = `${o.id} ${o.customerName} ${o.contactNumber}`.toLowerCase();
                if (!hay.includes(filters.search)) return false;
            }
            return true;
        });

        const sortMap = {
            itemCount: (o) => (o.items || []).length,
            totalAmount: (o) => CSStore.calcSalesOrderTotal(o)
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
                        <div class="flex flex-col items-center max-w-sm mx-auto">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-3">
                                <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                            </div>
                            <p class="text-sm font-semibold text-slate-700">No sales orders match your filters</p>
                            <p class="text-xs text-slate-500 mt-1">Adjust your filter options or create a new customer sales order.</p>
                        </div>
                    </td>
                </tr>
            `;
            pagEl.innerHTML = '';
            CSStore.refreshIcons();
            return;
        }

        tbody.innerHTML = meta.items.map((o) => {
            const total = CSStore.calcSalesOrderTotal(o);
            const itemCount = (o.items || []).length;
            const isCancelled = o.orderStatus === 'Cancelled';

            return `
                <tr class="hover:bg-slate-50/80 transition ${isCancelled ? 'opacity-65' : ''}">
                    <td class="px-4 py-3.5 font-semibold text-[#172B4D] whitespace-nowrap">${CSStore.escapeHtml(o.id)}</td>
                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.formatDate(o.orderDate)}</td>
                    <td class="px-4 py-3.5">
                        <p class="font-semibold text-slate-800">${CSStore.escapeHtml(o.customerName)}</p>
                        <p class="text-xs text-slate-400">${CSStore.escapeHtml(o.contactNumber)}</p>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">${itemCount} ${itemCount === 1 ? 'item' : 'items'}</span>
                    </td>
                    <td class="px-4 py-3.5 text-right font-bold text-slate-800 whitespace-nowrap">${CSStore.formatCurrency(total)}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">${CSStore.statusBadge(o.paymentStatus)}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">${CSStore.statusBadge(o.orderStatus)}</td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            <button type="button" data-action="view" data-id="${CSStore.escapeHtml(o.id)}" title="View / Print Order"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                            <a href="/sales/create?edit=${encodeURIComponent(o.id)}" title="Edit Order"
                               class="p-1.5 rounded-lg text-slate-500 hover:text-[#3B5B7A] hover:bg-blue-50 transition">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <button type="button" data-action="print" data-id="${CSStore.escapeHtml(o.id)}" title="Print Slip"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                            </button>
                            ${!isCancelled ? `
                                <button type="button" data-action="cancel" data-id="${CSStore.escapeHtml(o.id)}" title="Cancel Order"
                                        class="p-1.5 rounded-lg text-slate-500 hover:text-red-600 hover:bg-red-50 transition">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                                </button>
                            ` : ''}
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
                if (action === 'print') {
                    const order = state.salesOrders.find((o) => o.id === id);
                    if (order) CSStore.printHtml(buildPrintableOrderHtml(order));
                }
                if (action === 'cancel') openCancelModal(id);
            });
        });

        CSStore.renderPagination(pagEl, meta, (nextPage) => {
            filters.page = nextPage;
            renderTable();
        });
        CSStore.refreshIcons();
    }
})();
