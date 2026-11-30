document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    let activeInvoice = null;

    function render() {
        const q = document.getElementById('inv-search').value.toLowerCase();
        const status = document.getElementById('inv-filter-status').value;
        const rows = F.getInvoices().filter(i => {
            if (q && !`${i.invoiceNo} ${i.customer}`.toLowerCase().includes(q)) return false;
            if (status && i.status !== status) return false;
            return true;
        });

        const tbody = document.getElementById('inv-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="9" class="text-center py-12 text-slate-400 text-sm">No invoices found.</td></tr>'
            : rows.map(i => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${F.escapeHtml(i.invoiceNo)}</td>
                    <td class="px-4 py-3.5 text-sm font-semibold text-slate-800">${F.escapeHtml(i.customer)}</td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(i.date)}</td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(i.dueDate)}</td>
                    <td class="px-4 py-3.5 text-right text-sm text-slate-600 tabular-nums">${F.formatPeso(i.subtotal)}</td>
                    <td class="px-4 py-3.5 text-right text-sm text-slate-600 tabular-nums">${F.formatPeso(i.tax)}</td>
                    <td class="px-4 py-3.5 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(i.total)}</td>
                    <td class="px-4 py-3.5">${F.statusBadge(i.status)}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="previewInvoice('${i.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600" title="View / Print / PDF"><i data-lucide="file-text" class="w-4 h-4"></i></button>
                            <button onclick="deleteInvoice('${i.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </div>
                    </td>
                </tr>`).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    function addLineItemRow(desc = '', qty = 1, unitPrice = '') {
        const container = document.getElementById('inv-items-container');
        const row = document.createElement('div');
        row.className = 'inv-item-row grid grid-cols-12 gap-2 items-center';
        row.innerHTML = `
            <input type="text" required placeholder="Material / item description" value="${F.escapeHtml(desc)}" class="inv-desc col-span-6 h-9 px-3 text-xs border border-slate-200 rounded-xl">
            <input type="number" min="1" required placeholder="Qty" value="${qty}" class="inv-qty col-span-2 h-9 px-2.5 text-xs border border-slate-200 rounded-xl">
            <input type="number" step="0.01" min="0" required placeholder="Unit Price" value="${unitPrice}" class="inv-price col-span-3 h-9 px-2.5 text-xs border border-slate-200 rounded-xl">
            <button type="button" class="col-span-1 h-9 rounded-xl hover:bg-red-50 text-slate-400 hover:text-red-500 flex items-center justify-center" title="Remove"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
        `;
        row.querySelector('button').addEventListener('click', () => {
            if (container.querySelectorAll('.inv-item-row').length > 1) {
                row.remove();
                recalcTotals();
            }
        });
        row.querySelectorAll('input').forEach(inp => inp.addEventListener('input', recalcTotals));
        container.appendChild(row);
        if (window.lucide) lucide.createIcons({ target: row });
        recalcTotals();
    }

    function recalcTotals() {
        const settings = F.getSettings();
        const taxRate = settings.enableTax ? Number(settings.taxRate || 0) : 0;
        let subtotal = 0;
        document.querySelectorAll('.inv-item-row').forEach(r => {
            const q = Number(r.querySelector('.inv-qty').value) || 0;
            const p = Number(r.querySelector('.inv-price').value) || 0;
            subtotal += q * p;
        });
        const tax = Math.round(subtotal * (taxRate / 100) * 100) / 100;
        const total = Math.round((subtotal + tax) * 100) / 100;
        document.getElementById('inf-tax-rate').textContent = taxRate;
        document.getElementById('inf-subtotal').textContent = F.formatPeso(subtotal);
        document.getElementById('inf-tax').textContent = F.formatPeso(tax);
        document.getElementById('inf-total').textContent = F.formatPeso(total);
        return { subtotal, tax, total, taxRate };
    }

    window.openCreateInvoiceModal = function () {
        const settings = F.getSettings();
        const today = new Date();
        const due = new Date(today.getTime() + (Number(settings.defaultPaymentTerms) || 30) * 86400000);
        document.getElementById('inv-create-form').reset();
        document.getElementById('inf-no').value = F.generateNextInvoiceNo();
        document.getElementById('inf-date').value = F.todayStr(today);
        document.getElementById('inf-due').value = F.todayStr(due);
        document.getElementById('inv-items-container').innerHTML = '';
        addLineItemRow('Portland Cement Type 1 (40kg)', 100, 255);
        document.getElementById('inv-create-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    document.getElementById('btn-add-inv-item').addEventListener('click', () => addLineItemRow());

    document.getElementById('inv-create-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const items = [];
        document.querySelectorAll('.inv-item-row').forEach(r => {
            const desc = r.querySelector('.inv-desc').value.trim();
            const qty = Number(r.querySelector('.inv-qty').value) || 0;
            const unitPrice = Number(r.querySelector('.inv-price').value) || 0;
            if (desc && qty > 0) items.push({ desc, qty, unitPrice });
        });
        if (!items.length) { F.showToast('Please add at least one line item.', 'error'); return; }

        const { subtotal, tax, total, taxRate } = recalcTotals();
        const list = F.getInvoices();
        const inv = {
            id: F.generateId('INV', list, 'id'),
            invoiceNo: document.getElementById('inf-no').value,
            customer: document.getElementById('inf-customer').value.trim(),
            customerEmail: document.getElementById('inf-email').value.trim(),
            customerAddress: document.getElementById('inf-address').value.trim(),
            date: document.getElementById('inf-date').value,
            dueDate: document.getElementById('inf-due').value,
            items,
            taxRate,
            subtotal,
            tax,
            total,
            amountPaid: 0,
            notes: document.getElementById('inf-notes').value.trim(),
        };
        inv.status = F.computeInvoiceStatus(inv);
        list.unshift(inv);
        F.saveInvoices(list);

        const settings = F.getSettings();
        settings.nextInvoiceNumber = (Number(settings.nextInvoiceNumber) || list.length) + 1;
        F.saveSettings(settings);

        document.getElementById('inv-create-modal').classList.add('hidden');
        F.showToast(`Invoice ${inv.invoiceNo} created and synced to Accounts Receivable.`, 'success');
        render();
    });

    window.previewInvoice = function (id) {
        const inv = F.getInvoices().find(i => i.id === id);
        if (!inv) return;
        activeInvoice = inv;
        const s = F.getSettings();
        const bal = Math.max(0, Number(inv.total) - Number(inv.amountPaid));

        document.getElementById('inv-printable-doc').innerHTML = `
            <div class="flex flex-col sm:flex-row justify-between gap-6 pb-6 border-b-2 border-[#172B4D]">
                <div>
                    <h2 class="text-xl font-extrabold text-[#172B4D]">${F.escapeHtml(s.companyName)}</h2>
                    <p class="text-xs text-slate-500 mt-1">${F.escapeHtml(s.address)}</p>
                    <p class="text-xs text-slate-500">TIN: ${F.escapeHtml(s.tin)} &bull; ${F.escapeHtml(s.phone)}</p>
                    <p class="text-xs text-slate-500">${F.escapeHtml(s.email)}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-2xl font-extrabold tracking-tight text-[#172B4D]">INVOICE</p>
                    <p class="text-sm font-mono font-bold text-[#F59E0B] mt-0.5">${F.escapeHtml(inv.invoiceNo)}</p>
                    <div class="mt-2">${F.statusBadge(inv.status)}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 py-6 text-xs">
                <div>
                    <p class="font-bold uppercase tracking-wider text-slate-400 mb-1">Bill To</p>
                    <p class="text-sm font-bold text-[#172B4D]">${F.escapeHtml(inv.customer)}</p>
                    <p class="text-slate-600 mt-0.5">${F.escapeHtml(inv.customerAddress || '—')}</p>
                    <p class="text-slate-500">${F.escapeHtml(inv.customerEmail || '')}</p>
                </div>
                <div class="sm:text-right space-y-1">
                    <p><span class="text-slate-400 font-semibold">Invoice Date:</span> <strong class="text-slate-800">${F.formatDate(inv.date)}</strong></p>
                    <p><span class="text-slate-400 font-semibold">Due Date:</span> <strong class="text-slate-800">${F.formatDate(inv.dueDate)}</strong></p>
                    <p><span class="text-slate-400 font-semibold">Currency:</span> <strong class="text-slate-800">${F.escapeHtml(s.currency)} (${F.escapeHtml(s.currencySymbol)})</strong></p>
                </div>
            </div>

            <table class="w-full text-xs border border-slate-200 rounded-xl overflow-hidden">
                <thead class="bg-[#172B4D] text-white">
                    <tr>
                        <th class="text-left px-4 py-3 font-semibold">Item Description</th>
                        <th class="text-right px-4 py-3 font-semibold">Qty</th>
                        <th class="text-right px-4 py-3 font-semibold">Unit Price</th>
                        <th class="text-right px-4 py-3 font-semibold">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    ${(inv.items || []).map(it => `
                        <tr>
                            <td class="px-4 py-3 text-slate-800 font-medium">${F.escapeHtml(it.desc)}</td>
                            <td class="px-4 py-3 text-right text-slate-600">${it.qty}</td>
                            <td class="px-4 py-3 text-right text-slate-600">${F.formatPeso(it.unitPrice)}</td>
                            <td class="px-4 py-3 text-right font-semibold text-slate-800">${F.formatPeso(it.qty * it.unitPrice)}</td>
                        </tr>`).join('')}
                </tbody>
            </table>

            <div class="mt-6 flex flex-col sm:flex-row justify-between gap-6">
                <div class="text-xs text-slate-500 max-w-sm">
                    <p class="font-bold text-[#172B4D] uppercase tracking-wider mb-1">Notes</p>
                    <p class="leading-relaxed">${F.escapeHtml(inv.notes || 'Thank you for your business. Please remit payment on or before the due date.')}</p>
                </div>
                <div class="w-full sm:w-64 space-y-2 text-xs">
                    <div class="flex justify-between"><span class="text-slate-500">Subtotal</span><span class="font-semibold text-slate-800">${F.formatPeso(inv.subtotal)}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">VAT (${inv.taxRate || 0}%)</span><span class="font-semibold text-slate-800">${F.formatPeso(inv.tax)}</span></div>
                    <div class="flex justify-between text-sm font-bold text-[#172B4D] pt-2 border-t border-slate-200"><span>Grand Total</span><span>${F.formatPeso(inv.total)}</span></div>
                    <div class="flex justify-between text-emerald-700"><span>Amount Paid</span><span class="font-semibold">${F.formatPeso(inv.amountPaid)}</span></div>
                    <div class="flex justify-between font-bold text-[#F59E0B] pt-1"><span>Balance Due</span><span>${F.formatPeso(bal)}</span></div>
                </div>
            </div>`;
        document.getElementById('inv-preview-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    document.getElementById('btn-inv-print').addEventListener('click', () => {
        const area = document.getElementById('print-area');
        area.innerHTML = document.getElementById('inv-printable-doc').innerHTML;
        document.body.classList.add('printing-modal');
        window.print();
        setTimeout(() => { document.body.classList.remove('printing-modal'); area.innerHTML = ''; }, 300);
    });

    document.getElementById('btn-inv-pdf').addEventListener('click', () => {
        if (!window.html2pdf) { window.print(); return; }
        const el = document.getElementById('inv-printable-doc');
        const fname = `${activeInvoice ? activeInvoice.invoiceNo : 'invoice'}.pdf`;
        html2pdf().set({ margin: 10, filename: fname, image: { type: 'jpeg', quality: 0.98 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } }).from(el).save();
        F.showToast(`Downloading ${fname}...`, 'info');
    });

    window.deleteInvoice = function (id) {
        F.showConfirm('Delete Invoice', 'Are you sure you want to delete this invoice? It will also be removed from Accounts Receivable.', () => {
            F.saveInvoices(F.getInvoices().filter(i => i.id !== id));
            F.showToast('Invoice deleted.', 'warning');
            render();
        });
    };

    document.getElementById('inv-search').addEventListener('input', render);
    document.getElementById('inv-filter-status').addEventListener('change', render);
    render();
});
