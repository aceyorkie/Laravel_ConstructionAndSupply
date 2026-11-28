@extends('layouts.staffing')

@section('title', 'Workforce Reports')
@section('page_title', 'Workforce Reports')
@section('breadcrumb', 'Reports')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Workforce Reports & Analytics</h2>
            <p class="text-sm text-slate-500 mt-0.5">View employee statistics, attendance trends, and HR analytics.</p>
        </div>
        <div class="flex gap-2">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 text-sm font-semibold transition">
                <i data-lucide="printer" class="w-4 h-4"></i> Print
            </button>
            <button onclick="exportReportCSV()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition">
                <i data-lucide="download" class="w-4 h-4"></i> Export CSV
            </button>
        </div>
    </div>

    <!-- Report Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Department</label>
                <select id="rpt-dept" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                    <option value="">All Departments</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Employment Status</label>
                <select id="rpt-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                    <option value="">All Status</option>
                    <option>Active</option><option>Inactive</option><option>On Leave</option><option>Resigned</option><option>Terminated</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1.5">Employment Type</label>
                <select id="rpt-type" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                    <option value="">All Types</option>
                    <option>Regular</option><option>Probationary</option><option>Contractual</option><option>Part-Time</option><option>Project-Based</option>
                </select>
            </div>
            <button onclick="applyReportFilters()" class="h-9 px-4 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition">Apply Filters</button>
            <button onclick="resetReportFilters()" class="h-9 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-600 text-sm font-semibold transition">Reset</button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Total Employees</p>
            <p class="text-3xl font-bold text-[#172B4D]" id="rpt-total">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Active</p>
            <p class="text-3xl font-bold text-emerald-600" id="rpt-active">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Avg. Attendance</p>
            <p class="text-3xl font-bold text-blue-600" id="rpt-att-rate">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Leave Applications</p>
            <p class="text-3xl font-bold text-purple-600" id="rpt-leaves">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-1">Departments</p>
            <p class="text-3xl font-bold text-amber-600" id="rpt-depts">—</p>
        </div>
    </div>

    <!-- Charts Row 1 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Dept Distribution -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172B4D] mb-5">Employee Distribution by Department</h3>
            <canvas id="rpt-dept-chart" height="260"></canvas>
        </div>
        <!-- Employment Status -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172B4D] mb-5">Employment Status Distribution</h3>
            <canvas id="rpt-status-chart" height="260"></canvas>
        </div>
    </div>

    <!-- Charts Row 2 -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Attendance Trend -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172B4D] mb-5">Attendance Trend (Last 7 Days)</h3>
            <canvas id="rpt-att-chart" height="220"></canvas>
        </div>
        <!-- Leave Summary -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h3 class="text-sm font-bold text-[#172B4D] mb-5">Leave Application Summary</h3>
            <canvas id="rpt-leave-chart" height="220"></canvas>
        </div>
    </div>

    <!-- Employment Type Chart -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172B4D] mb-5">Employee Hiring Trend (By Month)</h3>
        <canvas id="rpt-hire-chart" height="120"></canvas>
    </div>

    <!-- Summary Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
            <h3 class="text-sm font-bold text-[#172B4D]">Department Headcount Summary</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Department</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Total</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Active</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">On Leave</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Regular</th>
                        <th class="text-center px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Contractual</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Distribution</th>
                    </tr>
                </thead>
                <tbody id="rpt-dept-table" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>

</div>
@endsection

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
@endpush

@push('scripts')
<script>
const S = window.StaffingStore;
let charts = {};

function initReports() {
    const depts = S.getDepartments();
    const dsel  = document.getElementById('rpt-dept');
    depts.forEach(d => { dsel.innerHTML += `<option>${d.name}</option>`; });
    renderReports();
}

