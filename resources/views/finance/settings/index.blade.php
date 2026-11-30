@extends('layouts.finance')

@section('title', 'Finance Settings')
@section('page_title', 'Finance Settings')
@section('breadcrumb', 'Finance Settings')

@section('content')
<div class="max-w-3xl space-y-6">

    <div>
        <h2 class="text-xl font-bold text-[#172B4D]">Finance Settings</h2>
        <p class="text-sm text-slate-500 mt-0.5">Configure company billing details, currency, tax rate, invoice numbering, and reporting defaults.</p>
    </div>

    <form id="fin-settings-form" class="space-y-6">
        <!-- Company Info -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h3 class="text-sm font-bold text-[#172B4D] flex items-center gap-2"><i data-lucide="building-2" class="w-4 h-4 text-[#3B5B7A]"></i> Company Billing Information</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Company Name</label><input id="fs-company" type="text" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Tax Identification Number (TIN)</label><input id="fs-tin" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Finance Email</label><input id="fs-email" type="email" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Phone Number</label><input id="fs-phone" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div class="sm:col-span-2"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Business Address</label><input id="fs-address" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
            </div>
        </div>

        <!-- Currency, Tax & Invoicing -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <h3 class="text-sm font-bold text-[#172B4D] flex items-center gap-2"><i data-lucide="sliders-horizontal" class="w-4 h-4 text-[#3B5B7A]"></i> Currency, Tax &amp; Invoicing Preferences</h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Default Currency</label>
                    <select id="fs-currency" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                        <option value="PHP">Philippine Peso (₱ PHP)</option>
                        <option value="USD">US Dollar ($ USD)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Default Payment Terms (Days)</label>
                    <input id="fs-terms" type="number" min="0" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Default VAT / Tax Rate (%)</label>
                    <input id="fs-tax" type="number" step="0.5" min="0" max="50" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Invoice Number Prefix</label>
                    <input id="fs-prefix" type="text" class="w-full h-9 px-3 text-sm font-mono border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Next Invoice Number</label>
                    <input id="fs-next" type="number" min="1" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Default Report Period</label>
                    <select id="fs-rpt-period" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                        <option>Monthly</option><option>Quarterly</option><option>Yearly</option>
                    </select>
                </div>
            </div>
            <label class="inline-flex items-center gap-2.5 pt-2 cursor-pointer">
                <input id="fs-enable-tax" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-[#172B4D]">
                <span class="text-xs font-medium text-slate-700">Automatically apply VAT / Tax when creating new invoices</span>
            </label>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">Save Finance Settings</button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const F = window.FinanceStore;
    if (!F) return;
    const s = F.getSettings();

    document.getElementById('fs-company').value = s.companyName;
    document.getElementById('fs-tin').value = s.tin;
    document.getElementById('fs-email').value = s.email;
    document.getElementById('fs-phone').value = s.phone;
    document.getElementById('fs-address').value = s.address;
    document.getElementById('fs-currency').value = s.currency;
    document.getElementById('fs-terms').value = s.defaultPaymentTerms;
    document.getElementById('fs-tax').value = s.taxRate;
    document.getElementById('fs-prefix').value = s.invoicePrefix;
    document.getElementById('fs-next').value = s.nextInvoiceNumber;
    document.getElementById('fs-rpt-period').value = s.reportPeriodDefault;
    document.getElementById('fs-enable-tax').checked = !!s.enableTax;

    document.getElementById('fin-settings-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const curr = document.getElementById('fs-currency').value;
        F.saveSettings({
            ...s,
            companyName: document.getElementById('fs-company').value.trim(),
            tin: document.getElementById('fs-tin').value.trim(),
            email: document.getElementById('fs-email').value.trim(),
            phone: document.getElementById('fs-phone').value.trim(),
            address: document.getElementById('fs-address').value.trim(),
            currency: curr,
            currencySymbol: curr === 'USD' ? '$' : '₱',
            defaultPaymentTerms: Number(document.getElementById('fs-terms').value) || 30,
            taxRate: Number(document.getElementById('fs-tax').value) || 0,
            invoicePrefix: document.getElementById('fs-prefix').value.trim() || 'INV-2026-',
            nextInvoiceNumber: Number(document.getElementById('fs-next').value) || 1,
            reportPeriodDefault: document.getElementById('fs-rpt-period').value,
            enableTax: document.getElementById('fs-enable-tax').checked,
        });
        F.showToast('Finance settings saved.', 'success');
    });
});
</script>
@endpush
