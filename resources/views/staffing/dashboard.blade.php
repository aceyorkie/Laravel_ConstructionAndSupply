@extends('layouts.staffing')

@section('title', 'Staffing Dashboard')
@section('page_title', 'Staffing Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Clean Page Header (Consistent with Phase 1 & Phase 3) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D] tracking-tight">Workforce Overview</h2>
            <p class="text-sm text-slate-500 mt-0.5">Monitor employee attendance, live check-ins, schedules, and pending leave requests.</p>
        </div>
        <div class="flex flex-wrap gap-2.5 shrink-0">
            <a href="{{ route('staffing.attendance') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-[#172B4D] text-xs sm:text-sm font-semibold transition">
                <i data-lucide="clock" class="w-4 h-4 text-[#3B5B7A]"></i> Attendance Logs
            </a>
            <a href="{{ route('staffing.employees') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs sm:text-sm font-semibold shadow-xs transition">
                <i data-lucide="user-plus" class="w-4 h-4 text-[#F59E0B]"></i> Add Employee
            </a>
        </div>
    </div>

    <!-- 4 Prioritized KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Employees</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center"><i data-lucide="users" class="w-4 h-4 text-[#3B5B7A]"></i></div>
            </div>
            <p class="text-2xl font-bold text-[#172B4D] tabular-nums" id="kpi-total">0</p>
            <p class="text-xs text-slate-400 mt-1"><span id="kpi-active">0</span> active staff</p>
        </div>

        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Present Today</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i></div>
            </div>
            <p class="text-2xl font-bold text-emerald-600 tabular-nums" id="kpi-present">0</p>
            <p class="text-xs text-slate-400 mt-1" id="att-rate-label">—% attendance rate</p>
        </div>

        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Absent Today</span>
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center"><i data-lucide="user-x" class="w-4 h-4 text-red-500"></i></div>
            </div>
            <p class="text-2xl font-bold text-red-500 tabular-nums" id="kpi-absent">0</p>
            <p class="text-xs text-slate-400 mt-1"><span id="kpi-onleave">0</span> on approved leave</p>
        </div>

        <div class="erp-kpi-card">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pending Reviews</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center"><i data-lucide="alert-circle" class="w-4 h-4 text-[#F59E0B]"></i></div>
            </div>
            <p class="text-2xl font-bold text-amber-600 tabular-nums" id="kpi-pending-reviews">0</p>
            <p class="text-xs text-slate-400 mt-1"><span id="kpi-pending">0</span> pending leave requests</p>
        </div>
    </div>

    <!-- Main 2-Column Layout -->
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <!-- Left 2 Columns: Today's Attendance Activity + Weekly Trend -->
        <div class="xl:col-span-2 space-y-6">
            <section class="erp-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Today's Attendance Activity</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Recent employee check-ins, time-outs, and live selfie proof</p>
                    </div>
                    <a href="{{ route('staffing.attendance') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">
                        View All <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50/80 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Employee</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Department</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Time-In</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Time-Out</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Selfie</th>
                                <th class="text-left px-4 py-3 text-[11px] font-semibold text-slate-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody id="dash-today-att-tbody" class="divide-y divide-slate-100"></tbody>
                    </table>
                </div>
            </section>

            <!-- Compact Weekly Attendance Chart -->
            <section class="erp-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Weekly Attendance Overview</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Daily employees present across the current week</p>
                    </div>
                    <a href="{{ route('staffing.reports') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">
                        Workforce Reports <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
                <div class="h-48">
                    <canvas id="attChart"></canvas>
                </div>
            </section>
        </div>

        <!-- Right Column: Pending Leave Requests + Active Schedules -->
        <div class="space-y-6">
            <section class="erp-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Pending Leave Requests</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Quick approval queue</p>
                    </div>
                    <a href="{{ route('staffing.leave') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">View All</a>
                </div>
                <div id="pending-leaves" class="space-y-3"></div>
            </section>

            <section class="erp-card p-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-[#172B4D]">Active Work Schedules</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Current shift coverage</p>
                    </div>
                    <a href="{{ route('staffing.schedules') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">Manage</a>
                </div>
                <div id="dash-schedules-summary" class="space-y-2.5"></div>
            </section>
        </div>
    </div>

</div>

<!-- Quick Selfie Preview Modal -->
<div id="hr-selfie-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/75 z-[130] flex items-center justify-center p-4" onclick="this.classList.add('hidden')">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden" onclick="event.stopPropagation()">
        <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
            <h4 id="hr-selfie-title" class="text-sm font-bold text-[#172B4D]">Attendance Selfie</h4>
            <button onclick="document.getElementById('hr-selfie-modal').classList.add('hidden')" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div class="p-4 bg-slate-50"><img id="hr-selfie-img" alt="Employee selfie" class="w-full rounded-xl border border-slate-200"></div>
    </div>
</div>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const S = window.StaffingStore;
    const emps = S.getEmployees();
    const todayRecs = S.getTodayAttendance();
    const att  = S.getAttendanceSummary();
    const lv   = S.getLeaveStats();

    const total = emps.length || 1;
    const rate  = Math.round((att.present / total) * 100);
    const attExceptions = todayRecs.filter(r => r.status === 'Late' || (r.timeIn && !r.timeOut) || r.timeInPhoto).length;

    document.getElementById('kpi-total').textContent   = emps.length;
    document.getElementById('kpi-active').textContent  = emps.filter(e => e.status === 'Active').length;
    document.getElementById('kpi-present').textContent = att.present;
    document.getElementById('att-rate-label').textContent = `${rate}% attendance rate`;
    document.getElementById('kpi-absent').textContent  = att.absent;
    document.getElementById('kpi-onleave').textContent = att.onLeave;
    document.getElementById('kpi-pending-reviews').textContent = attExceptions;
    document.getElementById('kpi-pending').textContent = lv.pending;

    // Today's Attendance Table
    const tbody = document.getElementById('dash-today-att-tbody');
    const displayRecs = todayRecs.slice(0, 8);
    tbody.innerHTML = displayRecs.length === 0
        ? '<tr><td colspan="6" class="text-center py-8 text-xs text-slate-400">No attendance records logged today.</td></tr>'
        : displayRecs.map(r => {
            const photos = [];
            if (r.timeInPhoto)  photos.push(`<button type="button" onclick="openHrSelfie('${r.empName} — Time-In', '${r.timeInPhoto}')" class="w-7 h-7 rounded-md overflow-hidden border border-emerald-300"><img src="${r.timeInPhoto}" class="w-full h-full object-cover"></button>`);
            if (r.timeOutPhoto) photos.push(`<button type="button" onclick="openHrSelfie('${r.empName} — Time-Out', '${r.timeOutPhoto}')" class="w-7 h-7 rounded-md overflow-hidden border border-amber-300"><img src="${r.timeOutPhoto}" class="w-full h-full object-cover"></button>`);
            return `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3"><p class="text-sm font-semibold text-slate-800">${r.empName}</p><p class="text-[11px] text-slate-400">${r.empId}</p></td>
                    <td class="px-4 py-3 text-xs text-slate-600">${r.department}</td>
                    <td class="px-4 py-3 text-xs font-semibold tabular-nums text-slate-700">${S.formatTime(r.timeIn)}</td>
                    <td class="px-4 py-3 text-xs font-semibold tabular-nums text-slate-700">${S.formatTime(r.timeOut)}</td>
                    <td class="px-4 py-3"><div class="flex items-center gap-1">${photos.length ? photos.join('') : '<span class="text-xs text-slate-400">—</span>'}</div></td>
                    <td class="px-4 py-3">${S.attStatusBadge(r.status)}</td>
                </tr>`;
        }).join('');

    // Weekly Attendance Bar Chart
    new Chart(document.getElementById('attChart'), {
        type: 'bar',
        data: {
            labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Today'],
            datasets: [{
                label: 'Present',
                data: [10, 11, 9, 10, 11, 8, att.present],
                backgroundColor: '#3B5B7A',
                borderRadius: 6,
                barThickness: 26,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, max: total, ticks: { stepSize: 3 } } }
        }
    });

    // Pending Leave Requests
    const pending = S.getLeaveApplications().filter(a => a.status === 'Pending');
    document.getElementById('pending-leaves').innerHTML = pending.length === 0
        ? '<p class="text-xs text-slate-400 text-center py-4">No pending leave requests.</p>'
        : pending.map(l => `
            <div class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-100 bg-slate-50/70">
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-slate-800 truncate">${l.empName}</p>
                    <p class="text-[11px] text-slate-500">${l.type} · ${S.formatDate(l.startDate)} – ${S.formatDate(l.endDate)}</p>
                </div>
                <div class="flex gap-1.5 shrink-0">
                    <button onclick="quickApprove('${l.id}')" class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">Approve</button>
                    <button onclick="quickReject('${l.id}')" class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">Reject</button>
                </div>
            </div>`).join('');

    // Active Work Schedules
    const schs = S.getSchedules();
    document.getElementById('dash-schedules-summary').innerHTML = schs.map(sc => `
        <div class="flex items-center justify-between p-3 rounded-xl border border-slate-100 bg-slate-50/60 text-xs">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="w-2.5 h-8 rounded-full shrink-0" style="background:${sc.color || '#3B82F6'}"></span>
                <div class="min-w-0">
                    <p class="font-semibold text-[#172B4D] truncate">${sc.name}</p>
                    <p class="text-[11px] text-slate-500">${S.formatTime(sc.startTime)} – ${S.formatTime(sc.endTime)}</p>
                </div>
            </div>
            <span class="px-2 py-0.5 rounded-full bg-white border border-slate-200 font-semibold text-slate-700 shrink-0">${(sc.employees || []).length} staff</span>
        </div>`).join('');

    if (window.lucide) lucide.createIcons();
});

function openHrSelfie(title, src) {
    document.getElementById('hr-selfie-title').textContent = title;
    document.getElementById('hr-selfie-img').src = src;
    document.getElementById('hr-selfie-modal').classList.remove('hidden');
}

function quickApprove(id) {
    const S = window.StaffingStore;
    const apps = S.getLeaveApplications();
    const idx = apps.findIndex(a => a.id === id);
    if (idx > -1) {
        apps[idx].status = 'Approved';
        S.saveLeaveApplications(apps);
        S.pushStaffNotification(apps[idx].empId, {
            category: 'Leave Approval',
            icon: 'check-circle',
            color: 'text-emerald-600',
            title: `${apps[idx].type} Approved`,
            body: `Your ${apps[idx].type} (${S.formatDate(apps[idx].startDate)} – ${S.formatDate(apps[idx].endDate)}) has been approved by HR.`,
        });
        S.showToast('Leave request approved.', 'success');
        setTimeout(() => location.reload(), 650);
    }
}

function quickReject(id) {
    const S = window.StaffingStore;
    S.showConfirm('Reject Leave Request', 'Are you sure you want to reject this leave application?', () => {
        const apps = S.getLeaveApplications();
        const idx = apps.findIndex(a => a.id === id);
        if (idx > -1) {
            apps[idx].status = 'Rejected';
            S.saveLeaveApplications(apps);
            S.pushStaffNotification(apps[idx].empId, {
                category: 'Leave Approval',
                icon: 'x-circle',
                color: 'text-red-500',
                title: `${apps[idx].type} Rejected`,
                body: `Your ${apps[idx].type} (${S.formatDate(apps[idx].startDate)} – ${S.formatDate(apps[idx].endDate)}) was not approved.`,
            });
            S.showToast('Leave request rejected.', 'warning');
            setTimeout(() => location.reload(), 650);
        }
    });
}
</script>
@endpush
