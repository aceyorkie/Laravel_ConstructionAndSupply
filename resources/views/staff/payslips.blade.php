@extends('layouts.staff')

@section('title', 'My Payslips')
@section('page_title', 'My Payslips')
@section('breadcrumb', 'My Payslips')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">My Payslips</h2>
            <p class="text-sm text-slate-500 mt-0.5">View, print, and download your official released payslips from Finance.</p>
        </div>
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-700 self-start">
            <i data-lucide="shield-check" class="w-4 h-4"></i>
            <span>Private to <span id="mp-emp-badge">Your Account</span></span>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Latest Net Salary</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1 tabular-nums" id="mp-latest-net">₱0.00</p>
            <p class="text-[11px] text-slate-400 mt-1" id="mp-latest-no">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Current Payroll Period</p>
            <p class="text-base font-bold text-[#172B4D] mt-1.5" id="mp-latest-period">—</p>
            <p class="text-[11px] text-slate-400 mt-1" id="mp-latest-date">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Latest Gross / Deductions</p>
            <p class="text-sm font-bold text-[#172B4D] mt-1.5 tabular-nums" id="mp-latest-gross">₱0.00</p>
            <p class="text-xs font-semibold text-red-500 mt-0.5 tabular-nums" id="mp-latest-ded">-₱0.00</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Total Payslips Received</p>
            <p class="text-2xl font-bold text-[#172B4D] mt-1 tabular-nums" id="mp-total-count">0</p>
            <p class="text-[11px] text-slate-400 mt-1">Approved &amp; released only</p>
        </div>
    </div>

    <!-- Payslip History Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172B4D]">Payslip History</h3>
                <p class="text-xs text-slate-500 mt-0.5">Only payrolls approved and released by Finance appear here.</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Payslip No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Payroll Period</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Payment Date</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Gross Salary</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Deductions</th>
                        <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Net Salary</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="mp-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Employee Payslip Document Modal -->
<div id="emp-ps-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/65 backdrop-blur-[2px] z-[120] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[92vh] overflow-y-auto custom-scrollbar">
        <div class="no-print sticky top-0 bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3 z-10">
            <h3 class="text-sm font-bold text-[#172B4D]">My Official Payslip</h3>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-emp-ps-print" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 inline-flex items-center gap-1.5"><i data-lucide="printer" class="w-3.5 h-3.5"></i> Print</button>
                <button type="button" id="btn-emp-ps-pdf" class="px-3.5 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-xs font-semibold text-white inline-flex items-center gap-1.5"><i data-lucide="download" class="w-3.5 h-3.5 text-[#F59E0B]"></i> Download PDF</button>
                <button type="button" onclick="document.getElementById('emp-ps-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        </div>
        <div id="emp-ps-doc" class="p-8 bg-white"></div>
    </div>
</div>
@endsection

@push('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/payroll-store.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const S = window.StaffingStore;
    const P = window.PayrollStore;
    const emp = S ? S.getCurrentEmployee() : null;
    if (!emp || !P) return;

    document.getElementById('mp-emp-badge').textContent = `${emp.firstName} ${emp.lastName} (${emp.id})`;

    // Strict scoping: ONLY Released payslips for the currently signed-in employee
    const myPayslips = P.getReleasedPayslipsForEmployee(emp.id);
    let selectedPayslip = null;

    document.getElementById('mp-total-count').textContent = myPayslips.length;
    if (myPayslips.length > 0) {
        const latest = myPayslips[0];
        document.getElementById('mp-latest-net').textContent    = P.formatPeso(latest.netPay);
        document.getElementById('mp-latest-no').textContent     = latest.payslipNo;
        document.getElementById('mp-latest-period').textContent = latest.periodLabel;
        document.getElementById('mp-latest-date').textContent   = `Paid: ${P.formatDate(latest.paymentDate)}`;
        document.getElementById('mp-latest-gross').textContent  = `Gross: ${P.formatPeso(latest.grossPay)}`;
        document.getElementById('mp-latest-ded').textContent    = `Deductions: -${P.formatPeso(latest.totalDeductions)}`;
    }

    const tbody = document.getElementById('mp-tbody');
    tbody.innerHTML = myPayslips.length === 0
        ? '<tr><td colspan="8" class="text-center py-12 text-sm text-slate-400">No released payslips yet. Once Finance approves and releases payroll, your payslip will appear here automatically.</td></tr>'
        : myPayslips.map(p => `
            <tr class="hover:bg-slate-50/60">
                <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${P.escapeHtml(p.payslipNo)}</td>
                <td class="px-4 py-3.5 text-sm font-semibold text-slate-800">${P.escapeHtml(p.periodLabel)}</td>
                <td class="px-4 py-3.5 text-xs text-slate-600">${P.formatDate(p.paymentDate)}</td>
                <td class="px-4 py-3.5 text-right text-sm tabular-nums">${P.formatPeso(p.grossPay)}</td>
                <td class="px-4 py-3.5 text-right text-sm text-red-600 tabular-nums">${P.formatPeso(p.totalDeductions)}</td>
                <td class="px-4 py-3.5 text-right text-sm font-bold text-emerald-700 tabular-nums">${P.formatPeso(p.netPay)}</td>
                <td class="px-4 py-3.5">${P.payrollStatusBadge(p.status)}</td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center justify-center gap-1.5">
                        <button onclick="viewMyPayslip('${p.id}')" class="px-2.5 py-1 rounded-lg bg-[#172B4D]/10 hover:bg-[#172B4D]/20 text-[#172B4D] text-xs font-semibold transition inline-flex items-center gap-1">
                            <i data-lucide="eye" class="w-3.5 h-3.5"></i> View
                        </button>
                    </div>
                </td>
            </tr>`).join('');

    window.viewMyPayslip = function (id) {
        // Double-check ownership so employee can never view another employee's payslip
        const p = myPayslips.find(x => x.id === id && x.empId === emp.id && x.status === 'Released');
        if (!p) return;
        selectedPayslip = p;
        document.getElementById('emp-ps-doc').innerHTML = P.renderPayslipDocumentHTML(p);
        document.getElementById('emp-ps-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    document.getElementById('btn-emp-ps-print').addEventListener('click', () => {
        const area = document.getElementById('print-area');
        area.innerHTML = document.getElementById('emp-ps-doc').innerHTML;
        document.body.classList.add('printing-modal');
        window.print();
        setTimeout(() => { document.body.classList.remove('printing-modal'); area.innerHTML = ''; }, 300);
    });

    document.getElementById('btn-emp-ps-pdf').addEventListener('click', () => {
        if (!window.html2pdf) { window.print(); return; }
        const fname = `${selectedPayslip ? selectedPayslip.payslipNo : 'my_payslip'}.pdf`;
        html2pdf().set({ margin: 10, filename: fname, image: { type: 'jpeg', quality: 0.98 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } })
            .from(document.getElementById('emp-ps-doc')).save();
        S.showToast(`Downloading ${fname}...`, 'info');
    });

    if (window.lucide) lucide.createIcons();
});
</script>
@endpush
