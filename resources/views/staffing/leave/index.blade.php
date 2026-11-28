@extends('layouts.staffing')

@section('title', 'Leave Management')
@section('page_title', 'Leave Management')
@section('breadcrumb', 'Leave Management')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Leave Applications</h2>
            <p class="text-sm text-slate-500 mt-0.5">Manage and process employee leave requests.</p>
        </div>
        <button onclick="openLeaveModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="file-plus" class="w-4 h-4"></i> New Leave Application
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0"><i data-lucide="file-text" class="w-5 h-5 text-blue-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Total</p><p class="text-xl font-bold text-[#172B4D]" id="lv-kpi-total">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0"><i data-lucide="clock" class="w-5 h-5 text-amber-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Pending</p><p class="text-xl font-bold text-amber-600" id="lv-kpi-pending">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0"><i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Approved</p><p class="text-xl font-bold text-emerald-600" id="lv-kpi-approved">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center shrink-0"><i data-lucide="x-circle" class="w-5 h-5 text-red-500"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Rejected</p><p class="text-xl font-bold text-red-500" id="lv-kpi-rejected">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0"><i data-lucide="calendar-off" class="w-5 h-5 text-purple-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">On Leave Now</p><p class="text-xl font-bold text-purple-600" id="lv-kpi-now">—</p></div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="lv-search" placeholder="Search by employee or department..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] bg-slate-50/70">
            </div>
            <select id="lv-filter-type" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Leave Types</option>
                <option>Vacation Leave</option><option>Sick Leave</option><option>Emergency Leave</option><option>Personal Leave</option>
                <option>Maternity Leave</option><option>Paternity Leave</option><option>Unpaid Leave</option><option>Other Leave</option>
            </select>
            <select id="lv-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Status</option>
                <option>Pending</option><option>Approved</option><option>Rejected</option>
            </select>
        </div>
    </div>

    <!-- Leave Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">App. No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Employee</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Department</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Leave Type</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Start Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">End Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Days</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="lv-table-body" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs text-slate-500" id="lv-pagination-info">Showing — applications</p>
            <div class="flex items-center gap-1.5" id="lv-pagination-btns"></div>
        </div>
    </div>
</div>

<!-- New Leave Application Modal -->
<div id="lv-form-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="lv-form-title">New Leave Application</h3>
            <button onclick="document.getElementById('lv-form-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="lv-form" class="p-6 space-y-4">
            <input type="hidden" id="lv-form-id">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employee *</label>
                <select id="lf-empId" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                    <option value="">Select Employee</option>
                </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Leave Type *</label>
                <select id="lf-type" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                    <option>Vacation Leave</option><option>Sick Leave</option><option>Emergency Leave</option><option>Personal Leave</option>
                    <option>Maternity Leave</option><option>Paternity Leave</option><option>Unpaid Leave</option><option>Other Leave</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Start Date *</label><input id="lf-start" type="date" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">End Date *</label><input id="lf-end" type="date" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Reason for Leave</label>
                <textarea id="lf-reason" rows="3" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] resize-none" placeholder="Briefly describe the reason for leave..."></textarea>
            </div>
            <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-500 flex items-start gap-2">
                <i data-lucide="paperclip" class="w-4 h-4 shrink-0 mt-0.5"></i>
                Supporting documents can be attached after submission (UI only — backend integration coming soon).
            </div>
            <div class="flex gap-3 justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('lv-form-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Submit Application</button>
            </div>
        </form>
    </div>
</div>

<!-- Leave View Modal -->
<div id="lv-view-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Leave Application Details</h3>
            <button onclick="document.getElementById('lv-view-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="lv-view-content" class="p-6"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const S = window.StaffingStore;
let lvPage = 1, lvPerPage = 8;
let lvFiltered = [];

function initLvPage() {
    const stats = S.getLeaveStats();
    document.getElementById('lv-kpi-total').textContent   = stats.total;
    document.getElementById('lv-kpi-pending').textContent = stats.pending;
    document.getElementById('lv-kpi-approved').textContent= stats.approved;
    document.getElementById('lv-kpi-rejected').textContent= stats.rejected;
    document.getElementById('lv-kpi-now').textContent     = stats.onLeave;

    const empSel = document.getElementById('lf-empId');
    S.getEmployees().forEach(e => { empSel.innerHTML += `<option value="${e.id}" data-dept="${e.department}" data-name="${e.firstName} ${e.lastName}">${e.firstName} ${e.lastName} (${e.department})</option>`; });

    ['lv-search','lv-filter-type','lv-filter-status'].forEach(id => {
        document.getElementById(id).addEventListener('input', renderLvTable);
    });

    document.getElementById('lv-form').addEventListener('submit', submitLeave);
    renderLvTable();
}

