@extends('layouts.staffing')

@section('title', 'Departments & Positions')
@section('page_title', 'Departments & Positions')
@section('breadcrumb', 'Organization')

@section('content')
<div class="space-y-8">

    <!-- ── DEPARTMENTS ─────────────────────────────────────────────── -->
    <section>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-xl font-bold text-[#172B4D]">Department Management</h2>
                <p class="text-sm text-slate-500 mt-0.5">Organize company departments and assign department heads.</p>
            </div>
            <button onclick="openDeptModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Add Department
            </button>
        </div>

        <!-- Dept Search -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-4">
            <div class="relative max-w-sm">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="dept-search" placeholder="Search departments..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] bg-slate-50/70">
            </div>
        </div>

        <!-- Dept Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Department Name</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Department Head</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Employees</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="dept-table-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- ── POSITIONS ──────────────────────────────────────────────── -->
    <section>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-xl font-bold text-[#172B4D]">Position Management</h2>
                <p class="text-sm text-slate-500 mt-0.5">Define and manage job positions within the organization.</p>
            </div>
            <button onclick="openPosModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#3B5B7A] hover:bg-[#2A4A66] text-white text-sm font-semibold transition shadow-sm">
                <i data-lucide="plus" class="w-4 h-4"></i> Add Position
            </button>
        </div>

        <!-- Pos Search -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 mb-4">
            <div class="flex flex-col sm:flex-row gap-3 max-w-xl">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="text" id="pos-search" placeholder="Search positions..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] bg-slate-50/70">
                </div>
                <select id="pos-filter-dept" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                    <option value="">All Departments</option>
                </select>
            </div>
        </div>

        <!-- Pos Table -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">ID</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Position Title</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Department</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Description</th>
                            <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Assigned Emp.</th>
                            <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="pos-table-body" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<!-- Department Modal -->
<div id="dept-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="dept-modal-title">Add Department</h3>
            <button onclick="document.getElementById('dept-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="dept-form" class="p-6 space-y-4">
            <input type="hidden" id="dept-form-id">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Department Name *</label><input id="df-name" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Department Head</label>
                <select id="df-head" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                    <option value="">Select Head</option>
                </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Status</label>
                <select id="df-status" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                    <option>Active</option><option>Inactive</option>
                </select>
            </div>
            <div class="flex gap-3 justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('dept-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- Position Modal -->
<div id="pos-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="pos-modal-title">Add Position</h3>
            <button onclick="document.getElementById('pos-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="pos-form" class="p-6 space-y-4">
            <input type="hidden" id="pos-form-id">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Position Title *</label><input id="pf-title" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Department *</label>
                <select id="pf-dept" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                    <option value="">Select Department</option>
                </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Job Description</label>
                <textarea id="pf-desc" rows="3" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] resize-none"></textarea>
            </div>
            <div class="flex gap-3 justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('pos-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#3B5B7A] hover:bg-[#2A4A66] transition">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const S = window.StaffingStore;

function initOrgPage() {
    const depts = S.getDepartments();
    const emps  = S.getEmployees();
    // Populate dept filter for positions
    const dsel = document.getElementById('pos-filter-dept');
    depts.forEach(d => { dsel.innerHTML += `<option>${d.name}</option>`; });
    // Populate dept head dropdowns
    ['df-head'].forEach(id => {
        const sel = document.getElementById(id);
        emps.forEach(e => { sel.innerHTML += `<option value="${e.firstName} ${e.lastName}">${e.firstName} ${e.lastName}</option>`; });
    });
    // Populate position dept dropdown
    const pDept = document.getElementById('pf-dept');
    depts.forEach(d => { pDept.innerHTML += `<option>${d.name}</option>`; });

    document.getElementById('dept-search').addEventListener('input', renderDeptTable);
    document.getElementById('pos-search').addEventListener('input', renderPosTable);
    document.getElementById('pos-filter-dept').addEventListener('input', renderPosTable);
    document.getElementById('dept-form').addEventListener('submit', saveDept);
    document.getElementById('pos-form').addEventListener('submit', savePos);
    renderDeptTable(); renderPosTable();
}

function renderDeptTable() {
    const q    = document.getElementById('dept-search').value.toLowerCase();
    const emps = S.getEmployees();
    const list = S.getDepartments().filter(d => !q || d.name.toLowerCase().includes(q) || d.head.toLowerCase().includes(q));
    const tbody = document.getElementById('dept-table-body');
    tbody.innerHTML = list.length === 0
        ? '<tr><td colspan="6" class="text-center py-10 text-slate-400 text-sm">No departments found.</td></tr>'
        : list.map(d => {
            const empCount = emps.filter(e => e.department === d.name).length;
            return `<tr class="hover:bg-slate-50/60 transition">
                <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${d.id}</td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-[#172B4D]/10 flex items-center justify-center shrink-0"><i data-lucide="building-2" class="w-4 h-4 text-[#172B4D]"></i></div>
                        <span class="text-sm font-semibold text-slate-800">${d.name}</span>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-sm text-slate-700">${d.head||'—'}</td>
                <td class="px-4 py-3.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-xs font-semibold text-slate-700">
                        <i data-lucide="users" class="w-3 h-3"></i>${empCount}
                    </span>
                </td>
                <td class="px-4 py-3.5">${S.deptStatusBadge(d.status)}</td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center justify-center gap-1.5">
                        <button onclick="editDept('${d.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600 transition" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                        <button onclick="deleteDept('${d.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600 transition" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    if (window.lucide) lucide.createIcons({ target: tbody });
}

function renderPosTable() {
    const q    = document.getElementById('pos-search').value.toLowerCase();
    const dept = document.getElementById('pos-filter-dept').value;
    const emps = S.getEmployees();
    const list = S.getPositions().filter(p => {
        if (q && !p.title.toLowerCase().includes(q)) return false;
        if (dept && p.department !== dept) return false;
        return true;
    });
    const tbody = document.getElementById('pos-table-body');
    tbody.innerHTML = list.length === 0
        ? '<tr><td colspan="6" class="text-center py-10 text-slate-400 text-sm">No positions found.</td></tr>'
        : list.map(p => {
            const count = emps.filter(e => e.position === p.title).length;
            return `<tr class="hover:bg-slate-50/60 transition">
                <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${p.id}</td>
                <td class="px-4 py-3.5 text-sm font-semibold text-slate-800">${p.title}</td>
                <td class="px-4 py-3.5 text-sm text-slate-700">${p.department}</td>
                <td class="px-4 py-3.5 text-sm text-slate-500 max-w-xs truncate">${p.description}</td>
                <td class="px-4 py-3.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-slate-100 text-xs font-semibold text-slate-700">
                        <i data-lucide="users" class="w-3 h-3"></i>${count}
                    </span>
                </td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center justify-center gap-1.5">
                        <button onclick="editPos('${p.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600 transition" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                        <button onclick="deletePos('${p.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600 transition" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </div>
                </td>
            </tr>`;
        }).join('');
    if (window.lucide) lucide.createIcons({ target: tbody });
}

function openDeptModal(d = null) {
    document.getElementById('dept-modal-title').textContent = d ? 'Edit Department' : 'Add Department';
    document.getElementById('dept-form-id').value = d ? d.id : '';
    document.getElementById('df-name').value   = d ? d.name   : '';
    document.getElementById('df-head').value   = d ? d.head   : '';
    document.getElementById('df-status').value = d ? d.status : 'Active';
    document.getElementById('dept-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function editDept(id) { const d = S.getDepartments().find(x=>x.id===id); if(d) openDeptModal(d); }

function saveDept(e) {
    e.preventDefault();
    const depts = S.getDepartments();
    const id    = document.getElementById('dept-form-id').value;
    const data  = { id: id||S.generateId('DEPT',depts,'id'), name:document.getElementById('df-name').value, head:document.getElementById('df-head').value, status:document.getElementById('df-status').value };
    if(id){ const idx=depts.findIndex(d=>d.id===id); if(idx>-1)depts[idx]=data; } else depts.push(data);
    S.saveDepartments(depts);
    document.getElementById('dept-modal').classList.add('hidden');
    S.showToast(id?'Department updated.':'Department added.','success');
    renderDeptTable();
}

function deleteDept(id) {
    S.showConfirm('Delete Department','Are you sure? This cannot be undone.',()=>{
        S.saveDepartments(S.getDepartments().filter(d=>d.id!==id));
        S.showToast('Department deleted.','warning'); renderDeptTable();
    });
}

function openPosModal(p = null) {
    document.getElementById('pos-modal-title').textContent = p ? 'Edit Position' : 'Add Position';
    document.getElementById('pos-form-id').value = p ? p.id : '';
    document.getElementById('pf-title').value = p ? p.title : '';
    document.getElementById('pf-dept').value  = p ? p.department : '';
    document.getElementById('pf-desc').value  = p ? p.description : '';
    document.getElementById('pos-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function editPos(id) { const p = S.getPositions().find(x=>x.id===id); if(p) openPosModal(p); }

function savePos(e) {
    e.preventDefault();
    const poss  = S.getPositions();
    const id    = document.getElementById('pos-form-id').value;
    const data  = { id:id||S.generateId('POS',poss,'id'), title:document.getElementById('pf-title').value, department:document.getElementById('pf-dept').value, description:document.getElementById('pf-desc').value };
    if(id){ const idx=poss.findIndex(p=>p.id===id); if(idx>-1)poss[idx]=data; } else poss.push(data);
    S.savePositions(poss);
    document.getElementById('pos-modal').classList.add('hidden');
    S.showToast(id?'Position updated.':'Position added.','success');
    renderPosTable();
}

function deletePos(id) {
    S.showConfirm('Delete Position','Are you sure?',()=>{ S.savePositions(S.getPositions().filter(p=>p.id!==id)); S.showToast('Position deleted.','warning'); renderPosTable(); });
}

document.addEventListener('DOMContentLoaded', initOrgPage);
</script>
@endpush
