@extends('layouts.finance')

@section('title', 'Finance Dashboard')
@section('page_title', 'Finance Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Financial Overview</h2>
            <p class="text-sm text-slate-500 mt-0.5">Monitor revenue, expenses, cash position, receivables, and payables in Philippine Peso (₱).</p>
        </div>
        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('finance.transactions') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-[#172B4D] text-sm font-semibold transition">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#3B5B7A]"></i> Record Transaction
            </a>
            <a href="{{ route('finance.invoices') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
                <i data-lucide="file-plus" class="w-4 h-4 text-[#F59E0B]"></i> Create Invoice
            </a>
        </div>
    </div>

    <!-- 6 KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Revenue</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center"><i data-lucide="trending-up" class="w-4 h-4 text-emerald-600"></i></div>
            </div>
            <p class="text-lg font-bold text-[#172B4D] tabular-nums" id="kpi-revenue">₱0.00</p>
            <p class="text-[11px] text-emerald-600 font-medium mt-1">Completed inflows</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Total Expenses</span>
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center"><i data-lucide="trending-down" class="w-4 h-4 text-red-500"></i></div>
            </div>
            <p class="text-lg font-bold text-[#172B4D] tabular-nums" id="kpi-expenses">₱0.00</p>
            <p class="text-[11px] text-slate-400 font-medium mt-1">Completed outflows</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Net Income</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center"><i data-lucide="wallet" class="w-4 h-4 text-[#3B5B7A]"></i></div>
            </div>
            <p class="text-lg font-bold text-emerald-600 tabular-nums" id="kpi-net">₱0.00</p>
            <p class="text-[11px] text-slate-400 font-medium mt-1" id="kpi-margin">Margin —%</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Receivables</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center"><i data-lucide="hand-coins" class="w-4 h-4 text-[#F59E0B]"></i></div>
            </div>
            <p class="text-lg font-bold text-[#172B4D] tabular-nums" id="kpi-ar">₱0.00</p>
            <p class="text-[11px] text-amber-700 font-medium mt-1">Owed by customers</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Payables</span>
                <div class="w-9 h-9 rounded-xl bg-slate-100 flex items-center justify-center"><i data-lucide="credit-card" class="w-4 h-4 text-[#172B4D]"></i></div>
            </div>
            <p class="text-lg font-bold text-[#172B4D] tabular-nums" id="kpi-ap">₱0.00</p>
            <p class="text-[11px] text-slate-500 font-medium mt-1">Owed to suppliers</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Open Invoices</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 flex items-center justify-center"><i data-lucide="file-clock" class="w-4 h-4 text-purple-600"></i></div>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="kpi-open-inv">0</p>
            <p class="text-[11px] text-slate-400 font-medium mt-1">Unpaid / Partial</p>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Revenue vs Expenses</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Monthly comparison (Jul – Nov 2026)</p>
                </div>
            </div>
            <canvas id="chart-rev-exp" height="110"></canvas>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]">Expense Breakdown</h3>
                <p class="text-xs text-slate-500 mt-0.5">Categorized spending distribution</p>
            </div>
            <canvas id="chart-exp-cat" height="210"></canvas>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]">Income Overview</h3>
                <p class="text-xs text-slate-500 mt-0.5">Monthly net income trend</p>
            </div>
            <canvas id="chart-net-income" height="125"></canvas>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]">Accounts Receivable vs Accounts Payable</h3>
                <p class="text-xs text-slate-500 mt-0.5">Collected/Paid vs Remaining Balances</p>
            </div>
            <canvas id="chart-ar-ap" height="125"></canvas>
        </div>
    </div>

    <!-- Operational Tables Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent Financial Transactions -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Recent Financial Transactions</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Latest cash inflows and outflows</p>
                </div>
                <a href="{{ route('finance.transactions') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">View All</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Date</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Description</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Type</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Amount</th>
                        </tr>
                    </thead>
                    <tbody id="dash-recent-txns" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>

        <!-- Pending Expense Approvals & Activity Summary -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Pending Expense Approvals</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Quick review queue</p>
                </div>
                <a href="{{ route('finance.expenses') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Manage</a>
            </div>
            <div id="dash-pending-expenses" class="space-y-3 flex-1"></div>
        </div>
    </div>

    <!-- Bottom Row: Outstanding Customer Invoices + Upcoming Payment Due Dates -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Outstanding Customer Invoices</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Unpaid, partial, and overdue receivables</p>
                </div>
                <a href="{{ route('finance.receivables') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Receivables</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Invoice</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Customer</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Balance</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody id="dash-open-invoices" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Upcoming Payment Due Dates</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Supplier bills requiring settlement</p>
                </div>
                <a href="{{ route('finance.payables') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Payables</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Due Date</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Supplier</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Remaining</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody id="dash-upcoming-payables" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/dashboard.js') }}"></script>
@endpush
