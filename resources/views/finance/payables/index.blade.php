@extends('layouts.finance')

@section('title', 'Accounts Payable')
@section('page_title', 'Accounts Payable')
@section('breadcrumb', 'Accounts Payable')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Accounts Payable</h2>
            <p class="text-sm text-slate-500 mt-0.5">Track supplier bills, purchase order references, due dates, and vendor payments.</p>
        </div>
        <button onclick="openNewBillModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="plus" class="w-4 h-4 text-[#F59E0B]"></i> Add Supplier Bill
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Payables</p>
            <p class="text-xl font-bold text-[#172B4D] mt-1 tabular-nums" id="ap-total">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Paid to Suppliers</p>
            <p class="text-xl font-bold text-emerald-600 mt-1 tabular-nums" id="ap-paid">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Remaining Balance</p>
            <p class="text-xl font-bold text-[#F59E0B] mt-1 tabular-nums" id="ap-remaining">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Overdue Bills</p>
            <p class="text-xl font-bold text-red-500 mt-1 tabular-nums" id="ap-overdue">₱0.00</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="ap-search" data-finance-search placeholder="Search supplier, PO reference, or bill no..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
        </div>
        <select id="ap-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
            <option value="">All Statuses</option>
            <option>Paid</option><option>Partially Paid</option><option>Unpaid</option><option>Overdue</option>
        </select>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Bill No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Supplier</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">P.O. Ref</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Bill Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Due Date</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Total</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Paid</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Remaining</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="ap-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Supplier Bill Modal -->
<div id="ap-add-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Add Supplier Bill</h3>
            <button onclick="document.getElementById('ap-add-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="ap-add-form" class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Supplier Name *</label><input id="apf-supplier" type="text" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">P.O. Reference</label><input id="apf-po" type="text" placeholder="e.g., PO-2026-025" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Bill / Invoice No. *</label><input id="apf-billno" type="text" required placeholder="e.g., SUP-2026-125" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Total Amount (₱) *</label><input id="apf-total" type="number" step="0.01" min="0.01" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Bill Date *</label><input id="apf-date" type="date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Due Date *</label><input id="apf-due" type="date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label><textarea id="apf-notes" rows="2" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl resize-none"></textarea></div>
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('ap-add-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Save Bill</button>
            </div>
        </form>
    </div>
</div>

<!-- Record Supplier Payment Modal -->
<div id="ap-pay-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Record Supplier Payment</h3>
            <button onclick="document.getElementById('ap-pay-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="ap-pay-form" class="p-6 space-y-4">
            <input type="hidden" id="app-id">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                <p class="font-bold text-[#172B4D]" id="app-info">—</p>
                <p class="text-slate-500">Remaining Balance: <strong class="text-[#172B4D]" id="app-balance">₱0.00</strong></p>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Amount (₱) *</label><input type="number" step="0.01" min="0.01" id="app-amount" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Method</label><select id="app-method" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"><option>Bank Transfer</option><option>Check</option><option>Cash</option><option>Other</option></select></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Date</label><input type="date" id="app-date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            </div>
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('ap-pay-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Record Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- View Bill Modal -->
<div id="ap-view-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Supplier Bill Details</h3>
            <button onclick="document.getElementById('ap-view-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="ap-view-body" class="p-6 space-y-2.5 text-sm"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/finance/payables.js') }}"></script>
@endpush
