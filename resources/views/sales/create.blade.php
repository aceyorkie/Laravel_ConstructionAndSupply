@extends('layouts.app')

@section('title', 'Create Sales Order')
@section('page_title', 'Sales Order Form')
@section('breadcrumb')
    <a href="{{ route('sales.index') }}" class="hover:text-[#172B4D]">Sales Orders</a>
    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300 shrink-0"></i>
    <span id="so-form-breadcrumb" class="text-slate-600">Create Order</span>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 id="so-form-heading" class="text-xl sm:text-2xl font-bold text-[#172B4D]">Create New Sales Order</h2>
            <p class="text-sm text-slate-500 mt-0.5">Enter customer details, add products, and review automatic order totals.</p>
        </div>
        <a href="{{ route('sales.index') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 text-sm font-medium transition self-start">
            <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Sales Orders
        </a>
    </div>

    <form id="sales-order-form" class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
        <input type="hidden" id="so-edit-id">

        <!-- Left 2 Columns: Customer Info + Line Items + Payment -->
        <div class="xl:col-span-2 space-y-6">
            <!-- Customer Information -->
            <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <h3 class="text-base font-bold text-[#172B4D] mb-4 flex items-center gap-2">
                    <i data-lucide="user" class="w-4 h-4 text-[#F59E0B]"></i>
                    Customer Information
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="so-customer-name" class="block text-xs font-semibold text-slate-700 mb-1">Customer Name <span class="text-red-500">*</span></label>
                        <input type="text" id="so-customer-name" required placeholder="e.g., R.K. Villareal Builders Corp."
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15">
                    </div>
                    <div>
                        <label for="so-contact" class="block text-xs font-semibold text-slate-700 mb-1">Contact Number <span class="text-red-500">*</span></label>
                        <input type="text" id="so-contact" required placeholder="e.g., +63 917 123 4567"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="so-date" class="block text-xs font-semibold text-slate-700 mb-1">Order Date <span class="text-red-500">*</span></label>
                        <input type="date" id="so-date" required
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                    <div>
                        <label for="so-address" class="block text-xs font-semibold text-slate-700 mb-1">Delivery / Customer Address <span class="text-red-500">*</span></label>
                        <input type="text" id="so-address" required placeholder="Street, Barangay, City/Municipality"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>
                </div>
            </section>

            <!-- Product Line Items -->
            <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                    <div>
                        <h3 class="text-base font-bold text-[#172B4D] flex items-center gap-2">
                            <i data-lucide="package" class="w-4 h-4 text-[#F59E0B]"></i>
                            Order Products
                        </h3>
                        <p class="text-xs text-slate-500">Add one or more construction materials from inventory.</p>
                    </div>
                    <button type="button" id="so-add-item-btn" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition self-start">
                        <i data-lucide="plus" class="w-4 h-4"></i> Add Product Row
                    </button>
                </div>

                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse min-w-[680px]">
                        <thead>
                            <tr class="bg-slate-50 border-y border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                <th class="px-3 py-2.5 w-[40%]">Product</th>
                                <th class="px-3 py-2.5 w-[14%] text-right">Quantity</th>
                                <th class="px-3 py-2.5 w-[20%] text-right">Unit Price (₱)</th>
                                <th class="px-3 py-2.5 w-[18%] text-right">Line Total</th>
                                <th class="px-3 py-2.5 w-[8%] text-center">Remove</th>
                            </tr>
                        </thead>
                        <tbody id="so-items-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
                    </table>
                </div>
            </section>

            <!-- Payment & Status Details -->
            <section class="bg-white rounded-2xl border border-slate-200 p-5 sm:p-6 shadow-xs">
                <h3 class="text-base font-bold text-[#172B4D] mb-4 flex items-center gap-2">
                    <i data-lucide="credit-card" class="w-4 h-4 text-[#F59E0B]"></i>
                    Payment &amp; Order Notes
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="so-payment-method" class="block text-xs font-semibold text-slate-700 mb-1">Payment Method</label>
                        <select id="so-payment-method" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                            <option value="Cash">Cash</option>
                            <option value="GCash / E-Wallet">GCash / E-Wallet</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Check">Check</option>
                            <option value="Credit Terms (30 Days)">Credit Terms (30 Days)</option>
                        </select>
                    </div>
                    <div>
                        <label for="so-payment-status" class="block text-xs font-semibold text-slate-700 mb-1">Payment Status</label>
                        <select id="so-payment-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partial">Partial</option>
                            <option value="Paid">Paid</option>
                            <option value="Refunded">Refunded</option>
                        </select>
                    </div>
                    <div>
                        <label for="so-order-status" class="block text-xs font-semibold text-slate-700 mb-1">Order Status</label>
                        <select id="so-order-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Ready for Pickup">Ready for Pickup</option>
                            <option value="Delivered">Delivered</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label for="so-notes" class="block text-xs font-semibold text-slate-700 mb-1">Order Notes</label>
                    <textarea id="so-notes" rows="2" placeholder="Delivery instructions, site contact person, pickup time..."
                              class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]"></textarea>
                </div>
            </section>
        </div>

        <!-- Right Column: Sticky Order Summary Panel -->
        <aside class="xl:sticky xl:top-24 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
            <div class="border-b border-slate-200 pb-4">
                <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Live Summary</span>
                <h3 class="text-lg font-bold text-[#172B4D] mt-0.5">Order Summary</h3>
                <p id="summary-customer-preview" class="text-xs text-slate-500 mt-1">Customer: Not specified yet</p>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between text-slate-600">
                    <span>Total Items</span>
                    <span id="summary-item-count" class="font-semibold text-slate-800">0 items</span>
                </div>
                <div class="flex items-center justify-between text-slate-600">
                    <span>Subtotal</span>
                    <span id="summary-subtotal" class="font-semibold text-slate-800">₱0.00</span>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="so-discount" class="text-slate-600">Discount</label>
                        <select id="so-discount-type" class="text-xs border border-slate-200 rounded-lg px-2 py-1 bg-slate-50 text-slate-700">
                            <option value="fixed">₱ Fixed</option>
                            <option value="percent">% Percent</option>
                        </select>
                    </div>
                    <input type="number" id="so-discount" min="0" step="0.01" value="0"
                           class="w-full px-3 py-2 text-sm text-right border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    <p id="summary-discount-applied" class="text-[11px] text-right text-slate-400 mt-1">Discount applied: -₱0.00</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-between">
                <span class="text-base font-bold text-[#172B4D]">Grand Total</span>
                <span id="summary-grand-total" class="text-2xl font-bold text-[#172B4D]">₱0.00</span>
            </div>

            <div class="space-y-2.5 pt-2">
                <button type="submit" id="so-save-btn" class="w-full py-3 px-4 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    Save Sales Order
                </button>
                <a href="{{ route('sales.index') }}" class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium text-sm transition flex items-center justify-center">
                    Cancel
                </a>
            </div>
        </aside>
    </form>
@endsection

@push('scripts')
    <script src="{{ asset('js/sales-create.js') }}"></script>
@endpush
