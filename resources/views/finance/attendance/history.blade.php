@extends('layouts.finance')

@section('title', 'Attendance History')
@section('page_title', 'Attendance History')
@section('breadcrumb', 'Attendance History')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="no-print flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Attendance History &amp; Reports</h2>
            <p class="text-sm text-slate-500 mt-0.5">Filter historical daily, weekly, and monthly attendance logs from Phase 2 and export for audit.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('finance.attendance') }}" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i> Back to Today
            </a>
            <button id="btn-ah-excel" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-600"></i> Export Excel
            </button>
            <button id="btn-ah-pdf" class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-xs sm:text-sm font-semibold transition">
                <i data-lucide="download" class="w-4 h-4 text-[#3B5B7A]"></i> Export PDF
            </button>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs sm:text-sm font-semibold transition">
                <i data-lucide="printer" class="w-4 h-4 text-[#F59E0B]"></i> Print
            </button>
        </div>
    </div>

    <!-- View Mode & Filters -->
    <div class="no-print bg-white rounded-2xl border border-slate-200 shadow-sm p-4 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex p-1 rounded-xl bg-slate-100">
                <button type="button" data-ah-view="daily"   class="ah-view-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white">Daily View</button>
                <button type="button" data-ah-view="weekly"  class="ah-view-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D]">Weekly Summary</button>
                <button type="button" data-ah-view="monthly" class="ah-view-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D]">Monthly Summary</button>
            </div>
            <button type="button" id="btn-ah-reset" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Reset Filters</button>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-2.5 pt-2 border-t border-slate-100">
            <select id="ah-emp" class="h-9 px-3 text-xs border border-slate-200 rounded-xl bg-slate-50"><option value="">All Employees</option></select>
            <select id="ah-dept" class="h-9 px-3 text-xs border border-slate-200 rounded-xl bg-slate-50"><option value="">All Departments</option></select>
            <input type="date" id="ah-from" class="h-9 px-2.5 text-xs border border-slate-200 rounded-xl bg-slate-50" title="From Date">
            <input type="date" id="ah-to" class="h-9 px-2.5 text-xs border border-slate-200 rounded-xl bg-slate-50" title="To Date">
            <select id="ah-month" class="h-9 px-3 text-xs border border-slate-200 rounded-xl bg-slate-50">
                <option value="">All Months</option>
                <option value="01">January</option><option value="02">February</option><option value="03">March</option>
                <option value="04">April</option><option value="05">May</option><option value="06">June</option>
                <option value="07">July</option><option value="08">August</option><option value="09">September</option>
                <option value="10">October</option><option value="11">November</option><option value="12">December</option>
            </select>
            <select id="ah-status" class="h-9 px-3 text-xs border border-slate-200 rounded-xl bg-slate-50">
                <option value="">All Statuses</option>
                <option>Present</option><option>Late</option><option>Absent</option><option>Half-Day</option><option>Incomplete</option><option>On Leave</option>
            </select>
        </div>
    </div>

    <!-- Printable / Exportable Table -->
    <div id="ah-export-area" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 id="ah-table-title" class="text-sm font-bold text-[#172B4D]">Daily Attendance History</h3>
                <p id="ah-table-count" class="text-xs text-slate-500 mt-0.5">0 records</p>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead id="ah-thead" class="bg-slate-50/80 border-b border-slate-200"></thead>
                <tbody id="ah-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('head')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
@endpush

@push('scripts')
<script src="{{ asset('js/finance/attendance-store.js') }}"></script>
<script src="{{ asset('js/finance/attendance-history.js') }}"></script>
@endpush
