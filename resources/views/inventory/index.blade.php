@extends('layouts.app')

@section('title', 'Inventory Management')
@section('page_title', 'Inventory Management')
@section('breadcrumb')
    <span class="text-slate-600">Inventory</span>
@endsection

@section('content')
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Product Catalog &amp; Stock Levels</h2>
            <p class="text-sm text-slate-500 mt-0.5">Track construction supplies, monitor minimum stock thresholds, and manage unit pricing.</p>
        </div>
        <button type="button" id="btn-add-product" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-semibold text-sm shadow-sm transition shrink-0">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Add New Product
        </button>
    </div>

    <!-- 5 Required KPI Cards -->
    <div id="inventory-kpis" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mb-6"></div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 mb-5 shadow-xs">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
            <div class="md:col-span-5">
                <label for="inv-search" class="block text-xs font-semibold text-slate-600 mb-1">Search Products</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="inv-search" data-page-search
                           placeholder="Search by Product ID, SKU, or Product Name..."
                           class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15">
                </div>
            </div>
            <div class="md:col-span-3">
                <label for="inv-filter-category" class="block text-xs font-semibold text-slate-600 mb-1">Category</label>
                <select id="inv-filter-category" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Categories</option>
                </select>
            </div>
            <div class="md:col-span-2">
                <label for="inv-filter-status" class="block text-xs font-semibold text-slate-600 mb-1">Stock Status</label>
                <select id="inv-filter-status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]">
                    <option value="">All Statuses</option>
                    <option value="In Stock">In Stock</option>
                    <option value="Low Stock">Low Stock</option>
                    <option value="Out of Stock">Out of Stock</option>
                </select>
            </div>
            <div class="md:col-span-2 flex items-center gap-2">
                <button type="button" id="inv-reset-filters" class="w-full px-3 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">
                    Reset Filters
                </button>
            </div>
        </div>
    </div>

    <!-- Inventory Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[980px]">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3.5 sortable" data-sort="id">Product ID <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="name">Product Name <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="category">Category <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="unit">Unit <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 text-right sortable" data-sort="quantity">Available Qty <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 text-right sortable" data-sort="unitCost">Unit Cost <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 text-right sortable" data-sort="sellingPrice">Selling Price <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 sortable" data-sort="status">Stock Status <span class="sort-icon text-slate-400"></span></th>
                        <th class="px-4 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="inventory-tbody" class="divide-y divide-slate-100 text-sm"></tbody>
            </table>
        </div>
        <div id="inventory-pagination"></div>
    </div>

    <!-- Add / Edit Product Modal -->
    <div id="product-form-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl max-h-[92vh] flex flex-col overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <div>
                    <h3 id="product-modal-title" class="text-lg font-bold text-[#172B4D]">Add New Product</h3>
                    <p class="text-xs text-slate-500">Fill in the product specifications and inventory thresholds.</p>
                </div>
                <button type="button" data-close-modal="product-form-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <form id="product-form" class="p-6 overflow-y-auto custom-scrollbar space-y-4">
                <input type="hidden" id="prod-edit-id">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label for="prod-name" class="block text-xs font-semibold text-slate-700 mb-1">Product Name <span class="text-red-500">*</span></label>
                        <input type="text" id="prod-name" required placeholder="e.g., Portland Cement Type 1 (40kg)"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15">
                    </div>

                    <div>
                        <label for="prod-sku" class="block text-xs font-semibold text-slate-700 mb-1">Product Code / SKU <span class="text-red-500">*</span></label>
                        <input type="text" id="prod-sku" required placeholder="e.g., CEM-POR-40K"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl uppercase focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15">
                    </div>

                    <div>
                        <label for="prod-category" class="block text-xs font-semibold text-slate-700 mb-1">Category <span class="text-red-500">*</span></label>
                        <select id="prod-category" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]"></select>
                    </div>

                    <div>
                        <label for="prod-unit" class="block text-xs font-semibold text-slate-700 mb-1">Unit of Measurement <span class="text-red-500">*</span></label>
                        <select id="prod-unit" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-[#3B5B7A]"></select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="prod-qty" class="block text-xs font-semibold text-slate-700 mb-1">Stock Quantity <span class="text-red-500">*</span></label>
                            <input type="number" id="prod-qty" min="0" step="1" required placeholder="0"
                                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                        </div>
                        <div>
                            <label for="prod-min-stock" class="block text-xs font-semibold text-slate-700 mb-1">Min. Stock Level <span class="text-red-500">*</span></label>
                            <input type="number" id="prod-min-stock" min="0" step="1" required placeholder="10"
                                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                        </div>
                    </div>

                    <div>
                        <label for="prod-cost" class="block text-xs font-semibold text-slate-700 mb-1">Unit Cost (₱) <span class="text-red-500">*</span></label>
                        <input type="number" id="prod-cost" min="0" step="0.01" required placeholder="0.00"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>

                    <div>
                        <label for="prod-price" class="block text-xs font-semibold text-slate-700 mb-1">Selling Price (₱) <span class="text-red-500">*</span></label>
                        <input type="number" id="prod-price" min="0" step="0.01" required placeholder="0.00"
                               class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                    </div>

                    <div class="sm:col-span-2">
                        <div class="flex items-center justify-between text-xs bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-slate-600">
                            <span>Estimated Unit Margin:</span>
                            <span id="prod-margin-preview" class="font-semibold text-[#172B4D]">₱0.00 (0.0%)</span>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="prod-desc" class="block text-xs font-semibold text-slate-700 mb-1">Description</label>
                        <textarea id="prod-desc" rows="3" placeholder="Brief specification, size, brand, or storage notes..."
                                  class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]"></textarea>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2.5">
                    <button type="button" data-close-modal="product-form-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Cancel</button>
                    <button type="submit" id="prod-submit-btn" class="px-5 py-2 text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] rounded-xl shadow-sm transition">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Product Details Modal -->
    <div id="product-view-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                <h3 class="text-lg font-bold text-[#172B4D]">Product Details</h3>
                <button type="button" data-close-modal="product-view-modal" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-200/60">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <div id="product-view-body" class="p-6 space-y-4"></div>
            <div class="px-6 py-4 border-t border-slate-200 bg-slate-50/70 flex items-center justify-between">
                <button type="button" id="view-modal-edit-btn" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-[#172B4D] bg-amber-100 hover:bg-amber-200 rounded-xl transition">
                    <i data-lucide="pencil" class="w-4 h-4"></i> Edit Product
                </button>
                <button type="button" data-close-modal="product-view-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 rounded-xl transition">Close</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="product-delete-modal" data-modal class="hidden fixed inset-0 z-50 bg-slate-900/55 modal-backdrop flex items-center justify-center p-4">
        <div class="modal-panel bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-md p-6">
            <div class="w-12 h-12 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mb-4">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>
            <h3 class="text-lg font-bold text-[#172B4D]">Delete Product?</h3>
            <p class="text-sm text-slate-600 mt-1.5">
                Are you sure you want to remove <span id="delete-product-name" class="font-semibold text-slate-900"></span> from the inventory list? This action cannot be undone.
            </p>
            <div class="mt-6 flex items-center justify-end gap-2.5">
                <button type="button" data-close-modal="product-delete-modal" class="px-4 py-2 text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl transition">Cancel</button>
                <button type="button" id="confirm-delete-product-btn" class="px-4 py-2 text-sm font-semibold text-white bg-red-600 hover:bg-red-700 rounded-xl shadow-sm transition">Delete Product</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/inventory.js') }}"></script>
@endpush
