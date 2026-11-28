@extends('layouts.app')

@section('title', 'Create Purchase Order')
@section('page_title', 'Purchase Order Document Builder')
@section('breadcrumb')
    <a href="{{ route('purchase-orders.index') }}" class="hover:text-[#172B4D]">Purchase Orders</a>
    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300 shrink-0"></i>
    <span id="po-form-breadcrumb" class="text-slate-600">Create P.O.</span>
@endsection

@push('head')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 id="po-form-heading" class="text-xl sm:text-2xl font-bold text-[#172B4D]">Create Purchase Order</h2>
            <p class="text-sm text-slate-500 mt-0.5">Formatted as a formal supplier-ready Purchase Order document.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" id="po-preview-print-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                <i data-lucide="printer" class="w-4 h-4"></i> Print Preview
            </button>
            <a href="{{ route('purchase-orders.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to List
            </a>
        </div>
    </div>

    <!-- Formal Purchase Order Document Sheet -->
    <form id="po-form" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 max-w-5xl mx-auto">
        <input type="hidden" id="po-edit-id">

        <!-- Document Header: Company Logo & Name + PO Number & Dates -->
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-6 pb-6 border-b-2 border-[#172B4D] mb-6">
            <div class="flex items-start gap-4">
                <img src="{{ asset('images/logo.svg') }}" alt="BuildCore Logo" class="w-14 h-14 rounded-xl shrink-0">
                <div>
                    <h3 class="text-xl font-bold text-[#172B4D]">BuildCore Construction &amp; Supply</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Lot 14 Block 3, McArthur Highway, Brgy. San Isidro, San Fernando, Pampanga</p>
                    <p class="text-xs text-slate-500">Tel: (045) 961-4820 / +63 917 842 1900 &bull; TIN: 248-910-532-000</p>
                </div>
            </div>

            <div class="md:text-right space-y-2 min-w-[240px]">
                <p class="text-2xl font-extrabold tracking-wide text-[#172B4D]">PURCHASE ORDER</p>
                <div class="grid grid-cols-2 gap-2 text-left md:text-right">
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-500">P.O. Number</label>
                        <input type="text" id="po-number-display" readonly
                               class="w-full md:text-right font-bold text-sm text-[#D97706] bg-amber-50/70 border border-amber-200 rounded-lg px-2.5 py-1.5">
                    </div>
                    <div>
                        <label for="po-status" class="block text-[11px] font-semibold text-slate-500">P.O. Status</label>
                        <select id="po-status" class="w-full text-xs font-semibold border border-slate-200 rounded-lg px-2 py-1.5 bg-white focus:outline-none focus:border-[#3B5B7A]">
                            <option value="Draft">Draft</option>
                            <option value="Pending">Pending</option>
                            <option value="Approved">Approved</option>
                            <option value="Sent to Supplier">Sent to Supplier</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div>
                        <label for="po-date" class="block text-[11px] font-semibold text-slate-500">P.O. Date</label>
                        <input type="date" id="po-date" required class="w-full text-xs border border-slate-200 rounded-lg px-2 py-1.5">
                    </div>
                    <div>
                        <label for="po-expected-date" class="block text-[11px] font-semibold text-slate-500">Expected Delivery</label>
                        <input type="date" id="po-expected-date" required class="w-full text-xs border border-slate-200 rounded-lg px-2 py-1.5">
                    </div>
                </div>
            </div>
        </div>

        <!-- Supplier Info & Delivery Address -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4 space-y-3">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Supplier Information</p>
                <div>
                    <label for="po-supplier" class="block text-xs font-semibold text-slate-700 mb-1">Select Supplier <span class="text-red-500">*</span></label>
                    <select id="po-supplier" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]"></select>
                </div>
                <div id="po-supplier-meta" class="text-xs text-slate-600 space-y-0.5 pt-1"></div>
            </div>

            <div class="bg-slate-50 rounded-xl border border-slate-200 p-4 space-y-3">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Delivery Address (Ship To)</p>
                <div>
                    <label for="po-delivery-address" class="block text-xs font-semibold text-slate-700 mb-1">Warehouse / Site Address <span class="text-red-500">*</span></label>
                    <textarea id="po-delivery-address" rows="3" required
                              class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]"></textarea>
                </div>
            </div>
        </div>

        <!-- Order Line Items Table -->
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <h4 class="text-sm font-bold text-[#172B4D] uppercase tracking-wider">Order Items</h4>
                <button type="button" id="po-add-item-btn" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition">
                    <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Line Item
                </button>
            </div>

            <div class="border border-slate-200 rounded-xl overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[720px]">
                    <thead>
                        <tr class="bg-[#172B4D] text-white text-[11px] font-semibold uppercase tracking-wider">
                            <th class="px-3 py-3 w-[40%]">Product Description</th>
                            <th class="px-3 py-3 w-[12%] text-right">Quantity</th>
                            <th class="px-3 py-3 w-[12%]">Unit</th>
                            <th class="px-3 py-3 w-[16%] text-right">Unit Price (₱)</th>
                            <th class="px-3 py-3 w-[14%] text-right">Total Price</th>
                            <th class="px-3 py-3 w-[6%] text-center"></th>
                        </tr>
                    </thead>
                    <tbody id="po-items-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                </table>
            </div>
        </div>

        <!-- Terms & Totals -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-8 items-start">
            <div class="lg:col-span-7">
                <label for="po-terms" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Terms and Conditions</label>
                <textarea id="po-terms" rows="4"
                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#3B5B7A]"></textarea>
            </div>

            <div class="lg:col-span-5 bg-slate-50 border border-slate-200 rounded-xl p-4 space-y-3 text-sm">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span id="po-subtotal" class="font-semibold text-slate-800">₱0.00</span>
                </div>

                <div class="flex items-center justify-between gap-3 text-slate-600">
                    <label class="inline-flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="po-include-tax" checked class="rounded border-slate-300 text-[#172B4D] focus:ring-[#3B5B7A]">
                        <span>Include VAT (%)</span>
                    </label>
                    <div class="flex items-center gap-2">
                        <input type="number" id="po-tax-rate" min="0" max="50" step="0.5" value="12"
                               class="w-16 px-2 py-1 text-xs text-right border border-slate-200 rounded-lg bg-white">
                        <span id="po-tax-amount" class="font-semibold text-slate-800 min-w-[90px] text-right">₱0.00</span>
                    </div>
                </div>

                <div class="pt-3 border-t-2 border-[#172B4D] flex items-center justify-between">
                    <span class="text-base font-bold text-[#172B4D]">Grand Total</span>
                    <span id="po-grand-total" class="text-xl font-extrabold text-[#172B4D]">₱0.00</span>
                </div>
            </div>
        </div>

        <!-- Prepared By / Approved By / Signature Areas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-6 border-t border-dashed border-slate-300 mb-8">
            <div>
                <label for="po-prepared-by" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Prepared By</label>
                <input type="text" id="po-prepared-by" required value="Mark Anthony Reyes"
                       class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                <div class="mt-6 pt-2 border-t border-slate-300 text-[11px] text-slate-400">Authorized Preparer Signature</div>
            </div>
            <div>
                <label for="po-approved-by" class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Approved By</label>
                <input type="text" id="po-approved-by" value="Juan Dela Cruz"
                       class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                <div class="mt-6 pt-2 border-t border-slate-300 text-[11px] text-slate-400">Approving Manager Signature</div>
            </div>
        </div>

        <!-- Submit Actions -->
        <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-slate-200">
            <a href="{{ route('purchase-orders.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium transition">
                Cancel
            </a>
            <button type="submit" id="po-save-btn" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-bold text-sm shadow-sm transition">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                Save Purchase Order
            </button>
        </div>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/po-create.js') }}"></script>
@endpush
