@extends('layouts.finance')

@section('title', 'Financial Transactions')
@section('page_title', 'Financial Transactions')
@section('breadcrumb', 'Transactions')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Financial Transactions</h2>
            <p class="text-sm text-slate-500 mt-0.5">Record and monitor all money entering and leaving the business.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button id="btn-export-txns" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                <i data-lucide="download" class="w-4 h-4"></i> Export CSV
            </button>
            <button onclick="openTxnModal('Income')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">
                <i data-lucide="plus" class="w-4 h-4"></i> Record Income
            </button>
            <button onclick="openTxnModal('Expense')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
                <i data-lucide="minus" class="w-4 h-4 text-[#F59E0B]"></i> Record Expense
            </button>
        </div>
    </div>

    <!-- Summary Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Filtered Income</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums" id="txn-sum-in">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Filtered Expenses</p>
            <p class="text-2xl font-bold text-red-500 mt-1 tabular-nums" id="txn-sum-out">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Net Flow</p>
            <p class="text-2xl font-bold text-[#172B4D] mt-1 tabular-nums" id="txn-sum-net">₱0.00</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="relative lg:col-span-2">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="txn-search" data-finance-search placeholder="Search ref, description, category..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <select id="txn-filter-type" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
                <option value="">All Types</option>
                <option>Income</option>
                <option>Expense</option>
            </select>
            <select id="txn-filter-method" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
                <option value="">All Methods</option>
                <option>Cash</option><option>Bank Transfer</option><option>Check</option><option>Other</option>
            </select>
            <input type="date" id="txn-date-from" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70" title="From Date">
            <input type="date" id="txn-date-to" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70" title="To Date">
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Reference</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Type</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Category</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Description</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Method</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Amount</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="txn-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs text-slate-500" id="txn-page-info">Showing 0 transactions</p>
            <div class="flex items-center gap-1.5" id="txn-page-btns"></div>
        </div>
    </div>
</div>

<!-- Add / Edit Transaction Modal -->
<div id="txn-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="txn-modal-title">Record Transaction</h3>
            <button onclick="document.getElementById('txn-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="txn-form" class="p-6 space-y-4">
            <input type="hidden" id="tf-id">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Transaction Type *</label>
                    <select id="tf-type" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl" required>
                        <option>Income</option>
                        <option>Expense</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Date *</label>
                    <input type="date" id="tf-date" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl" required>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Reference No.</label>
                    <input type="text" id="tf-ref" placeholder="Auto-generated if blank" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Category *</label>
                    <select id="tf-category" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl" required></select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Description *</label>
                <input type="text" id="tf-desc" required placeholder="e.g., Bulk cement order payment" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Amount (₱) *</label>
                    <input type="number" step="0.01" min="0.01" id="tf-amount" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Method</label>
                    <select id="tf-method" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                        <option>Cash</option><option>Bank Transfer</option><option>Check</option><option>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label>
                    <select id="tf-status" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                        <option>Completed</option><option>Pending</option><option>Void</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('txn-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Save Transaction</button>
            </div>
        </form>
    </div>
</div>

<!-- View Details Modal -->
<div id="txn-view-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Transaction Details</h3>
            <button onclick="document.getElementById('txn-view-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="txn-view-body" class="p-6 space-y-3 text-sm"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/finance/transactions.js') }}"></script>
@endpush
