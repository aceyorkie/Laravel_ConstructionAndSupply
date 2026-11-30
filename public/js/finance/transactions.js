document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    let page = 1;
    const perPage = 10;
    let filtered = [];

    function populateCategories(type, selected = '') {
        const cats = type === 'Income' ? F.INCOME_CATEGORIES : F.EXPENSE_CATEGORIES;
        const sel = document.getElementById('tf-category');
        sel.innerHTML = cats.map(c => `<option value="${F.escapeHtml(c)}" ${c === selected ? 'selected' : ''}>${F.escapeHtml(c)}</option>`).join('');
    }

    document.getElementById('tf-type').addEventListener('change', (e) => populateCategories(e.target.value));

    function render() {
        const q = document.getElementById('txn-search').value.toLowerCase();
        const type = document.getElementById('txn-filter-type').value;
        const method = document.getElementById('txn-filter-method').value;
        const from = document.getElementById('txn-date-from').value;
        const to = document.getElementById('txn-date-to').value;

        filtered = F.getTransactions().filter(t => {
            if (q && !`${t.refNo} ${t.description} ${t.category}`.toLowerCase().includes(q)) return false;
            if (type && t.type !== type) return false;
            if (method && t.method !== method) return false;
            if (from && t.date < from) return false;
            if (to && t.date > to) return false;
            return true;
        }).sort((a, b) => b.date.localeCompare(a.date));

        const active = filtered.filter(t => t.status !== 'Void');
        const totalIn = active.filter(t => t.type === 'Income').reduce((s, t) => s + Number(t.amount), 0);
        const totalOut = active.filter(t => t.type === 'Expense').reduce((s, t) => s + Number(t.amount), 0);
        document.getElementById('txn-sum-in').textContent = F.formatPeso(totalIn);
        document.getElementById('txn-sum-out').textContent = F.formatPeso(totalOut);
        document.getElementById('txn-sum-net').textContent = F.formatPeso(totalIn - totalOut);

        const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
        if (page > totalPages) page = 1;
        const rows = filtered.slice((page - 1) * perPage, page * perPage);

        const tbody = document.getElementById('txn-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="9" class="text-center py-12 text-slate-400 text-sm">No transactions match your filters.</td></tr>'
            : rows.map(t => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${F.escapeHtml(t.refNo)}</td>
                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">${F.formatDate(t.date)}</td>
                    <td class="px-4 py-3.5">${F.statusBadge(t.type)}</td>
                    <td class="px-4 py-3.5 text-sm text-slate-700">${F.escapeHtml(t.category)}</td>
                    <td class="px-4 py-3.5 text-sm text-slate-800 max-w-xs truncate">${F.escapeHtml(t.description)}</td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">${F.escapeHtml(t.method)}</td>
                    <td class="px-4 py-3.5 text-right text-sm font-bold tabular-nums ${t.type === 'Income' ? 'text-emerald-600' : 'text-red-600'}">
                        ${t.type === 'Income' ? '+' : '-'}${F.formatPeso(t.amount)}
                    </td>
                    <td class="px-4 py-3.5">${F.statusBadge(t.status)}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="viewTxn('${t.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600" title="View"><i data-lucide="eye" class="w-4 h-4"></i></button>
                            <button onclick="editTxn('${t.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                            <button onclick="deleteTxn('${t.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                        </div>
                    </td>
                </tr>`).join('');

        document.getElementById('txn-page-info').textContent = `Showing ${filtered.length ? (page - 1) * perPage + 1 : 0}–${Math.min(page * perPage, filtered.length)} of ${filtered.length} transactions`;
        const btns = document.getElementById('txn-page-btns');
        btns.innerHTML = '';
        for (let i = 1; i <= totalPages; i++) {
            const b = document.createElement('button');
            b.textContent = i;
            b.className = `px-3 py-1.5 rounded-lg text-xs font-semibold ${i === page ? 'bg-[#172B4D] text-white' : 'text-slate-600 hover:bg-slate-100'}`;
            b.addEventListener('click', () => { page = i; render(); });
            btns.appendChild(b);
        }
        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.openTxnModal = function (defaultType = 'Income', txn = null) {
        document.getElementById('txn-modal-title').textContent = txn ? 'Edit Transaction' : `Record ${defaultType}`;
        document.getElementById('tf-id').value = txn ? txn.id : '';
        document.getElementById('tf-type').value = txn ? txn.type : defaultType;
        populateCategories(txn ? txn.type : defaultType, txn ? txn.category : '');
        document.getElementById('tf-date').value = txn ? txn.date : F.todayStr(new Date());
        document.getElementById('tf-ref').value = txn ? txn.refNo : '';
        document.getElementById('tf-desc').value = txn ? txn.description : '';
        document.getElementById('tf-amount').value = txn ? txn.amount : '';
        document.getElementById('tf-method').value = txn ? txn.method : 'Bank Transfer';
        document.getElementById('tf-status').value = txn ? txn.status : 'Completed';
        document.getElementById('txn-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.editTxn = function (id) {
        const txn = F.getTransactions().find(t => t.id === id);
        if (txn) window.openTxnModal(txn.type, txn);
    };

    window.viewTxn = function (id) {
        const t = F.getTransactions().find(x => x.id === id);
        if (!t) return;
        document.getElementById('txn-view-body').innerHTML = [
            ['Reference No.', t.refNo],
            ['Date', F.formatDate(t.date)],
            ['Type', F.statusBadge(t.type)],
            ['Category', t.category],
            ['Description', t.description],
            ['Payment Method', t.method],
            ['Amount', `<strong class="${t.type === 'Income' ? 'text-emerald-600' : 'text-red-600'}">${F.formatPeso(t.amount)}</strong>`],
            ['Status', F.statusBadge(t.status)],
        ].map(([k, v]) => `<div class="flex items-center justify-between gap-4 py-2 border-b border-slate-100 last:border-0"><span class="text-xs font-semibold text-slate-400 uppercase">${k}</span><span class="text-right font-medium text-slate-800">${v}</span></div>`).join('');
        document.getElementById('txn-view-modal').classList.remove('hidden');
    };

    window.deleteTxn = function (id) {
        F.showConfirm('Delete Transaction', 'Remove this transaction from the ledger? Dashboard totals will recalculate automatically.', () => {
            F.saveTransactions(F.getTransactions().filter(t => t.id !== id));
            F.showToast('Transaction deleted.', 'warning');
            render();
        });
    };

    document.getElementById('txn-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const list = F.getTransactions();
        const id = document.getElementById('tf-id').value;
        const refInput = document.getElementById('tf-ref').value.trim();
        const record = {
            id: id || F.generateId('TXN', list, 'id'),
            refNo: refInput || `TXN-${new Date().getFullYear()}-${String(list.length + 1101).padStart(4, '0')}`,
            date: document.getElementById('tf-date').value,
            type: document.getElementById('tf-type').value,
            category: document.getElementById('tf-category').value,
            description: document.getElementById('tf-desc').value.trim(),
            amount: Math.round((Number(document.getElementById('tf-amount').value) || 0) * 100) / 100,
            method: document.getElementById('tf-method').value,
            status: document.getElementById('tf-status').value,
        };
        if (id) {
            const idx = list.findIndex(t => t.id === id);
            if (idx > -1) list[idx] = { ...list[idx], ...record };
        } else {
            list.unshift(record);
        }
        F.saveTransactions(list);
        document.getElementById('txn-modal').classList.add('hidden');
        F.showToast(id ? 'Transaction updated.' : 'Transaction recorded.', 'success');
        render();
    });

    document.getElementById('btn-export-txns').addEventListener('click', () => {
        F.exportCSV(
            `finance_transactions_${F.todayStr(new Date())}.csv`,
            ['Reference', 'Date', 'Type', 'Category', 'Description', 'Method', 'Amount (PHP)', 'Status'],
            filtered.map(t => [t.refNo, F.formatDate(t.date), t.type, t.category, t.description, t.method, t.amount, t.status])
        );
        F.showToast('Transactions exported to CSV.', 'success');
    });

    ['txn-search', 'txn-filter-type', 'txn-filter-method', 'txn-date-from', 'txn-date-to'].forEach(id => {
        document.getElementById(id).addEventListener('input', render);
    });

    render();
});
