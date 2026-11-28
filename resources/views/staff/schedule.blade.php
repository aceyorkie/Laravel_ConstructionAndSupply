@extends('layouts.staff')

@section('title', 'My Schedule')
@section('page_title', 'My Schedule')
@section('breadcrumb', 'My Schedule')

@section('content')
<div class="space-y-6">

    <!-- Header + View Switcher -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-[#172B4D]">My Work Schedule</h2>
            <p class="text-sm text-slate-500 mt-0.5">View your assigned shifts, work location, rest days, and schedule updates from HR.</p>
        </div>
        <div class="inline-flex p-1 rounded-xl bg-white border border-slate-200 shadow-2xs self-start">
            <button type="button" data-sched-tab="daily"   class="sched-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white transition">Daily</button>
            <button type="button" data-sched-tab="weekly"  class="sched-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition">Weekly</button>
            <button type="button" data-sched-tab="monthly" class="sched-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition">Monthly</button>
        </div>
    </div>

    <!-- Assigned Shift Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Assigned Shift</p>
            <p id="sc-shift-name" class="text-base font-bold text-[#172B4D] mt-1">—</p>
            <p id="sc-shift-time" class="text-xs text-slate-500 mt-0.5">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Work Location</p>
            <p id="sc-location" class="text-base font-bold text-[#172B4D] mt-1">—</p>
            <p id="sc-dept" class="text-xs text-slate-500 mt-0.5">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Break Schedule</p>
            <p id="sc-break" class="text-base font-bold text-[#172B4D] mt-1">—</p>
            <p class="text-xs text-slate-500 mt-0.5">Standard meal break</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Rest Days</p>
            <p id="sc-rest" class="text-base font-bold text-[#F59E0B] mt-1">—</p>
            <p class="text-xs text-slate-500 mt-0.5">Scheduled day off</p>
        </div>
    </div>

    <!-- Dynamic View Panels -->
    <div id="sched-panel-daily" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172B4D] mb-4">Today's Shift Details</h3>
        <div id="daily-schedule-body"></div>
    </div>

    <div id="sched-panel-weekly" class="hidden bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172B4D] mb-4">Weekly Work Schedule</h3>
        <div id="weekly-schedule-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-3"></div>
    </div>

    <div id="sched-panel-monthly" class="hidden bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-sm font-bold text-[#172B4D]" id="sc-cal-label">—</h3>
            <div class="flex gap-1">
                <button type="button" id="sc-prev" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-600"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
                <button type="button" id="sc-next" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-600"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
            </div>
        </div>
        <div class="grid grid-cols-7 gap-1 text-center mb-2">
            @foreach(['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d)
                <div class="text-xs font-semibold text-slate-400 py-1">{{ $d }}</div>
            @endforeach
        </div>
        <div id="sc-cal-grid" class="grid grid-cols-7 gap-1.5"></div>
    </div>

    <!-- Recent Schedule Changes / Notes -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172B4D] mb-3">Schedule Changes &amp; HR Updates</h3>
        <div id="sc-changes-list" class="space-y-2.5"></div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const S = window.StaffingStore;
    const emp = S.getCurrentEmployee();
    if (!emp) return;

    const mySchedules = S.getEmployeeSchedules(emp.id);
    const primary = mySchedules[0] || null;

    document.getElementById('sc-shift-name').textContent = primary ? primary.name : 'Unassigned';
    document.getElementById('sc-shift-time').textContent = primary ? `${S.formatTime(primary.startTime)} – ${S.formatTime(primary.endTime)}` : 'Awaiting HR assignment';
    document.getElementById('sc-location').textContent   = emp.location || 'Main Office';
    document.getElementById('sc-dept').textContent       = emp.department;
    document.getElementById('sc-break').textContent      = primary ? primary.breakTime : '—';
    document.getElementById('sc-rest').textContent       = primary && primary.restDays?.length ? primary.restDays.join(', ') : 'Sunday';

    // Daily Panel
    const dailyBox = document.getElementById('daily-schedule-body');
    if (mySchedules.length === 0) {
        dailyBox.innerHTML = `<div class="p-6 text-center rounded-xl bg-slate-50 border border-dashed border-slate-200 text-sm text-slate-500">You have no shift assigned yet. When HR assigns you to a schedule in Phase 2 HR/Admin, it will appear here immediately.</div>`;
    } else {
        dailyBox.innerHTML = mySchedules.map(sc => `
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-3 last:mb-0">
                <div class="flex items-center gap-3.5">
                    <div class="w-2.5 h-12 rounded-full shrink-0" style="background:${sc.color || '#3B82F6'}"></div>
                    <div>
                        <h4 class="text-sm font-bold text-[#172B4D]">${sc.name} <span class="text-xs font-medium text-slate-500">(${sc.shift} Shift)</span></h4>
                        <p class="text-xs text-slate-600 mt-1">${S.formatTime(sc.startTime)} – ${S.formatTime(sc.endTime)} &bull; Break: ${sc.breakTime}</p>
                        ${sc.notes ? `<p class="text-xs text-slate-500 mt-1 italic">${sc.notes}</p>` : ''}
                    </div>
                </div>
                <span class="badge badge-success self-start sm:self-center"><span class="badge-dot"></span>Active Assignment</span>
            </div>`).join('');
    }

    // Weekly Panel
    const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const restDays = primary?.restDays || ['Sunday'];
    const todayDow = new Date().getDay();
    document.getElementById('weekly-schedule-grid').innerHTML = days.map((day, i) => {
        const isRest = restDays.includes(day);
        const isToday = i === todayDow;
        return `
            <div class="p-3.5 rounded-xl border ${isToday ? 'border-[#172B4D] bg-[#172B4D]/5' : 'border-slate-200 bg-slate-50/50'}">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-[#172B4D]">${day.slice(0,3)}</span>
                    ${isToday ? '<span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-[#F59E0B] text-[#172B4D]">Today</span>' : ''}
                </div>
                ${isRest
                    ? '<p class="text-xs font-semibold text-slate-400">Rest Day</p>'
                    : primary
                        ? `<p class="text-xs font-semibold text-[#3B5B7A]">${primary.shift} Shift</p><p class="text-[11px] text-slate-500 mt-0.5">${S.formatTime(primary.startTime)} – ${S.formatTime(primary.endTime)}</p>`
                        : '<p class="text-xs text-slate-400">Unassigned</p>'}
            </div>`;
    }).join('');

    // Monthly Calendar
    let calYear = new Date().getFullYear(), calMonth = new Date().getMonth();
    const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
    function renderCal() {
        document.getElementById('sc-cal-label').textContent = `${months[calMonth]} ${calYear}`;
        const firstDay = new Date(calYear, calMonth, 1).getDay();
        const daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
        const today = new Date();
        const grid = document.getElementById('sc-cal-grid');
        grid.innerHTML = '';
        for (let i = 0; i < firstDay; i++) grid.innerHTML += '<div></div>';
        for (let d = 1; d <= daysInMonth; d++) {
            const dow = new Date(calYear, calMonth, d).getDay();
            const isRest = restDays.includes(days[dow]);
            const isToday = d === today.getDate() && calMonth === today.getMonth() && calYear === today.getFullYear();
            grid.innerHTML += `
                <div class="min-h-[64px] p-2 rounded-xl border ${isToday ? 'border-[#F59E0B] bg-amber-50/40' : 'border-slate-100 bg-slate-50/40'}">
                    <p class="text-xs font-bold ${isToday ? 'text-[#172B4D]' : 'text-slate-600'}">${d}</p>
                    ${isRest
                        ? '<span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium bg-slate-200/70 text-slate-500">Rest</span>'
                        : primary
                            ? `<span class="inline-block mt-1 px-1.5 py-0.5 rounded text-[10px] font-semibold text-white truncate max-w-full" style="background:${primary.color || '#3B82F6'}">${primary.shift}</span>`
                            : ''}
                </div>`;
        }
    }
    renderCal();
    document.getElementById('sc-prev').addEventListener('click', () => { calMonth--; if (calMonth < 0) { calMonth = 11; calYear--; } renderCal(); });
    document.getElementById('sc-next').addEventListener('click', () => { calMonth++; if (calMonth > 11) { calMonth = 0; calYear++; } renderCal(); });

    // Tabs
    document.querySelectorAll('.sched-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const tab = btn.dataset.schedTab;
            document.querySelectorAll('.sched-tab-btn').forEach(b => {
                b.className = 'sched-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition';
            });
            btn.className = 'sched-tab-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white transition';
            ['daily','weekly','monthly'].forEach(p => {
                document.getElementById(`sched-panel-${p}`).classList.toggle('hidden', p !== tab);
            });
        });
    });

    // Schedule changes from notifications
    const schedNotifs = S.getEmployeeNotifications(emp.id).filter(n => n.category === 'Schedule Update');
    document.getElementById('sc-changes-list').innerHTML = schedNotifs.length === 0
        ? '<p class="text-xs text-slate-400">No recent schedule changes.</p>'
        : schedNotifs.map(n => `
            <div class="flex items-start gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                <i data-lucide="calendar" class="w-4 h-4 text-purple-600 mt-0.5 shrink-0"></i>
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-slate-800">${n.title}</p>
                    <p class="text-xs text-slate-500 mt-0.5">${n.body}</p>
                </div>
                <span class="text-[11px] text-slate-400 shrink-0">${n.time}</span>
            </div>`).join('');

    if (window.lucide) lucide.createIcons();
});
</script>
@endpush
