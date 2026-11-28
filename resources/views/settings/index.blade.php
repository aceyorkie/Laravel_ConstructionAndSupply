@extends('layouts.app')

@section('title', 'Settings')
@section('page_title', 'System Settings')
@section('breadcrumb')
    <span class="text-slate-600">Settings</span>
@endsection

@section('content')
    <div class="mb-6">
        <h2 class="text-xl sm:text-2xl font-bold text-[#172B4D]">Settings &amp; Preferences</h2>
        <p class="text-sm text-slate-500 mt-0.5">UI configuration for company document headers, regional formatting, and demo data controls.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Company Profile Form -->
        <form id="settings-company-form" class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-[#172B4D]">Business Profile (Document Headers)</h3>
                <p class="text-xs text-slate-500">Shown on printed Sales Orders and Purchase Order documents.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="set-company-name" class="block text-xs font-semibold text-slate-700 mb-1">Company Name</label>
                    <input type="text" id="set-company-name" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                </div>
                <div>
                    <label for="set-company-phone" class="block text-xs font-semibold text-slate-700 mb-1">Contact Phone</label>
                    <input type="text" id="set-company-phone" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                </div>
                <div>
                    <label for="set-company-tin" class="block text-xs font-semibold text-slate-700 mb-1">TIN Number</label>
                    <input type="text" id="set-company-tin" class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                </div>
                <div class="sm:col-span-2">
                    <label for="set-company-address" class="block text-xs font-semibold text-slate-700 mb-1">Main Office Address</label>
                    <input type="text" id="set-company-address" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                </div>
                <div class="sm:col-span-2">
                    <label for="set-warehouse-address" class="block text-xs font-semibold text-slate-700 mb-1">Default Warehouse Delivery Address</label>
                    <input type="text" id="set-warehouse-address" required class="w-full px-3.5 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#3B5B7A]">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition">
                    Save Business Profile
                </button>
            </div>
        </form>

        <!-- Regional & Demo Controls -->
        <div class="space-y-6">
            <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h3 class="text-base font-bold text-[#172B4D]">Regional &amp; Alert Preferences</h3>
                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between py-1">
                        <span class="text-slate-600">Currency</span>
                        <span class="font-semibold text-[#172B4D]">Philippine Peso (₱)</span>
                    </div>
                    <div class="flex items-center justify-between py-1 border-t border-slate-100">
                        <span class="text-slate-600">Date Format</span>
                        <span class="font-semibold text-[#172B4D]">DD/MM/YYYY</span>
                    </div>
                    <label class="flex items-center justify-between py-1 border-t border-slate-100 cursor-pointer">
                        <span class="text-slate-600">Low Stock Notifications</span>
                        <input type="checkbox" id="set-low-stock-alerts" class="rounded border-slate-300 text-[#172B4D]">
                    </label>
                    <label class="flex items-center justify-between py-1 border-t border-slate-100 cursor-pointer">
                        <span class="text-slate-600">Order Status Alerts</span>
                        <input type="checkbox" id="set-order-alerts" class="rounded border-slate-300 text-[#172B4D]">
                    </label>
                </div>
            </section>

            <section class="bg-amber-50/70 rounded-2xl border border-amber-200 p-6 space-y-3">
                <h3 class="text-base font-bold text-amber-950">Front-End Demo Data</h3>
                <p class="text-xs text-amber-900 leading-relaxed">
                    All changes made in this Phase 1 UI are saved locally in your browser's <code class="font-mono bg-amber-100 px-1 rounded">localStorage</code>. Reset anytime to restore the initial construction supply records.
                </p>
                <button type="button" id="settings-reset-data" class="w-full py-2.5 px-4 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-semibold text-sm transition">
                    Restore Default Sample Data
                </button>
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/settings.js') }}"></script>
@endpush