function renderReports(filterDept = '', filterStatus = '', filterType = '') {
    let emps = S.getEmployees();
    if (filterDept)   emps = emps.filter(e => e.department === filterDept);
    if (filterStatus) emps = emps.filter(e => e.status     === filterStatus);
    if (filterType)   emps = emps.filter(e => e.type       === filterType);

    const att   = S.getAttendanceSummary();
    const leaves= S.getLeaveApplications();
    const depts = S.getDepartments();
    const total = emps.length || 1;
    const attRate = Math.round((att.present/total)*100);

    document.getElementById('rpt-total').textContent    = emps.length;
    document.getElementById('rpt-active').textContent   = emps.filter(e=>e.status==='Active').length;
    document.getElementById('rpt-att-rate').textContent = attRate+'%';
    document.getElementById('rpt-leaves').textContent   = leaves.length;
    document.getElementById('rpt-depts').textContent    = depts.length;

    const palette = ['#172B4D','#3B5B7A','#F59E0B','#10B981','#EF4444','#8B5CF6','#3B82F6','#F97316','#06B6D4','#D946EF'];

    // Dept Distribution
    const deptCounts = {};
    emps.forEach(e => { deptCounts[e.department]=(deptCounts[e.department]||0)+1; });
    destroyChart('rpt-dept-chart');
    charts['rpt-dept-chart'] = new Chart(document.getElementById('rpt-dept-chart'), {
        type:'doughnut',
        data:{ labels:Object.keys(deptCounts), datasets:[{ data:Object.values(deptCounts), backgroundColor:palette.slice(0,Object.keys(deptCounts).length), borderWidth:2, borderColor:'#fff' }] },
        options:{ responsive:true, cutout:'60%', plugins:{ legend:{ position:'right', labels:{ font:{ size:11 } } } } }
    });

    // Status Distribution
    const statusMap = { Active:'#10B981', Inactive:'#64748B', 'On Leave':'#8B5CF6', Resigned:'#3B82F6', Terminated:'#EF4444' };
    const statCounts = {};
    emps.forEach(e => { statCounts[e.status]=(statCounts[e.status]||0)+1; });
    destroyChart('rpt-status-chart');
    charts['rpt-status-chart'] = new Chart(document.getElementById('rpt-status-chart'), {
        type:'doughnut',
        data:{ labels:Object.keys(statCounts), datasets:[{ data:Object.values(statCounts), backgroundColor:Object.keys(statCounts).map(s=>statusMap[s]||'#64748B'), borderWidth:2, borderColor:'#fff' }] },
        options:{ responsive:true, cutout:'60%', plugins:{ legend:{ position:'right', labels:{ font:{ size:11 } } } } }
    });

    // Attendance Trend
    destroyChart('rpt-att-chart');
    const days = ['Mon','Tue','Wed','Thu','Fri','Sat','Today'];
    const pres = [10,11,9,10,11,8,att.present];
    const abs  = [2,1,3,2,1,4,att.absent];
    charts['rpt-att-chart'] = new Chart(document.getElementById('rpt-att-chart'), {
        type:'line',
        data:{ labels:days, datasets:[
            { label:'Present', data:pres, borderColor:'#10B981', backgroundColor:'rgba(16,185,129,0.1)', tension:0.4, fill:true, pointBackgroundColor:'#10B981' },
            { label:'Absent',  data:abs,  borderColor:'#EF4444', backgroundColor:'rgba(239,68,68,0.1)',  tension:0.4, fill:true, pointBackgroundColor:'#EF4444' },
        ] },
        options:{ responsive:true, plugins:{ legend:{ position:'top', labels:{ font:{ size:11 } } } }, scales:{ y:{ beginAtZero:true } } }
    });

    // Leave Summary
    destroyChart('rpt-leave-chart');
    const leaveTypes = [...new Set(leaves.map(l=>l.type))];
    charts['rpt-leave-chart'] = new Chart(document.getElementById('rpt-leave-chart'), {
        type:'bar',
        data:{ labels:['Pending','Approved','Rejected'],
               datasets:[{ label:'Leave Applications',
                           data:[leaves.filter(l=>l.status==='Pending').length, leaves.filter(l=>l.status==='Approved').length, leaves.filter(l=>l.status==='Rejected').length],
                           backgroundColor:['#F59E0B','#10B981','#EF4444'], borderRadius:6 }] },
        options:{ responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{stepSize:1} } } }
    });

    // Hiring Trend
    destroyChart('rpt-hire-chart');
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    const hireByMonth = Array(12).fill(0);
    emps.forEach(e => { if(e.hired){ const m=parseInt(e.hired.split('-')[1])-1; hireByMonth[m]++; } });
    charts['rpt-hire-chart'] = new Chart(document.getElementById('rpt-hire-chart'), {
        type:'bar',
        data:{ labels:months, datasets:[{ label:'New Hires', data:hireByMonth, backgroundColor:'#3B5B7A', borderRadius:6 }] },
        options:{ responsive:true, plugins:{ legend:{ display:false } }, scales:{ y:{ beginAtZero:true, ticks:{stepSize:1} } } }
    });

    // Dept Table
    const deptNames = [...new Set(emps.map(e=>e.department))];
    const tbody = document.getElementById('rpt-dept-table');
    tbody.innerHTML = deptNames.map(dept => {
        const de  = emps.filter(e=>e.department===dept);
        const tot = de.length;
        const pct = Math.round((tot/emps.length)*100);
        return `<tr class="hover:bg-slate-50/60">
            <td class="px-6 py-3.5 text-sm font-semibold text-slate-800">${dept}</td>
            <td class="px-6 py-3.5 text-center text-sm font-bold text-[#172B4D]">${tot}</td>
            <td class="px-6 py-3.5 text-center text-sm text-emerald-600 font-semibold">${de.filter(e=>e.status==='Active').length}</td>
            <td class="px-6 py-3.5 text-center text-sm text-purple-600 font-semibold">${de.filter(e=>e.status==='On Leave').length}</td>
            <td class="px-6 py-3.5 text-center text-sm text-slate-700">${de.filter(e=>e.type==='Regular').length}</td>
            <td class="px-6 py-3.5 text-center text-sm text-slate-700">${de.filter(e=>e.type==='Contractual').length}</td>
            <td class="px-6 py-3.5">
                <div class="flex items-center gap-2">
                    <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden"><div class="h-full rounded-full bg-[#172B4D]" style="width:${pct}%"></div></div>
                    <span class="text-xs font-semibold text-slate-600">${pct}%</span>
                </div>
            </td>
        </tr>`;
    }).join('');
}

