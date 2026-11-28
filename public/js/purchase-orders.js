(function () {
    'use strict';

    let state = CSStore.loadState();
    let filters = {
        search: '',
        supplierId: '',
        date: '',
        status: '',
        sortKey: 'poDate',
        sortDir: 'desc',
        page: 1,
        pageSize: 8
    };
    let viewingPoId = null;

    document.addEventListener('DOMContentLoaded', () => {
        populateSupplierFilter();
        bindEvents();

        const params = new URLSearchParams(window.location.search);
        if (params.get('view')) {
            openViewModal(params.get('view'));
        }

        renderAll();
    });

    function populateSupplierFilter() {
        const sel = document.getElementById('po-filter-supplier');
        sel.innerHTML = '<option value="">All Suppliers</option>';
        (state.suppliers || []).forEach((s) => {
            sel.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(s.id)}">${CSStore.escapeHtml(s.name)}</option>`);
        });
    }

    function bindEvents() {
        document.getElementById('po-search').addEventListener('input', (e) => {
            filters.search = e.target.value.trim().toLowerCase();
            filters.page = 1;
            renderTable();
        });
        document.getElementById('po-filter-supplier').addEventListener('change', (e) => {
            filters.supplierId = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('po-filter-date').addEventListener('change', (e) => {
            filters.date = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('po-filter-status').addEventListener('change', (e) => {
            filters.status = e.target.value;
            filters.page = 1;
            renderTable();
        });
        document.getElementById('po-reset-filters').addEventListener('click', () => {
            filters.search = '';
            filters.supplierId = '';
            filters.date = '';
            filters.status = '';
            filters.page = 1;
            document.getElementById('po-search').value = '';
            document.getElementById('po-filter-supplier').value = '';
            document.getElementById('po-filter-date').value = '';
            document.getElementById('po-filter-status').value = '';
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

        document.getElementById('po-modal-print-btn').addEventListener('click', () => {
            const docEl = document.getElementById('po-document-preview');
            if (docEl) CSStore.printHtml(docEl.innerHTML);
        });

        document.getElementById('po-modal-pdf-btn').addEventListener('click', () => {
            const docEl = document.getElementById('po-document-preview');
            if (docEl && viewingPoId) {
                CSStore.downloadPdfFromElement(docEl, `${viewingPoId}.pdf`);
            }
        });
    }

    function buildPODocumentHtml(po) {
        const company = state.company || CSStore.DEFAULT_COMPANY;
        const totals = CSStore.calcPOTotal(po);
        const rows = (po.items || []).map((item, idx) => `
            <tr style="border-bottom:1px solid #E2E8F0;">
                <td style="padding:10px 8px;color:#64748B;">${idx + 1}</td>
                <td style="padding:10px 8px;font-weight:600;color:#1E293B;">${CSStore.escapeHtml(item.name)}</td>
                <td style="padding:10px 8px;text-align:right;">${CSStore.formatNumber(item.quantity)}</td>
                <td style="padding:10px 8px;">${CSStore.escapeHtml(item.unit)}</td>
                <td style="padding:10px 8px;text-align:right;">${CSStore.formatCurrency(item.unitPrice)}</td>
                <td style="padding:10px 8px;text-align:right;font-weight:600;color:#0F172A;">${CSStore.formatCurrency(item.quantity * item.unitPrice)}</td>
            </tr>
        `).join('');

        return `
            <div style="font-family:Inter,sans-serif;color:#1E293B;">
                <!-- Header -->
                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:16px;border-bottom:3px solid #172B4D;padding-bottom:16px;margin-bottom:20px;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <img src="/images/logo.svg" alt="Logo" style="width:44px;height:44px;border-radius:10px;">
                        <div>
                            <h1 style="margin:0;font-size:18px;font-weight:700;color:#172B4D;">${CSStore.escapeHtml(company.name)}</h1>
                            <p style="margin:2px 0 0;font-size:11px;color:#475569;">${CSStore.escapeHtml(company.address)}</p>
                            <p style="margin:2px 0 0;font-size:11px;color:#475569;">Tel: ${CSStore.escapeHtml(company.phone)} &bull; TIN: ${CSStore.escapeHtml(company.tin)}</p>
                        </div>
                    </div>
                    <div style="text-align:right;">
                        <div style="font-size:20px;font-weight:800;letter-spacing:0.04em;color:#172B4D;">PURCHASE ORDER</div>
                        <div style="font-size:14px;font-weight:700;color:#D97706;margin-top:2px;">${CSStore.escapeHtml(po.id)}</div>
                        <div style="font-size:11px;color:#475569;margin-top:4px;">P.O. Date: <strong>${CSStore.formatDate(po.poDate)}</strong></div>
                        <div style="font-size:11px;color:#475569;">Expected Delivery: <strong>${CSStore.formatDate(po.expectedDate)}</strong></div>
                    </div>
                </div>

                <!-- Supplier & Delivery Addresses -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:20px;font-size:12px;">
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:12px;">
                        <p style="margin:0 0 6px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#64748B;">Supplier (Vendor)</p>
                        <p style="margin:0;font-weight:700;font-size:13px;color:#172B4D;">${CSStore.escapeHtml(po.supplierName)}</p>
                        <p style="margin:4px 0 0;color:#334155;">Attn: ${CSStore.escapeHtml(po.supplierContact || 'Sales Department')}</p>
                        <p style="margin:2px 0 0;color:#475569;">${CSStore.escapeHtml(po.supplierPhone || '')} ${po.supplierEmail ? '• ' + CSStore.escapeHtml(po.supplierEmail) : ''}</p>
                        <p style="margin:2px 0 0;color:#475569;">${CSStore.escapeHtml(po.supplierAddress || '')}</p>
                    </div>
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:12px;">
                        <p style="margin:0 0 6px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.06em;color:#64748B;">Deliver To (Ship To)</p>
                        <p style="margin:0;font-weight:700;font-size:13px;color:#172B4D;">${CSStore.escapeHtml(company.name)}</p>
                        <p style="margin:4px 0 0;color:#334155;">${CSStore.escapeHtml(po.deliveryAddress)}</p>
                        <p style="margin:6px 0 0;color:#475569;">Status: <strong>${CSStore.escapeHtml(po.status)}</strong></p>
                    </div>
                </div>

                <!-- Line Items -->
                <table style="width:100%;border-collapse:collapse;font-size:12px;margin-bottom:18px;">
                    <thead>
                        <tr style="background:#172B4D;color:#FFFFFF;">
                            <th style="padding:9px 8px;text-align:left;width:36px;">#</th>
                            <th style="padding:9px 8px;text-align:left;">Product Description</th>
                            <th style="padding:9px 8px;text-align:right;width:70px;">Qty</th>
                            <th style="padding:9px 8px;text-align:left;width:80px;">Unit</th>
                            <th style="padding:9px 8px;text-align:right;width:110px;">Unit Price</th>
                            <th style="padding:9px 8px;text-align:right;width:120px;">Total Price</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>

                <!-- Terms & Totals -->
                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:28px;font-size:12px;">
                    <div style="flex:1;min-width:240px;">
                        <p style="margin:0 0 4px;font-size:11px;font-weight:700;text-transform:uppercase;color:#475569;">Terms and Conditions</p>
                        <p style="margin:0;white-space:pre-line;color:#475569;line-height:1.5;">${CSStore.escapeHtml(po.terms || 'Standard supply terms apply.')}</p>
                    </div>
                    <div style="width:260px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:10px;padding:12px;">
                        <div style="display:flex;justify-content:space-between;margin-bottom:6px;color:#475569;">
                            <span>Subtotal</span>
                            <span style="font-weight:600;color:#0F172A;">${CSStore.formatCurrency(totals.subtotal)}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px;color:#475569;">
                            <span>Tax (${po.includeTax ? (po.taxRate || 12) + '% VAT' : 'Exempt / None'})</span>
                            <span style="font-weight:600;color:#0F172A;">${CSStore.formatCurrency(totals.tax)}</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;border-top:2px solid #172B4D;padding-top:8px;font-size:15px;font-weight:800;color:#172B4D;">
                            <span>Grand Total</span>
                            <span>${CSStore.formatCurrency(totals.grandTotal)}</span>
                        </div>
                    </div>
                </div>

                <!-- Signature Areas -->
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;padding-top:16px;border-top:1px dashed #CBD5E1;font-size:12px;">
                    <div>
                        <p style="margin:0 0 28px;font-size:11px;font-weight:600;color:#64748B;text-transform:uppercase;">Prepared By:</p>
                        <div style="border-top:1px solid #334155;padding-top:6px;">
                            <p style="margin:0;font-weight:700;color:#0F172A;">${CSStore.escapeHtml(po.preparedBy || 'Purchasing Officer')}</p>
                            <p style="margin:2px 0 0;font-size:11px;color:#64748B;">Signature over Printed Name</p>
                        </div>
                    </div>
                    <div>
                        <p style="margin:0 0 28px;font-size:11px;font-weight:600;color:#64748B;text-transform:uppercase;">Approved By:</p>
                        <div style="border-top:1px solid #334155;padding-top:6px;">
                            <p style="margin:0;font-weight:700;color:#0F172A;">${CSStore.escapeHtml(po.approvedBy || 'Authorized Signatory')}</p>
                            <p style="margin:2px 0 0;font-size:11px;color:#64748B;">Operations Manager / Approver</p>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function openViewModal(id) {
        const po = state.purchaseOrders.find((p) => p.id === id);
        if (!po) return;
        viewingPoId = id;
        document.getElementById('po-modal-edit-link').href = `/purchase-orders/create?edit=${encodeURIComponent(po.id)}`;
        document.getElementById('po-document-preview').innerHTML = buildPODocumentHtml(po);
        CSStore.openModal('po-view-modal');
    }

    function renderAll() {
        renderKPIs();
        renderTable();
    }

    function renderKPIs() {
        const container = document.getElementById('po-kpis');
        const pos = state.purchaseOrders || [];
        const total = pos.length;
        const pending = pos.filter((p) => ['Draft', 'Pending'].includes(p.status)).length;
        const approved = pos.filter((p) => ['Approved', 'Sent to Supplier'].includes(p.status)).length;
        const delivered = pos.filter((p) => p.status === 'Delivered').length;
        const totalValue = pos
            .filter((p) => p.status !== 'Cancelled')
            .reduce((sum, p) => sum + CSStore.calcPOTotal(p).grandTotal, 0);

        const cards = [
            { label: 'Total Purchase Orders', val: CSStore.formatNumber(total), icon: 'file-text', color: 'bg-blue-50 text-[#172B4D]' },
            { label: 'Pending P.O.', val: CSStore.formatNumber(pending), icon: 'clock', color: 'bg-amber-50 text-amber-600' },
            { label: 'Approved P.O.', val: CSStore.formatNumber(approved), icon: 'badge-check', color: 'bg-sky-50 text-sky-600' },
            { label: 'Delivered P.O.', val: CSStore.formatNumber(delivered), icon: 'truck', color: 'bg-emerald-50 text-emerald-600' },
            { label: 'Total P.O. Value', val: CSStore.formatCurrency(totalValue), icon: 'banknote', color: 'bg-emerald-50 text-emerald-700' }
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
        const tbody = document.getElementById('po-tbody');
        const pagEl = document.getElementById('po-pagination');

        let filtered = (state.purchaseOrders || []).filter((p) => {
            if (filters.supplierId && p.supplierId !== filters.supplierId) return false;
            if (filters.date && p.poDate !== filters.date) return false;
            if (filters.status && p.status !== filters.status) return false;
            if (filters.search) {
                const hay = `${p.id} ${p.supplierName}`.toLowerCase();
                if (!hay.includes(filters.search)) return false;
            }
            return true;
        });

        const sortMap = {
            totalAmount: (p) => CSStore.calcPOTotal(p).grandTotal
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
                    <td colspan="7" class="px-6 py-12 text-center">
                        <p class="text-sm font-semibold text-slate-700">No purchase orders found</p>
                        <p class="text-xs text-slate-500 mt-1">Adjust your filters or create a new Purchase Order.</p>
                    </td>
                </tr>
            `;
            pagEl.innerHTML = '';
            return;
        }

        tbody.innerHTML = meta.items.map((po) => {
            const totals = CSStore.calcPOTotal(po);
            return `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="px-4 py-3.5 font-semibold text-[#172B4D] whitespace-nowrap">${CSStore.escapeHtml(po.id)}</td>
                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.formatDate(po.poDate)}</td>
                    <td class="px-4 py-3.5 font-medium text-slate-800">${CSStore.escapeHtml(po.supplierName)}</td>
                    <td class="px-4 py-3.5 text-slate-600 whitespace-nowrap">${CSStore.formatDate(po.expectedDate)}</td>
                    <td class="px-4 py-3.5 text-right font-bold text-slate-800 whitespace-nowrap">${CSStore.formatCurrency(totals.grandTotal)}</td>
                    <td class="px-4 py-3.5 whitespace-nowrap">${CSStore.statusBadge(po.status)}</td>
                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                        <div class="inline-flex items-center gap-1">
                            <button type="button" data-action="view" data-id="${CSStore.escapeHtml(po.id)}" title="View P.O. Document"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </button>
                            <a href="/purchase-orders/create?edit=${encodeURIComponent(po.id)}" title="Edit P.O."
                               class="p-1.5 rounded-lg text-slate-500 hover:text-[#3B5B7A] hover:bg-blue-50 transition">
                                <i data-lucide="pencil" class="w-4 h-4"></i>
                            </a>
                            <button type="button" data-action="print" data-id="${CSStore.escapeHtml(po.id)}" title="Print P.O."
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                <i data-lucide="printer" class="w-4 h-4"></i>
                            </button>
                            <button type="button" data-action="pdf" data-id="${CSStore.escapeHtml(po.id)}" title="Download PDF"
                                    class="p-1.5 rounded-lg text-slate-500 hover:text-amber-600 hover:bg-amber-50 transition">
                                <i data-lucide="download" class="w-4 h-4"></i>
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
                const po = state.purchaseOrders.find((p) => p.id === id);
                if (!po) return;
                if (action === 'view') openViewModal(id);
                if (action === 'print') CSStore.printHtml(buildPODocumentHtml(po));
                if (action === 'pdf') CSStore.downloadPdfFromElement(buildPODocumentHtml(po), `${po.id}.pdf`);
            });
        });

        CSStore.renderPagination(pagEl, meta, (nextPage) => {
            filters.page = nextPage;
            renderTable();
        });
        CSStore.refreshIcons();
    }
})();
