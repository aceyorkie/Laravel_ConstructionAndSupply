(function () {
    'use strict';

    let state = CSStore.loadState();
    let lineItems = [];
    let editPoId = null;

    document.addEventListener('DOMContentLoaded', () => {
        populateSuppliers();
        const params = new URLSearchParams(window.location.search);
        editPoId = params.get('edit');
        const fromPrId = params.get('pr');
        const fromProductId = params.get('product');

        const company = state.company || CSStore.DEFAULT_COMPANY;
        document.getElementById('po-delivery-address').value = company.warehouseAddress;
        document.getElementById('po-date').value = CSStore.todayISO();
        document.getElementById('po-expected-date').value = new Date(Date.now() + 5 * 86400000).toISOString().slice(0, 10);
        document.getElementById('po-terms').value =
            '1. Delivery must be completed on or before the expected delivery date.\n' +
            '2. All items must meet agreed quality specifications upon warehouse inspection.\n' +
            '3. Payment Terms: Net 30 Days upon complete delivery and official invoice receipt.';
        document.getElementById('po-number-display').value = CSStore.nextId('PO-2026-', state.purchaseOrders, 4);

        if (editPoId) {
            const existing = (state.purchaseOrders || []).find((p) => p.id === editPoId);
            if (existing) {
                loadPoForEdit(existing);
            } else {
                lineItems = [defaultItem()];
            }
        } else if (fromPrId) {
            const pr = (state.purchaseRequests || []).find((r) => r.id === fromPrId);
            if (pr) {
                document.getElementById('po-supplier').value = pr.supplierId;
                document.getElementById('po-expected-date').value = pr.expectedDate || document.getElementById('po-expected-date').value;
                document.getElementById('po-status').value = 'Pending';
                lineItems = (pr.items || []).map((i) => ({
                    productId: i.productId,
                    name: i.name,
                    unit: i.unit,
                    quantity: i.quantity,
                    unitPrice: i.unitCost
                }));
                CSStore.toast(`Loaded items from ${pr.id}`, 'info');
            }
        } else if (fromProductId) {
            const prod = (state.products || []).find((p) => p.id === fromProductId);
            if (prod) {
                lineItems = [{
                    productId: prod.id,
                    name: prod.name,
                    unit: prod.unit,
                    quantity: Math.max(20, prod.minStock * 2),
                    unitPrice: Number(prod.unitCost) || 0
                }];
            }
        }

        if (!lineItems.length) {
            lineItems = [defaultItem()];
        }

        updateSupplierMeta();
        renderItemRows();
        recalculateTotals();
        bindEvents();
        CSStore.refreshIcons();
    });

    function populateSuppliers() {
        const sel = document.getElementById('po-supplier');
        sel.innerHTML = '';
        (state.suppliers || []).forEach((s) => {
            sel.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(s.id)}">${CSStore.escapeHtml(s.name)}</option>`);
        });
    }

    function updateSupplierMeta() {
        const id = document.getElementById('po-supplier').value;
        const sup = (state.suppliers || []).find((s) => s.id === id);
        const meta = document.getElementById('po-supplier-meta');
        if (!sup || !meta) return;
        meta.innerHTML = `
            <p><span class="font-semibold">Contact:</span> ${CSStore.escapeHtml(sup.contactPerson)}</p>
            <p><span class="font-semibold">Phone:</span> ${CSStore.escapeHtml(sup.phone)} &bull; ${CSStore.escapeHtml(sup.email)}</p>
            <p><span class="font-semibold">Address:</span> ${CSStore.escapeHtml(sup.address)}</p>
        `;
    }

    function loadPoForEdit(po) {
        document.getElementById('po-edit-id').value = po.id;
        document.getElementById('po-number-display').value = po.id;
        document.getElementById('po-form-heading').textContent = `Edit Purchase Order (${po.id})`;
        document.getElementById('po-form-breadcrumb').textContent = `Edit ${po.id}`;
        document.getElementById('po-save-btn').innerHTML = `<i data-lucide="save" class="w-4 h-4"></i> Update Purchase Order`;

        document.getElementById('po-status').value = po.status;
        document.getElementById('po-date').value = po.poDate;
        document.getElementById('po-expected-date').value = po.expectedDate;
        document.getElementById('po-supplier').value = po.supplierId;
        document.getElementById('po-delivery-address').value = po.deliveryAddress;
        document.getElementById('po-include-tax').checked = !!po.includeTax;
        document.getElementById('po-tax-rate').value = po.taxRate !== undefined ? po.taxRate : 12;
        document.getElementById('po-terms').value = po.terms || '';
        document.getElementById('po-prepared-by').value = po.preparedBy || '';
        document.getElementById('po-approved-by').value = po.approvedBy || '';

        lineItems = (po.items || []).map((i) => Object.assign({}, i));
    }

    function defaultItem() {
        const prod = state.products[0] || { id: '', name: '', unit: 'Piece', unitCost: 0 };
        return {
            productId: prod.id,
            name: prod.name,
            unit: prod.unit,
            quantity: 50,
            unitPrice: Number(prod.unitCost) || 0
        };
    }

    function bindEvents() {
        document.getElementById('po-supplier').addEventListener('change', updateSupplierMeta);
        document.getElementById('po-add-item-btn').addEventListener('click', () => {
            lineItems.push(defaultItem());
            renderItemRows();
            recalculateTotals();
        });
        document.getElementById('po-include-tax').addEventListener('change', recalculateTotals);
        document.getElementById('po-tax-rate').addEventListener('input', recalculateTotals);
        document.getElementById('po-form').addEventListener('submit', handleSubmit);
        document.getElementById('po-preview-print-btn').addEventListener('click', () => {
            const po = collectPayload();
            CSStore.printHtml(buildPrintHtml(po));
        });
    }

    function renderItemRows() {
        const tbody = document.getElementById('po-items-tbody');
        const products = state.products || [];

        tbody.innerHTML = lineItems.map((item, idx) => {
            const datalistOpts = products.map((p) => `<option value="${CSStore.escapeHtml(p.name)}"></option>`).join('');
            const unitOpts = CSStore.UNITS_OF_MEASUREMENT.map((u) => `<option value="${CSStore.escapeHtml(u)}" ${u === item.unit ? 'selected' : ''}>${CSStore.escapeHtml(u)}</option>`).join('');
            const rowTotal = (Number(item.quantity) || 0) * (Number(item.unitPrice) || 0);

            return `
                <tr>
                    <td class="px-3 py-2.5">
                        <input type="text" list="po-prod-list-${idx}" data-po-field="name" data-idx="${idx}" value="${CSStore.escapeHtml(item.name)}" required
                               placeholder="Select or type product description..."
                               class="w-full px-2.5 py-1.5 text-xs sm:text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-[#3B5B7A]">
                        <datalist id="po-prod-list-${idx}">${datalistOpts}</datalist>
                    </td>
                    <td class="px-3 py-2.5">
                        <input type="number" min="1" step="1" data-po-field="quantity" data-idx="${idx}" value="${item.quantity}" required
                               class="w-full px-2.5 py-1.5 text-xs sm:text-sm text-right border border-slate-200 rounded-lg focus:outline-none focus:border-[#3B5B7A]">
                    </td>
                    <td class="px-3 py-2.5">
                        <select data-po-field="unit" data-idx="${idx}" class="w-full px-2 py-1.5 text-xs sm:text-sm border border-slate-200 rounded-lg bg-white">
                            ${unitOpts}
                        </select>
                    </td>
                    <td class="px-3 py-2.5">
                        <input type="number" min="0" step="0.01" data-po-field="unitPrice" data-idx="${idx}" value="${item.unitPrice}" required
                               class="w-full px-2.5 py-1.5 text-xs sm:text-sm text-right border border-slate-200 rounded-lg focus:outline-none focus:border-[#3B5B7A]">
                    </td>
                    <td class="px-3 py-2.5 text-right font-semibold text-slate-800 whitespace-nowrap" data-po-total="${idx}">
                        ${CSStore.formatCurrency(rowTotal)}
                    </td>
                    <td class="px-3 py-2.5 text-center">
                        <button type="button" data-po-remove="${idx}" ${lineItems.length <= 1 ? 'disabled' : ''}
                                class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 disabled:opacity-30">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('input[data-po-field="name"]').forEach((inp) => {
            inp.addEventListener('change', () => {
                const idx = parseInt(inp.getAttribute('data-idx'), 10);
                lineItems[idx].name = inp.value;
                const match = products.find((p) => p.name.toLowerCase() === inp.value.trim().toLowerCase());
                if (match) {
                    lineItems[idx].productId = match.id;
                    lineItems[idx].unit = match.unit;
                    lineItems[idx].unitPrice = Number(match.unitCost) || 0;
                    renderItemRows();
                    recalculateTotals();
                }
            });
            inp.addEventListener('input', () => {
                const idx = parseInt(inp.getAttribute('data-idx'), 10);
                lineItems[idx].name = inp.value;
            });
        });

        tbody.querySelectorAll('select[data-po-field="unit"]').forEach((sel) => {
            sel.addEventListener('change', () => {
                const idx = parseInt(sel.getAttribute('data-idx'), 10);
                lineItems[idx].unit = sel.value;
            });
        });

        tbody.querySelectorAll('input[data-po-field="quantity"], input[data-po-field="unitPrice"]').forEach((inp) => {
            inp.addEventListener('input', () => {
                const idx = parseInt(inp.getAttribute('data-idx'), 10);
                const field = inp.getAttribute('data-po-field');
                lineItems[idx][field] = Math.max(0, parseFloat(inp.value) || 0);
                const rowTotal = (Number(lineItems[idx].quantity) || 0) * (Number(lineItems[idx].unitPrice) || 0);
                const cell = tbody.querySelector(`[data-po-total="${idx}"]`);
                if (cell) cell.textContent = CSStore.formatCurrency(rowTotal);
                recalculateTotals();
            });
        });

        tbody.querySelectorAll('button[data-po-remove]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (lineItems.length <= 1) return;
                const idx = parseInt(btn.getAttribute('data-po-remove'), 10);
                lineItems.splice(idx, 1);
                renderItemRows();
                recalculateTotals();
            });
        });

        CSStore.refreshIcons();
    }

    function recalculateTotals() {
        const subtotal = CSStore.calcOrderSubtotal(lineItems);
        const includeTax = document.getElementById('po-include-tax').checked;
        const rate = Math.max(0, parseFloat(document.getElementById('po-tax-rate').value) || 0);
        const tax = includeTax ? subtotal * (rate / 100) : 0;
        const grandTotal = subtotal + tax;

        document.getElementById('po-subtotal').textContent = CSStore.formatCurrency(subtotal);
        document.getElementById('po-tax-amount').textContent = CSStore.formatCurrency(tax);
        document.getElementById('po-grand-total').textContent = CSStore.formatCurrency(grandTotal);
    }

    function collectPayload() {
        const supId = document.getElementById('po-supplier').value;
        const sup = (state.suppliers || []).find((s) => s.id === supId) || {};
        return {
            id: document.getElementById('po-number-display').value,
            poDate: document.getElementById('po-date').value,
            expectedDate: document.getElementById('po-expected-date').value,
            supplierId: supId,
            supplierName: sup.name || '',
            supplierContact: sup.contactPerson || '',
            supplierPhone: sup.phone || '',
            supplierEmail: sup.email || '',
            supplierAddress: sup.address || '',
            deliveryAddress: document.getElementById('po-delivery-address').value.trim(),
            items: lineItems.map((i) => ({
                productId: i.productId || '',
                name: i.name,
                unit: i.unit,
                quantity: Math.max(1, Number(i.quantity) || 1),
                unitPrice: Math.max(0, Number(i.unitPrice) || 0)
            })),
            includeTax: document.getElementById('po-include-tax').checked,
            taxRate: Math.max(0, parseFloat(document.getElementById('po-tax-rate').value) || 0),
            status: document.getElementById('po-status').value,
            preparedBy: document.getElementById('po-prepared-by').value.trim(),
            approvedBy: document.getElementById('po-approved-by').value.trim(),
            terms: document.getElementById('po-terms').value.trim()
        };
    }

    function buildPrintHtml(po) {
        const company = state.company || CSStore.DEFAULT_COMPANY;
        const totals = CSStore.calcPOTotal(po);
        const rows = po.items.map((item, idx) => `
            <tr style="border-bottom:1px solid #E2E8F0;">
                <td style="padding:8px;">${idx + 1}</td>
                <td style="padding:8px;font-weight:600;">${CSStore.escapeHtml(item.name)}</td>
                <td style="padding:8px;text-align:right;">${CSStore.formatNumber(item.quantity)}</td>
                <td style="padding:8px;">${CSStore.escapeHtml(item.unit)}</td>
                <td style="padding:8px;text-align:right;">${CSStore.formatCurrency(item.unitPrice)}</td>
                <td style="padding:8px;text-align:right;font-weight:600;">${CSStore.formatCurrency(item.quantity * item.unitPrice)}</td>
            </tr>
        `).join('');

        return `
            <div style="font-family:Inter,sans-serif;color:#1E293B;">
                <div style="display:flex;justify-content:space-between;border-bottom:3px solid #172B4D;padding-bottom:14px;margin-bottom:18px;">
                    <div>
                        <h1 style="margin:0;font-size:18px;font-weight:700;color:#172B4D;">${CSStore.escapeHtml(company.name)}</h1>
                        <p style="margin:2px 0 0;font-size:11px;color:#475569;">${CSStore.escapeHtml(company.address)}</p>
                    </div>
                    <div style="text-align:right;">
                        <p style="margin:0;font-size:18px;font-weight:800;color:#172B4D;">PURCHASE ORDER</p>
                        <p style="margin:2px 0 0;font-size:13px;font-weight:700;color:#D97706;">${CSStore.escapeHtml(po.id)}</p>
                        <p style="margin:2px 0 0;font-size:11px;color:#475569;">Date: ${CSStore.formatDate(po.poDate)} | ETA: ${CSStore.formatDate(po.expectedDate)}</p>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:16px;font-size:12px;">
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:10px;">
                        <strong>Supplier:</strong><br>${CSStore.escapeHtml(po.supplierName)}<br>${CSStore.escapeHtml(po.supplierAddress)}
                    </div>
                    <div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:10px;">
                        <strong>Deliver To:</strong><br>${CSStore.escapeHtml(po.deliveryAddress)}
                    </div>
                </div>
                <table style="width:100%;border-collapse:collapse;font-size:12px;margin-bottom:16px;">
                    <thead>
                        <tr style="background:#172B4D;color:#FFFFFF;">
                            <th style="padding:8px;text-align:left;">#</th>
                            <th style="padding:8px;text-align:left;">Description</th>
                            <th style="padding:8px;text-align:right;">Qty</th>
                            <th style="padding:8px;text-align:left;">Unit</th>
                            <th style="padding:8px;text-align:right;">Unit Price</th>
                            <th style="padding:8px;text-align:right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>${rows}</tbody>
                </table>
                <div style="display:flex;justify-content:space-between;gap:16px;font-size:12px;margin-bottom:24px;">
                    <div style="flex:1;white-space:pre-line;"><strong>Terms:</strong>\n${CSStore.escapeHtml(po.terms)}</div>
                    <div style="width:230px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:10px;">
                        <div style="display:flex;justify-content:space-between;"><span>Subtotal:</span><span>${CSStore.formatCurrency(totals.subtotal)}</span></div>
                        <div style="display:flex;justify-content:space-between;"><span>Tax:</span><span>${CSStore.formatCurrency(totals.tax)}</span></div>
                        <div style="display:flex;justify-content:space-between;font-weight:700;border-top:1px solid #172B4D;margin-top:6px;padding-top:6px;">
                            <span>Grand Total:</span><span>${CSStore.formatCurrency(totals.grandTotal)}</span>
                        </div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;font-size:12px;">
                    <div><p style="margin-bottom:24px;">Prepared By:</p><div style="border-top:1px solid #334155;padding-top:4px;">${CSStore.escapeHtml(po.preparedBy)}</div></div>
                    <div><p style="margin-bottom:24px;">Approved By:</p><div style="border-top:1px solid #334155;padding-top:4px;">${CSStore.escapeHtml(po.approvedBy)}</div></div>
                </div>
            </div>
        `;
    }

    function handleSubmit(e) {
        e.preventDefault();
        const payload = collectPayload();

        if (editPoId) {
            const idx = state.purchaseOrders.findIndex((p) => p.id === editPoId);
            if (idx !== -1) {
                state.purchaseOrders[idx] = Object.assign({}, state.purchaseOrders[idx], payload);
                CSStore.saveState(state);
                CSStore.toast(`Purchase Order ${editPoId} updated.`, 'success');
                setTimeout(() => { window.location.href = '/purchase-orders'; }, 600);
                return;
            }
        }

        state.purchaseOrders.unshift(payload);
        CSStore.saveState(state);
        CSStore.toast(`Purchase Order ${payload.id} created.`, 'success');
        setTimeout(() => { window.location.href = '/purchase-orders'; }, 600);
    }
})();
