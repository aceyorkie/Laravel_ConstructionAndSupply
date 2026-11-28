@extends('layouts.staffing')

@section('title', 'Employees')
@section('page_title', 'Employee Management')
@section('breadcrumb', 'Employees')

@section('content')
<div class="space-y-6">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Employee Directory</h2>
            <p class="text-sm text-slate-500 mt-0.5">Manage employee records, profiles, and information.</p>
        </div>
        <button onclick="openEmployeeModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="user-plus" class="w-4 h-4"></i> Add New Employee
        </button>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0"><i data-lucide="users" class="w-5 h-5 text-blue-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Total</p><p class="text-xl font-bold text-[#172B4D]" id="emp-kpi-total">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0"><i data-lucide="user-check" class="w-5 h-5 text-emerald-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Active</p><p class="text-xl font-bold text-emerald-600" id="emp-kpi-active">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0"><i data-lucide="calendar-off" class="w-5 h-5 text-purple-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">On Leave</p><p class="text-xl font-bold text-purple-600" id="emp-kpi-leave">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-slate-100 flex items-center justify-center shrink-0"><i data-lucide="user-minus" class="w-5 h-5 text-slate-500"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Inactive</p><p class="text-xl font-bold text-slate-600" id="emp-kpi-inactive">—</p></div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text" id="emp-search" placeholder="Search by name, ID, or department..." class="w-full h-9 pl-9 pr-4 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] bg-slate-50/70">
            </div>
            <select id="emp-filter-dept" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Departments</option>
            </select>
            <select id="emp-filter-status" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Status</option>
                <option>Active</option><option>Inactive</option><option>On Leave</option><option>Resigned</option><option>Terminated</option>
            </select>
            <select id="emp-filter-type" class="h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 bg-slate-50/70">
                <option value="">All Types</option>
                <option>Regular</option><option>Probationary</option><option>Contractual</option><option>Part-Time</option><option>Project-Based</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50/80 border-b border-slate-200">
                    <tr>
                        <th class="sortable text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider" data-col="id">ID</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Employee</th>
                        <th class="sortable text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider" data-col="department">Department</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Position</th>
                        <th class="sortable text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider" data-col="type">Type</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Contact</th>
                        <th class="sortable text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider" data-col="hired">Date Hired</th>
                        <th class="text-left px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="text-center px-4 py-3.5 text-xs font-semibold text-slate-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody id="emp-table-body" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
        <!-- Pagination -->
        <div class="border-t border-slate-100 px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs text-slate-500" id="emp-pagination-info">Showing — employees</p>
            <div class="flex items-center gap-1.5" id="emp-pagination-btns"></div>
        </div>
    </div>
</div>

<!-- Employee View Modal -->
<div id="emp-view-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]">Employee Profile</h3>
            <button onclick="closeModal('emp-view-modal')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <div id="emp-view-content" class="p-6"></div>
    </div>
</div>

<!-- Employee Add/Edit Modal -->
<div id="emp-form-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="emp-form-title">Add New Employee</h3>
            <button onclick="closeModal('emp-form-modal')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="emp-form" class="p-6 space-y-6">
            <input type="hidden" id="emp-form-id">
            <!-- Section A: Personal Information -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A] mb-3 flex items-center gap-2"><i data-lucide="user" class="w-3.5 h-3.5"></i> Personal Information</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">First Name *</label><input type="text" id="f-firstName" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Last Name *</label><input type="text" id="f-lastName" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Middle Name</label><input type="text" id="f-middleName" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Date of Birth</label><input type="date" id="f-dob" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Gender</label>
                        <select id="f-gender" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                            <option>Male</option><option>Female</option><option>Other</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Civil Status</label>
                        <select id="f-civil" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                            <option>Single</option><option>Married</option><option>Widowed</option><option>Separated</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Contact Number</label><input type="text" id="f-contact" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Email Address</label><input type="email" id="f-email" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div class="sm:col-span-2"><label class="block text-xs font-semibold text-slate-600 mb-1.5">Complete Address</label><input type="text" id="f-address" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Emergency Contact</label><input type="text" id="f-emergency" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Emergency Contact No.</label><input type="text" id="f-emergencyContact" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                </div>
            </div>
            <!-- Section B: Employment Information -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A] mb-3 flex items-center gap-2"><i data-lucide="briefcase" class="w-3.5 h-3.5"></i> Employment Information</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Department *</label>
                        <select id="f-department" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                            <option value="">Select Department</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Position *</label>
                        <select id="f-position" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required>
                            <option value="">Select Position</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employment Type</label>
                        <select id="f-type" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                            <option>Regular</option><option>Probationary</option><option>Contractual</option><option>Part-Time</option><option>Project-Based</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Employment Status</label>
                        <select id="f-status" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                            <option>Active</option><option>Inactive</option><option>On Leave</option><option>Resigned</option><option>Terminated</option>
                        </select>
                    </div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Date Hired</label><input type="date" id="f-hired" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                    <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Work Location</label>
                        <select id="f-location" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                            <option>Main Office</option><option>Warehouse</option><option>Field</option><option>Remote</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="closeModal('emp-form-modal')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Save Employee</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const S = window.StaffingStore;
