@extends('layouts.finance')

@section('title', 'Budget Management')
@section('page_title', 'Budget Management')
@section('breadcrumb', 'Budget Management')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Budget Management</h2>
            <p class="text-sm text-slate-500 mt-0.5">Compare planned category budgets against actual spending and spot over-budget items early.</p>
        </div>
        <button onclick="openBudgetModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="plus" class="w-4 h-4 text-[#F59E0B]"></i> Create Budget
        </button>
    </div>

    <!-- Summary KPIs -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Allocated</p>
            <p class="text-xl font-bold text-[#172B4D] mt-1 tabular-nums" id="bdg-allocated">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Actual Spending</p>
            <p class="text-xl font-bold text-[#3B5B7A] mt-1 tabular-nums" id="bdg-actual">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Remaining Budget</p>
            <p class="text-xl font-bold text-emerald-600 mt-1 tabular-nums" id="bdg-remaining">₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Over-Budget Categories</p>
            <p class="text-2xl font-bold text-red-500 mt-1 tabular-nums" id="bdg-over-count">0</p>
        </div>
    </div>

    <!-- Budget Cards Grid -->
    <div id="budget-cards-grid" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5"></div>
</div>

<!-- Create / Edit Budget Modal -->
<div id="bdg-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="bdg-modal-title">Create Budget</h3>
            <button onclick="document.getElementById('bdg-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="bdg-form" class="p-6 space-y-4">
            <input type="hidden" id="bf-id">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Budget Category *</label><select id="bf-cat" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></select></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Budget Period *</label><input id="bf-period" type="text" required placeholder="e.g., November 2026" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Allocated Amount (₱) *</label><input id="bf-allocated" type="number" step="0.01" min="1" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label><textarea id="bf-notes" rows="2" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl resize-none"></textarea></div>
            <div class="flex justify-end gap-3 pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('bdg-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Save Budget</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/finance/budget.js') }}"></script>
@endpush
