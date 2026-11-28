(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const state = CSStore.loadState();
        renderKPIs(state);
        renderChart(state);
        renderRecentOrders(state);
        renderStockAlerts(state);
        renderRecentPOs(state);
        CSStore.refreshIcons();
    });

    function renderKPIs(state) {
        const container = document.getElementById('dashboard-kpis');
        if (!container) return;

        const products = state.products || [];
        const inventoryValue = products.reduce((sum, p) => sum + (Number(p.quantity) * Number(p.unitCost)), 0);
        const alertCount = products.filter((p) => {
            const st = CSStore.getStockStatus(p);
            return st === 'Low Stock' || st === 'Out of Stock';
        }).length;

        const orders = (state.salesOrders || []).filter((o) => o.orderStatus !== 'Cancelled');
        const totalSales = orders.reduce((sum, o) => sum + CSStore.calcSalesOrderTotal(o), 0);
        const pendingOrders = (state.salesOrders || []).filter((o) => ['Pending', 'Processing', 'Ready for Pickup'].includes(o.orderStatus)).length;

        const pendingPOs = (state.purchaseOrders || []).filter((po) => ['Pending', 'Approved', 'Sent to Supplier'].includes(po.status)).length;

        const cards = [
            {
                label: 'Total Inventory Value',
                value: CSStore.formatCurrency(inventoryValue),
                sub: `${products.length} active SKUs tracked`,
                icon: 'boxes',
                iconBg: 'bg-blue-50 text-[#172B4D]'
            },
            {
                label: 'Total Sales Amount',
                value: CSStore.formatCurrency(totalSales),
                sub: `${orders.length} active sales orders`,
                icon: 'banknote',
                iconBg: 'bg-emerald-50 text-emerald-700'
            },
            {
                label: 'Open Sales Orders',
                value: CSStore.formatNumber(pendingOrders),
                sub: `${pendingPOs} open supplier P.O.s`,
                icon: 'shopping-cart',
                iconBg: 'bg-amber-50 text-amber-700'
            },
            {
                label: 'Stock Alerts',
                value: CSStore.formatNumber(alertCount),
                sub: alertCount > 0 ? 'Items need restocking' : 'All items well stocked',
                icon: 'alert-triangle',
                iconBg: alertCount > 0 ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-600'
            }
        ];

        container.innerHTML = cards.map((c) => `
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">${CSStore.escapeHtml(c.label)}</p>
                    <p class="text-2xl font-bold text-[#172B4D] mt-1.5 truncate">${CSStore.escapeHtml(c.value)}</p>
                    <p class="text-xs text-slate-500 mt-1">${CSStore.escapeHtml(c.sub)}</p>
                </div>
                <div class="w-11 h-11 rounded-xl ${c.iconBg} flex items-center justify-center shrink-0">
                    <i data-lucide="${c.icon}" class="w-5 h-5"></i>
                </div>
            </div>
        `).join('');
    }

    function renderChart(state) {
        const canvas = document.getElementById('dashboard-overview-chart');
        if (!canvas || typeof window.Chart === 'undefined') return;

        const analytics = state.monthlyAnalytics;
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: analytics.labels,
                datasets: [
                    {
                        label: 'Sales Revenue',
                        data: analytics.sales,
                        borderColor: '#172B4D',
                        backgroundColor: 'rgba(23, 43, 77, 0.08)',
                        borderWidth: 2.5,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3
                    },
                    {
                        label: 'Purchasing Expenses',
                        data: analytics.purchases,
                        borderColor: '#F59E0B',
                        backgroundColor: 'rgba(245, 158, 11, 0.08)',
                        borderWidth: 2,
                        borderDash: [5, 4],
                        fill: false,
                        tension: 0.35,
                        pointRadius: 3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: {
                        position: 'top',
                        align: 'end',
                        labels: { boxWidth: 10, usePointStyle: true, font: { family: 'Inter', size: 12 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: ${CSStore.formatCurrency(ctx.parsed.y)}`
                        }
                    }
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#F1F5F9' },
                        ticks: {
                            font: { size: 11 },
                            callback: (v) => '₱' + (v / 1000).toFixed(0) + 'k'
                        }
                    }
                }
            }
        });
    }

    function renderRecentOrders(state) {
        const tbody = document.getElementById('dashboard-recent-orders');
        if (!tbody) return;
        const recent = (state.salesOrders || []).slice(0, 5);
        if (!recent.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">No sales orders recorded yet.</td></tr>`;
            return;
        }
        tbody.innerHTML = recent.map((o) => `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="px-4 py-3 font-semibold text-[#172B4D]">
                    <a href="/sales?view=${encodeURIComponent(o.id)}" class="hover:underline">${CSStore.escapeHtml(o.id)}</a>
                </td>
                <td class="px-4 py-3 text-slate-600 whitespace-nowrap">${CSStore.formatDate(o.orderDate)}</td>
                <td class="px-4 py-3 text-slate-800 font-medium">${CSStore.escapeHtml(o.customerName)}</td>
                <td class="px-4 py-3 text-right font-semibold text-slate-800 whitespace-nowrap">${CSStore.formatCurrency(CSStore.calcSalesOrderTotal(o))}</td>
                <td class="px-4 py-3">${CSStore.statusBadge(o.orderStatus)}</td>
            </tr>
        `).join('');
    }

    function renderStockAlerts(state) {
        const container = document.getElementById('dashboard-stock-alerts');
        if (!container) return;
        const alerts = (state.products || [])
            .filter((p) => {
                const st = CSStore.getStockStatus(p);
                return st === 'Out of Stock' || st === 'Low Stock';
            })
            .sort((a, b) => a.quantity - b.quantity)
            .slice(0, 5);

        if (!alerts.length) {
            container.innerHTML = `<div class="p-6 text-center text-sm text-slate-500">All products are above minimum stock levels.</div>`;
            return;
        }

        container.innerHTML = alerts.map((p) => {
            const st = CSStore.getStockStatus(p);
            return `
                <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/80">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate">${CSStore.escapeHtml(p.name)}</p>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Available: <span class="font-semibold ${p.quantity <= 0 ? 'text-red-600' : 'text-amber-700'}">${p.quantity} ${CSStore.escapeHtml(p.unit)}</span>
                            &bull; Min: ${p.minStock}
                        </p>
                    </div>
                    <div class="flex flex-col items-end gap-1 shrink-0">
                        ${CSStore.statusBadge(st)}
                        <a href="/purchase-orders/create?product=${encodeURIComponent(p.id)}" class="text-[11px] font-semibold text-[#3B5B7A] hover:underline">Reorder P.O.</a>
                    </div>
                </div>
            `;
        }).join('');
    }

    function renderRecentPOs(state) {
        const container = document.getElementById('dashboard-recent-pos');
        if (!container) return;
        const pos = (state.purchaseOrders || []).slice(0, 4);

        if (!pos.length) {
            container.innerHTML = `<div class="p-6 text-center text-sm text-slate-500">No purchase orders created yet.</div>`;
            return;
        }

        container.innerHTML = pos.map((po) => {
            const totals = CSStore.calcPOTotal(po);
            return `
                <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/80">
                    <div class="min-w-0">
                        <a href="/purchase-orders?view=${encodeURIComponent(po.id)}" class="text-sm font-semibold text-[#172B4D] hover:underline">${CSStore.escapeHtml(po.id)}</a>
                        <p class="text-xs text-slate-500 truncate mt-0.5">${CSStore.escapeHtml(po.supplierName)}</p>
                        <p class="text-[11px] text-slate-400">ETA: ${CSStore.formatDate(po.expectedDate)}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-bold text-slate-800">${CSStore.formatCurrency(totals.grandTotal)}</p>
                        <div class="mt-1">${CSStore.statusBadge(po.status)}</div>
                    </div>
                </div>
            `;
        }).join('');
    }
})();