let currentPage = 1;
const perPage   = 8;
let sortCol = 'id', sortDir = 1;
let filtered = [];

function initEmpPage() {
    const emps   = S.getEmployees();
    const depts  = S.getDepartments();
    const poss   = S.getPositions();
    const sel    = document.getElementById('emp-filter-dept');
    depts.forEach(d => { sel.innerHTML += `<option>${d.name}</option>`; });
    const fpos   = document.getElementById('f-position');
    const fdept  = document.getElementById('f-department');
    depts.forEach(d => { fdept.innerHTML += `<option>${d.name}</option>`; });
    poss.forEach(p  => { fpos.innerHTML  += `<option>${p.title}</option>`; });

    document.getElementById('emp-kpi-total').textContent   = emps.length;
    document.getElementById('emp-kpi-active').textContent  = emps.filter(e=>e.status==='Active').length;
    document.getElementById('emp-kpi-leave').textContent   = emps.filter(e=>e.status==='On Leave').length;
    document.getElementById('emp-kpi-inactive').textContent= emps.filter(e=>!['Active','On Leave'].includes(e.status)).length;

    ['emp-search','emp-filter-dept','emp-filter-status','emp-filter-type'].forEach(id => {
        document.getElementById(id).addEventListener('input', renderTable);
    });
    document.querySelectorAll('th.sortable').forEach(th => {
        th.addEventListener('click', () => {
            const col = th.dataset.col;
            if (sortCol === col) sortDir *= -1; else { sortCol = col; sortDir = 1; }
            renderTable();
        });
    });

    document.getElementById('emp-form').addEventListener('submit', saveEmployee);
    renderTable();
}

function renderTable() {
    const q      = document.getElementById('emp-search').value.toLowerCase();
    const dept   = document.getElementById('emp-filter-dept').value;
    const status = document.getElementById('emp-filter-status').value;
    const type   = document.getElementById('emp-filter-type').value;
    filtered = S.getEmployees().filter(e => {
        const name = `${e.firstName} ${e.lastName}`.toLowerCase();
        if (q && !name.includes(q) && !e.id.toLowerCase().includes(q) && !e.department.toLowerCase().includes(q)) return false;
        if (dept   && e.department !== dept)  return false;
        if (status && e.status     !== status) return false;
        if (type   && e.type       !== type)   return false;
        return true;
    }).sort((a,b) => {
        const av = (a[sortCol]||'').toString().toLowerCase();
        const bv = (b[sortCol]||'').toString().toLowerCase();
        return av < bv ? -sortDir : av > bv ? sortDir : 0;
    });
    const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
    if (currentPage > totalPages) currentPage = 1;
    const page = filtered.slice((currentPage-1)*perPage, currentPage*perPage);
    const tbody = document.getElementById('emp-table-body');
    tbody.innerHTML = page.length === 0
        ? '<tr><td colspan="9" class="text-center py-12 text-slate-400 text-sm">No employees found.</td></tr>'
        : page.map(e => {
            const initials = (e.firstName[0]||'') + (e.lastName[0]||'');
            return `<tr class="hover:bg-slate-50/60 transition">
                <td class="px-4 py-3.5 text-xs font-mono text-slate-500">${e.id}</td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-[#172B4D] text-white text-xs font-bold flex items-center justify-center shrink-0">${initials}</div>
                        <div><p class="text-sm font-semibold text-slate-800">${e.firstName} ${e.lastName}</p><p class="text-xs text-slate-400">${e.email||''}</p></div>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-sm text-slate-700">${e.department}</td>
                <td class="px-4 py-3.5 text-sm text-slate-600">${e.position}</td>
                <td class="px-4 py-3.5">${S.empTypeBadge(e.type)}</td>
                <td class="px-4 py-3.5 text-sm text-slate-600">${e.contact||'—'}</td>
                <td class="px-4 py-3.5 text-sm text-slate-600">${S.formatDate(e.hired)}</td>
                <td class="px-4 py-3.5">${S.empStatusBadge(e.status)}</td>
                <td class="px-4 py-3.5">
                    <div class="flex items-center justify-center gap-1.5">
                        <button onclick="viewEmployee('${e.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600 transition" title="View"><i data-lucide="eye" class="w-4 h-4"></i></button>
                        <button onclick="editEmployee('${e.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600 transition" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                        <button onclick="deleteEmployee('${e.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600 transition" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </div>
                </td>
            </tr>`;
        }).join('');

    document.getElementById('emp-pagination-info').textContent = `Showing ${Math.min((currentPage-1)*perPage+1, filtered.length)}–${Math.min(currentPage*perPage, filtered.length)} of ${filtered.length} employees`;
    const btns = document.getElementById('emp-pagination-btns');
    btns.innerHTML = '';
    for (let i=1; i<=totalPages; i++) {
        const btn = document.createElement('button');
        btn.textContent = i;
        btn.className = `px-3 py-1.5 rounded-lg text-xs font-semibold transition ${i===currentPage?'bg-[#172B4D] text-white':'text-slate-600 hover:bg-slate-100'}`;
        btn.addEventListener('click', () => { currentPage = i; renderTable(); });
        btns.appendChild(btn);
    }
    if (window.lucide) lucide.createIcons({ target: tbody });
}

