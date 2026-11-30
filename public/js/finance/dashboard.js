/**
 * Finance Dashboard Controller
 * Renders KPI cards, 4 Chart.js visualizations, and live summary tables from FinanceStore.
 */
document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    function renderDashboard() {
        const m = F.computeDashboardMetrics();
        document.getElementById('kpi-revenue').textContent = F.formatPeso(m.totalRevenue);
        document.getElementById('kpi-expenses').textContent = F.formatPeso(m.totalExpenses);
        const netEl = document.getElementById('kpi-net');
        netEl.textContent = F.formatPeso(m.netIncome);
        netEl.className = `text-lg font-bold tabular-nums ${m.netIncome >= 0 ? 'text-emerald-600' : 'text-red-600'}`;
        const margin = m.totalRevenue > 0 ? Math.round((m.netIncome / m.totalRevenue) * 100) : 0;
        document.getElementById('kpi-margin').textContent = `${margin}% net margin`;
        document.getElementById('kpi-ar').textContent = F.formatPeso(m.totalAR);
        document.getElementById('kpi-ap').textContent = F.formatPeso(m.totalAP);
        document.getElementById('kpi-open-inv').textContent = m.outstandingInvoices;

        // Recent Transactions
        const recentTxns = F.getTransactions().slice().sort((a, b) => b.date.localeCompare(a.date)).slice(0, 6);
        document.getElementById('dash-recent-txns').innerHTML = recentTxns.map(t => `
            <tr class="hover:bg-slate-50/60">
                <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">${F.formatDate(t.date)}</td>
                <td class="px-4 py-3">
                    <p class="text-sm font-medium text-slate-800 truncate max-w-xs">${F.escapeHtml(t.description)}</p>
                    <p class="text-[11px] text-slate-400">${F.escapeHtml(t.category)} &bull; ${F.escapeHtml(t.method)}</p>
                </td>
                <td class="px-4 py-3">${F.statusBadge(t.type)}</td>
                <td class="px-4 py-3 text-right text-sm font-bold tabular-nums ${t.type === 'Income' ? 'text-emerald-600' : 'text-red-600'}">
                    ${t.type === 'Income' ? '+' : '-'}${F.formatPeso(t.amount)}
                </td>
            </tr>`).join('');

        // Pending Expense Approvals
        const pendingExp = F.getExpenses().filter(e => e.status === 'Pending');
        const pendBox = document.getElementById('dash-pending-expenses');
        pendBox.innerHTML = pendingExp.length === 0
            ? '<p class="text-xs text-slate-400 text-center py-8">No pending expense approvals.</p>'
            : pendingExp.map(e => `
                <div class="p-3.5 rounded-xl border border-slate-200/80 bg-slate-50/60 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#172B4D] truncate">${F.escapeHtml(e.description)}</p>
                            <p class="text-[11px] text-slate-500">${F.escapeHtml(e.category)} &bull; ${F.escapeHtml(e.vendor)}</p>
                        </div>
                        <span class="text-xs font-bold text-[#172B4D] tabular-nums shrink-0">${F.formatPeso(e.amount)}</span>
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button onclick="dashApproveExp('${e.id}')" class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">Approve</button>
                        <button onclick="dashRejectExp('${e.id}')" class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">Reject</button>
                    </div>
                </div>`).join('');

        // Outstanding Customer Invoices
        const openInvs = F.getInvoices().filter(i => Number(i.total) - Number(i.amountPaid) > 0);
        document.getElementById('dash-open-invoices').innerHTML = openInvs.length === 0
            ? '<tr><td colspan="4" class="text-center py-8 text-xs text-slate-400">All customer invoices are settled.</td></tr>'
            : openInvs.map(i => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3 text-xs font-mono font-semibold text-[#172B4D]">${F.escapeHtml(i.invoiceNo)}</td>
                    <td class="px-4 py-3 text-sm text-slate-700 truncate max-w-[180px]">${F.escapeHtml(i.customer)}</td>
                    <td class="px-4 py-3 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(i.total - i.amountPaid)}</td>
                    <td class="px-4 py-3">${F.statusBadge(i.status)}</td>
                </tr>`).join('');

        // Upcoming Payment Due Dates
        const openBills = F.getPayables()
            .filter(b => Number(b.total) - Number(b.amountPaid) > 0)
            .sort((a, b) => a.dueDate.localeCompare(b.dueDate));
        document.getElementById('dash-upcoming-payables').innerHTML = openBills.length === 0
            ? '<tr><td colspan="4" class="text-center py-8 text-xs text-slate-400">No outstanding supplier bills.</td></tr>'
            : openBills.map(b => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3 text-xs font-semibold text-slate-600 whitespace-nowrap">${F.formatDate(b.dueDate)}</td>
                    <td class="px-4 py-3 text-sm text-slate-700 truncate max-w-[180px]">${F.escapeHtml(b.supplier)}</td>
                    <td class="px-4 py-3 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(b.total - b.amountPaid)}</td>
                    <td class="px-4 py-3">${F.statusBadge(b.status)}</td>
                </tr>`).join('');
    }

    // Build monthly buckets (Jul - Nov 2026) from live transactions
    function buildCharts() {
        const txns = F.getTransactions().filter(t => t.status !== 'Void');
        const months = [
            { key: '2026-07', label: 'Jul' },
            { key: '2026-08', label: 'Aug' },
            { key: '2026-09', label: 'Sep' },
            { key: '2026-10', label: 'Oct' },
            { key: '2026-11', label: 'Nov' },
        ];
        const revSeries = months.map(mo => txns.filter(t => t.type === 'Income' && t.date.startsWith(mo.key)).reduce((s, t) => s + Number(t.amount), 0));
        const expSeries = months.map(mo => txns.filter(t => t.type === 'Expense' && t.date.startsWith(mo.key)).reduce((s, t) => s + Number(t.amount), 0));
        const netSeries = months.map((_, i) => revSeries[i] - expSeries[i]);

        new Chart(document.getElementById('chart-rev-exp'), {
            type: 'bar',
            data: {
                labels: months.map(m => m.label),
                datasets: [
                    { label: 'Revenue', data: revSeries, backgroundColor: '#172B4D', borderRadius: 6 },
                    { label: 'Expenses', data: expSeries, backgroundColor: '#F59E0B', borderRadius: 6 },
                ],
            },
            options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } },
        });

        new Chart(document.getElementById('chart-net-income'), {
            type: 'line',
            data: {
                labels: months.map(m => m.label),
                datasets: [{
                    label: 'Net Income (₱)',
                    data: netSeries,
                    borderColor: '#10B981',
                    backgroundColor: 'rgba(16, 185, 129, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#10B981',
                }],
            },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } },
        });

        // Expense Breakdown by Category
        const catTotals = {};
        txns.filter(t => t.type === 'Expense').forEach(t => {
            catTotals[t.category] = (catTotals[t.category] || 0) + Number(t.amount);
        });
        const palette = ['#172B4D', '#3B5B7A', '#F59E0B', '#10B981', '#EF4444', '#8B5CF6', '#06B6D4'];
        new Chart(document.getElementById('chart-exp-cat'), {
            type: 'doughnut',
            data: {
                labels: Object.keys(catTotals),
                datasets: [{ data: Object.values(catTotals), backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }],
            },
            options: { responsive: true, cutout: '62%', plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } } },
        });

        // AR vs AP comparison
        const invoices = F.getInvoices();
        const payables = F.getPayables();
        const arPaid = invoices.reduce((s, i) => s + Number(i.amountPaid), 0);
        const arDue  = invoices.reduce((s, i) => s + Math.max(0, Number(i.total) - Number(i.amountPaid)), 0);
        const apPaid = payables.reduce((s, b) => s + Number(b.amountPaid), 0);
        const apDue  = payables.reduce((s, b) => s + Math.max(0, Number(b.total) - Number(b.amountPaid)), 0);

        new Chart(document.getElementById('chart-ar-ap'), {
            type: 'bar',
            data: {
                labels: ['Accounts Receivable', 'Accounts Payable'],
                datasets: [
                    { label: 'Settled / Paid', data: [arPaid, apPaid], backgroundColor: '#3B5B7A', borderRadius: 6 },
                    { label: 'Outstanding Balance', data: [arDue, apDue], backgroundColor: '#F59E0B', borderRadius: 6 },
                ],
            },
            options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } },
        });
    }

    window.dashApproveExp = function (id) {
        const list = F.getExpenses();
        const idx = list.findIndex(e => e.id === id);
        if (idx > -1) {
            list[idx].status = 'Approved';
            F.saveExpenses(list);
            F.syncApprovedExpenseToTransactions(list[idx]);
            F.showToast('Expense approved and recorded in Transactions.', 'success');
            setTimeout(() => window.location.reload(), 550);
        }
    };

    window.dashRejectExp = function (id) {
        F.showConfirm('Reject Expense', 'Are you sure you want to reject this expense request?', () => {
            const list = F.getExpenses();
            const idx = list.findIndex(e => e.id === id);
            if (idx > -1) {
                list[idx].status = 'Rejected';
                F.saveExpenses(list);
                F.showToast('Expense rejected.', 'warning');
                renderDashboard();
            }
        });
    };

    renderDashboard();
    buildCharts();
});
