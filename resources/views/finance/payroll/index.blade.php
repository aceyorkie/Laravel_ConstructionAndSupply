@extends('layouts.finance')

@section('title', 'Payroll Management')
@section('page_title', 'Payroll Management')
@section('breadcrumb', 'Payroll Management')

@section('content')
<div class="space-y-6">

    <!-- Header + Sub-Navigation Tabs -->
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Payroll &amp; Payslip Management</h2>
            <p class="text-sm text-slate-500 mt-0.5">Manage employee salaries, process payroll from Phase 2 attendance, approve, release, and issue payslips.</p>
        </div>
        <div class="inline-flex flex-wrap p-1 rounded-xl bg-white border border-slate-200 shadow-2xs self-start">
            <button type="button" data-pr-tab="overview"  class="pr-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold bg-[#172B4D] text-white transition">Overview</button>
            <button type="button" data-pr-tab="employees" class="pr-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition">Employee Salaries</button>
            <button type="button" data-pr-tab="process"   class="pr-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition">Process Payroll</button>
            <button type="button" data-pr-tab="payslips"  class="pr-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition">Payslips</button>
        </div>
    </div>

    <!-- ════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 1: PAYROLL DASHBOARD / OVERVIEW                                 -->
    <!-- ════════════════════════════════════════════════════════════════════ -->
    <section id="pr-panel-overview" class="space-y-6">
        <!-- 5 Essential KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase">Total Employees</span>
                    <i data-lucide="users" class="w-4 h-4 text-[#3B5B7A]"></i>
                </div>
                <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="pr-kpi-emps">0</p>
                <p class="text-[11px] text-slate-400 mt-1">Synced from Phase 2</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase">Total Gross Payroll</span>
                    <i data-lucide="wallet" class="w-4 h-4 text-emerald-600"></i>
                </div>
                <p class="text-lg font-bold text-[#172B4D] tabular-nums" id="pr-kpi-gross">₱0.00</p>
                <p class="text-[11px] text-slate-400 mt-1">Latest active run</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase">Total Deductions</span>
                    <i data-lucide="minus-circle" class="w-4 h-4 text-red-500"></i>
                </div>
                <p class="text-lg font-bold text-red-600 tabular-nums" id="pr-kpi-ded">₱0.00</p>
                <p class="text-[11px] text-slate-400 mt-1">Contributions &amp; tax</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase">Total Net Payroll</span>
                    <i data-lucide="banknote" class="w-4 h-4 text-[#F59E0B]"></i>
                </div>
                <p class="text-lg font-bold text-emerald-600 tabular-nums" id="pr-kpi-net">₱0.00</p>
                <p class="text-[11px] text-slate-400 mt-1">Disbursable amount</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase">Pending Approvals</span>
                    <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                </div>
                <p class="text-2xl font-bold text-amber-600 tabular-nums" id="pr-kpi-pending">0</p>
                <p class="text-[11px] text-slate-400 mt-1">Awaiting review/release</p>
            </div>
        </div>

        <!-- Recent Payroll Runs + Upcoming Schedule -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Recent Payroll Runs &amp; Approval Queue</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Review, approve, or release payroll runs to publish employee payslips.</p>
                    </div>
                    <button type="button" onclick="switchPayrollTab('process')" class="px-3.5 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition">
                        + New Payroll Run
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50/80 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Run ID</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Period</th>
                                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Net Payroll</th>
                                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="pr-runs-tbody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            <!-- Upcoming Payroll Schedule & Processing Status -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Upcoming Payroll Schedule</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Configured payout cutoff dates</p>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="p-3.5 rounded-xl bg-amber-50/60 border border-amber-200/80 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-[#172B4D]">Nov 16–30, 2026 (Semi-Monthly)</p>
                            <p class="text-slate-500 mt-0.5">Payout Date: 30/11/2026</p>
                        </div>
                        <span class="badge badge-warning"><span class="badge-dot"></span>Due Today</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-[#172B4D]">Dec 1–15, 2026 (Semi-Monthly)</p>
                            <p class="text-slate-500 mt-0.5">Payout Date: 15/12/2026</p>
                        </div>
                        <span class="badge badge-neutral">Scheduled</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between">
                        <div>
                            <p class="font-bold text-[#172B4D]">Dec 16–31, 2026 (Semi-Monthly)</p>
                            <p class="text-slate-500 mt-0.5">Payout Date: 30/12/2026</p>
                        </div>
                        <span class="badge badge-neutral">Scheduled</span>
                    </div>
                </div>
                <div class="pt-4 border-t border-slate-100 text-xs text-slate-500 leading-relaxed">
                    <p class="font-semibold text-[#172B4D] mb-1">Staff Portal Release Rule</p>
                    Only <strong class="text-emerald-700">Released</strong> payroll runs generate payslips visible to employees in Phase 2 <strong>My Payslips</strong>. Draft and Pending Approval runs remain private to Finance.
                </div>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 2: EMPLOYEE PAYROLL MANAGEMENT                                  -->
    <!-- ════════════════════════════════════════════════════════════════════ -->
    <section id="pr-panel-employees" class="hidden space-y-5">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="pr-emp-search" data-finance-search placeholder="Search employee ID, name, or department..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <select id="pr-emp-freq-filter" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
                <option value="">All Pay Frequencies</option>
                <option>Monthly</option><option>Semi-Monthly</option><option>Weekly</option>
            </select>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Emp. ID</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Employee Name</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Dept / Position</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Type</th>
                            <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Basic Salary (Mo.)</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Frequency</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pr-emps-tbody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 3: PAYROLL PROCESSING                                           -->
    <!-- ════════════════════════════════════════════════════════════════════ -->
    <section id="pr-panel-process" class="hidden space-y-5">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-bold text-[#172B4D]">Generate Payroll Run</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Pulls active Phase 2 employees and attendance/overtime records. Review and adjust figures before saving.</p>
                </div>
                <button type="button" id="btn-compute-payroll" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#3B5B7A] hover:bg-[#172B4D] text-white text-xs font-semibold transition">
                    <i data-lucide="calculator" class="w-4 h-4 text-[#F59E0B]"></i> Compute From Attendance
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payroll Period Type</label>
                    <select id="proc-type" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50">
                        <option value="Semi-Monthly">Semi-Monthly</option>
                        <option value="Monthly">Monthly</option>
                        <option value="Weekly">Weekly</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Period Label *</label>
                    <input type="text" id="proc-label" value="Dec 1–15, 2026" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Start Date</label>
                    <input type="date" id="proc-start" value="2026-12-01" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">End Date</label>
                    <input type="date" id="proc-end" value="2026-12-15" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Payment Date</label>
                    <input type="date" id="proc-paydate" value="2026-12-15" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl">
                </div>
            </div>

            <!-- Duplicate Warning Banner -->
            <div id="proc-dup-alert" class="hidden px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 font-medium"></div>

            <!-- Phase 2 Attendance Summary for Selected Payroll Period -->
            <div class="rounded-2xl border border-slate-200 bg-slate-50/50 overflow-hidden">
                <div class="px-4 py-3 border-b border-slate-200 bg-white flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h4 class="text-xs font-bold uppercase tracking-wider text-[#172B4D]">Attendance Summary (Phase 2 Verified Records)</h4>
                        <p class="text-[11px] text-slate-500 mt-0.5">Pending/flagged exceptions are highlighted for review and never auto-deducted. Only approved overtime is included in payroll.</p>
                    </div>
                    <a href="{{ route('finance.attendance') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Open Attendance Monitoring</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-3 py-2.5 font-semibold text-slate-500 uppercase">Employee</th>
                                <th class="text-center px-2 py-2.5 font-semibold text-slate-500 uppercase">Work Days</th>
                                <th class="text-center px-2 py-2.5 font-semibold text-slate-500 uppercase">Present</th>
                                <th class="text-center px-2 py-2.5 font-semibold text-slate-500 uppercase">Absent</th>
                                <th class="text-center px-2 py-2.5 font-semibold text-slate-500 uppercase">Late (Count / Min)</th>
                                <th class="text-right px-2 py-2.5 font-semibold text-slate-500 uppercase">Reg. Hrs</th>
                                <th class="text-right px-2 py-2.5 font-semibold text-slate-500 uppercase">OT Hrs</th>
                                <th class="text-center px-2 py-2.5 font-semibold text-slate-500 uppercase">Appr. Leave</th>
                                <th class="text-center px-2 py-2.5 font-semibold text-slate-500 uppercase">Exceptions</th>
                                <th class="text-center px-3 py-2.5 font-semibold text-slate-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody id="proc-att-summary-tbody" class="divide-y divide-slate-100 bg-white"></tbody>
                    </table>
                </div>
            </div>

            <!-- Editable Payroll Computation Table -->
            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-3 py-3 font-semibold text-slate-500 uppercase">Employee</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">Basic Pay</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">OT Pay (₱)</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">Holiday / Diff</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">Allowances</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">Gross Pay</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">Deductions</th>
                                <th class="text-right px-3 py-3 font-semibold text-slate-500 uppercase">Net Pay</th>
                            </tr>
                        </thead>
                        <tbody id="proc-tbody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </div>

            <!-- Totals & Save/Submit Controls -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2">
                <div class="flex flex-wrap gap-6 text-xs">
                    <div><span class="text-slate-400 uppercase font-semibold">Gross Total:</span> <strong id="proc-sum-gross" class="text-sm text-[#172B4D] tabular-nums ml-1">₱0.00</strong></div>
                    <div><span class="text-slate-400 uppercase font-semibold">Deductions:</span> <strong id="proc-sum-ded" class="text-sm text-red-600 tabular-nums ml-1">₱0.00</strong></div>
                    <div><span class="text-slate-400 uppercase font-semibold">Net Total:</span> <strong id="proc-sum-net" class="text-sm text-emerald-600 tabular-nums ml-1">₱0.00</strong></div>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <button type="button" id="btn-save-draft" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold transition">Save as Draft</button>
                    <button type="button" id="btn-submit-approval" class="px-5 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition shadow-sm">Submit for Approval</button>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════════════════════════════════════════════════════════════════ -->
    <!-- TAB 4: PAYSLIP MANAGEMENT                                           -->
    <!-- ════════════════════════════════════════════════════════════════════ -->
    <section id="pr-panel-payslips" class="hidden space-y-5">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="ps-search" placeholder="Search payslip no., employee name, or ID..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <select id="ps-period-filter" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
                <option value="">All Payroll Periods</option>
            </select>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Payslip No.</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Employee</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Payroll Period</th>
                            <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Gross</th>
                            <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Deductions</th>
                            <th class="text-right px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Net Salary</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Released</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="ps-tbody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </section>

</div>

<!-- Configure Employee Salary Modal -->
<div id="salary-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <div>
                <h3 class="text-base font-bold text-[#172B4D]">Configure Employee Salary</h3>
                <p id="sal-emp-label" class="text-xs text-slate-500 mt-0.5">—</p>
            </div>
            <button onclick="document.getElementById('salary-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="salary-form" class="p-6 space-y-5">
            <input type="hidden" id="sf-empId">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Basic Salary (Monthly ₱) *</label><input id="sf-basic" type="number" step="0.01" min="0" required class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Pay Frequency</label><select id="sf-freq" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"><option>Semi-Monthly</option><option>Monthly</option><option>Weekly</option></select></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Payroll Status</label><select id="sf-status" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl"><option>Active</option><option>On Hold</option></select></div>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A] mb-2.5">Monthly Allowances (₱)</p>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div><label class="block text-[11px] text-slate-500 mb-1">Rice</label><input id="sf-al-rice" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Transport</label><input id="sf-al-trans" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Meal</label><input id="sf-al-meal" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Other</label><input id="sf-al-other" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                </div>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A] mb-2.5">Monthly Deductions (₱)</p>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div><label class="block text-[11px] text-slate-500 mb-1">SSS</label><input id="sf-d-sss" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">PhilHealth</label><input id="sf-d-ph" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Pag-IBIG</label><input id="sf-d-pi" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Withholding Tax</label><input id="sf-d-tax" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Cash Advance</label><input id="sf-d-ca" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                    <div><label class="block text-[11px] text-slate-500 mb-1">Loans / Other</label><input id="sf-d-loan" type="number" step="0.01" min="0" class="w-full h-9 px-2.5 text-xs border border-slate-200 rounded-xl"></div>
                </div>
            </div>
            <div class="flex justify-end gap-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('salary-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38]">Save Salary Config</button>
            </div>
        </form>
    </div>
</div>

<!-- Payroll Run Review / Audit Modal -->
<div id="run-detail-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[105] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="sticky top-0 bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between z-10">
            <div>
                <h3 id="rd-title" class="text-base font-bold text-[#172B4D]">Payroll Run Review</h3>
                <p id="rd-meta" class="text-xs text-slate-500 mt-0.5">—</p>
            </div>
            <button onclick="document.getElementById('run-detail-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="rd-body" class="p-6 space-y-5"></div>
    </div>
</div>

<!-- Printable / PDF Payslip Preview Modal -->
<div id="payslip-preview-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/65 backdrop-blur-[2px] z-[115] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[92vh] overflow-y-auto custom-scrollbar">
        <div class="no-print sticky top-0 bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-3 z-10">
            <h3 class="text-sm font-bold text-[#172B4D]">Payslip Document</h3>
            <div class="flex items-center gap-2">
                <button type="button" id="btn-ps-print" class="px-3.5 py-2 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700 inline-flex items-center gap-1.5"><i data-lucide="printer" class="w-3.5 h-3.5"></i> Print</button>
                <button type="button" id="btn-ps-pdf" class="px-3.5 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-xs font-semibold text-white inline-flex items-center gap-1.5"><i data-lucide="download" class="w-3.5 h-3.5 text-[#F59E0B]"></i> Download PDF</button>
                <button type="button" onclick="document.getElementById('payslip-preview-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>
        </div>
        <div id="ps-printable-doc" class="p-8 bg-white"></div>
    </div>
</div>
<!-- Payroll Employee Attendance Details Modal (with Selfie Evidence) -->
<div id="pr-emp-att-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/65 backdrop-blur-[2px] z-[120] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="sticky top-0 bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between z-10">
            <div>
                <h3 id="pea-title" class="text-base font-bold text-[#172B4D]">Employee Attendance &amp; Selfie Evidence</h3>
                <p id="pea-sub" class="text-xs text-slate-500 mt-0.5">—</p>
            </div>
            <button onclick="document.getElementById('pr-emp-att-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="pea-body" class="p-6 space-y-4"></div>
    </div>
</div>
@endsection

@push('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/attendance-store.js') }}"></script>
<script src="{{ asset('js/finance/payroll-store.js') }}"></script>
<script src="{{ asset('js/finance/payroll.js') }}"></script>
@endpush
