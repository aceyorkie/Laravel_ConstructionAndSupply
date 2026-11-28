@extends('layouts.app')

@section('title', 'Suppliers Directory')
@section('page_title', 'Supplier Management')
@section('breadcrumb')
    <a href="{{ route('purchasing.index') }}" class="hover:text-[#172B4D]">Purchasing</a>
    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300 shrink-0"></i>
    <span class="text-slate-600">Suppliers</span>
@endsection

@section('content')
    <!-- Sub-Navigation Tabs + Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Supplier Directory</h2>
            <p class="text-sm text-slate-500 mt-0.5">Maintain accredited construction material suppliers and contact details.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <div class="inline-flex rounded-xl bg-white border border-slate-200 p-1 shadow-xs">
                <a href="{{ route('purchasing.index') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D]">Purchase Requests</a>
                <a href="{{ route('purchasing.suppliers') }}" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white">Suppliers</a>
            </div>
            <button type="button" id="btn-add-supplier" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-semibold text-sm shadow-sm transition">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Add Supplier
            </button>
        </div>
    </div>

    <!-- Search & Status Filter -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            <div class="sm:col-span-6">
                <label for="sup-search" class="block text-xs font-semibold text-slate-600 mb-1">Search Suppliers</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="sup-search" data-page-search
                           placeholder="Search by Supplier ID, name, contact person, or email..."
                           class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A]">
                </div>
            </div>
            <div class="sm:col-span-4">
                <label for="sup-filter-status" class="block text-xs font-semibold text-slate-600 mb-1">Supplier Status</label>
                <select id="sup-filter-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Statuses</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <button type="button" id="sup-reset-filters" class="w-full px-3 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Reset
                </button>
            </div>
        </div>
    </div>

    <!-- Suppliers Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[960px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5 sortable" data-sort="id">Supplier ID <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="name">Supplier Name <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="contactPerson">Contact Person <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5">Contact Number</th>
                        <th class="px-4 py-3.5">Email Address</th>
                        <th class="px-4 py-3.5">Address</th>
                        <th class="px-4 py-3.5 sortable" data-sort="status">Status <span class="sort-icon"></span></th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="suppliers-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
        <div id="suppliers-pagination"></div>
    </div>

    <!-- Add / Edit Supplier Modal -->
    <div id="supplier-form-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <h3 id="supplier-modal-title" class="text-lg font-bold text-[#172B4D]">Add Supplier</h3>
                <button type="button" data-close-modal="supplier-form-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form id="supplier-form" class="p-6 space-y-4">
                <input type="hidden" id="sup-edit-id">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="sup-name" class="block text-xs font-semibold text-slate-700 mb-1">Supplier Name <span class="text-red-500">*</span></label>
                        <input type="text" id="sup-name" required placeholder="e.g., Republic Cement & Building Materials Inc."
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="sup-contact-person" class="block text-xs font-semibold text-slate-700 mb-1">Contact Person <span class="text-red-500">*</span></label>
                        <input type="text" id="sup-contact-person" required placeholder="Full Name"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="sup-phone" class="block text-xs font-semibold text-slate-700 mb-1">Contact Number <span class="text-red-500">*</span></label>
                        <input type="text" id="sup-phone" required placeholder="+63 917 000 0000"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="sup-email" class="block text-xs font-semibold text-slate-700 mb-1">Email Address <span class="text-red-500">*</span></label>
                        <input type="email" id="sup-email" required placeholder="sales@supplier.ph"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="sup-status" class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                        <select id="sup-status" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="sup-address" class="block text-xs font-semibold text-slate-700 mb-1">Business Address <span class="text-red-500">*</span></label>
                        <textarea id="sup-address" rows="2" required placeholder="Complete warehouse or office address"
                                  class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]"></textarea>
                    </div>
                </div>
                <div class="pt-3 border-t border-slate-200 flex justify-end gap-2.5">
                    <button type="button" data-close-modal="supplier-form-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Cancel</button>
                    <button type="submit" id="sup-submit-btn" class="px-5 py-2 text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] rounded-xl transition">Save Supplier</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Supplier Details Modal -->
    <div id="supplier-view-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <h3 class="text-lg font-bold text-[#172B4D]">Supplier Details</h3>
                <button type="button" data-close-modal="supplier-view-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="supplier-view-body" class="p-6 space-y-4"></div>
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex items-center justify-between">
                <button type="button" id="sup-view-edit-btn" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-[#172B4D] bg-amber-100 hover:bg-amber-200 rounded-xl transition">
                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit Supplier
                </button>
                <button type="button" data-close-modal="supplier-view-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/suppliers.js') }}"></script>
@endpush
