@extends('layouts.finance')

@section('title', 'Finance Dashboard')
@section('page_title', 'Finance Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Clean Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D] tracking-tight">Financial &amp; Payroll Overview</h2>
            <p class="text-sm text-slate-500 mt-0.5">Summary of company income, expenses, receivables, payables, and payroll operations (₱).</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('finance.transactions') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-[#172B4D] text-xs sm:text-sm font-semibold transition">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#3B5B7A]"></i> Record Transaction
            </a>
            <a href="{{ route('finance.payroll') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-[#172B4D] text-xs sm:text-sm font-semibold transition">
                <i data-lucide="banknote" class="w-4 h-4 text-[#3B5B7A]"></i> Payroll
            </a>
            <a href="{{ route('finance.invoices') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs sm:text-sm font-semibold shadow-xs transition">
                <i data-lucide="file-plus" class="w-4 h-4 text-[#F59E0B]"></i> Create Invoice
            </a>
        </div>
    </div>

    <!-- 4 Prioritized KPI Cards (Clean, Uncrowded) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Income</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center"><i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i></div>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="kpi-revenue">₱0.00</p>
            <p class="text-xs text-emerald-600 font-medium mt-1" id="kpi-net-inline">Net: ₱0.00</p>
        </div>

        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Expenses</span>
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center"><i data-lucide="trending-down" class="w-4 h-4 text-red-500"></i></div>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="kpi-expenses">₱0.00</p>
            <p class="text-xs text-slate-400 mt-1" id="kpi-ap-inline">Payables: ₱0.00</p>
        </div>

        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Outstanding Receivables</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center"><i data-lucide="hand-coins" class="w-4 h-4 text-[#F59E0B]"></i></div>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="kpi-ar">₱0.00</p>
            <p class="text-xs text-amber-700 font-medium mt-1"><span id="kpi-open-inv">0</span> open customer invoices</p>
        </div>

        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pending Payroll</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center"><i data-lucide="banknote" class="w-4 h-4 text-[#3B5B7A]"></i></div>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="kpi-pending-payroll">₱0.00</p>
            <p class="text-xs text-slate-500 mt-1" id="kpi-pending-payroll-sub">0 runs awaiting release</p>
        </div>
    </div>

    <!-- 2 Focused Charts (Revenue vs Expenses + Expense Breakdown) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <section class="lg:col-span-2 erp-card p-5">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Revenue vs. Expenses</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Monthly cash inflow and outflow comparison (₱)</p>
                </div>
                <a href="{{ route('finance.reports') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">
                    Full Reports <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>
            <div class="h-60">
                <canvas id="chart-rev-exp"></canvas>
            </div>
        </section>

        <section class="erp-card p-5">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]">Expense Breakdown</h3>
                <p class="text-xs text-slate-500 mt-0.5">Spending by category</p>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="chart-exp-cat"></canvas>
            </div>
        </section>
    </div>

    <!-- Main Operational Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Left 2 Columns: Recent Transactions + Upcoming Payment Obligations -->
        <div class="xl:col-span-2 space-y-6">
            <section class="erp-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Recent Financial Transactions</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Latest recorded inflows and outflows</p>
                    </div>
                    <a href="{{ route('finance.transactions') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">View All</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50/80 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Date</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Description</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Type</th>
                                <th class="text-right px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Amount</th>
                            </tr>
                        </thead>
                        <tbody id="dash-recent-txns" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </section>

            <section class="erp-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Upcoming Payment Obligations</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Supplier bills and payables due soon</p>
                    </div>
                    <a href="{{ route('finance.payables') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Accounts Payable</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50/80 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Due Date</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Supplier</th>
                                <th class="text-right px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Remaining</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody id="dash-upcoming-payables" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Right Column: Payroll Approvals + Attendance Exceptions + Expense Approvals -->
        <div class="space-y-6">
            <section class="erp-card p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Payroll Processing Status</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Active runs &amp; approvals</p>
                    </div>
                    <a href="{{ route('finance.payroll') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Manage</a>
                </div>
                <div id="dash-payroll-queue" class="space-y-2.5"></div>
            </section>

            <section class="erp-card p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Attendance Exceptions</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Pending selfie or log reviews</p>
                    </div>
                    <a href="{{ route('finance.attendance') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Verify</a>
                </div>
                <div id="dash-att-exceptions" class="space-y-2.5"></div>
            </section>

            <section class="erp-card p-5">
                <div class="flex items-center justify-between mb-3.5">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Pending Expense Approvals</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Awaiting finance sign-off</p>
                    </div>
                    <a href="{{ route('finance.expenses') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">All Expenses</a>
                </div>
                <div id="dash-pending-expenses" class="space-y-2.5"></div>
            </section>
        </div>
    </div>

</div>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/attendance-store.js') }}"></script>
<script src="{{ asset('js/finance/payroll-store.js') }}"></script>
<script src="{{ asset('js/finance/dashboard.js') }}"></script>
@endpush
