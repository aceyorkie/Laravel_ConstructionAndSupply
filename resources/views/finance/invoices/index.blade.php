@extends('layouts.finance')

@section('title', 'Invoices')
@section('page_title', 'Invoices')
@section('breadcrumb', 'Invoices')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Customer Invoices</h2>
            <p class="text-sm text-slate-500 mt-0.5">Create, manage, print, and export professional invoices. New invoices sync automatically to Accounts Receivable.</p>
        </div>
        <button onclick="openCreateInvoiceModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="file-plus" class="w-4 h-4 text-[#F59E0B]"></i> Create Invoice
        </button>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
        <div class="relative flex-1">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
            <input type="text" id="inv-search" data-finance-search placeholder="Search invoice number or customer..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
        </div>
        <select id="inv-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
            <option value="">All Statuses</option>
            <option>Paid</option><option>Partially Paid</option><option>Unpaid</option><option>Overdue</option>
        </select>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Invoice No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Customer</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Invoice Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Due Date</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Subtotal</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Tax</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Grand Total</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="inv-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Create Invoice Modal -->
<div id="inv-create-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Create New Invoice</h3>
            <button onclick="document.getElementById('inv-create-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="inv-create-form" class="p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Invoice No.</label>
                    <input id="inf-no" type="text" readonly class="w-full h-9 px-3 text-sm font-mono font-semibold border border-slate-200 rounded-xl bg-slate-50">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Invoice Date *</label>
                    <input id="inf-date" type="date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Due Date *</label>
                    <input id="inf-due" type="date" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Customer Name *</label><input id="inf-customer" type="text" required placeholder="e.g., Central Luzon Builders Inc." class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Customer Email</label><input id="inf-email" type="email" placeholder="billing@company.ph" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div class="sm:col-span-2"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Billing Address</label><input id="inf-address" type="text" placeholder="Complete customer address" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            </div>

            <!-- Line Items -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A]">Line Items</label>
                    <button type="button" id="btn-add-inv-item" class="text-xs font-semibold text-[#172B4D] hover:underline inline-flex items-center gap-1">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-[#F59E0B]"></i> Add Item
                    </button>
                </div>
                <div id="inv-items-container" class="space-y-2"></div>
            </div>

            <!-- Totals Preview -->
            <div class="bg-slate-50 rounded-xl p-4 border border-slate-200/80 space-y-1.5 text-sm">
                <div class="flex justify-between text-slate-600"><span>Subtotal</span><span id="inf-subtotal" class="font-semibold tabular-nums">₱0.00</span></div>
                <div class="flex justify-between text-slate-600"><span>VAT (<span id="inf-tax-rate">12</span>%)</span><span id="inf-tax" class="font-semibold tabular-nums">₱0.00</span></div>
                <div class="flex justify-between text-base font-bold text-[#172B4D] pt-2 border-t border-slate-200"><span>Grand Total</span><span id="inf-total" class="tabular-nums">₱0.00</span></div>
            </div>

            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes / Payment Instructions</label><textarea id="inf-notes" rows="2" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl resize-none" placeholder="e.g., Please settle via bank transfer within 30 days."></textarea></div>

            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('inv-create-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Generate Invoice</button>
            </div>
        </form>
    </div>
</div>

<!-- Professional Printable / PDF Invoice Preview Modal -->
<div id="inv-preview-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/65 backdrop-blur-[2px] z-[110] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[92vh] overflow-y-auto custom-scrollbar">
        <div class="no-print sticky top-0 bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3 z-10">
            <h3 class="text-sm font-bold text-[#172B4D]">Invoice Document Preview</h3>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-inv-print" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 inline-flex items-center gap-1.5"><i data-lucide="printer" class="w-3.5 h-3.5"></i> Print</button>
                <button type="button" id="btn-inv-pdf" class="px-3.5 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-xs font-semibold text-white inline-flex items-center gap-1.5"><i data-lucide="download" class="w-3.5 h-3.5 text-[#F59E0B]"></i> Download PDF</button>
                <button type="button" onclick="document.getElementById('inv-preview-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        </div>
        <div id="inv-printable-doc" class="p-8 bg-white"></div>
    </div>
</div>
@endsection

@push('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/invoices.js') }}"></script>
@endpush
