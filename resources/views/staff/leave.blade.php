@extends('layouts.staff')

@section('title', 'My Leave')
@section('page_title', 'My Leave')
@section('breadcrumb', 'My Leave')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">My Leave Applications</h2>
            <p class="text-sm text-slate-500 mt-0.5">Check your leave balance, submit leave applications, and track HR approval status.</p>
        </div>
        <button onclick="openMyLeaveModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="file-plus" class="w-4 h-4 text-[#F59E0B]"></i> Apply for Leave
        </button>
    </div>

    <!-- Leave Balance Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Vacation Leave</p>
            <p class="text-2xl font-bold text-[#172B4D] mt-1"><span id="bal-vl">—</span> <span class="text-xs font-normal text-slate-400">days left</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Sick Leave</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1"><span id="bal-sl">—</span> <span class="text-xs font-normal text-slate-400">days left</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Emergency Leave</p>
            <p class="text-2xl font-bold text-amber-600 mt-1"><span id="bal-el">—</span> <span class="text-xs font-normal text-slate-400">days left</span></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs font-semibold text-slate-500 uppercase">Application Status</p>
            <div class="flex items-center gap-3 mt-1.5 text-xs font-semibold">
                <span class="text-amber-600">Pending: <span id="cnt-pending">0</span></span>
                <span class="text-emerald-600">Approved: <span id="cnt-approved">0</span></span>
                <span class="text-red-500">Rejected: <span id="cnt-rejected">0</span></span>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 flex flex-wrap gap-3 items-center justify-between">
        <div class="flex flex-wrap gap-2">
            <button type="button" data-lv-filter=""         class="lv-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white">All</button>
            <button type="button" data-lv-filter="Pending"  class="lv-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100">Pending</button>
            <button type="button" data-lv-filter="Approved" class="lv-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100">Approved</button>
            <button type="button" data-lv-filter="Rejected" class="lv-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100">Rejected</button>
        </div>
        <span class="text-xs text-slate-400">Synced live with HR Leave Management</span>
    </div>

    <!-- Leave History Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">App. No.</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Leave Type</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Start Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">End Date</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Days</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Submitted</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Reason</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody id="my-lv-tbody" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>

</div>

<!-- Apply for Leave Modal -->
<div id="my-lv-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Apply for Leave</h3>
            <button onclick="document.getElementById('my-lv-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="my-lv-form" class="p-6 space-y-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Leave Type *</label>
                <select id="ml-type" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                    <option>Vacation Leave</option><option>Sick Leave</option><option>Emergency Leave</option><option>Personal Leave</option>
                    <option>Maternity Leave</option><option>Paternity Leave</option><option>Unpaid Leave</option><option>Other Leave</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Start Date *</label>
                    <input id="ml-start" type="date" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">End Date *</label>
                    <input id="ml-end" type="date" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Reason for Leave *</label>
                <textarea id="ml-reason" rows="3" required class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] resize-none" placeholder="State the reason for your leave request..."></textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Supporting Document (Optional — UI Only)</label>
                <label class="flex items-center justify-center gap-2 px-4 py-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70 hover:bg-slate-100/70 cursor-pointer text-xs text-slate-500 transition">
                    <i data-lucide="upload-cloud" class="w-4 h-4 text-[#3B5B7A]"></i>
                    <span id="ml-file-label">Choose PDF, JPG, or PNG file</span>
                    <input type="file" id="ml-file" class="hidden">
                </label>
            </div>
            <div class="flex gap-3 justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('my-lv-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Submit Application</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const S = window.StaffingStore;
let currentFilter = '';

