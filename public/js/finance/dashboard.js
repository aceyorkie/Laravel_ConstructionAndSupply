/**
 * Phase 3 Finance Dashboard Controller
 * Renders 4 prioritized KPIs, 2 clean charts, transactions, payables,
 * payroll approval status, attendance exceptions, and pending expenses.
 */
document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    const P = window.PayrollStore;
    const A = window.FinanceAttendanceStore;
    if (!F) return;

    function renderDashboard() {
        const m = F.computeDashboardMetrics();
        document.getElementById('kpi-revenue').textContent = F.formatPeso(m.totalRevenue);
        document.getElementById('kpi-net-inline').textContent = `Net Income: ${F.formatPeso(m.netIncome)}`;
        document.getElementById('kpi-expenses').textContent = F.formatPeso(m.totalExpenses);
        document.getElementById('kpi-ap-inline').textContent = `Payables due: ${F.formatPeso(m.totalAP)}`;
        document.getElementById('kpi-ar').textContent = F.formatPeso(m.totalAR);
        document.getElementById('kpi-open-inv').textContent = m.outstandingInvoices;

        // Pending Payroll KPI
        if (P) {
            const pendingRuns = P.getPayrollRuns().filter(r => ['Draft', 'For Review', 'Pending Approval', 'Approved'].includes(r.status));
            const pendingNet = pendingRuns.reduce((s, r) => s + (Number(r.totalNet) || 0), 0);
            document.getElementById('kpi-pending-payroll').textContent = F.formatPeso(pendingNet);
            document.getElementById('kpi-pending-payroll-sub').textContent = `${pendingRuns.length} run(s) awaiting release`;

            const pq = document.getElementById('dash-payroll-queue');
            const topRuns = P.getPayrollRuns().slice(0, 3);
            pq.innerHTML = topRuns.length === 0
                ? '<p class="text-xs text-slate-400 text-center py-4">No payroll runs yet.</p>'
                : topRuns.map(r => `
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-semibold text-[#172B4D] truncate">${P.escapeHtml(r.periodLabel)}</p>
                            <p class="text-[11px] text-slate-500">${P.formatPeso(r.totalNet)} &bull; ${r.employeeCount} staff</p>
                        </div>
                        ${P.payrollStatusBadge(r.status)}
                    </div>`).join('');
        }

        // Attendance Exceptions
        if (A) {
            const excs = A.getEnrichedAttendance()
                .filter(r => ['Pending Review', 'Flagged'].includes(r.verificationStatus) || r.effectiveStatus === 'Incomplete')
                .slice(0, 3);
            const exBox = document.getElementById('dash-att-exceptions');
            exBox.innerHTML = excs.length === 0
                ? '<p class="text-xs text-slate-400 text-center py-4">All attendance logs are verified.</p>'
                : excs.map(r => `
                    <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-semibold text-slate-800 truncate">${A.escapeHtml(r.empName)}</p>
                            <p class="text-[11px] text-slate-500">${A.formatDate(r.date)} &bull; ${A.escapeHtml(r.effectiveStatus)}</p>
                        </div>
                        ${A.verifyBadge(r.verificationStatus)}
                    </div>`).join('');
        }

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

        // Upcoming Payment Obligations
        const openBills = F.getPayables()
            .filter(b => Number(b.total) - Number(b.amountPaid) > 0)
            .sort((a, b) => a.dueDate.localeCompare(b.dueDate))
            .slice(0, 5);
        document.getElementById('dash-upcoming-payables').innerHTML = openBills.length === 0
            ? '<tr><td colspan="4" class="text-center py-8 text-xs text-slate-400">No outstanding supplier bills.</td></tr>'
            : openBills.map(b => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3 text-xs font-semibold text-slate-600 whitespace-nowrap">${F.formatDate(b.dueDate)}</td>
                    <td class="px-4 py-3 text-sm text-slate-700 truncate max-w-[200px]">${F.escapeHtml(b.supplier)}</td>
                    <td class="px-4 py-3 text-right text-sm font-bold text-[#172B4D] tabular-nums">${F.formatPeso(b.total - b.amountPaid)}</td>
                    <td class="px-4 py-3">${F.statusBadge(b.status)}</td>
                </tr>`).join('');

        // Pending Expense Approvals
        const pendingExp = F.getExpenses().filter(e => e.status === 'Pending').slice(0, 3);
        const pendBox = document.getElementById('dash-pending-expenses');
        pendBox.innerHTML = pendingExp.length === 0
            ? '<p class="text-xs text-slate-400 text-center py-4">No pending expense approvals.</p>'
            : pendingExp.map(e => `
                <div class="p-3 rounded-xl border border-slate-100 bg-slate-50/70 space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#172B4D] truncate">${F.escapeHtml(e.description)}</p>
                            <p class="text-[11px] text-slate-500">${F.escapeHtml(e.category)}</p>
                        </div>
                        <span class="text-xs font-bold text-[#172B4D] tabular-nums shrink-0">${F.formatPeso(e.amount)}</span>
                    </div>
                    <div class="flex items-center justify-end gap-1.5">
                        <button onclick="dashApproveExp('${e.id}')" class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">Approve</button>
                        <button onclick="dashRejectExp('${e.id}')" class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">Reject</button>
                    </div>
                </div>`).join('');
    }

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

        new Chart(document.getElementById('chart-rev-exp'), {
            type: 'bar',
            data: {
                labels: months.map(m => m.label),
                datasets: [
                    { label: 'Income', data: revSeries, backgroundColor: '#172B4D', borderRadius: 6, barThickness: 22 },
                    { label: 'Expenses', data: expSeries, backgroundColor: '#F59E0B', borderRadius: 6, barThickness: 22 },
                ],
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true } } },
        });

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
            options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } } },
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