function destroyChart(id) {
    if(charts[id]) { charts[id].destroy(); delete charts[id]; }
}

function applyReportFilters() {
    renderReports(
        document.getElementById('rpt-dept').value,
        document.getElementById('rpt-status').value,
        document.getElementById('rpt-type').value
    );
    S.showToast('Report filters applied.','info');
}

function resetReportFilters() {
    ['rpt-dept','rpt-status','rpt-type'].forEach(id => document.getElementById(id).value = '');
    renderReports();
    S.showToast('Filters cleared.','info');
}

function exportReportCSV() {
    const emps = S.getEmployees();
    const header = ['Employee ID','Name','Department','Position','Type','Status','Date Hired'];
    const rows   = emps.map(e=>[e.id,`${e.firstName} ${e.lastName}`,e.department,e.position,e.type,e.status,S.formatDate(e.hired)]);
    const csv    = [header,...rows].map(r=>r.map(v=>`"${v}"`).join(',')).join('\n');
    const a      = document.createElement('a');
    a.href       = 'data:text/csv;charset=utf-8,'+encodeURIComponent(csv);
    a.download   = 'staffing_report_'+new Date().toISOString().slice(0,10)+'.csv';
    a.click();
    S.showToast('Report exported to CSV.','success');
}

document.addEventListener('DOMContentLoaded', initReports);
</script>
@endpush
