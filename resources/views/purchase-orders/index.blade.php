@extends('layouts.app')

@section('title', 'Purchase Orders (P.O.)')
@section('page_title', 'Purchase Orders (P.O.)')
@section('breadcrumb')
    <span class="text-slate-600">Purchase Orders</span>
@endsection

@push('head')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Official Purchase Orders</h2>
            <p class="text-sm text-slate-500 mt-0.5">Issue formal purchase orders to suppliers, track deliveries, and export PDF/print copies.</p>
        </div>
        <a href="{{ route('purchase-orders.create') }}" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-semibold text-sm shadow-sm transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Create Purchase Order
        </a>
    </div>

    <!-- 5 Required KPI Cards -->
    <div id="po-kpis" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6"></div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4">
                <label for="po-search" class="block text-xs font-semibold text-slate-600 mb-1">Search P.O.</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="po-search" data-page-search
                           placeholder="Search P.O. number or supplier..."
                           class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A]">
                </div>
            </div>
            <div class="lg:col-span-3">
                <label for="po-filter-supplier" class="block text-xs font-semibold text-slate-600 mb-1">Supplier</label>
                <select id="po-filter-supplier" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Suppliers</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <label for="po-filter-date" class="block text-xs font-semibold text-slate-600 mb-1">Date Created</label>
                <input type="date" id="po-filter-date" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <div class="lg:col-span-2">
                <label for="po-filter-status" class="block text-xs font-semibold text-slate-600 mb-1">P.O. Status</label>
                <select id="po-filter-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Statuses</option>
                    <option value="Draft">Draft</option>
                    <option value="Pending">Pending</option>
                    <option value="Approved">Approved</option>
                    <option value="Sent to Supplier">Sent to Supplier</option>
                    <option value="Delivered">Delivered</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="lg:col-span-1">
                <button type="button" id="po-reset-filters" class="w-full px-3 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Purchase Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[920px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5 sortable" data-sort="id">P.O. Number <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="poDate">Date Created <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="supplierName">Supplier Name <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="expectedDate">Expected Delivery <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right sortable" data-sort="totalAmount">Total Amount <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="status">P.O. Status <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="po-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
        <div id="po-pagination"></div>
    </div>

    <!-- View / Print / PDF Purchase Order Document Modal -->
    <div id="po-view-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/60 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-4xl max-h-[94vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <div>
                    <h3 class="text-lg font-bold text-[#172B4D]">Purchase Order Document</h3>
                    <p class="text-xs text-slate-500">Supplier-ready formal P.O. layout for printing or PDF export.</p>
                </div>
                <button type="button" data-close-modal="po-view-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <div class="p-4 sm:p-6 overflow-y-auto custom-scrollbar bg-slate-100/80">
                <div id="po-document-preview" class="bg-white border border-slate-200 rounded-xl p-6 sm:p-8 shadow-xs max-w-3xl mx-auto"></div>
            </div>

            <div class="px-6 py-4 border-t border-slate-200 bg-white flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="po-modal-print-btn" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] rounded-xl transition">
                        <i data-lucide="printer" class="w-4 h-4"></i> Print P.O.
                    </button>
                    <button type="button" id="po-modal-pdf-btn" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-[#172B4D] bg-[#F59E0B] hover:bg-[#D97706] rounded-xl transition">
                        <i data-lucide="download" class="w-4 h-4"></i> Download PDF
                    </button>
                    <a href="#" id="po-modal-edit-link" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                        <i data-lucide="pencil" class="w-4 h-4"></i> Edit P.O.
                    </a>
                </div>
                <button type="button" data-close-modal="po-view-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/purchase-orders.js') }}"></script>
@endpush
