document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;

    let activeTab = 'income-statement';
    let mainChart = null;
    let lastCsv = { headers: [], rows: [], filename: 'financial_report.csv' };

    function filterTxns() {
        const period = document.getElementById('rpt-period').value;
        const from = document.getElementById('rpt-from').value;
        const to = document.getElementById('rpt-to').value;
        return F.getTransactions().filter(t => {
            if (t.status === 'Void') return false;
            if (period === 'monthly' && !t.date.startsWith('2026-11')) return false;
            if (period === 'quarterly' && !(t.date >= '2026-10-01' && t.date <= '2026-12-31')) return false;
            if (period === 'yearly' && !t.date.startsWith('2026-')) return false;
            if (from && t.date < from) return false;
            if (to && t.date > to) return false;
            return true;
        });
    }

    function setChart(type, labels, datasets) {
        if (mainChart) mainChart.destroy();
        mainChart = new Chart(document.getElementById('rpt-main-chart'), {
            type,
            data: { labels, datasets },
            options: { responsive: true, plugins: { legend: { position: 'top' } }, scales: type === 'doughnut' ? {} : { y: { beginAtZero: true } } },
        });
    }

    function render() {
        const txns = filterTxns();
        const rev = txns.filter(t => t.type === 'Income').reduce((s, t) => s + Number(t.amount), 0);
        const exp = txns.filter(t => t.type === 'Expense').reduce((s, t) => s + Number(t.amount), 0);
        const net = rev - exp;
        const metrics = F.computeDashboardMetrics();

        document.getElementById('fr-rev').textContent = F.formatPeso(rev);
        document.getElementById('fr-exp').textContent = F.formatPeso(exp);
        document.getElementById('fr-net').textContent = F.formatPeso(net);
        document.getElementById('fr-arap').textContent = F.formatPeso(metrics.totalAR - metrics.totalAP);

        const thead = document.getElementById('rpt-thead');
        const tbody = document.getElementById('rpt-tbody');
        const titleEl = document.getElementById('rpt-table-title');
        const chartTitleEl = document.getElementById('rpt-chart-title');

        if (activeTab === 'income-statement' || activeTab === 'cash-flow') {
            const isCF = activeTab === 'cash-flow';
            titleEl.textContent = isCF ? 'Cash Flow Summary' : 'Income Statement';
            chartTitleEl.textContent = isCF ? 'Cash Inflows vs Outflows' : 'Revenue, Expenses & Net Income';

            const revByCat = {}, expByCat = {};
            txns.forEach(t => {
                if (t.type === 'Income') revByCat[t.category] = (revByCat[t.category] || 0) + Number(t.amount);
                else expByCat[t.category] = (expByCat[t.category] || 0) + Number(t.amount);
            });

            setChart('bar', ['Revenue / Inflows', 'Expenses / Outflows', 'Net Income / Cash Flow'], [{
                label: 'Amount (₱)',
                data: [rev, exp, net],
                backgroundColor: ['#10B981', '#EF4444', '#172B4D'],
                borderRadius: 6,
            }]);

            thead.innerHTML = '<tr><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Category / Line Item</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Section</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Amount</th></tr>';
            const rows = [];
            Object.entries(revByCat).forEach(([c, v]) => rows.push([c, 'Revenue', v]));
            Object.entries(expByCat).forEach(([c, v]) => rows.push([c, 'Expense', -v]));
            rows.push(['Net Income / Surplus', 'Summary', net]);

            tbody.innerHTML = rows.map(([c, s, v], i) => `
                <tr class="${i === rows.length - 1 ? 'bg-slate-50 font-bold' : ''}">
                    <td class="px-6 py-3 text-slate-800">${F.escapeHtml(c)}</td>
                    <td class="px-6 py-3">${F.statusBadge(s === 'Revenue' ? 'Income' : s === 'Expense' ? 'Expense' : 'Completed')}</td>
                    <td class="px-6 py-3 text-right tabular-nums ${v >= 0 ? 'text-emerald-600 font-semibold' : 'text-red-600 font-semibold'}">${F.formatPeso(v)}</td>
                </tr>`).join('');
            lastCsv = { headers: ['Line Item', 'Section', 'Amount (PHP)'], rows, filename: `${activeTab}.csv` };
        } else if (activeTab === 'revenue' || activeTab === 'expense') {
            const target = activeTab === 'revenue' ? 'Income' : 'Expense';
            titleEl.textContent = target === 'Income' ? 'Revenue Report' : 'Expense Report';
            chartTitleEl.textContent = `${titleEl.textContent} by Category`;
            const list = txns.filter(t => t.type === target);
            const byCat = {};
            list.forEach(t => { byCat[t.category] = (byCat[t.category] || 0) + Number(t.amount); });
            setChart('bar', Object.keys(byCat), [{ label: titleEl.textContent, data: Object.values(byCat), backgroundColor: target === 'Income' ? '#172B4D' : '#F59E0B', borderRadius: 6 }]);

            thead.innerHTML = '<tr><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Date</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Ref</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Category</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Description</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Amount</th></tr>';
            tbody.innerHTML = list.map(t => `
                <tr>
                    <td class="px-6 py-3 text-xs text-slate-600">${F.formatDate(t.date)}</td>
                    <td class="px-6 py-3 text-xs font-mono text-[#172B4D]">${F.escapeHtml(t.refNo)}</td>
                    <td class="px-6 py-3 text-xs font-semibold text-[#3B5B7A]">${F.escapeHtml(t.category)}</td>
                    <td class="px-6 py-3 text-sm text-slate-800">${F.escapeHtml(t.description)}</td>
                    <td class="px-6 py-3 text-right font-bold tabular-nums">${F.formatPeso(t.amount)}</td>
                </tr>`).join('');
            lastCsv = { headers: ['Date', 'Ref', 'Category', 'Description', 'Amount (PHP)'], rows: list.map(t => [F.formatDate(t.date), t.refNo, t.category, t.description, t.amount]), filename: `${activeTab}_report.csv` };
        } else if (activeTab === 'ar') {
            titleEl.textContent = 'Accounts Receivable Report';
            chartTitleEl.textContent = 'Customer Receivables Overview';
            const invs = F.getInvoices();
            setChart('bar', invs.map(i => i.invoiceNo), [
                { label: 'Paid', data: invs.map(i => i.amountPaid), backgroundColor: '#10B981', borderRadius: 6 },
                { label: 'Balance', data: invs.map(i => Math.max(0, i.total - i.amountPaid)), backgroundColor: '#F59E0B', borderRadius: 6 },
            ]);
            thead.innerHTML = '<tr><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Invoice</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Customer</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Due Date</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Total</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Balance</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th></tr>';
            tbody.innerHTML = invs.map(i => `
                <tr>
                    <td class="px-6 py-3 text-xs font-mono font-semibold">${F.escapeHtml(i.invoiceNo)}</td>
                    <td class="px-6 py-3 text-sm text-slate-800">${F.escapeHtml(i.customer)}</td>
                    <td class="px-6 py-3 text-xs text-slate-600">${F.formatDate(i.dueDate)}</td>
                    <td class="px-6 py-3 text-right tabular-nums">${F.formatPeso(i.total)}</td>
                    <td class="px-6 py-3 text-right font-bold tabular-nums">${F.formatPeso(Math.max(0, i.total - i.amountPaid))}</td>
                    <td class="px-6 py-3">${F.statusBadge(i.status)}</td>
                </tr>`).join('');
            lastCsv = { headers: ['Invoice', 'Customer', 'Due Date', 'Total', 'Paid', 'Balance', 'Status'], rows: invs.map(i => [i.invoiceNo, i.customer, F.formatDate(i.dueDate), i.total, i.amountPaid, Math.max(0, i.total - i.amountPaid), i.status]), filename: 'ar_report.csv' };
        } else if (activeTab === 'ap') {
            titleEl.textContent = 'Accounts Payable Report';
            chartTitleEl.textContent = 'Supplier Payables Overview';
            const bills = F.getPayables();
            setChart('bar', bills.map(b => b.billNo), [
                { label: 'Paid', data: bills.map(b => b.amountPaid), backgroundColor: '#3B5B7A', borderRadius: 6 },
                { label: 'Remaining', data: bills.map(b => Math.max(0, b.total - b.amountPaid)), backgroundColor: '#EF4444', borderRadius: 6 },
            ]);
            thead.innerHTML = '<tr><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Bill No.</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Supplier</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Due Date</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Total</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Remaining</th><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th></tr>';
            tbody.innerHTML = bills.map(b => `
                <tr>
                    <td class="px-6 py-3 text-xs font-mono font-semibold">${F.escapeHtml(b.billNo)}</td>
                    <td class="px-6 py-3 text-sm text-slate-800">${F.escapeHtml(b.supplier)}</td>
                    <td class="px-6 py-3 text-xs text-slate-600">${F.formatDate(b.dueDate)}</td>
                    <td class="px-6 py-3 text-right tabular-nums">${F.formatPeso(b.total)}</td>
                    <td class="px-6 py-3 text-right font-bold tabular-nums">${F.formatPeso(Math.max(0, b.total - b.amountPaid))}</td>
                    <td class="px-6 py-3">${F.statusBadge(b.status)}</td>
                </tr>`).join('');
            lastCsv = { headers: ['Bill No.', 'Supplier', 'Due Date', 'Total', 'Paid', 'Remaining', 'Status'], rows: bills.map(b => [b.billNo, b.supplier, F.formatDate(b.dueDate), b.total, b.amountPaid, Math.max(0, b.total - b.amountPaid), b.status]), filename: 'ap_report.csv' };
        } else {
            titleEl.textContent = 'Monthly Financial Summary';
            chartTitleEl.textContent = 'Monthly Revenue, Expenses & Net Income (2026)';
            const months = ['2026-07', '2026-08', '2026-09', '2026-10', '2026-11'];
            const labels = ['July 2026', 'August 2026', 'September 2026', 'October 2026', 'November 2026'];
            const allTxns = F.getTransactions().filter(t => t.status !== 'Void');
            const summaryRows = months.map((mo, i) => {
                const r = allTxns.filter(t => t.type === 'Income' && t.date.startsWith(mo)).reduce((s, t) => s + Number(t.amount), 0);
                const e = allTxns.filter(t => t.type === 'Expense' && t.date.startsWith(mo)).reduce((s, t) => s + Number(t.amount), 0);
                return { label: labels[i], r, e, n: r - e };
            });
            setChart('bar', labels, [
                { label: 'Revenue', data: summaryRows.map(x => x.r), backgroundColor: '#172B4D', borderRadius: 6 },
                { label: 'Expenses', data: summaryRows.map(x => x.e), backgroundColor: '#F59E0B', borderRadius: 6 },
                { label: 'Net Income', data: summaryRows.map(x => x.n), backgroundColor: '#10B981', borderRadius: 6 },
            ]);
            thead.innerHTML = '<tr><th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Month</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Revenue</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Expenses</th><th class="text-right px-6 py-3 text-xs font-semibold text-slate-500 uppercase">Net Income</th></tr>';
            tbody.innerHTML = summaryRows.map(x => `
                <tr>
                    <td class="px-6 py-3 font-semibold text-slate-800">${x.label}</td>
                    <td class="px-6 py-3 text-right text-emerald-600 font-semibold tabular-nums">${F.formatPeso(x.r)}</td>
                    <td class="px-6 py-3 text-right text-red-600 font-semibold tabular-nums">${F.formatPeso(x.e)}</td>
                    <td class="px-6 py-3 text-right font-bold text-[#172B4D] tabular-nums">${F.formatPeso(x.n)}</td>
                </tr>`).join('');
            lastCsv = { headers: ['Month', 'Revenue', 'Expenses', 'Net Income'], rows: summaryRows.map(x => [x.label, x.r, x.e, x.n]), filename: 'monthly_financial_summary.csv' };
        }
    }

    document.querySelectorAll('.rpt-tab').forEach(btn => {
        btn.addEventListener('click', () => {
            activeTab = btn.dataset.rpt;
            document.querySelectorAll('.rpt-tab').forEach(b => { b.className = 'rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100'; });
            btn.className = 'rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-[#172B4D] text-white';
            render();
        });
    });

    ['rpt-period', 'rpt-from', 'rpt-to'].forEach(id => document.getElementById(id).addEventListener('change', render));

    document.getElementById('btn-rpt-csv').addEventListener('click', () => {
        F.exportCSV(lastCsv.filename, lastCsv.headers, lastCsv.rows);
        F.showToast('Report exported to CSV.', 'success');
    });

    document.getElementById('btn-rpt-pdf').addEventListener('click', () => {
        if (!window.html2pdf) { window.print(); return; }
        const el = document.getElementById('rpt-export-container');
        html2pdf().set({ margin: 10, filename: `${activeTab}_report.pdf`, image: { type: 'jpeg', quality: 0.95 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' } }).from(el).save();
        F.showToast('Downloading PDF report...', 'info');
    });

    render();
});
