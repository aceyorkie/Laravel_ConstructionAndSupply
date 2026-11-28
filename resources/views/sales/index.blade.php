@extends('layouts.app')

@section('title', 'Sales Orders')
@section('page_title', 'Sales Order Management')
@section('breadcrumb')
    <span class="text-slate-600">Sales Orders</span>
@endsection

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Customer Sales Orders</h2>
            <p class="text-sm text-slate-500 mt-0.5">Manage customer orders, monitor payment statuses, and print order slips.</p>
        </div>
        <a href="{{ route('sales.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-semibold text-sm shadow-sm transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Create Sales Order
        </a>
    </div>

    <!-- 5 Required KPI Cards -->
    <div id="sales-kpis" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6"></div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-3">
                <label for="so-search" class="block text-xs font-semibold text-slate-600 mb-1">Search Orders</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="so-search" data-page-search
                           placeholder="Order # or customer..."
                           class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A]">
                </div>
            </div>
            <div class="lg:col-span-2">
                <label for="so-filter-customer" class="block text-xs font-semibold text-slate-600 mb-1">Customer</label>
                <select id="so-filter-customer" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Customers</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="so-filter-date" class="block text-xs font-semibold text-slate-600 mb-1">Order Date</label>
                <input type="date" id="so-filter-date" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <div class="lg:col-span-2">
                <label for="so-filter-order-status" class="block text-xs font-semibold text-slate-600 mb-1">Order Status</label>
                <select id="so-filter-order-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Order Statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Processing">Processing</option>
                    <option value="Ready for Pickup">Ready for Pickup</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Completed">Completed</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="so-filter-payment-status" class="block text-xs font-semibold text-slate-600 mb-1">Payment Status</label>
                <select id="so-filter-payment-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Payments</option>
                    <option value="Paid">Paid</option>
                    <option value="Partial">Partial</option>
                    <option value="Unpaid">Unpaid</option>
                    <option value="Refunded">Refunded</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <button type="button" id="so-reset-filters" class="w-full px-3 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Sales Order Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[920px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5 sortable" data-sort="id">Order Number <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="orderDate">Order Date <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="customerName">Customer Name <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-center sortable" data-sort="itemCount">Items <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right sortable" data-sort="totalAmount">Total Amount <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="paymentStatus">Payment Status <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="orderStatus">Order Status <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="sales-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
        <div id="sales-pagination"></div>
    </div>

    <!-- View / Print Order Modal -->
    <div id="sales-view-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-3xl max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <div>
                    <h3 class="text-lg font-bold text-[#172B4D]">Sales Order Preview</h3>
                    <p class="text-xs text-slate-500">Review line items, customer details, and payment summary.</p>
                </div>
                <button type="button" data-close-modal="sales-view-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div id="sales-view-body" class="p-6 overflow-y-auto custom-scrollbar"></div>

            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2">
                    <button type="button" id="sales-modal-print-btn" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] rounded-xl transition">
                        <i data-lucide="printer" class="w-4 h-4"></i> Print Order
                    </button>
                    <a href="#" id="sales-modal-edit-link" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-[#172B4D] bg-amber-100 hover:bg-amber-200 rounded-xl transition">
                        <i data-lucide="pencil" class="w-4 h-4"></i> Edit Order
                    </a>
                </div>
                <button type="button" data-close-modal="sales-view-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition">Close</button>
            </div>
        </div>
    </div>

    <!-- Cancel Order Confirmation Modal -->
    <div id="sales-cancel-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md p-6">
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mb-4">
                <i data-lucide="x-circle" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-[#172B4D]">Cancel Sales Order?</h3>
            <p class="text-sm text-slate-600 mt-1.5">
                Are you sure you want to mark order <span id="cancel-so-number" class="font-semibold text-slate-900"></span> as <span class="font-semibold text-red-600">Cancelled</span>?
            </p>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal="sales-cancel-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Keep Order</button>
                <button type="button" id="confirm-cancel-so-btn" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm transition">Confirm Cancel</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/sales.js') }}"></script>
@endpush