function renderLvTable() {
    const q      = document.getElementById('lv-search').value.toLowerCase();
    const type   = document.getElementById('lv-filter-type').value;
    const status = document.getElementById('lv-filter-status').value;

    lvFiltered = S.getLeaveApplications().filter(l => {
        if (q && !l.empName.toLowerCase().includes(q) && !l.department.toLowerCase().includes(q)) return false;
        if (type   && l.type   !== type)   return false;
        if (status && l.status !== status) return false;
        return true;
    });

    const totalPages = Math.max(1, Math.ceil(lvFiltered.length / lvPerPage));
    if (lvPage > totalPages) lvPage = 1;
    const page = lvFiltered.slice((lvPage-1)*lvPerPage, lvPage*lvPerPage);
    const tbody = document.getElementById('lv-table-body');
    tbody.innerHTML = page.length === 0
        ? '<tr><td colspan="9" class="text-center py-12 text-slate-400 text-sm">No leave applications found.</td></tr>'
        : page.map(l => `<tr class="hover:bg-slate-50/60 transition">
            <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${l.id}</td>
            <td class="px-4 py-3.5 text-sm font-medium text-slate-800">${l.empName}</td>
            <td class="px-4 py-3.5 text-sm text-slate-600">${l.department}</td>
            <td class="px-4 py-3.5 text-sm text-slate-700">${l.type}</td>
            <td class="px-4 py-3.5 text-sm text-slate-600">${S.formatDate(l.startDate)}</td>
            <td class="px-4 py-3.5 text-sm text-slate-600">${S.formatDate(l.endDate)}</td>
            <td class="px-4 py-3.5 text-sm font-semibold text-slate-700">${l.days}</td>
            <td class="px-4 py-3.5">${S.leaveStatusBadge(l.status)}</td>
            <td class="px-4 py-3.5">
                <div class="flex items-center justify-center gap-1">
                    <button onclick="viewLeave('${l.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600 transition" title="View"><i data-lucide="eye" class="w-4 h-4"></i></button>
                    ${l.status==='Pending' ? `
                    <button onclick="approveLeave('${l.id}')" class="p-1.5 rounded-lg hover:bg-emerald-50 text-slate-500 hover:text-emerald-600 transition" title="Approve"><i data-lucide="check" class="w-4 h-4"></i></button>
                    <button onclick="rejectLeave('${l.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600 transition" title="Reject"><i data-lucide="x" class="w-4 h-4"></i></button>` : ''}
                </div>
            </td>
        </tr>`).join('');

    document.getElementById('lv-pagination-info').textContent = `Showing ${Math.min((lvPage-1)*lvPerPage+1,lvFiltered.length)}–${Math.min(lvPage*lvPerPage,lvFiltered.length)} of ${lvFiltered.length} applications`;
    const btns = document.getElementById('lv-pagination-btns');
    btns.innerHTML = '';
    for (let i=1; i<=totalPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.className = `px-3 py-1.5 rounded-lg text-xs font-semibold transition ${i===lvPage?'bg-[#172B4D] text-white':'text-slate-600 hover:bg-slate-100'}`;
        btn.addEventListener('click', () => { lvPage = i; renderLvTable(); });
        btns.appendChild(btn);
    }
    if (window.lucide) lucide.createIcons({ target: tbody });
}

