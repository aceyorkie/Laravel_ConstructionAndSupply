@extends('layouts.finance')

@section('title', 'Accounts Receivable')
@section('page_title', 'Accounts Receivable')
@section('breadcrumb', 'Accounts Receivable')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Accounts Receivable</h2>
            <p class="text-sm text-slate-500 mt-0.5">Track customer balances, overdue invoices, and record incoming payments.</p>
        </div>
        <a href="{{ route('finance.invoices') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="file-plus" class="w-4 h-4 text-[#F59E0B]"></i> Create New Invoice
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Billed</p>
            <p class="text-xl font-bold text-[#172B4D] mt-1 tabular-nums" id="ar-total-billed">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Collected</p>
            <p class="text-xl font-bold text-emerald-600 mt-1 tabular-nums" id="ar-collected">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Outstanding Balance</p>
            <p class="text-xl font-bold text-[#F59E0B] mt-1 tabular-nums" id="ar-outstanding">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Overdue Amount</p>
            <p class="text-xl font-bold text-red-500 mt-1 tabular-nums" id="ar-overdue">₱0.00</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="ar-search" data-finance-search placeholder="Search customer or invoice number..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
        </div>
        <select id="ar-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
            <option value="">All Statuses</option>
            <option>Paid</option><option>Partially Paid</option><option>Unpaid</option><option>Overdue</option>
        </select>
    </div>

    <!-- AR Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Invoice No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Customer</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Invoice Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Due Date</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Total Amount</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Paid</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Balance</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="ar-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Record Payment Modal -->
<div id="ar-pay-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Record Customer Payment</h3>
            <button onclick="document.getElementById('ar-pay-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="ar-pay-form" class="p-6 space-y-4">
            <input type="hidden" id="arp-id">
            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                <p class="font-bold text-[#172B4D]" id="arp-info">—</p>
                <p class="text-slate-500">Outstanding Balance: <strong class="text-[#172B4D]" id="arp-balance">₱0.00</strong></p>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Amount (₱) *</label>
                <input type="number" step="0.01" min="0.01" id="arp-amount" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Method</label>
                    <select id="arp-method" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                        <option>Bank Transfer</option><option>Check</option><option>Cash</option><option>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Date</label>
                    <input type="date" id="arp-date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('ar-pay-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700">Save Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- Invoice Details Modal -->
<div id="ar-view-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[85vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Receivable Invoice Details</h3>
            <button onclick="document.getElementById('ar-view-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="ar-view-body" class="p-6 space-y-4 text-sm"></div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/finance/receivables.js') }}"></script>
@endpush
