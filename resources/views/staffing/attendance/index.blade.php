@extends('layouts.staffing')

@section('title', 'Attendance')
@section('page_title', 'Attendance Management')
@section('breadcrumb', 'Attendance')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Attendance Records</h2>
            <p class="text-sm text-slate-500 mt-0.5">Monitor daily, weekly, and monthly employee attendance.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="exportCSV()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                <i data-lucide="download" class="w-4 h-4"></i> Export CSV
            </button>
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition">
                <i data-lucide="printer" class="w-4 h-4"></i> Print
            </button>
        </div>
    </div>

    <!-- Today's Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Present</p><p class="text-xl font-bold text-emerald-600" id="att-kpi-present">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center shrink-0"><i data-lucide="x-circle" class="w-5 h-5 text-red-500"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Absent</p><p class="text-xl font-bold text-red-500" id="att-kpi-absent">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0"><i data-lucide="clock" class="w-5 h-5 text-amber-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Late</p><p class="text-xl font-bold text-amber-600" id="att-kpi-late">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0"><i data-lucide="calendar-off" class="w-5 h-5 text-purple-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">On Leave</p><p class="text-xl font-bold text-purple-600" id="att-kpi-leave">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0"><i data-lucide="percent" class="w-5 h-5 text-blue-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Rate</p><p class="text-xl font-bold text-blue-600" id="att-kpi-rate">—</p></div>
        </div>
    </div>

    <!-- Note Banner -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-4 py-3 flex items-start gap-3">
        <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
        <p class="text-xs text-blue-700 leading-relaxed"><strong>Note:</strong> This is a demo attendance module. Actual biometric or timekeeping device integration will be implemented in a future backend phase.</p>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="att-search" placeholder="Search employee..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] bg-slate-50/70">
            </div>
            <input type="date" id="att-filter-date" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
            <select id="att-filter-dept" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Departments</option>
            </select>
            <select id="att-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Status</option>
                <option>Present</option><option>Late</option><option>Absent</option><option>Half-Day</option><option>On Leave</option><option>Rest Day</option>
            </select>
        </div>
    </div>

    <!-- Attendance Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Emp. ID</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Employee Name</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Department</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Time In</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Time Out</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Hours</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="att-table-body" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs text-slate-500" id="att-pagination-info">Showing — records</p>
            <div class="flex items-center gap-1.5" id="att-pagination-btns"></div>
        </div>
    </div>

</div>

<!-- Edit Attendance Modal -->
<div id="att-edit-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Edit Attendance Record</h3>
            <button onclick="document.getElementById('att-edit-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="att-edit-form" class="p-6 space-y-4">
            <input type="hidden" id="att-edit-id">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employee</label><input id="att-edit-name" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50" readonly></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Time In</label><input id="att-edit-timein" type="time" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Time Out</label><input id="att-edit-timeout" type="time" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Attendance Status</label>
                <select id="att-edit-status" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                    <option>Present</option><option>Late</option><option>Absent</option><option>Half-Day</option><option>On Leave</option><option>Rest Day</option>
                </select>
            </div>
            <div class="flex gap-3 justify-end pt-2">
                <button type="button" onclick="document.getElementById('att-edit-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Update Record</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const S = window.StaffingStore;
let attPage = 1, attPerPage = 10;
let attFiltered = [];

function initAttPage() {
    const summary = S.getAttendanceSummary();
    const total   = S.getEmployees().length || 1;
    document.getElementById('att-kpi-present').textContent = summary.present;
    document.getElementById('att-kpi-absent').textContent  = summary.absent;
    document.getElementById('att-kpi-late').textContent    = summary.late;
    document.getElementById('att-kpi-leave').textContent   = summary.onLeave;
    document.getElementById('att-kpi-rate').textContent    = Math.round((summary.present/total)*100) + '%';

    const deptSel = document.getElementById('att-filter-dept');
    S.getDepartments().forEach(d => { deptSel.innerHTML += `<option>${d.name}</option>`; });

    const today = S.todayStr(new Date());
    document.getElementById('att-filter-date').value = today;

    ['att-search','att-filter-date','att-filter-dept','att-filter-status'].forEach(id => {
        document.getElementById(id).addEventListener('input', renderAttTable);
    });

    document.getElementById('att-edit-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('att-edit-id').value;
        const recs = S.getAttendance();
        const idx = recs.findIndex(r => r.id === id);
        if (idx > -1) {
            recs[idx].timeIn  = document.getElementById('att-edit-timein').value;
            recs[idx].timeOut = document.getElementById('att-edit-timeout').value;
            recs[idx].status  = document.getElementById('att-edit-status').value;
            const tin  = recs[idx].timeIn  ? recs[idx].timeIn.split(':').map(Number)  : null;
            const tout = recs[idx].timeOut ? recs[idx].timeOut.split(':').map(Number) : null;
            recs[idx].hours = tin && tout ? Math.round(((tout[0]*60+tout[1])-(tin[0]*60+tin[1]))/60*100)/100 : 0;
            S.saveAttendance(recs);
        }
        document.getElementById('att-edit-modal').classList.add('hidden');
        S.showToast('Attendance record updated.', 'success');
        renderAttTable();
    });

    renderAttTable();
}

