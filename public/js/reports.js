(function () {
    'use strict';

    let state = CSStore.loadState();
    let charts = {};

    document.addEventListener('DOMContentLoaded', () => {
        populateCategoryFilter();
        bindEvents();
        applyAndRender(false);
    });

    function populateCategoryFilter() {
        const sel = document.getElementById('rep-category');
        CSStore.PRODUCT_CATEGORIES.forEach((cat) => {
            sel.insertAdjacentHTML('beforeend', `<option value="${CSStore.escapeHtml(cat)}">${CSStore.escapeHtml(cat)}</option>`);
        });
    }

    function bindEvents() {
        document.getElementById('rep-apply-filters').addEventListener('click', () => applyAndRender(true));
        document.getElementById('rep-period').addEventListener('change', () => applyAndRender(false));

        document.getElementById('rep-reset-filters').addEventListener('click', () => {
            document.getElementById('rep-period').value = 'monthly';
            document.getElementById('rep-date-from').value = '';
            document.getElementById('rep-date-to').value = '';
            document.getElementById('rep-category').value = '';
            document.getElementById('rep-order-status').value = '';
            applyAndRender(true);
        });

        document.getElementById('rep-print').addEventListener('click', () => {
            window.print();
        });

        document.getElementById('rep-export-csv').addEventListener('click', exportCsvReport);
        document.getElementById('rep-download-pdf').addEventListener('click', () => {
            const container = document.getElementById('report-export-container');
            CSStore.downloadPdfFromElement(container, `BuildCore_Report_${CSStore.todayISO()}.pdf`);
        });
    }

    function getFilterValues() {
        return {
            period: document.getElementById('rep-period').value,
            from: document.getElementById('rep-date-from').value,
            to: document.getElementById('rep-date-to').value,
            category: document.getElementById('rep-category').value,
            orderStatus: document.getElementById('rep-order-status').value
        };
    }

    function getFilteredData(f) {
        const products = (state.products || []).filter((p) => !f.category || p.category === f.category);
        const orders = (state.salesOrders || []).filter((o) => {
            if (f.orderStatus && o.orderStatus !== f.orderStatus) return false;
            if (f.from && o.orderDate < f.from) return false;
            if (f.to && o.orderDate > f.to) return false;
            return true;
        });
        const pos = (state.purchaseOrders || []).filter((po) => {
            if (f.from && po.poDate < f.from) return false;
            if (f.to && po.poDate > f.to) return false;
            return true;
        });
        return { products, orders, pos };
    }

    function applyAndRender(showToast) {
        const f = getFilterValues();
        const data = getFilteredData(f);
        renderKPIs(data);
        renderCharts(f, data);
        renderSummaryTable(data.products);
        if (showToast) {
            CSStore.toast('Report filters applied.', 'info');
        }
        CSStore.refreshIcons();
    }

    function renderKPIs(data) {
        const container = document.getElementById('report-kpis');
        const totalSales = data.orders
            .filter((o) => o.orderStatus !== 'Cancelled')
            .reduce((sum, o) => sum + CSStore.calcSalesOrderTotal(o), 0);

        const totalPurchases = data.pos
            .filter((p) => p.status !== 'Cancelled')
            .reduce((sum, p) => sum + CSStore.calcPOTotal(p).grandTotal, 0);

        const invValue = data.products.reduce((sum, p) => sum + (Number(p.quantity) * Number(p.unitCost)), 0);
        const totalOrders = data.orders.length;
        const lowStockCount = data.products.filter((p) => {
            const st = CSStore.getStockStatus(p);
            return st === 'Low Stock' || st === 'Out of Stock';
        }).length;

        const cards = [
            { label: 'Total Sales', val: CSStore.formatCurrency(totalSales), icon: 'trending-up', color: 'bg-emerald-50 text-emerald-700' },
            { label: 'Total Purchases', val: CSStore.formatCurrency(totalPurchases), icon: 'shopping-bag', color: 'bg-blue-50 text-[#172B4D]' },
            { label: 'Inventory Value', val: CSStore.formatCurrency(invValue), icon: 'boxes', color: 'bg-slate-100 text-[#3B5B7A]' },
            { label: 'Total Orders', val: CSStore.formatNumber(totalOrders), icon: 'receipt', color: 'bg-sky-50 text-sky-700' },
            { label: 'Low Stock Products', val: CSStore.formatNumber(lowStockCount), icon: 'alert-triangle', color: 'bg-amber-50 text-amber-600' }
        ];

        container.innerHTML = cards.map((c) => `
            <div class="print-card bg-white rounded-2xl border border-slate-200 p-4 shadow-xs flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 truncate">${c.label}</p>
                    <p class="text-xl font-bold text-[#172B4D] mt-1 truncate">${CSStore.escapeHtml(c.val)}</p>
                </div>
                <div class="w-10 h-10 rounded-xl ${c.color} flex items-center justify-center shrink-0">
                    <i data-lucide="${c.icon}" class="w-5 h-5"></i>
                </div>
            </div>
        `).join('');
    }

    function getSeriesByPeriod(period) {
        const m = state.monthlyAnalytics;
        if (period === 'quarterly') {
            return {
                labels: ['Q1 (Jan–Mar)', 'Q2 (Apr–Jun)', 'Q3 (Jul–Sep)', 'Q4 (Oct–Dec)'],
                sales: [
                    m.sales[0] + m.sales[1] + m.sales[2],
                    m.sales[3] + m.sales[4] + m.sales[5],
                    m.sales[6] + m.sales[7] + m.sales[8],
                    m.sales[9] + m.sales[10] + m.sales[11]
                ],
                purchases: [
                    m.purchases[0] + m.purchases[1] + m.purchases[2],
                    m.purchases[3] + m.purchases[4] + m.purchases[5],
                    m.purchases[6] + m.purchases[7] + m.purchases[8],
                    m.purchases[9] + m.purchases[10] + m.purchases[11]
                ],
                subLabel: 'Quarterly'
            };
        }
        if (period === 'annually') {
            const sumS = m.sales.reduce((a, b) => a + b, 0);
            const sumP = m.purchases.reduce((a, b) => a + b, 0);
            return {
                labels: ['2023', '2024', '2025', '2026 (YTD)'],
                sales: [5120000, 5840000, 6490000, sumS],
                purchases: [3450000, 3920000, 4280000, sumP],
                subLabel: 'Annual'
            };
        }
        return {
            labels: m.labels,
            sales: m.sales,
            purchases: m.purchases,
            subLabel: 'Monthly'
        };
    }

    function destroyChart(key) {
        if (charts[key]) {
            charts[key].destroy();
            charts[key] = null;
        }
    }

    function renderCharts(f, data) {
        if (typeof window.Chart === 'undefined') return;
        const series = getSeriesByPeriod(f.period);

        document.getElementById('chart-sales-sub').textContent = `${series.subLabel} sales performance (₱)`;
        document.getElementById('chart-purchasing-sub').textContent = `${series.subLabel} purchasing expenses (₱)`;

        // 1. Sales Overview (Line Chart)
        destroyChart('sales');
        charts.sales = new Chart(document.getElementById('chart-sales-overview'), {
            type: 'line',
            data: {
                labels: series.labels,
                datasets: [{
                    label: 'Sales Revenue',
                    data: series.sales,
                    borderColor: '#172B4D',
                    backgroundColor: 'rgba(23, 43, 77, 0.1)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#F59E0B',
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (c) => CSStore.formatCurrency(c.parsed.y) } }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: { callback: (v) => '₱' + (v >= 1000000 ? (v / 1000000).toFixed(1) + 'M' : (v / 1000).toFixed(0) + 'k') }
                    }
                }
            }
        });

        // 2. Purchasing Overview (Bar Chart)
        destroyChart('purchasing');
        charts.purchasing = new Chart(document.getElementById('chart-purchasing-overview'), {
            type: 'bar',
            data: {
                labels: series.labels,
                datasets: [{
                    label: 'Purchasing Expenses',
                    data: series.purchases,
                    backgroundColor: '#3B5B7A',
                    hoverBackgroundColor: '#172B4D',
                    borderRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (c) => CSStore.formatCurrency(c.parsed.y) } }
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: { callback: (v) => '₱' + (v >= 1000000 ? (v / 1000000).toFixed(1) + 'M' : (v / 1000).toFixed(0) + 'k') }
                    }
                }
            }
        });

        // 3. Inventory Distribution (Doughnut Chart)
        const catCounts = {};
        data.products.forEach((p) => {
            catCounts[p.category] = (catCounts[p.category] || 0) + 1;
        });
        const invLabels = Object.keys(catCounts);
        const invValues = Object.values(catCounts);
        const palette = ['#172B4D', '#3B5B7A', '#F59E0B', '#10B981', '#0EA5E9', '#8B5CF6', '#EC4899', '#64748B', '#F97316', '#14B8A6', '#6366F1'];

        destroyChart('inventory');
        charts.inventory = new Chart(document.getElementById('chart-inventory-dist'), {
            type: 'doughnut',
            data: {
                labels: invLabels.length ? invLabels : ['No Data'],
                datasets: [{
                    data: invValues.length ? invValues : [1],
                    backgroundColor: invLabels.length ? palette.slice(0, invLabels.length) : ['#E2E8F0'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'right', labels: { boxWidth: 10, font: { size: 11 } } }
                }
            }
        });

        // 4. Order Statistics (Doughnut Chart)
        const pending = data.orders.filter((o) => o.orderStatus === 'Pending').length;
        const processing = data.orders.filter((o) => ['Processing', 'Ready for Pickup', 'Delivered'].includes(o.orderStatus)).length;
        const completed = data.orders.filter((o) => o.orderStatus === 'Completed').length;
        const cancelled = data.orders.filter((o) => o.orderStatus === 'Cancelled').length;

        destroyChart('orders');
        charts.orders = new Chart(document.getElementById('chart-order-stats'), {
            type: 'doughnut',
            data: {
                labels: ['Pending', 'Processing / In Transit', 'Completed', 'Cancelled'],
                datasets: [{
                    data: [pending, processing, completed, cancelled],
                    backgroundColor: ['#F59E0B', '#3B82F6', '#10B981', '#EF4444'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: { position: 'right', labels: { boxWidth: 10, font: { size: 11 } } }
                }
            }
        });
    }

    function getCategorySummaryRows(products) {
        const grouped = {};
        products.forEach((p) => {
            if (!grouped[p.category]) {
                grouped[p.category] = { category: p.category, count: 0, units: 0, alerts: 0, value: 0 };
            }
            const g = grouped[p.category];
            g.count += 1;
            g.units += Number(p.quantity) || 0;
            if (CSStore.getStockStatus(p) !== 'In Stock') g.alerts += 1;
            g.value += (Number(p.quantity) || 0) * (Number(p.unitCost) || 0);
        });
        return Object.values(grouped).sort((a, b) => b.value - a.value);
    }

    function renderSummaryTable(products) {
        const tbody = document.getElementById('report-summary-tbody');
        const rows = getCategorySummaryRows(products);

        if (!rows.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No inventory data for the selected category.</td></tr>`;
            return;
        }

        tbody.innerHTML = rows.map((r) => `
            <tr class="hover:bg-slate-50/80">
                <td class="px-4 py-3 font-semibold text-slate-800">${CSStore.escapeHtml(r.category)}</td>
                <td class="px-4 py-3 text-right text-slate-600">${CSStore.formatNumber(r.count)}</td>
                <td class="px-4 py-3 text-right text-slate-700">${CSStore.formatNumber(r.units)}</td>
                <td class="px-4 py-3 text-right">
                    <span class="${r.alerts > 0 ? 'text-amber-700 font-semibold' : 'text-slate-500'}">${r.alerts}</span>
                </td>
                <td class="px-4 py-3 text-right font-bold text-[#172B4D]">${CSStore.formatCurrency(r.value)}</td>
            </tr>
        `).join('');
    }

    function exportCsvReport() {
        const f = getFilterValues();
        const data = getFilteredData(f);
        const rows = getCategorySummaryRows(data.products);

        const lines = [
            ['Category', 'Products Count', 'Total Stock Units', 'Low or Out of Stock Items', 'Inventory Value (PHP)']
        ];
        rows.forEach((r) => {
            lines.push([`"${r.category.replace(/"/g, '""')}"`, r.count, r.units, r.alerts, r.value.toFixed(2)]);
        });

        lines.push([]);
        lines.push(['Order Number', 'Order Date', 'Customer Name', 'Payment Status', 'Order Status', 'Total Amount (PHP)']);
        data.orders.forEach((o) => {
            lines.push([
                o.id,
                CSStore.formatDate(o.orderDate),
                `"${o.customerName.replace(/"/g, '""')}"`,
                o.paymentStatus,
                o.orderStatus,
                CSStore.calcSalesOrderTotal(o).toFixed(2)
            ]);
        });

        const csvContent = '\uFEFF' + lines.map((l) => l.join(',')).join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = `BuildCore_Report_${CSStore.todayISO()}.csv`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        CSStore.toast('CSV report downloaded.', 'success');
    }
})();
