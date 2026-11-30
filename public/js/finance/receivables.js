document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    function render() {
        const q = document.getElementById('ar-search').value.toLowerCase();
        const status = document.getElementById('ar-filter-status').value;
        const all = F.getInvoices();

        const billed = all.reduce((s, i) => s + Number(i.total), 0);
        const collected = all.reduce((s, i) => s + Number(i.amountPaid), 0);
        const outstanding = all.reduce((s, i) => s + Math.max(0, Number(i.total) - Number(i.amountPaid)), 0);
        const overdue = all.filter(i => i.status === 'Overdue').reduce((s, i) => s + Math.max(0, Number(i.total) - Number(i.amountPaid)), 0);

        document.getElementById('ar-total-billed').textContent = F.formatPeso(billed);
        document.getElementById('ar-collected').textContent = F.formatPeso(collected);
        document.getElementById('ar-outstanding').textContent = F.formatPeso(outstanding);
        document.getElementById('ar-overdue').textContent = F.formatPeso(overdue);

        const rows = all.filter(i => {
            if (q && !`${i.invoiceNo} ${i.customer}`.toLowerCase().includes(q)) return false;
            if (status && i.status !== status) return false;
            return true;
        });

        const tbody = document.getElementById('ar-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="9" class="text-center py-12 text-slate-400 text-sm">No receivable records found.</td></tr>'
            : rows.map(i => {
                const bal = Math.max(0, Number(i.total) - Number(i.amountPaid));
                return `
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${F.escapeHtml(i.invoiceNo)}</td>
                        <td class="px-4 py-3.5">
                            <p class="text-sm font-semibold text-slate-800">${F.escapeHtml(i.customer)}</p>
                            <p class="text-[11px] text-slate-400">${F.escapeHtml(i.customerEmail || '')}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(i.date)}</td>
                        <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(i.dueDate)}</td>
                        <td class="px-4 py-3.5 text-right text-sm font-medium text-slate-800 tabular-nums">${F.formatPeso(i.total)}</td>
                        <td class="px-4 py-3.5 text-right text-sm text-emerald-600 font-semibold tabular-nums">${F.formatPeso(i.amountPaid)}</td>
                        <td class="px-4 py-3.5 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(bal)}</td>
                        <td class="px-4 py-3.5">${F.statusBadge(i.status)}</td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <button onclick="viewArInvoice('${i.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600" title="View Details"><i data-lucide="eye" class="w-4 h-4"></i></button>
                                ${bal > 0 ? `<button onclick="openArPayModal('${i.id}')" class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold transition">Record Payment</button>` : ''}
                            </div>
                        </td>
                    </tr>`;
            }).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.openArPayModal = function (id) {
        const inv = F.getInvoices().find(i => i.id === id);
        if (!inv) return;
        const bal = Math.max(0, Number(inv.total) - Number(inv.amountPaid));
        document.getElementById('arp-id').value = inv.id;
        document.getElementById('arp-info').textContent = `${inv.invoiceNo} — ${inv.customer}`;
        document.getElementById('arp-balance').textContent = F.formatPeso(bal);
        document.getElementById('arp-amount').value = bal;
        document.getElementById('arp-amount').max = bal;
        document.getElementById('arp-date').value = F.todayStr(new Date());
        document.getElementById('ar-pay-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.viewArInvoice = function (id) {
        const inv = F.getInvoices().find(i => i.id === id);
        if (!inv) return;
        const bal = Math.max(0, Number(inv.total) - Number(inv.amountPaid));
        document.getElementById('ar-view-body').innerHTML = `
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-mono text-slate-400">${F.escapeHtml(inv.invoiceNo)}</p>
                    <h4 class="text-base font-bold text-[#172B4D]">${F.escapeHtml(inv.customer)}</h4>
                    <p class="text-xs text-slate-500">${F.escapeHtml(inv.customerAddress || '')}</p>
                </div>
                ${F.statusBadge(inv.status)}
            </div>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 bg-slate-50 rounded-xl"><p class="text-slate-400">Invoice Date</p><p class="font-semibold text-slate-700 mt-0.5">${F.formatDate(inv.date)}</p></div>
                <div class="p-3 bg-slate-50 rounded-xl"><p class="text-slate-400">Due Date</p><p class="font-semibold text-slate-700 mt-0.5">${F.formatDate(inv.dueDate)}</p></div>
            </div>
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <table class="w-full text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr><th class="text-left p-2.5">Item</th><th class="text-right p-2.5">Qty</th><th class="text-right p-2.5">Price</th><th class="text-right p-2.5">Total</th></tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        ${(inv.items || []).map(it => `<tr><td class="p-2.5">${F.escapeHtml(it.desc)}</td><td class="p-2.5 text-right">${it.qty}</td><td class="p-2.5 text-right">${F.formatPeso(it.unitPrice)}</td><td class="p-2.5 text-right font-semibold">${F.formatPeso(it.qty * it.unitPrice)}</td></tr>`).join('')}
                    </tbody>
                </table>
            </div>
            <div class="space-y-1 text-xs pt-2 border-t border-slate-100">
                <div class="flex justify-between"><span class="text-slate-500">Total Invoice</span><span class="font-bold text-[#172B4D]">${F.formatPeso(inv.total)}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Amount Paid</span><span class="font-semibold text-emerald-600">${F.formatPeso(inv.amountPaid)}</span></div>
                <div class="flex justify-between text-sm pt-1"><span class="font-bold text-[#172B4D]">Outstanding Balance</span><span class="font-bold text-[#F59E0B]">${F.formatPeso(bal)}</span></div>
            </div>`;
        document.getElementById('ar-view-modal').classList.remove('hidden');
    };

    document.getElementById('ar-pay-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const ok = F.recordInvoicePayment(
            document.getElementById('arp-id').value,
            document.getElementById('arp-amount').value,
            document.getElementById('arp-method').value,
            document.getElementById('arp-date').value
        );
        if (ok) {
            document.getElementById('ar-pay-modal').classList.add('hidden');
            F.showToast('Payment recorded and synced to Transactions.', 'success');
            render();
        }
    });

    document.getElementById('ar-search').addEventListener('input', render);
    document.getElementById('ar-filter-status').addEventListener('change', render);
    render();
});
