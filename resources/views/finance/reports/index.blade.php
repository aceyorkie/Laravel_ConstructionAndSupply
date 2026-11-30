@extends('layouts.finance')

@section('title', 'Financial Reports')
@section('page_title', 'Financial Reports')
@section('breadcrumb', 'Financial Reports')

@section('content')
<div class="space-y-6" id="finance-report-root">

    <!-- Header -->
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Financial Reports</h2>
            <p class="text-sm text-slate-500 mt-0.5">Generate management statements, cash flow summaries, and AR/AP reports.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button id="btn-rpt-csv" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                <i data-lucide="file-spreadsheet" class="w-4 h-4"></i> Export CSV
            </button>
            <button id="btn-rpt-pdf" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                <i data-lucide="download" class="w-4 h-4"></i> Export PDF
            </button>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs sm:text-sm font-semibold transition">
                <i data-lucide="printer" class="w-4 h-4 text-[#F59E0B]"></i> Print Report
            </button>
        </div>
    </div>

    <!-- Report Type & Period Filters -->
    <div class="no-print bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-3">
        <div class="flex flex-wrap gap-1.5" id="report-type-tabs">
            <button type="button" data-rpt="income-statement" class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold bg-[#172B4D] text-white">Income Statement</button>
            <button type="button" data-rpt="revenue"          class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Revenue Report</button>
            <button type="button" data-rpt="expense"          class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Expense Report</button>
            <button type="button" data-rpt="ar"               class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Accounts Receivable</button>
            <button type="button" data-rpt="ap"               class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Accounts Payable</button>
            <button type="button" data-rpt="cash-flow"        class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cash Flow Summary</button>
            <button type="button" data-rpt="monthly"          class="rpt-tab px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Monthly Summary</button>
        </div>
        <div class="flex flex-wrap gap-3 pt-2 border-t border-slate-100 items-center">
            <select id="rpt-period" class="h-9 px-3 text-xs font-semibold border border-slate-200 rounded-xl bg-slate-50">
                <option value="all">All Recorded Periods</option>
                <option value="monthly">Monthly (November 2026)</option>
                <option value="quarterly">Quarterly (Q4 2026)</option>
                <option value="yearly">Yearly (FY 2026)</option>
            </select>
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span>From</span>
                <input type="date" id="rpt-from" class="h-9 px-2.5 text-xs border border-slate-200 rounded-xl bg-slate-50">
                <span>To</span>
                <input type="date" id="rpt-to" class="h-9 px-2.5 text-xs border border-slate-200 rounded-xl bg-slate-50">
            </div>
        </div>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Revenue</p>
            <p class="text-xl font-bold text-emerald-600 mt-1 tabular-nums" id="fr-rev">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Expenses</p>
            <p class="text-xl font-bold text-red-500 mt-1 tabular-nums" id="fr-exp">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Net Income</p>
            <p class="text-xl font-bold text-[#172B4D] mt-1 tabular-nums" id="fr-net">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Net AR / AP Position</p>
            <p class="text-xl font-bold text-[#3B5B7A] mt-1 tabular-nums" id="fr-arap">₱0.00</p>
        </div>
    </div>

    <!-- Printable Report Body -->
    <div id="rpt-export-container" class="space-y-6">
        <!-- Chart -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172B4D] mb-4" id="rpt-chart-title">Financial Summary Chart</h3>
            <canvas id="rpt-main-chart" height="95"></canvas>
        </div>

        <!-- Report Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]" id="rpt-table-title">Income Statement</h3>
                    <p class="text-xs text-slate-500 mt-0.5" id="rpt-table-subtitle">BuildCore Construction &amp; Supply — Currency: PHP (₱)</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead id="rpt-thead" class="bg-slate-50/80 border-b border-slate-200"></thead>
                    <tbody id="rpt-tbody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/reports.js') }}"></script>
@endpush
