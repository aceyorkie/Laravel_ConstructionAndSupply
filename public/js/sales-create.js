(function () {
    'use strict';

    let state = CSStore.loadState();
    let lineItems = [];
    let editOrderId = null;

    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        editOrderId = params.get('edit');

        document.getElementById('so-date').value = CSStore.todayISO();

        if (editOrderId) {
            const existing = (state.salesOrders || []).find((o) => o.id === editOrderId);
            if (existing) {
                loadOrderForEdit(existing);
            } else {
                addItemRow();
            }
        } else {
            addItemRow();
        }

        bindEvents();
        recalculateTotals();
        CSStore.refreshIcons();
    });

    function loadOrderForEdit(order) {
        document.getElementById('so-edit-id').value = order.id;
        document.getElementById('so-form-heading').textContent = `Edit Sales Order (${order.id})`;
        document.getElementById('so-form-breadcrumb').textContent = `Edit ${order.id}`;
        document.getElementById('so-save-btn').innerHTML = `<i data-lucide="save" class="w-4 h-4"></i> Update Sales Order`;

        document.getElementById('so-customer-name').value = order.customerName;
        document.getElementById('so-contact').value = order.contactNumber;
        document.getElementById('so-date').value = order.orderDate;
        document.getElementById('so-address').value = order.address;
        document.getElementById('so-payment-method').value = order.paymentMethod;
        document.getElementById('so-payment-status').value = order.paymentStatus;
        document.getElementById('so-order-status').value = order.orderStatus;
        document.getElementById('so-notes').value = order.notes || '';
        document.getElementById('so-discount').value = order.discount || 0;

        lineItems = (order.items || []).map((i) => Object.assign({}, i));
        if (!lineItems.length) lineItems.push(defaultRow());
        renderItemRows();
        updateCustomerPreview();
    }

    function defaultRow() {
        const firstProd = state.products[0] || { id: '', name: '', unit: 'Piece', sellingPrice: 0 };
        return {
            productId: firstProd.id,
            name: firstProd.name,
            unit: firstProd.unit,
            quantity: 1,
            unitPrice: Number(firstProd.sellingPrice) || 0
        };
    }

    function addItemRow() {
        lineItems.push(defaultRow());
        renderItemRows();
        recalculateTotals();
    }

    function bindEvents() {
        document.getElementById('so-add-item-btn').addEventListener('click', addItemRow);
        document.getElementById('so-discount').addEventListener('input', recalculateTotals);
        document.getElementById('so-discount-type').addEventListener('change', recalculateTotals);
        document.getElementById('so-customer-name').addEventListener('input', updateCustomerPreview);

        document.getElementById('sales-order-form').addEventListener('submit', handleSubmit);
    }

    function updateCustomerPreview() {
        const name = document.getElementById('so-customer-name').value.trim();
        document.getElementById('summary-customer-preview').textContent = name
            ? `Customer: ${name}`
            : 'Customer: Not specified yet';
    }

    function renderItemRows() {
        const tbody = document.getElementById('so-items-tbody');
        const products = state.products || [];

        tbody.innerHTML = lineItems.map((item, idx) => {
            const options = products.map((p) => {
                const selected = p.id === item.productId ? 'selected' : '';
                return `<option value="${CSStore.escapeHtml(p.id)}" ${selected}>${CSStore.escapeHtml(p.name)} (${p.quantity} ${CSStore.escapeHtml(p.unit)} avail.)</option>`;
            }).join('');

            const lineTotal = (Number(item.quantity) || 0) * (Number(item.unitPrice) || 0);

            return `
                <tr data-row="${idx}">
                    <td class="px-3 py-2.5">
                        <select data-field="product" data-idx="${idx}" class="w-full px-2.5 py-2 text-xs sm:text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                            ${options}
                        </select>
                    </td>
                    <td class="px-3 py-2.5">
                        <input type="number" min="1" step="1" data-field="quantity" data-idx="${idx}" value="${item.quantity}"
                               class="w-full px-2.5 py-2 text-xs sm:text-sm text-right border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </td>
                    <td class="px-3 py-2.5">
                        <input type="number" min="0" step="0.01" data-field="unitPrice" data-idx="${idx}" value="${item.unitPrice}"
                               class="w-full px-2.5 py-2 text-xs sm:text-sm text-right border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </td>
                    <td class="px-3 py-2.5 text-right font-semibold text-slate-800 whitespace-nowrap" data-line-total="${idx}">
                        ${CSStore.formatCurrency(lineTotal)}
                    </td>
                    <td class="px-3 py-2.5 text-center">
                        <button type="button" data-remove-idx="${idx}" ${lineItems.length <= 1 ? 'disabled' : ''}
                                class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 disabled:opacity-30 disabled:cursor-not-allowed transition" title="Remove item">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
            `;
        }).join('');

        tbody.querySelectorAll('select[data-field="product"]').forEach((sel) => {
            sel.addEventListener('change', (e) => {
                const idx = parseInt(sel.getAttribute('data-idx'), 10);
                const prod = products.find((p) => p.id === e.target.value);
                if (prod) {
                    lineItems[idx].productId = prod.id;
                    lineItems[idx].name = prod.name;
                    lineItems[idx].unit = prod.unit;
                    lineItems[idx].unitPrice = Number(prod.sellingPrice) || 0;
                    renderItemRows();
                    recalculateTotals();
                }
            });
        });

        tbody.querySelectorAll('input[data-field="quantity"], input[data-field="unitPrice"]').forEach((inp) => {
            inp.addEventListener('input', () => {
                const idx = parseInt(inp.getAttribute('data-idx'), 10);
                const field = inp.getAttribute('data-field');
                lineItems[idx][field] = Math.max(0, parseFloat(inp.value) || 0);
                const rowTotal = (Number(lineItems[idx].quantity) || 0) * (Number(lineItems[idx].unitPrice) || 0);
                const cell = tbody.querySelector(`[data-line-total="${idx}"]`);
                if (cell) cell.textContent = CSStore.formatCurrency(rowTotal);
                recalculateTotals();
            });
        });

        tbody.querySelectorAll('button[data-remove-idx]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (lineItems.length <= 1) return;
                const idx = parseInt(btn.getAttribute('data-remove-idx'), 10);
                lineItems.splice(idx, 1);
                renderItemRows();
                recalculateTotals();
            });
        });

        CSStore.refreshIcons();
    }

    function getDiscountAmount(subtotal) {
        const raw = Math.max(0, parseFloat(document.getElementById('so-discount').value) || 0);
        const type = document.getElementById('so-discount-type').value;
        if (type === 'percent') {
            return Math.min(subtotal, subtotal * (Math.min(100, raw) / 100));
        }
        return Math.min(subtotal, raw);
    }

    function recalculateTotals() {
        const subtotal = CSStore.calcOrderSubtotal(lineItems);
        const discountAmt = getDiscountAmount(subtotal);
        const grandTotal = Math.max(0, subtotal - discountAmt);

        document.getElementById('summary-item-count').textContent = `${lineItems.length} ${lineItems.length === 1 ? 'item' : 'items'}`;
        document.getElementById('summary-subtotal').textContent = CSStore.formatCurrency(subtotal);
        document.getElementById('summary-discount-applied').textContent = `Discount applied: -${CSStore.formatCurrency(discountAmt)}`;
        document.getElementById('summary-grand-total').textContent = CSStore.formatCurrency(grandTotal);
    }

    function handleSubmit(e) {
        e.preventDefault();
        if (!lineItems.length) {
            CSStore.toast('Please add at least one product to the order.', 'error');
            return;
        }

        const subtotal = CSStore.calcOrderSubtotal(lineItems);
        const discountAmt = getDiscountAmount(subtotal);
        const payload = {
            orderDate: document.getElementById('so-date').value,
            customerName: document.getElementById('so-customer-name').value.trim(),
            contactNumber: document.getElementById('so-contact').value.trim(),
            address: document.getElementById('so-address').value.trim(),
            items: lineItems.map((i) => ({
                productId: i.productId,
                name: i.name,
                unit: i.unit,
                quantity: Math.max(1, Number(i.quantity) || 1),
                unitPrice: Math.max(0, Number(i.unitPrice) || 0)
            })),
            discount: discountAmt,
            paymentMethod: document.getElementById('so-payment-method').value,
            paymentStatus: document.getElementById('so-payment-status').value,
            orderStatus: document.getElementById('so-order-status').value,
            notes: document.getElementById('so-notes').value.trim()
        };

        if (editOrderId) {
            const idx = state.salesOrders.findIndex((o) => o.id === editOrderId);
            if (idx !== -1) {
                state.salesOrders[idx] = Object.assign({}, state.salesOrders[idx], payload);
                CSStore.saveState(state);
                CSStore.toast(`Sales Order ${editOrderId} updated.`, 'success');
                setTimeout(() => { window.location.href = '/sales'; }, 600);
                return;
            }
        }

        const newOrder = Object.assign({ id: CSStore.nextId('SO-2026-', state.salesOrders, 4) }, payload);
        state.salesOrders.unshift(newOrder);
        CSStore.saveState(state);
        CSStore.toast(`Sales Order ${newOrder.id} created successfully.`, 'success');
        setTimeout(() => { window.location.href = '/sales'; }, 600);
    }
})();