function viewEmployee(id) {
    const e = S.getEmployees().find(x => x.id === id);
    if (!e) return;
    document.getElementById('emp-view-content').innerHTML = `
    <div class="flex items-center gap-4 mb-6">
        <div class="w-16 h-16 rounded-2xl bg-[#172B4D] text-white text-xl font-bold flex items-center justify-center">${e.firstName[0]}${e.lastName[0]}</div>
        <div>
            <h4 class="text-lg font-bold text-[#172B4D]">${e.firstName} ${e.middleName||''} ${e.lastName}</h4>
            <p class="text-sm text-slate-500">${e.position} · ${e.department}</p>
            <div class="mt-1">${S.empStatusBadge(e.status)}</div>
        </div>
    </div>
    <div class="grid grid-cols-2 gap-4 text-sm">
        ${[['Employee ID',e.id],['Employment Type',e.type],['Date Hired',S.formatDate(e.hired)],['Work Location',e.location||'—'],['Contact',e.contact||'—'],['Email',e.email||'—'],['Date of Birth',S.formatDate(e.dob)],['Gender',e.gender],['Civil Status',e.civil||'—'],['Address',e.address||'—'],['Emergency Contact',e.emergency||'—'],['Emergency No.',e.emergencyContact||'—']].map(([l,v])=>`
        <div class="bg-slate-50/70 rounded-xl p-3"><p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider mb-0.5">${l}</p><p class="font-medium text-slate-700">${v}</p></div>`).join('')}
    </div>`;
    document.getElementById('emp-view-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function openEmployeeModal(e = null) {
    document.getElementById('emp-form-title').textContent = e ? 'Edit Employee' : 'Add New Employee';
    const fields = ['id','firstName','lastName','middleName','dob','gender','civil','contact','email','address','emergency','emergencyContact','department','position','type','status','hired','location'];
    fields.forEach(f => {
        const el = document.getElementById('f-'+f);
        if (el) el.value = e ? (e[f]||'') : '';
    });
    document.getElementById('emp-form-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function editEmployee(id) {
    const e = S.getEmployees().find(x => x.id === id);
    if (e) openEmployeeModal(e);
}

function saveEmployee(ev) {
    ev.preventDefault();
    const emps = S.getEmployees();
    const isEdit = !!document.getElementById('f-id').value;
    const data = {
        id: document.getElementById('f-id').value || S.generateId('EMP', emps, 'id'),
        firstName: document.getElementById('f-firstName').value,
        lastName:  document.getElementById('f-lastName').value,
        middleName:document.getElementById('f-middleName').value,
        dob:       document.getElementById('f-dob').value,
        gender:    document.getElementById('f-gender').value,
        civil:     document.getElementById('f-civil').value,
        contact:   document.getElementById('f-contact').value,
        email:     document.getElementById('f-email').value,
        address:   document.getElementById('f-address').value,
        emergency: document.getElementById('f-emergency').value,
        emergencyContact: document.getElementById('f-emergencyContact').value,
        department:document.getElementById('f-department').value,
        position:  document.getElementById('f-position').value,
        type:      document.getElementById('f-type').value,
        status:    document.getElementById('f-status').value,
        hired:     document.getElementById('f-hired').value,
        location:  document.getElementById('f-location').value,
        supervisor:'', notes:''
    };
    if (isEdit) {
        const idx = emps.findIndex(e => e.id === data.id);
        if (idx > -1) emps[idx] = data;
    } else { emps.push(data); }
    S.saveEmployees(emps);
    closeModal('emp-form-modal');
    S.showToast(isEdit ? 'Employee updated successfully.' : 'New employee added successfully.', 'success');
    renderTable();
    document.getElementById('emp-kpi-total').textContent = S.getEmployees().length;
}

function deleteEmployee(id) {
    S.showConfirm('Delete Employee', 'This will permanently remove this employee record. This action cannot be undone.', () => {
        const emps = S.getEmployees().filter(e => e.id !== id);
        S.saveEmployees(emps);
        S.showToast('Employee deleted.', 'warning');
        renderTable();
        document.getElementById('emp-kpi-total').textContent = emps.length;
    });
}

function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

document.addEventListener('DOMContentLoaded', initEmpPage);
</script>
@endpush
