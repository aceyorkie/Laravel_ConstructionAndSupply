@extends('layouts.staffing')

@section('title', 'Schedules')
@section('page_title', 'Schedule Management')
@section('breadcrumb', 'Schedules')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">Work Schedule Management</h2>
            <p class="text-sm text-slate-500 mt-0.5">Manage and assign employee work schedules and shifts.</p>
        </div>
        <button onclick="openScheduleModal()" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shadow-sm">
            <i data-lucide="plus" class="w-4 h-4"></i> Create Schedule
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0"><i data-lucide="calendar-days" class="w-5 h-5 text-blue-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Total Schedules</p><p class="text-xl font-bold text-[#172B4D]" id="sch-kpi-total">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0"><i data-lucide="users" class="w-5 h-5 text-emerald-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Scheduled Emp.</p><p class="text-xl font-bold text-emerald-600" id="sch-kpi-emps">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0"><i data-lucide="sunrise" class="w-5 h-5 text-amber-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Morning Shift</p><p class="text-xl font-bold text-amber-600" id="sch-kpi-morning">—</p></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0"><i data-lucide="moon" class="w-5 h-5 text-purple-600"></i></div>
            <div><p class="text-xs text-slate-500 font-medium">Night Shift</p><p class="text-xl font-bold text-purple-600" id="sch-kpi-night">—</p></div>
        </div>
    </div>

    <!-- Calendar View + Schedules -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Mini Calendar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]" id="cal-month-label">—</h3>
                <div class="flex gap-1">
                    <button onclick="calPrev()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-600 transition"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
                    <button onclick="calNext()" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-600 transition"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
                </div>
            </div>
            <div class="grid grid-cols-7 gap-0.5 text-center mb-2">
                <div class="text-[11px] font-semibold text-slate-400 py-1">Su</div>
                <div class="text-[11px] font-semibold text-slate-400 py-1">Mo</div>
                <div class="text-[11px] font-semibold text-slate-400 py-1">Tu</div>
                <div class="text-[11px] font-semibold text-slate-400 py-1">We</div>
                <div class="text-[11px] font-semibold text-slate-400 py-1">Th</div>
                <div class="text-[11px] font-semibold text-slate-400 py-1">Fr</div>
                <div class="text-[11px] font-semibold text-slate-400 py-1">Sa</div>
            </div>
            <div id="cal-grid" class="grid grid-cols-7 gap-0.5 text-center"></div>

            <!-- Shift legend -->
            <div class="mt-5 pt-4 border-t border-slate-100 space-y-2">
                <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Shift Legend</p>
                <div class="flex items-center gap-2 text-xs text-slate-600"><span class="w-3 h-3 rounded-full bg-[#F59E0B]"></span>Morning Shift</div>
                <div class="flex items-center gap-2 text-xs text-slate-600"><span class="w-3 h-3 rounded-full bg-[#3B82F6]"></span>Day Shift</div>
                <div class="flex items-center gap-2 text-xs text-slate-600"><span class="w-3 h-3 rounded-full bg-[#8B5CF6]"></span>Afternoon Shift</div>
                <div class="flex items-center gap-2 text-xs text-slate-600"><span class="w-3 h-3 rounded-full bg-[#EF4444]"></span>Night Shift</div>
            </div>
        </div>

        <!-- Schedule List -->
        <div class="lg:col-span-2 space-y-4">
            <h3 class="text-sm font-bold text-[#172B4D]">Active Schedules</h3>
            <div id="schedule-list" class="space-y-4"></div>
        </div>
    </div>
</div>

<!-- Schedule Form Modal -->
<div id="sch-form-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[100] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto custom-scrollbar">
        <div class="flex items-center justify-between p-6 border-b border-slate-100">
            <h3 class="text-base font-bold text-[#172B4D]" id="sch-form-title">Create Work Schedule</h3>
            <button onclick="document.getElementById('sch-form-modal').classList.add('hidden')" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <form id="sch-form" class="p-6 space-y-4">
            <input type="hidden" id="sch-form-id">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Schedule Name *</label><input id="sf-name" type="text" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]" required></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Shift Type</label>
                <select id="sf-shift" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                    <option>Morning</option><option>Day</option><option>Afternoon</option><option>Night</option><option>Flexible</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Start Time</label><input id="sf-start" type="time" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
                <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">End Time</label><input id="sf-end" type="time" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Break Time</label>
                <select id="sf-break" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]">
                    <option>30 min</option><option>1 hour</option><option>No break</option>
                </select>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Rest Days</label>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'] as $day)
                    <label class="flex items-center gap-1.5 cursor-pointer">
                        <input type="checkbox" class="sf-rest rounded" value="{{ $day }}">
                        <span class="text-xs text-slate-600">{{ $day }}</span>
                    </label>
                    @endforeach
                </div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Assign Employees</label>
                <div id="sf-employees-list" class="max-h-40 overflow-y-auto custom-scrollbar border border-slate-200 rounded-xl p-2.5 grid grid-cols-1 sm:grid-cols-2 gap-1.5 bg-slate-50/50"></div>
            </div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Notes</label><textarea id="sf-notes" rows="2" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A] resize-none"></textarea></div>
            <div class="flex gap-3 justify-end pt-2 border-t border-slate-100">
                <button type="button" onclick="document.getElementById('sch-form-modal').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Save Schedule</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const S = window.StaffingStore;
