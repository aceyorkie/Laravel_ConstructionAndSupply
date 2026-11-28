@extends('layouts.app')

@section('title', 'Purchasing Management')
@section('page_title', 'Purchasing Management')
@section('breadcrumb')
    <span class="text-slate-600">Purchasing</span>
@endsection

@section('content')
    <!-- Sub-Navigation Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Purchase Requests &amp; Procurement</h2>
            <p class="text-sm text-slate-500 mt-0.5">Prepare material purchase requests, review approvals, and convert to official P.O.s.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 shadow-xs">
                <a href="{{ route('purchasing.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white">Purchase Requests</a>
                <a href="{{ route('purchasing.suppliers') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D]">Suppliers</a>
            </div>
            <button type="button" id="btn-add-pr" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-semibold text-sm shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Create Purchase Request
            </button>
        </div>
    </div>

    <!-- 5 Required KPI Cards -->
    <div id="purchasing-kpis" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6"></div>

    <!-- Search & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-4">
                <label for="pr-search" class="block text-xs font-semibold text-slate-600 mb-1">Search Requests</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="pr-search" data-page-search
                           placeholder="PR #, supplier, or requester..."
                           class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A]">
                </div>
            </div>
            <div class="lg:col-span-3">
                <label for="pr-filter-supplier" class="block text-xs font-semibold text-slate-600 mb-1">Supplier</label>
                <select id="pr-filter-supplier" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Suppliers</option>
                </select>
            </div>
            <div class="lg:col-span-3">
                <label for="pr-filter-status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                <select id="pr-filter-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Statuses</option>
                    <option value="Draft">Draft</option>
                    <option value="Pending Approval">Pending Approval</option>
                    <option value="Approved">Approved</option>
                    <option value="Ordered">Ordered</option>
                    <option value="Received">Received</option>
                    <option value="Cancelled">Cancelled</option>
                </select>
            </div>
            <div class="lg:col-span-2">
                <button type="button" id="pr-reset-filters" class="w-full px-3 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Purchase Requests Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[920px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5 sortable" data-sort="id">PR Number <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="requestDate">Date Requested <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="supplierName">Supplier <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="requestedBy">Requested By <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-center sortable" data-sort="itemCount">Total Items <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right sortable" data-sort="estimatedCost">Estimated Cost <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="status">Status <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="pr-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
        <div id="pr-pagination"></div>
    </div>

    <!-- Create / Edit Purchase Request Modal -->
    <div id="pr-form-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-3xl max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <div>
                    <h3 id="pr-modal-title" class="text-lg font-bold text-[#172B4D]">Create Purchase Request</h3>
                    <p class="text-xs text-slate-500">Select supplier, add requested materials, and estimate procurement costs.</p>
                </div>
                <button type="button" data-close-modal="pr-form-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="pr-form" class="p-6 overflow-y-auto custom-scrollbar space-y-5">
                <input type="hidden" id="pr-edit-id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="pr-supplier" class="block text-xs font-semibold text-slate-700 mb-1">Supplier <span class="text-red-500">*</span></label>
                        <select id="pr-supplier" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]"></select>
                    </div>
                    <div>
                        <label for="pr-request-date" class="block text-xs font-semibold text-slate-700 mb-1">Request Date <span class="text-red-500">*</span></label>
                        <input type="date" id="pr-request-date" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="pr-expected-date" class="block text-xs font-semibold text-slate-700 mb-1">Expected Delivery Date <span class="text-red-500">*</span></label>
                        <input type="date" id="pr-expected-date" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="pr-requested-by" class="block text-xs font-semibold text-slate-700 mb-1">Requested By <span class="text-red-500">*</span></label>
                        <input type="text" id="pr-requested-by" required placeholder="e.g., Carlo Navarro (Warehouse Lead)"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="pr-status" class="block text-xs font-semibold text-slate-700 mb-1">Request Status</label>
                        <select id="pr-status" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                            <option value="Draft">Draft</option>
                            <option value="Pending Approval">Pending Approval</option>
                            <option value="Approved">Approved</option>
                            <option value="Ordered">Ordered</option>
                            <option value="Received">Received</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>

                <!-- Product Selection Rows -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-600">Requested Materials</label>
                        <button type="button" id="pr-add-item-btn" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Product
                        </button>
                    </div>
                    <div class="border border-slate-200 rounded-xl overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm min-w-[560px]">
                            <thead class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase text-slate-500">
                                <tr>
                                    <th class="px-3 py-2 w-[42%]">Product</th>
                                    <th class="px-3 py-2 w-[15%] text-right">Qty</th>
                                    <th class="px-3 py-2 w-[20%] text-right">Est. Unit Cost</th>
                                    <th class="px-3 py-2 w-[17%] text-right">Subtotal</th>
                                    <th class="px-3 py-2 w-[6%] text-center"></th>
                                </tr>
                            </thead>
                            <tbody id="pr-items-tbody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                    <div class="mt-3 flex justify-end">
                        <div class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 flex items-center gap-6">
                            <span class="text-xs font-semibold text-slate-600">Total Estimated Cost:</span>
                            <span id="pr-total-estimated" class="text-base font-bold text-[#172B4D]">₱0.00</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="pr-notes" class="block text-xs font-semibold text-slate-700 mb-1">Notes / Remarks</label>
                    <textarea id="pr-notes" rows="2" placeholder="Urgency, delivery instructions, or quotation reference..."
                              class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]"></textarea>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal="pr-form-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Cancel</button>
                    <button type="submit" id="pr-submit-btn" class="px-5 py-2 text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] rounded-xl shadow-sm transition">Save Purchase Request</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Purchase Request Details Modal -->
    <div id="pr-view-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <h3 class="text-lg font-bold text-[#172B4D]">Purchase Request Details</h3>
                <button type="button" data-close-modal="pr-view-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="pr-view-body" class="p-6 overflow-y-auto custom-scrollbar space-y-4"></div>
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" id="pr-view-approve-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 rounded-xl transition">
                        <i data-lucide="check" class="w-4 h-4"></i> Approve Request
                    </button>
                    <a href="#" id="pr-view-convert-po-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-[#172B4D] bg-[#F59E0B] hover:bg-[#D97706] rounded-xl transition">
                        <i data-lucide="file-plus-2" class="w-4 h-4"></i> Convert to P.O.
                    </a>
                </div>
                <button type="button" data-close-modal="pr-view-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/purchasing.js') }}"></script>
@endpush
