@extends('layouts.staffing')

@section('title', 'Staffing Dashboard')
@section('page_title', 'Staffing Dashboard')

@section('content')
<div class="space-y-6">

    <!-- Welcome Banner -->
    <div class="bg-gradient-to-br from-[#172B4D] to-[#3B5B7A] rounded-2xl p-6 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-300 mb-1">Welcome back, <strong class="text-white">Maria Aquino</strong></p>
            <h2 class="text-2xl font-bold">Staffing Dashboard</h2>
            <p class="text-slate-300 text-sm mt-1">Here's what's happening with your workforce today.</p>
        </div>
        <div class="flex gap-3 shrink-0">
            <a href="{{ route('staffing.employees') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-semibold transition border border-white/20">
                <i data-lucide="user-plus" class="w-4 h-4"></i> Add Employee
            </a>
            <a href="{{ route('staffing.leave') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] text-sm font-semibold transition">
                <i data-lucide="file-check" class="w-4 h-4"></i> Leave Requests
            </a>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Employees</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center"><i data-lucide="users" class="w-5 h-5 text-blue-600"></i></div>
            </div>
            <p class="text-3xl font-bold text-[#172B4D]" id="kpi-total">—</p>
            <p class="text-xs text-slate-400 mt-1">All registered staff</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Active</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-50 flex items-center justify-center"><i data-lucide="user-check" class="w-5 h-5 text-emerald-600"></i></div>
            </div>
            <p class="text-3xl font-bold text-emerald-600" id="kpi-active">—</p>
            <p class="text-xs text-slate-400 mt-1">Currently employed</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Present Today</span>
                <div class="w-9 h-9 rounded-xl bg-teal-50 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-5 h-5 text-teal-600"></i></div>
            </div>
            <p class="text-3xl font-bold text-teal-600" id="kpi-present">—</p>
            <p class="text-xs text-slate-400 mt-1">Clocked in today</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Absent Today</span>
                <div class="w-9 h-9 rounded-xl bg-red-50 flex items-center justify-center"><i data-lucide="user-x" class="w-5 h-5 text-red-500"></i></div>
            </div>
            <p class="text-3xl font-bold text-red-500" id="kpi-absent">—</p>
            <p class="text-xs text-slate-400 mt-1">No clock-in recorded</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">On Leave</span>
                <div class="w-9 h-9 rounded-xl bg-purple-50 flex items-center justify-center"><i data-lucide="calendar-off" class="w-5 h-5 text-purple-600"></i></div>
            </div>
            <p class="text-3xl font-bold text-purple-600" id="kpi-onleave">—</p>
            <p class="text-xs text-slate-400 mt-1">Approved leave today</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Pending Leave</span>
                <div class="w-9 h-9 rounded-xl bg-amber-50 flex items-center justify-center"><i data-lucide="clock" class="w-5 h-5 text-amber-600"></i></div>
            </div>
            <p class="text-3xl font-bold text-amber-600" id="kpi-pending">—</p>
            <p class="text-xs text-slate-400 mt-1">Awaiting approval</p>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Attendance Overview -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">Attendance Overview</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Today's attendance breakdown</p>
                </div>
                <span id="att-rate-badge" class="badge badge-success text-sm font-bold px-3 py-1">— %</span>
            </div>
            <!-- Visual attendance bars -->
            <div class="space-y-3 mb-5" id="att-bars"></div>
            <canvas id="attChart" height="80"></canvas>
        </div>

        <!-- Department Distribution -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="mb-5">
                <h3 class="text-sm font-bold text-[#172B4D]">By Department</h3>
                <p class="text-xs text-slate-500 mt-0.5">Employee distribution</p>
            </div>
            <canvas id="deptChart" height="200"></canvas>
            <div id="dept-legend" class="mt-4 space-y-1.5 text-xs text-slate-600"></div>
        </div>
    </div>

    <!-- Bottom Row: Recent Activity + Upcoming -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172B4D] mb-4">Recent Activity</h3>
            <ul id="recent-activity" class="space-y-3"></ul>
        </div>

        <!-- Pending Leave Requests -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]">Pending Leave Requests</h3>
                <a href="{{ route('staffing.leave') }}" class="text-xs font-semibold text-[#3B5B7A] hover:underline">View All</a>
            </div>
            <div id="pending-leaves" class="space-y-3"></div>
        </div>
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
    const att  = S.getAttendanceSummary();
    const lv   = S.getLeaveStats();

    // KPI
    document.getElementById('kpi-total').textContent   = emps.length;
    document.getElementById('kpi-active').textContent  = emps.filter(e=>e.status==='Active').length;
    document.getElementById('kpi-present').textContent = att.present;
    document.getElementById('kpi-absent').textContent  = att.absent;
    document.getElementById('kpi-onleave').textContent = att.onLeave;
    document.getElementById('kpi-pending').textContent = lv.pending;

    // Attendance rate
    const total = emps.length || 1;
    const rate  = Math.round((att.present / total) * 100);
    const rateBadge = document.getElementById('att-rate-badge');
    rateBadge.textContent = `${rate}% Attendance`;

    // Attendance bars
    const bars = [
        { label:'Present', count: att.present, color: '#10B981', pct: Math.round((att.present/total)*100) },
        { label:'Late',    count: att.late,    color: '#F59E0B', pct: Math.round((att.late/total)*100) },
        { label:'Absent',  count: att.absent,  color: '#EF4444', pct: Math.round((att.absent/total)*100) },
        { label:'On Leave',count: att.onLeave, color: '#8B5CF6', pct: Math.round((att.onLeave/total)*100) },
        { label:'Half-Day',count: att.halfDay, color: '#3B82F6', pct: Math.round((att.halfDay/total)*100) },
    ];
    document.getElementById('att-bars').innerHTML = bars.map(b => `
    <div>
        <div class="flex items-center justify-between mb-1">
            <span class="text-xs font-medium text-slate-600">${b.label}</span>
            <span class="text-xs font-bold text-slate-700">${b.count} <span class="font-normal text-slate-400">(${b.pct}%)</span></span>
        </div>
        <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-700" style="width:${b.pct}%;background:${b.color}"></div>
        </div>
    </div>`).join('');

    // Attendance line chart
    new Chart(document.getElementById('attChart'), {
        type: 'bar',
        data: {
            labels: ['Mon','Tue','Wed','Thu','Fri','Sat','Today'],
            datasets: [{
                label: 'Present',
                data: [10,11,9,10,11,8,att.present],
                backgroundColor: '#3B5B7A',
                borderRadius: 6,
            }]
        },
        options: { responsive:true, plugins:{ legend:{display:false} }, scales:{ y:{ beginAtZero:true, max: total, ticks:{stepSize:2} } } }
    });

    // Department doughnut
    const deptCounts = {};
    emps.forEach(e => { deptCounts[e.department] = (deptCounts[e.department]||0)+1; });
    const deptLabels = Object.keys(deptCounts);
    const deptData   = deptLabels.map(d => deptCounts[d]);
    const palette = ['#172B4D','#3B5B7A','#F59E0B','#10B981','#EF4444','#8B5CF6','#3B82F6','#F97316','#06B6D4'];
    new Chart(document.getElementById('deptChart'), {
        type: 'doughnut',
        data: { labels: deptLabels, datasets: [{ data: deptData, backgroundColor: palette.slice(0,deptLabels.length), borderWidth:2, borderColor:'#fff' }] },
        options: { responsive:true, cutout:'65%', plugins:{ legend:{display:false} } }
    });
    document.getElementById('dept-legend').innerHTML = deptLabels.map((d,i) => `
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full shrink-0" style="background:${palette[i]}"></span><span class="truncate">${d}</span></div>
        <span class="font-semibold text-slate-700">${deptCounts[d]}</span>
    </div>`).join('');

    // Recent Activity
    const activities = [
        { icon:'user-plus',   color:'text-blue-500',  bg:'bg-blue-50',   msg:'<strong>Rico Pascual</strong> was added to Warehouse.',       time:'2 days ago' },
        { icon:'file-check',  color:'text-green-500', bg:'bg-green-50',  msg:'<strong>Shirley Navarro</strong>\'s sick leave approved.',    time:'4 days ago' },
        { icon:'clock',       color:'text-amber-500', bg:'bg-amber-50',  msg:'<strong>Ramon Villanueva</strong> clocked in late today.',    time:'Today 9:10 AM' },
        { icon:'x-circle',   color:'text-red-500',   bg:'bg-red-50',    msg:'<strong>Rico Pascual</strong> marked absent.',               time:'Today' },
        { icon:'calendar',   color:'text-purple-500',bg:'bg-purple-50', msg:'<strong>Carlo Reyes</strong> submitted vacation leave.',      time:'Yesterday' },
    ];
    document.getElementById('recent-activity').innerHTML = activities.map(a => `
    <li class="flex items-start gap-3">
        <div class="w-8 h-8 rounded-xl ${a.bg} flex items-center justify-center shrink-0 mt-0.5">
            <i data-lucide="${a.icon}" class="w-4 h-4 ${a.color}"></i>
        </div>
        <div class="min-w-0">
            <p class="text-xs text-slate-700 leading-snug">${a.msg}</p>
            <p class="text-[11px] text-slate-400 mt-0.5">${a.time}</p>
        </div>
    </li>`).join('');

    // Pending leave
    const pending = S.getLeaveApplications().filter(a => a.status === 'Pending');
    document.getElementById('pending-leaves').innerHTML = pending.length === 0
        ? '<p class="text-xs text-slate-400 text-center py-4">No pending leave requests.</p>'
        : pending.map(l => `
    <div class="flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-100 hover:border-slate-200 bg-slate-50/50">
        <div class="min-w-0">
            <p class="text-xs font-semibold text-slate-800 truncate">${l.empName}</p>
            <p class="text-[11px] text-slate-500">${l.type} · ${S.formatDate(l.startDate)} – ${S.formatDate(l.endDate)}</p>
        </div>
        <div class="flex gap-2 shrink-0">
            <button onclick="quickApprove('${l.id}')" class="px-2.5 py-1 rounded-lg bg-emerald-100 hover:bg-emerald-200 text-emerald-700 text-xs font-semibold transition">Approve</button>
            <button onclick="quickReject('${l.id}')" class="px-2.5 py-1 rounded-lg bg-red-100 hover:bg-red-200 text-red-700 text-xs font-semibold transition">Reject</button>
        </div>
    </div>`).join('');

    if (window.lucide) lucide.createIcons();
});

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
        setTimeout(()=>location.reload(),800);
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
            setTimeout(()=>location.reload(),800);
        }
    });
}
</script>
@endpush