let calYear, calMonth;

function initSchPage() {
    const now = new Date();
    calYear  = now.getFullYear();
    calMonth = now.getMonth();
    renderCalendar();
    renderScheduleList();

    const schs = S.getSchedules();
    document.getElementById('sch-kpi-total').textContent   = schs.length;
    const allEmps = new Set(schs.flatMap(s=>s.employees));
    document.getElementById('sch-kpi-emps').textContent    = allEmps.size;
    document.getElementById('sch-kpi-morning').textContent = schs.filter(s=>s.shift==='Morning').flatMap(s=>s.employees).length;
    document.getElementById('sch-kpi-night').textContent   = schs.filter(s=>s.shift==='Night').flatMap(s=>s.employees).length;

    document.getElementById('sch-form').addEventListener('submit', saveSchedule);
}

function renderCalendar() {
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    document.getElementById('cal-month-label').textContent = `${months[calMonth]} ${calYear}`;
    const firstDay = new Date(calYear, calMonth, 1).getDay();
    const daysInMonth = new Date(calYear, calMonth+1, 0).getDate();
    const today = new Date();
    const grid  = document.getElementById('cal-grid');
    grid.innerHTML = '';
    for (let i=0; i<firstDay; i++) grid.innerHTML += '<div></div>';
    for (let d=1; d<=daysInMonth; d++) {
        const isToday = d===today.getDate() && calMonth===today.getMonth() && calYear===today.getFullYear();
        grid.innerHTML += `<div class="text-xs py-1.5 rounded-lg cursor-pointer transition font-medium ${isToday?'bg-[#172B4D] text-white':'text-slate-700 hover:bg-slate-100'}">${d}</div>`;
    }
}

function calPrev() { calMonth--; if (calMonth<0){calMonth=11;calYear--;} renderCalendar(); }
function calNext() { calMonth++; if (calMonth>11){calMonth=0;calYear++;} renderCalendar(); }