function openMyLeaveModal() {
    document.getElementById('my-lv-form').reset();
    document.getElementById('ml-file-label').textContent = 'Choose PDF, JPG, or PNG file';
    document.getElementById('my-lv-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function renderMyLeave() {
    const emp = S.getCurrentEmployee();
    if (!emp) return;

    const bal = S.getEmployeeLeaveBalance(emp.id);
    const apps = S.getEmployeeLeaveApplications(emp.id);

    document.getElementById('bal-vl').textContent = bal.vacation;
    document.getElementById('bal-sl').textContent = bal.sick;
    document.getElementById('bal-el').textContent = bal.emergency;
    document.getElementById('cnt-pending').textContent  = apps.filter(a => a.status === 'Pending').length;
    document.getElementById('cnt-approved').textContent = apps.filter(a => a.status === 'Approved').length;
    document.getElementById('cnt-rejected').textContent = apps.filter(a => a.status === 'Rejected').length;

    const list = apps.filter(a => !currentFilter || a.status === currentFilter);
    const tbody = document.getElementById('my-lv-tbody');
    tbody.innerHTML = list.length === 0
        ? '<tr><td colspan="8" class="text-center py-12 text-slate-400 text-sm">No leave applications found.</td></tr>'
        : list.map(l => `
            <tr class="hover:bg-slate-50/60">
                <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${l.id}</td>
                <td class="px-4 py-3.5 text-sm font-semibold text-slate-800">${l.type}</td>
                <td class="px-4 py-3.5 text-sm text-slate-600">${S.formatDate(l.startDate)}</td>
                <td class="px-4 py-3.5 text-sm text-slate-600">${S.formatDate(l.endDate)}</td>
                <td class="px-4 py-3.5 text-sm font-semibold text-slate-700">${l.days}</td>
                <td class="px-4 py-3.5 text-xs text-slate-500">${S.formatDate(l.submitted)}</td>
                <td class="px-4 py-3.5 text-xs text-slate-600 max-w-xs truncate" title="${l.reason || ''}">${l.reason || '—'}</td>
                <td class="px-4 py-3.5">${S.leaveStatusBadge(l.status)}</td>
            </tr>`).join('');
}

document.addEventListener('DOMContentLoaded', () => {
    const emp = S.getCurrentEmployee();
    renderMyLeave();

    document.getElementById('ml-file').addEventListener('change', (e) => {
        const f = e.target.files[0];
        document.getElementById('ml-file-label').textContent = f ? f.name : 'Choose PDF, JPG, or PNG file';
    });

    document.querySelectorAll('.lv-filter-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            currentFilter = btn.dataset.lvFilter;
            document.querySelectorAll('.lv-filter-btn').forEach(b => {
                b.className = 'lv-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100';
            });
            btn.className = 'lv-filter-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white';
            renderMyLeave();
        });
    });

    document.getElementById('my-lv-form').addEventListener('submit', (e) => {
        e.preventDefault();
        if (!emp) return;
        const start = document.getElementById('ml-start').value;
        const end   = document.getElementById('ml-end').value;
        if (end < start) {
            S.showToast('End date cannot be earlier than start date.', 'error');
            return;
        }
        const days = Math.max(1, Math.round((new Date(end) - new Date(start)) / 86400000) + 1);
        const type = document.getElementById('ml-type').value;
        const reason = document.getElementById('ml-reason').value.trim();

        const apps = S.getLeaveApplications();
        const newApp = {
            id:         S.generateId('LEA', apps, 'id'),
            empId:      emp.id,
            empName:    `${emp.firstName} ${emp.lastName}`,
            department: emp.department,
            type,
            startDate:  start,
            endDate:    end,
            days,
            submitted:  S.todayStr(new Date()),
            status:     'Pending',
            reason,
        };
        apps.unshift(newApp);
        S.saveLeaveApplications(apps);

        // Notify HR Admin & Employee
        S.pushHrNotification({
            icon: 'file-text',
            color: 'text-amber-500',
            title: 'New leave application',
            body: `${newApp.empName} filed ${type} (${days} day/s).`,
        });
        S.pushStaffNotification(emp.id, {
            category: 'Leave Approval',
            icon: 'clock',
            color: 'text-amber-600',
            title: `${type} Submitted`,
            body: `Your ${type} (${S.formatDate(start)} – ${S.formatDate(end)}) is now pending HR review.`,
        });

        document.getElementById('my-lv-modal').classList.add('hidden');
        S.showToast('Leave application submitted to HR.', 'success');
        renderMyLeave();
        if (window.renderStaffNavNotifs) window.renderStaffNavNotifs();
    });
});
</script>
@endpush