function renderAttTable() {
    const q      = document.getElementById('att-search').value.toLowerCase();
    const date   = document.getElementById('att-filter-date').value;
    const dept   = document.getElementById('att-filter-dept').value;
    const status = document.getElementById('att-filter-status').value;

    attFiltered = S.getAttendance().filter(r => {
        if (q && !r.empName.toLowerCase().includes(q) && !r.empId.toLowerCase().includes(q)) return false;
        if (date && r.date !== date) return false;
        if (dept && r.department !== dept) return false;
        if (status && r.status !== status) return false;
        return true;
    });

    const totalPages = Math.max(1, Math.ceil(attFiltered.length / attPerPage));
    if (attPage > totalPages) attPage = 1;
    const page = attFiltered.slice((attPage-1)*attPerPage, attPage*attPerPage);
    const tbody = document.getElementById('att-table-body');
    tbody.innerHTML = page.length === 0
        ? '<tr><td colspan="9" class="text-center py-12 text-slate-400 text-sm">No attendance records found.</td></tr>'
        : page.map(r => `<tr class="hover:bg-slate-50/60 transition">
            <td class="px-4 py-3.5 text-sm text-slate-700">${S.formatDate(r.date)}</td>
            <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${r.empId}</td>
            <td class="px-4 py-3.5 text-sm font-medium text-slate-800">${r.empName}</td>
            <td class="px-4 py-3.5 text-sm text-slate-600">${r.department}</td>
            <td class="px-4 py-3.5 text-sm text-slate-700 font-medium">${S.formatTime(r.timeIn)}</td>
            <td class="px-4 py-3.5 text-sm text-slate-700 font-medium">${S.formatTime(r.timeOut)}</td>
            <td class="px-4 py-3.5 text-sm text-slate-600">${r.hours ? r.hours + 'h' : '—'}</td>
            <td class="px-4 py-3.5">${S.attStatusBadge(r.status)}</td>
            <td class="px-4 py-3.5">
                <div class="flex items-center justify-center gap-1.5">
                    <button onclick="editAttRecord('${r.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600 transition" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                </div>
            </td>
        </tr>`).join('');

    document.getElementById('att-pagination-info').textContent = `Showing ${Math.min((attPage-1)*attPerPage+1,attFiltered.length)}–${Math.min(attPage*attPerPage,attFiltered.length)} of ${attFiltered.length} records`;
    const btns = document.getElementById('att-pagination-btns');
    btns.innerHTML = '';
    for (let i=1; i<=totalPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.className = `px-3 py-1.5 rounded-lg text-xs font-semibold transition ${i===attPage?'bg-[#172B4D] text-white':'text-slate-600 hover:bg-slate-100'}`;
        btn.addEventListener('click', () => { attPage = i; renderAttTable(); });
        btns.appendChild(btn);
    }
    if (window.lucide) lucide.createIcons({ target: tbody });
}

function editAttRecord(id) {
    const r = S.getAttendance().find(x => x.id === id);
    if (!r) return;
    document.getElementById('att-edit-id').value     = r.id;
    document.getElementById('att-edit-name').value   = r.empName;
    document.getElementById('att-edit-timein').value = r.timeIn  || '';
    document.getElementById('att-edit-timeout').value= r.timeOut || '';
    document.getElementById('att-edit-status').value = r.status;
    document.getElementById('att-edit-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function exportCSV() {
    const recs = attFiltered.length ? attFiltered : S.getAttendance();
    const header = ['Date','Employee ID','Employee Name','Department','Time In','Time Out','Total Hours','Status'];
    const rows   = recs.map(r => [S.formatDate(r.date),r.empId,r.empName,r.department,S.formatTime(r.timeIn),S.formatTime(r.timeOut),r.hours||'0',r.status]);
    const csv    = [header,...rows].map(r=>r.map(v=>`"${v}"`).join(',')).join('\n');
    const a      = document.createElement('a');
    a.href       = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download   = 'attendance_' + new Date().toISOString().slice(0,10) + '.csv';
    a.click();
    S.showToast('Attendance exported to CSV.', 'success');
}

document.addEventListener('DOMContentLoaded', initAttPage);
</script>
@endpush
