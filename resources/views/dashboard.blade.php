@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Operations Dashboard')
@section('breadcrumb')
    <span class="text-slate-600">Dashboard</span>
@endsection

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
@endpush

@section('content')
    <!-- Page Heading + Quick Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D] tracking-tight">Operations Overview</h2>
            <p class="text-sm text-slate-500 mt-0.5">Daily snapshot of inventory levels, customer sales orders, and supplier purchasing.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('purchase-orders.create') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 font-semibold text-xs sm:text-sm transition">
                <i data-lucide="file-plus-2" class="w-4 h-4 text-[#3B5B7A]"></i>
                Create P.O.
            </a>
            <a href="{{ route('inventory.index') }}?action=add" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white hover:bg-slate-50 text-[#172B4D] border border-slate-200 font-semibold text-xs sm:text-sm transition">
                <i data-lucide="package-plus" class="w-4 h-4 text-[#3B5B7A]"></i>
                Add Product
            </a>
            <a href="{{ route('sales.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white font-semibold text-xs sm:text-sm shadow-xs transition">
                <i data-lucide="plus-circle" class="w-4 h-4 text-[#F59E0B]"></i>
                New Sales Order
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div id="dashboard-kpis" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6"></div>

    <!-- Main Grid: Chart & Recent Orders + Low Stock & Pending P.O. -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Left 2 Columns -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Sales vs Purchasing Chart -->
            <section class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#172B4D]">Sales vs. Purchasing Overview</h3>
                        <p class="text-xs text-slate-500">Monthly revenue and procurement comparison (₱)</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">
                        Full Analytics <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <div class="h-64">
                    <canvas id="dashboard-overview-chart"></canvas>
                </div>
            </section>

            <!-- Recent Sales Orders -->
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-[#172B4D]">Recent Sales Orders</h3>
                        <p class="text-xs text-slate-500">Latest customer orders and fulfillment progress</p>
                    </div>
                    <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">
                        View All <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="px-4 py-3">Order #</th>
                                <th class="px-4 py-3">Date</th>
                                <th class="px-4 py-3">Customer</th>
                                <th class="px-4 py-3 text-right">Amount</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody id="dashboard-recent-orders" class="divide-y divide-slate-100 text-sm"></tbody>
                    </table>
                </div>
            </section>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
            <!-- Stock Attention Panel -->
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-[#172B4D]">Stock Attention Needed</h3>
                        <p class="text-xs text-slate-500">Low stock and out-of-stock materials</p>
                    </div>
                    <a href="{{ route('inventory.index') }}" class="text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">Inventory</a>
                </div>
                <div id="dashboard-stock-alerts" class="divide-y divide-slate-100"></div>
            </section>

            <!-- Active Purchase Orders Summary -->
            <section class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-bold text-[#172B4D]">Recent Purchase Orders</h3>
                        <p class="text-xs text-slate-500">Incoming supplier deliveries</p>
                    </div>
                    <a href="{{ route('purchase-orders.index') }}" class="text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">View P.O.s</a>
                </div>
                <div id="dashboard-recent-pos" class="divide-y divide-slate-100"></div>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
