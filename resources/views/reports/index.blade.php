@extends('layouts.app')

@section('title', 'Reports & Analytics')
@section('page_title', 'Reports & Analytics')
@section('breadcrumb')
    <span class="text-slate-600">Reports</span>
@endsection

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@section('content')
    <!-- Header + Export Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Business Reports &amp; Analytics</h2>
            <p class="text-sm text-slate-500 mt-0.5">Monitor sales performance, purchasing expenses, inventory distribution, and order statuses.</p>
        </div>
        <div class="no-print flex flex-wrap items-center gap-2">
            <button type="button" id="rep-export-csv" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs transition">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i>
                Export CSV
            </button>
            <button type="button" id="rep-download-pdf" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs transition">
                <i data-lucide="download" class="w-4 h-4 text-[#F59E0B]"></i>
                Download PDF
            </button>
            <button type="button" id="rep-print" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold shadow-xs transition">
                <i data-lucide="printer" class="w-4 h-4"></i>
                Print Report
            </button>
        </div>
    </div>

    <!-- Report Filters -->
    <div class="no-print bg-white rounded-2xl border border-slate-200 p-4 mb-6 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-2">
                <label for="rep-period" class="block text-xs font-semibold text-slate-600 mb-1">Report Period</label>
                <select id="rep-period" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="monthly">Monthly</option>
                    <option value="quarterly">Quarterly</option>
                    <option value="annually">Annually</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="rep-date-from" class="block text-xs font-semibold text-slate-600 mb-1">From Date</label>
                <input type="date" id="rep-date-from" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <div class="lg:col-span-2">
                <label for="rep-date-to" class="block text-xs font-semibold text-slate-600 mb-1">To Date</label>
                <input type="date" id="rep-date-to" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <div class="lg:col-span-2">
                <label for="rep-category" class="block text-xs font-semibold text-slate-600 mb-1">Product Category</label>
                <select id="rep-category" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="rep-order-status" class="block text-xs font-semibold text-slate-600 mb-1">Sales Order Status</label>
                <select id="rep-order-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Processing">Processing</option>
                    <option value="Ready for Pickup">Ready for Pickup</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="button" id="rep-apply-filters" class="flex-1 px-3 py-2 text-sm font-semibold text-[#172B4D] bg-[#F59E0B] hover:bg-[#D97706] rounded-xl transition">
                    Apply
                </button>
                <button type="button" id="rep-reset-filters" class="px-3 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Printable / Exportable Report Container -->
    <div id="report-export-container" class="space-y-6">
        <!-- 5 Required KPI Cards -->
        <div id="report-kpis" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4"></div>

        <!-- 4 Required Charts Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- 1. Sales Overview (Line Chart) -->
            <section class="print-card bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#172B4D]">Sales Overview</h3>
                    <p id="chart-sales-sub" class="text-xs text-slate-500">Monthly sales revenue performance (₱)</p>
                </div>
                <div class="h-64">
                    <canvas id="chart-sales-overview"></canvas>
                </div>
            </section>

            <!-- 2. Purchasing Overview (Bar Chart) -->
            <section class="print-card bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#172B4D]">Purchasing Overview</h3>
                    <p id="chart-purchasing-sub" class="text-xs text-slate-500">Monthly purchasing expenses (₱)</p>
                </div>
                <div class="h-64">
                    <canvas id="chart-purchasing-overview"></canvas>
                </div>
            </section>

            <!-- 3. Inventory Distribution (Doughnut Chart) -->
            <section class="print-card bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#172B4D]">Inventory Distribution</h3>
                    <p class="text-xs text-slate-500">Products grouped by construction category</p>
                </div>
                <div class="h-64">
                    <canvas id="chart-inventory-dist"></canvas>
                </div>
            </section>

            <!-- 4. Order Statistics (Doughnut Chart) -->
            <section class="print-card bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="mb-4">
                    <h3 class="text-base font-bold text-[#172B4D]">Order Statistics</h3>
                    <p class="text-xs text-slate-500">Sales order breakdown (Pending, Processing, Completed, Cancelled)</p>
                </div>
                <div class="h-64">
                    <canvas id="chart-order-stats"></canvas>
                </div>
            </section>
        </div>

        <!-- Category Valuation Summary Table -->
        <section class="print-card bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-[#172B4D]">Category Inventory &amp; Valuation Summary</h3>
                    <p class="text-xs text-slate-500">Breakdown included in CSV exports and printed reports</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[640px]">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <th class="px-4 py-3">Category</th>
                            <th class="px-4 py-3 text-right">Products</th>
                            <th class="px-4 py-3 text-right">Total Stock Units</th>
                            <th class="px-4 py-3 text-right">Low / Out of Stock</th>
                            <th class="px-4 py-3 text-right">Inventory Value (Cost)</th>
                        </tr>
                    </thead>
                    <tbody id="report-summary-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                </table>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/reports.js') }}"></script>
@endpush
