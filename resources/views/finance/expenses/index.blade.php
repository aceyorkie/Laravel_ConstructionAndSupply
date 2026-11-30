@extends('layouts.finance')

@section('title', 'Expenses Management')
@section('page_title', 'Expenses Management')
@section('breadcrumb', 'Expenses')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Expenses Management</h2>
            <p class="text-sm text-slate-500 mt-0.5">Record, categorize, and approve operating expenses. Approved expenses sync to Transactions &amp; Budget.</p>
        </div>
        <button onclick="openExpenseModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="plus" class="w-4 h-4 text-[#F59E0B]"></i> Add Expense
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Submitted</p>
            <p class="text-xl font-bold text-[#172B4D] mt-1 tabular-nums" id="exp-kpi-total">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Approved</p>
            <p class="text-xl font-bold text-emerald-600 mt-1 tabular-nums" id="exp-kpi-approved">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Pending Approval</p>
            <p class="text-xl font-bold text-amber-600 mt-1 tabular-nums" id="exp-kpi-pending">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Rejected</p>
            <p class="text-xl font-bold text-red-500 mt-1 tabular-nums" id="exp-kpi-rejected">₱0.00</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="exp-search" data-finance-search placeholder="Search ref, vendor, or description..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
        </div>
        <select id="exp-filter-cat" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70"><option value="">All Categories</option></select>
        <select id="exp-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
            <option value="">All Statuses</option>
            <option>Pending</option><option>Approved</option><option>Rejected</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Ref No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Category</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Description / Vendor</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Method</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Amount</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="exp-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Expense Modal -->
<div id="exp-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Add Business Expense</h3>
            <button onclick="document.getElementById('exp-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="exp-form" class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Date *</label><input id="ef-date" type="date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Category *</label><select id="ef-cat" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></select></div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Vendor / Supplier *</label><input id="ef-vendor" type="text" required placeholder="e.g., Petron San Fernando" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Description *</label><input id="ef-desc" type="text" required placeholder="Expense details..." class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Amount (₱) *</label><input id="ef-amount" type="number" step="0.01" min="0.01" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Method</label><select id="ef-method" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"><option>Cash</option><option>Bank Transfer</option><option>Check</option><option>Other</option></select></div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Receipt Attachment (UI Demo)</label>
                <label class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 hover:bg-slate-100 cursor-pointer text-xs text-slate-500">
                    <i data-lucide="paperclip" class="w-4 h-4 text-[#3B5B7A]"></i>
                    <span id="ef-receipt-label">Attach receipt (PDF / JPG / PNG)</span>
                    <input type="file" id="ef-receipt" class="hidden">
                </label>
            </div>
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('exp-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Submit Expense</button>
            </div>
        </form>
    </div>
</div>

<!-- View Expense Modal -->
<div id="exp-view-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Expense Details</h3>
            <button onclick="document.getElementById('exp-view-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="exp-view-body" class="p-6 space-y-2.5 text-sm"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/finance/expenses.js') }}"></script>
@endpush