function renderScheduleList() {
    const schs  = S.getSchedules();
    const emps  = S.getEmployees();
    const shiftColors = { Morning:'#F59E0B', Day:'#3B82F6', Afternoon:'#8B5CF6', Night:'#EF4444', Flexible:'#10B981' };
    document.getElementById('schedule-list').innerHTML = schs.length === 0
        ? '<div class="text-center py-12 text-slate-400 text-sm">No schedules created.</div>'
        : schs.map(s => {
            const assignedEmps = emps.filter(e => s.employees.includes(e.id));
            return `<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <div class="flex items-start justify-between gap-3 mb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-3 h-10 rounded-full shrink-0" style="background:${shiftColors[s.shift]||'#64748B'}"></div>
                        <div>
                            <h4 class="text-sm font-bold text-[#172B4D]">${s.name}</h4>
                            <p class="text-xs text-slate-500">${s.shift} Shift &bull; ${S.formatTime(s.startTime)} – ${S.formatTime(s.endTime)} &bull; Break: ${s.breakTime}</p>
                        </div>
                    </div>
                    <div class="flex gap-1.5 shrink-0">
                        <button onclick="editSchedule('${s.id}')" class="p-1.5 rounded-lg hover:bg-amber-50 text-slate-500 hover:text-amber-600 transition" title="Edit"><i data-lucide="pencil" class="w-4 h-4"></i></button>
                        <button onclick="deleteSchedule('${s.id}')" class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-600 transition" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </div>
                </div>
                <div class="mb-3">
                    <p class="text-[11px] font-semibold text-slate-400 uppercase tracking-wider mb-2">Assigned Employees (${assignedEmps.length})</p>
                    <div class="flex flex-wrap gap-1.5">
                        ${assignedEmps.map(e=>`<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-slate-100 text-xs text-slate-700 font-medium">${e.firstName} ${e.lastName}</span>`).join('')}
                        ${assignedEmps.length===0?'<span class="text-xs text-slate-400">No employees assigned.</span>':''}
                    </div>
                </div>
                ${s.notes?`<p class="text-xs text-slate-500 italic">${s.notes}</p>`:''}
            </div>`;
        }).join('');
    if (window.lucide) lucide.createIcons();
}

function openScheduleModal(sch = null) {
    document.getElementById('sch-form-title').textContent = sch ? 'Edit Schedule' : 'Create Work Schedule';
    document.getElementById('sch-form-id').value = sch ? sch.id : '';
    document.getElementById('sf-name').value  = sch ? sch.name      : '';
    document.getElementById('sf-shift').value = sch ? sch.shift     : 'Day';
    document.getElementById('sf-start').value = sch ? sch.startTime : '08:00';
    document.getElementById('sf-end').value   = sch ? sch.endTime   : '17:00';
    document.getElementById('sf-break').value = sch ? sch.breakTime : '1 hour';
    document.getElementById('sf-notes').value = sch ? sch.notes     : '';
    document.querySelectorAll('.sf-rest').forEach(cb => { cb.checked = sch ? sch.restDays.includes(cb.value) : cb.value === 'Sunday'; });

    const empContainer = document.getElementById('sf-employees-list');
    const assigned = sch && Array.isArray(sch.employees) ? sch.employees : [];
    empContainer.innerHTML = S.getEmployees().map(emp => `
        <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-white cursor-pointer text-xs text-slate-700">
            <input type="checkbox" class="sf-emp rounded" value="${emp.id}" ${assigned.includes(emp.id) ? 'checked' : ''}>
            <span class="truncate font-medium">${emp.firstName} ${emp.lastName}</span>
            <span class="text-[10px] text-slate-400 ml-auto shrink-0">${emp.id}</span>
        </label>
    `).join('');

    document.getElementById('sch-form-modal').classList.remove('hidden');
    if (window.lucide) lucide.createIcons();
}

function editSchedule(id) {
    const sch = S.getSchedules().find(s => s.id === id);
    if (sch) openScheduleModal(sch);
}

function saveSchedule(e) {
    e.preventDefault();
    const schs    = S.getSchedules();
    const id      = document.getElementById('sch-form-id').value;
    const restDays= Array.from(document.querySelectorAll('.sf-rest:checked')).map(c=>c.value);
    const assignedEmps = Array.from(document.querySelectorAll('.sf-emp:checked')).map(c=>c.value);
    const prevEmps = id ? ((schs.find(s=>s.id===id)||{}).employees || []) : [];
    const data    = {
        id:         id || S.generateId('SCH', schs, 'id'),
        name:       document.getElementById('sf-name').value,
        shift:      document.getElementById('sf-shift').value,
        startTime:  document.getElementById('sf-start').value,
        endTime:    document.getElementById('sf-end').value,
        breakTime:  document.getElementById('sf-break').value,
        notes:      document.getElementById('sf-notes').value,
        restDays:   restDays,
        employees:  assignedEmps,
        color:      { Morning:'#F59E0B', Day:'#3B82F6', Afternoon:'#8B5CF6', Night:'#EF4444', Flexible:'#10B981' }[document.getElementById('sf-shift').value] || '#64748B',
    };
    if (id) { const idx=schs.findIndex(s=>s.id===id); if(idx>-1) schs[idx]=data; }
    else { schs.push(data); }
    S.saveSchedules(schs);

    // Notify newly assigned employees in Staff Portal
    assignedEmps.filter(empId => !prevEmps.includes(empId)).forEach(empId => {
        S.pushStaffNotification(empId, {
            category: 'Schedule Update',
            icon: 'calendar',
            color: 'text-purple-600',
            title: `Assigned to ${data.name}`,
            body: `You have been assigned to ${data.name} (${S.formatTime(data.startTime)} – ${S.formatTime(data.endTime)}).`,
        });
    });

    document.getElementById('sch-form-modal').classList.add('hidden');
    S.showToast(id ? 'Schedule updated.' : 'Schedule created.', 'success');
    renderScheduleList();
    document.getElementById('sch-kpi-total').textContent = S.getSchedules().length;
    document.getElementById('sch-kpi-emps').textContent = new Set(S.getSchedules().flatMap(s=>s.employees)).size;
}

function deleteSchedule(id) {
    S.showConfirm('Delete Schedule', 'Are you sure you want to delete this work schedule?', () => {
        S.saveSchedules(S.getSchedules().filter(s=>s.id!==id));
        S.showToast('Schedule deleted.', 'warning');
        renderScheduleList();
        document.getElementById('sch-kpi-total').textContent = S.getSchedules().length;
    });
}

document.addEventListener('DOMContentLoaded', initSchPage);
</script>
@endpush
