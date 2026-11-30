document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    const catSel = document.getElementById('bf-cat');
    F.EXPENSE_CATEGORIES.forEach(c => { catSel.innerHTML += `<option value="${F.escapeHtml(c)}">${F.escapeHtml(c)}</option>`; });

    function render() {
        const budgets = F.getBudgets();
        let sumAllocated = 0, sumActual = 0, overCount = 0;

        const cards = budgets.map(b => {
            const actual = F.getCategoryActualSpending(b.category);
            const allocated = Number(b.allocated) || 0;
            const remaining = allocated - actual;
            const pct = allocated > 0 ? Math.round((actual / allocated) * 100) : 0;
            const isOver = actual > allocated;
            const isNear = !isOver && pct >= 85;
            sumAllocated += allocated;
            sumActual += actual;
            if (isOver) overCount++;

            const barColor = isOver ? 'bg-red-500' : isNear ? 'bg-[#F59E0B]' : 'bg-emerald-500';
            const statusPill = isOver
                ? '<span class="badge badge-danger"><span class="badge-dot"></span>Over Budget</span>'
                : isNear
                    ? '<span class="badge badge-warning"><span class="badge-dot"></span>Near Limit</span>'
                    : '<span class="badge badge-success"><span class="badge-dot"></span>On Track</span>';

            return `
                <div class="bg-white rounded-2xl border ${isOver ? 'border-red-300' : 'border-slate-200'} shadow-sm p-5 flex flex-col justify-between space-y-4">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-[#172B4D]">${F.escapeHtml(b.category)}</h3>
                            <p class="text-xs text-slate-400 mt-0.5">${F.escapeHtml(b.period)}</p>
                        </div>
                        ${statusPill}
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500">Utilization</span>
                            <span class="font-bold ${isOver ? 'text-red-600' : 'text-[#172B4D]'}">${pct}%</span>
                        </div>
                        <div class="h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full ${barColor} transition-all" style="width:${Math.min(100, pct)}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-xs">
                        <div><p class="text-slate-400">Allocated</p><p class="font-bold text-[#172B4D] tabular-nums mt-0.5">${F.formatPeso(allocated)}</p></div>
                        <div><p class="text-slate-400">Actual</p><p class="font-bold text-[#3B5B7A] tabular-nums mt-0.5">${F.formatPeso(actual)}</p></div>
                        <div><p class="text-slate-400">Remaining</p><p class="font-bold ${remaining < 0 ? 'text-red-600' : 'text-emerald-600'} tabular-nums mt-0.5">${F.formatPeso(remaining)}</p></div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <p class="text-[11px] text-slate-400 truncate max-w-[200px]">${F.escapeHtml(b.notes || '—')}</p>
                        <div class="flex gap-1">
                            <button onclick="editBudget('${b.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600" title="Edit"><i data-lucide="pencil" class="w-3.5 h-3.5"></i></button>
                            <button onclick="deleteBudget('${b.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600" title="Delete"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button>
                        </div>
                    </div>
                </div>`;
        });

        document.getElementById('bdg-allocated').textContent = F.formatPeso(sumAllocated);
        document.getElementById('bdg-actual').textContent = F.formatPeso(sumActual);
        const remEl = document.getElementById('bdg-remaining');
        remEl.textContent = F.formatPeso(sumAllocated - sumActual);
        remEl.className = `text-xl font-bold mt-1 tabular-nums ${sumAllocated - sumActual < 0 ? 'text-red-500' : 'text-emerald-600'}`;
        document.getElementById('bdg-over-count').textContent = overCount;

        const grid = document.getElementById('budget-cards-grid');
        grid.innerHTML = cards.length ? cards.join('') : '<div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-400">No budgets created yet.</div>';
        if (window.lucide) lucide.createIcons({ target: grid });
    }

    window.openBudgetModal = function (b = null) {
        document.getElementById('bdg-modal-title').textContent = b ? 'Edit Budget' : 'Create Budget';
        document.getElementById('bf-id').value = b ? b.id : '';
        document.getElementById('bf-cat').value = b ? b.category : F.EXPENSE_CATEGORIES[0];
        document.getElementById('bf-period').value = b ? b.period : 'November 2026';
        document.getElementById('bf-allocated').value = b ? b.allocated : '';
        document.getElementById('bf-notes').value = b ? (b.notes || '') : '';
        document.getElementById('bdg-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.editBudget = function (id) {
        const b = F.getBudgets().find(x => x.id === id);
        if (b) window.openBudgetModal(b);
    };

    window.deleteBudget = function (id) {
        F.showConfirm('Delete Budget', 'Remove this budget allocation?', () => {
            F.saveBudgets(F.getBudgets().filter(b => b.id !== id));
            F.showToast('Budget deleted.', 'warning');
            render();
        });
    };

    document.getElementById('bdg-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const list = F.getBudgets();
        const id = document.getElementById('bf-id').value;
        const item = {
            id: id || F.generateId('BDG', list, 'id'),
            category: document.getElementById('bf-cat').value,
            period: document.getElementById('bf-period').value.trim(),
            allocated: Math.round((Number(document.getElementById('bf-allocated').value) || 0) * 100) / 100,
            notes: document.getElementById('bf-notes').value.trim(),
        };
        if (id) {
            const idx = list.findIndex(x => x.id === id);
            if (idx > -1) list[idx] = item;
        } else {
            list.push(item);
        }
        F.saveBudgets(list);
        document.getElementById('bdg-modal').classList.add('hidden');
        F.showToast(id ? 'Budget updated.' : 'Budget created.', 'success');
        render();
    });

    render();
});
