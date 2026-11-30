document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    const filterCat = document.getElementById('exp-filter-cat');
    const formCat = document.getElementById('ef-cat');
    F.EXPENSE_CATEGORIES.forEach(c => {
        filterCat.innerHTML += `<option value="${F.escapeHtml(c)}">${F.escapeHtml(c)}</option>`;
        formCat.innerHTML += `<option value="${F.escapeHtml(c)}">${F.escapeHtml(c)}</option>`;
    });

    function render() {
        const all = F.getExpenses();
        document.getElementById('exp-kpi-total').textContent = F.formatPeso(all.reduce((s, e) => s + Number(e.amount), 0));
        document.getElementById('exp-kpi-approved').textContent = F.formatPeso(all.filter(e => e.status === 'Approved').reduce((s, e) => s + Number(e.amount), 0));
        document.getElementById('exp-kpi-pending').textContent = F.formatPeso(all.filter(e => e.status === 'Pending').reduce((s, e) => s + Number(e.amount), 0));
        document.getElementById('exp-kpi-rejected').textContent = F.formatPeso(all.filter(e => e.status === 'Rejected').reduce((s, e) => s + Number(e.amount), 0));

        const q = document.getElementById('exp-search').value.toLowerCase();
        const cat = filterCat.value;
        const status = document.getElementById('exp-filter-status').value;

        const rows = all.filter(e => {
            if (q && !`${e.refNo} ${e.vendor} ${e.description}`.toLowerCase().includes(q)) return false;
            if (cat && e.category !== cat) return false;
            if (status && e.status !== status) return false;
            return true;
        });

        const tbody = document.getElementById('exp-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="8" class="text-center py-12 text-slate-400 text-sm">No expenses found.</td></tr>'
            : rows.map(e => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${F.escapeHtml(e.refNo)}</td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">${F.formatDate(e.date)}</td>
                    <td class="px-4 py-3.5 text-xs font-semibold text-[#3B5B7A]">${F.escapeHtml(e.category)}</td>
                    <td class="px-4 py-3.5">
                        <p class="text-sm font-medium text-slate-800">${F.escapeHtml(e.description)}</p>
                        <p class="text-[11px] text-slate-400">${F.escapeHtml(e.vendor)} ${e.receiptName ? '· ' + F.escapeHtml(e.receiptName) : ''}</p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">${F.escapeHtml(e.method)}</td>
                    <td class="px-4 py-3.5 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(e.amount)}</td>
                    <td class="px-4 py-3.5">${F.statusBadge(e.status)}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="viewExp('${e.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600" title="View"><i data-lucide="eye" class="w-4 h-4"></i></button>
                            ${e.status === 'Pending' ? `
                                <button onclick="approveExp('${e.id}')" class="p-1.5 rounded-lg hover:bg-emerald-50 text-slate-500 hover:text-emerald-600" title="Approve"><i data-lucide="check" class="w-4 h-4"></i></button>
                                <button onclick="rejectExp('${e.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600" title="Reject"><i data-lucide="x" class="w-4 h-4"></i></button>
                            ` : ''}
                        </div>
                    </td>
                </tr>`).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.openExpenseModal = function () {
        document.getElementById('exp-form').reset();
        document.getElementById('ef-date').value = F.todayStr(new Date());
        document.getElementById('ef-receipt-label').textContent = 'Attach receipt (PDF / JPG / PNG)';
        document.getElementById('exp-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    document.getElementById('ef-receipt').addEventListener('change', (e) => {
        const f = e.target.files[0];
        document.getElementById('ef-receipt-label').textContent = f ? f.name : 'Attach receipt (PDF / JPG / PNG)';
    });

    document.getElementById('exp-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const list = F.getExpenses();
        const file = document.getElementById('ef-receipt').files[0];
        const exp = {
            id: F.generateId('EXP', list, 'id'),
            refNo: `EXP-${new Date().getFullYear()}-${String(list.length + 1).padStart(3, '0')}`,
            date: document.getElementById('ef-date').value,
            category: document.getElementById('ef-cat').value,
            vendor: document.getElementById('ef-vendor').value.trim(),
            description: document.getElementById('ef-desc').value.trim(),
            amount: Math.round((Number(document.getElementById('ef-amount').value) || 0) * 100) / 100,
            method: document.getElementById('ef-method').value,
            receiptName: file ? file.name : '',
            status: 'Pending',
        };
        list.unshift(exp);
        F.saveExpenses(list);
        document.getElementById('exp-modal').classList.add('hidden');
        F.showToast('Expense submitted for approval.', 'success');
        render();
    });

    window.approveExp = function (id) {
        F.showConfirm('Approve Expense', 'Approve this expense and record it into Financial Transactions?', () => {
            const list = F.getExpenses();
            const idx = list.findIndex(e => e.id === id);
            if (idx > -1) {
                list[idx].status = 'Approved';
                F.saveExpenses(list);
                F.syncApprovedExpenseToTransactions(list[idx]);
                F.showToast('Expense approved & synced to Transactions.', 'success');
                render();
            }
        }, 'info');
    };

    window.rejectExp = function (id) {
        F.showConfirm('Reject Expense', 'Are you sure you want to reject this expense?', () => {
            const list = F.getExpenses();
            const idx = list.findIndex(e => e.id === id);
            if (idx > -1) {
                list[idx].status = 'Rejected';
                F.saveExpenses(list);
                F.showToast('Expense rejected.', 'warning');
                render();
            }
        });
    };

    window.viewExp = function (id) {
        const e = F.getExpenses().find(x => x.id === id);
        if (!e) return;
        document.getElementById('exp-view-body').innerHTML = [
            ['Reference', e.refNo],
            ['Date', F.formatDate(e.date)],
            ['Category', e.category],
            ['Vendor', e.vendor],
            ['Description', e.description],
            ['Amount', `<strong>${F.formatPeso(e.amount)}</strong>`],
            ['Payment Method', e.method],
            ['Receipt', e.receiptName || 'None attached'],
            ['Approval Status', F.statusBadge(e.status)],
        ].map(([k, v]) => `<div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 last:border-0"><span class="text-xs font-semibold text-slate-400 uppercase">${k}</span><span class="text-right font-medium text-slate-800">${v}</span></div>`).join('');
        document.getElementById('exp-view-modal').classList.remove('hidden');
    };

    ['exp-search', 'exp-filter-cat', 'exp-filter-status'].forEach(id => document.getElementById(id).addEventListener('input', render));
    render();
});
