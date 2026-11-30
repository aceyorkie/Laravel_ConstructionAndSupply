document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    function render() {
        const q = document.getElementById('ap-search').value.toLowerCase();
        const status = document.getElementById('ap-filter-status').value;
        const all = F.getPayables();

        const total = all.reduce((s, b) => s + Number(b.total), 0);
        const paid = all.reduce((s, b) => s + Number(b.amountPaid), 0);
        const rem = all.reduce((s, b) => s + Math.max(0, Number(b.total) - Number(b.amountPaid)), 0);
        const overdue = all.filter(b => b.status === 'Overdue').reduce((s, b) => s + Math.max(0, Number(b.total) - Number(b.amountPaid)), 0);

        document.getElementById('ap-total').textContent = F.formatPeso(total);
        document.getElementById('ap-paid').textContent = F.formatPeso(paid);
        document.getElementById('ap-remaining').textContent = F.formatPeso(rem);
        document.getElementById('ap-overdue').textContent = F.formatPeso(overdue);

        const rows = all.filter(b => {
            if (q && !`${b.billNo} ${b.supplier} ${b.poRef}`.toLowerCase().includes(q)) return false;
            if (status && b.status !== status) return false;
            return true;
        });

        const tbody = document.getElementById('ap-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="10" class="text-center py-12 text-slate-400 text-sm">No supplier bills found.</td></tr>'
            : rows.map(b => {
                const balance = Math.max(0, Number(b.total) - Number(b.amountPaid));
                return `
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${F.escapeHtml(b.billNo)}</td>
                        <td class="px-4 py-3.5 text-sm font-semibold text-slate-800">${F.escapeHtml(b.supplier)}</td>
                        <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${F.escapeHtml(b.poRef || '—')}</td>
                        <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(b.date)}</td>
                        <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(b.dueDate)}</td>
                        <td class="px-4 py-3.5 text-right text-sm text-slate-800 tabular-nums">${F.formatPeso(b.total)}</td>
                        <td class="px-4 py-3.5 text-right text-sm text-emerald-600 font-semibold tabular-nums">${F.formatPeso(b.amountPaid)}</td>
                        <td class="px-4 py-3.5 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(balance)}</td>
                        <td class="px-4 py-3.5">${F.statusBadge(b.status)}</td>
                        <td class="px-4 py-3.5">
                            <div class="flex items-center justify-center gap-1.5">
                                <button onclick="viewApBill('${b.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600" title="View"><i data-lucide="eye" class="w-4 h-4"></i></button>
                                ${balance > 0 ? `<button onclick="openApPayModal('${b.id}')" class="px-2.5 py-1 rounded-lg bg-[#172B4D]/10 hover:bg-[#172B4D]/20 text-[#172B4D] text-xs font-semibold transition">Pay</button>` : ''}
                            </div>
                        </td>
                    </tr>`;
            }).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.openNewBillModal = function () {
        document.getElementById('ap-add-form').reset();
        const today = F.todayStr(new Date());
        document.getElementById('apf-date').value = today;
        document.getElementById('ap-add-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.openApPayModal = function (id) {
        const bill = F.getPayables().find(b => b.id === id);
        if (!bill) return;
        const bal = Math.max(0, Number(bill.total) - Number(bill.amountPaid));
        document.getElementById('app-id').value = bill.id;
        document.getElementById('app-info').textContent = `${bill.billNo} — ${bill.supplier}`;
        document.getElementById('app-balance').textContent = F.formatPeso(bal);
        document.getElementById('app-amount').value = bal;
        document.getElementById('app-amount').max = bal;
        document.getElementById('app-date').value = F.todayStr(new Date());
        document.getElementById('ap-pay-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.viewApBill = function (id) {
        const b = F.getPayables().find(x => x.id === id);
        if (!b) return;
        const bal = Math.max(0, Number(b.total) - Number(b.amountPaid));
        document.getElementById('ap-view-body').innerHTML = [
            ['Bill Number', b.billNo],
            ['Supplier', b.supplier],
            ['P.O. Reference', b.poRef || '—'],
            ['Bill Date', F.formatDate(b.date)],
            ['Due Date', F.formatDate(b.dueDate)],
            ['Total Amount', F.formatPeso(b.total)],
            ['Amount Paid', F.formatPeso(b.amountPaid)],
            ['Remaining Balance', `<strong>${F.formatPeso(bal)}</strong>`],
            ['Status', F.statusBadge(b.status)],
            ['Notes', b.notes || '—'],
        ].map(([k, v]) => `<div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 last:border-0"><span class="text-xs font-semibold text-slate-400 uppercase">${k}</span><span class="text-right font-medium text-slate-800">${v}</span></div>`).join('');
        document.getElementById('ap-view-modal').classList.remove('hidden');
    };

    document.getElementById('ap-add-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const list = F.getPayables();
        const bill = {
            id: F.generateId('BILL', list, 'id'),
            billNo: document.getElementById('apf-billno').value.trim(),
            supplier: document.getElementById('apf-supplier').value.trim(),
            poRef: document.getElementById('apf-po').value.trim(),
            date: document.getElementById('apf-date').value,
            dueDate: document.getElementById('apf-due').value,
            total: Math.round((Number(document.getElementById('apf-total').value) || 0) * 100) / 100,
            amountPaid: 0,
            category: 'Construction Materials',
            notes: document.getElementById('apf-notes').value.trim(),
        };
        bill.status = F.computeInvoiceStatus(bill);
        list.unshift(bill);
        F.savePayables(list);
        document.getElementById('ap-add-modal').classList.add('hidden');
        F.showToast('Supplier bill added.', 'success');
        render();
    });

    document.getElementById('ap-pay-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const ok = F.recordPayablePayment(
            document.getElementById('app-id').value,
            document.getElementById('app-amount').value,
            document.getElementById('app-method').value,
            document.getElementById('app-date').value
        );
        if (ok) {
            document.getElementById('ap-pay-modal').classList.add('hidden');
            F.showToast('Supplier payment recorded and synced to Transactions.', 'success');
            render();
        }
    });

    document.getElementById('ap-search').addEventListener('input', render);
    document.getElementById('ap-filter-status').addEventListener('change', render);
    render();
});