function viewLeave(id) {
    const l = S.getLeaveApplications().find(x=>x.id===id);
    if (!l) return;
    document.getElementById('lv-view-content').innerHTML = `
    <div class="space-y-3 text-sm">
        <div class="flex items-center justify-between"><span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</span>${S.leaveStatusBadge(l.status)}</div>
        ${[['Application No.',l.id],['Employee',l.empName],['Department',l.department],['Leave Type',l.type],['Start Date',S.formatDate(l.startDate)],['End Date',S.formatDate(l.endDate)],['Total Days',l.days+' day(s)'],['Submitted',S.formatDate(l.submitted)],['Reason',l.reason||'—']].map(([label,val])=>`
        <div class="flex flex-col gap-0.5 bg-slate-50 rounded-xl p-3">
            <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider">${label}</span>
            <span class="font-medium text-slate-700">${val}</span>
        </div>`).join('')}
        ${l.status==='Pending' ? `
        <div class="flex gap-3 mt-4">
            <button onclick="approveLeave('${l.id}');document.getElementById('lv-view-modal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition">Approve</button>
            <button onclick="rejectLeave('${l.id}');document.getElementById('lv-view-modal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition">Reject</button>
        </div>` : ''}
    </div>`;
    document.getElementById('lv-view-modal').classList.remove('hidden');
}

function openLeaveModal() {
    document.getElementById('lv-form-id').value = '';
    document.getElementById('lv-form').reset();
    document.getElementById('lv-form-title').textContent = 'New Leave Application';
    document.getElementById('lv-form-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function submitLeave(e) {
    e.preventDefault();
    const apps  = S.getLeaveApplications();
    const sel   = document.getElementById('lf-empId');
    const opt   = sel.options[sel.selectedIndex];
    const start = document.getElementById('lf-start').value;
    const end   = document.getElementById('lf-end').value;
    const days  = Math.max(1, Math.round((new Date(end)-new Date(start))/(1000*60*60*24))+1);
    const app   = {
        id:         S.generateId('LEA', apps, 'id'),
        empId:      sel.value,
        empName:    opt.dataset.name,
        department: opt.dataset.dept,
        type:       document.getElementById('lf-type').value,
        startDate:  start,
        endDate:    end,
        days:       days,
        submitted:  S.todayStr(new Date()),
        status:     'Pending',
        reason:     document.getElementById('lf-reason').value,
    };
    apps.push(app);
    S.saveLeaveApplications(apps);
    document.getElementById('lv-form-modal').classList.add('hidden');
    S.showToast('Leave application submitted.', 'success');
    updateLvKpis();
    renderLvTable();
}

function approveLeave(id) {
    S.showConfirm('Approve Leave', 'Confirm approval of this leave application?', () => {
        const apps = S.getLeaveApplications();
        const idx  = apps.findIndex(a=>a.id===id);
        if (idx>-1) {
            apps[idx].status='Approved';
            S.saveLeaveApplications(apps);
            S.pushStaffNotification(apps[idx].empId, {
                category: 'Leave Approval',
                icon: 'check-circle',
                color: 'text-emerald-600',
                title: `${apps[idx].type} Approved`,
                body: `Your ${apps[idx].type} (${S.formatDate(apps[idx].startDate)} – ${S.formatDate(apps[idx].endDate)}) has been approved by HR.`,
            });
        }
        S.showToast('Leave approved.', 'success');
        updateLvKpis(); renderLvTable();
    }, 'info');
}

function rejectLeave(id) {
    S.showConfirm('Reject Leave', 'Are you sure you want to reject this leave application?', () => {
        const apps = S.getLeaveApplications();
        const idx  = apps.findIndex(a=>a.id===id);
        if (idx>-1) {
            apps[idx].status='Rejected';
            S.saveLeaveApplications(apps);
            S.pushStaffNotification(apps[idx].empId, {
                category: 'Leave Approval',
                icon: 'x-circle',
                color: 'text-red-500',
                title: `${apps[idx].type} Rejected`,
                body: `Your ${apps[idx].type} (${S.formatDate(apps[idx].startDate)} – ${S.formatDate(apps[idx].endDate)}) was not approved. Please contact HR for details.`,
            });
        }
        S.showToast('Leave rejected.', 'warning');
        updateLvKpis(); renderLvTable();
    });
}

function updateLvKpis() {
    const stats = S.getLeaveStats();
    document.getElementById('lv-kpi-total').textContent   = stats.total;
    document.getElementById('lv-kpi-pending').textContent = stats.pending;
    document.getElementById('lv-kpi-approved').textContent= stats.approved;
    document.getElementById('lv-kpi-rejected').textContent= stats.rejected;
    document.getElementById('lv-kpi-now').textContent     = stats.onLeave;
}

document.addEventListener('DOMContentLoaded', initLvPage);
</script>
@endpush
