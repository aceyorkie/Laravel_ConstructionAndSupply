@extends('layouts.finance')

@section('title', 'Attendance Monitoring')
@section('page_title', 'Attendance Monitoring')
@section('breadcrumb', 'Attendance Monitoring')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Attendance Monitoring &amp; Selfie Verification</h2>
            <p class="text-sm text-slate-500 mt-0.5">Review Phase 2 live selfie time-in/time-out evidence and approve attendance records before payroll.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('finance.attendance.history') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-[#172B4D] text-sm font-semibold transition">
                <i data-lucide="history" class="w-4 h-4 text-[#3B5B7A]"></i> Attendance History
            </a>
            <a href="{{ route('finance.payroll') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
                <i data-lucide="banknote" class="w-4 h-4 text-[#F59E0B]"></i> Go to Payroll
            </a>
        </div>
    </div>

    <!-- 5 Essential Summary Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-slate-500 uppercase">Total Employees</span>
                <i data-lucide="users" class="w-4 h-4 text-[#3B5B7A]"></i>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="fa-kpi-total">0</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-slate-500 uppercase">Present Today</span>
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
            </div>
            <p class="text-2xl font-bold text-emerald-600 tabular-nums" id="fa-kpi-present">0</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-slate-500 uppercase">Late Arrivals</span>
                <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
            </div>
            <p class="text-2xl font-bold text-amber-600 tabular-nums" id="fa-kpi-late">0</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-slate-500 uppercase">Absent</span>
                <i data-lucide="user-x" class="w-4 h-4 text-red-500"></i>
            </div>
            <p class="text-2xl font-bold text-red-500 tabular-nums" id="fa-kpi-absent">0</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-slate-500 uppercase">Incomplete Logs</span>
                <i data-lucide="alert-triangle" class="w-4 h-4 text-[#F59E0B]"></i>
            </div>
            <p class="text-2xl font-bold text-[#F59E0B] tabular-nums" id="fa-kpi-incomplete">0</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div class="relative lg:col-span-2">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="fa-search" data-finance-search placeholder="Search employee ID, name, or department..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <input type="date" id="fa-date" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70" title="Filter by Date">
            <select id="fa-dept" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70"><option value="">All Departments</option></select>
            <select id="fa-verify" class="h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70">
                <option value="">All Verification</option>
                <option>Pending Review</option><option>Verified</option><option>Flagged</option><option>Corrected</option><option>Approved</option>
            </select>
        </div>
    </div>

    <!-- Today's Attendance Activity Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172B4D]">Today's Attendance Activity</h3>
                <p class="text-xs text-slate-500 mt-0.5">Click <strong>Inspect</strong> on any row to view live selfie proof and verify or approve attendance.</p>
            </div>
            <button type="button" id="fa-clear-date" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Show All Dates</button>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Emp. ID</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Employee Name</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Dept / Position</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Time-In</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Time-Out</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Hours</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Selfie</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Attendance</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Verification</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody id="fa-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Live Selfie Attendance Verification & Review Modal -->
<div id="att-verify-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/65 backdrop-blur-[2px] z-[110] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-4xl w-full max-h-[92vh] overflow-y-auto custom-scrollbar">
        <div class="sticky top-0 bg-white px-6 py-4 border-b border-slate-200 flex items-center justify-between z-10">
            <div>
                <h3 class="text-base font-bold text-[#172B4D]">Attendance Details &amp; Live Selfie Verification</h3>
                <p id="av-sub" class="text-xs text-slate-500 mt-0.5">—</p>
            </div>
            <button onclick="document.getElementById('att-verify-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="av-body" class="p-6 space-y-6"></div>
    </div>
</div>

<!-- Full-Size Selfie Lightbox -->
<div id="selfie-lightbox" class="modal-backdrop hidden fixed inset-0 bg-slate-950/85 z-[140] flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="max-w-xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl" onclick="event.stopPropagation()">
        <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h4 id="lb-title" class="text-sm font-bold text-[#172B4D]">Selfie Proof</h4>
                <p id="lb-meta" class="text-xs text-slate-500">—</p>
            </div>
            <button onclick="document.getElementById('selfie-lightbox').classList.add('hidden')" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div class="p-4 bg-slate-50">
            <img id="lb-img" alt="Enlarged Selfie Evidence" class="w-full rounded-xl border border-slate-200">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/finance/attendance-store.js') }}"></script>
<script src="{{ asset('js/finance/attendance.js') }}"></script>
@endpush
