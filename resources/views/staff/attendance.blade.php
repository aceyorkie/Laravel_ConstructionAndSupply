@extends('layouts.staff')

@section('title', 'My Attendance')
@section('page_title', 'My Attendance')
@section('breadcrumb', 'My Attendance')

@section('content')
<div class="space-y-6">

    <!-- Live Time Clock & Selfie Proof Card -->
    <div class="bg-gradient-to-br from-[#172B4D] to-[#2B4669] rounded-2xl p-6 text-white shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <!-- Left: Live Clock + Employee Status -->
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#F59E0B] animate-pulse"></span>
                    <span id="clock-status-label">Checking today's status...</span>
                </div>
                <div class="flex items-baseline gap-3">
                    <p id="live-clock-time" class="text-3xl sm:text-4xl font-extrabold tracking-tight tabular-nums">--:--:--</p>
                    <p id="live-clock-ampm" class="text-sm font-bold text-[#F59E0B] uppercase">--</p>
                </div>
                <p id="live-clock-date" class="text-xs sm:text-sm text-slate-300">—</p>
                <p class="text-xs text-slate-300 pt-1">
                    Signed in as <strong id="clock-emp-name" class="text-white">—</strong> (<span id="clock-emp-dept">—</span>)
                </p>
            </div>

            <!-- Right: Big User-Friendly Selfie Time In / Time Out Actions -->
            <div class="flex flex-col sm:flex-row gap-3 shrink-0">
                <button type="button" id="btn-open-timein"
                        class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-600 disabled:bg-white/10 disabled:text-slate-400 disabled:cursor-not-allowed text-white font-bold text-sm shadow-sm transition">
                    <i data-lucide="camera" class="w-5 h-5"></i>
                    <div class="text-left leading-tight">
                        <span class="block">Time In</span>
                        <span class="block text-[11px] font-medium opacity-90">Take live selfie</span>
                    </div>
                </button>

                <button type="button" id="btn-open-timeout"
                        class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] disabled:bg-white/10 disabled:text-slate-400 disabled:cursor-not-allowed text-[#172B4D] font-bold text-sm shadow-sm transition">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                    <div class="text-left leading-tight">
                        <span class="block">Time Out</span>
                        <span class="block text-[11px] font-medium opacity-90">Take live selfie</span>
                    </div>
                </button>
            </div>
        </div>

        <!-- Today's Logged Times + Captured Selfie Thumbnails -->
        <div class="mt-6 pt-5 border-t border-white/10 grid grid-cols-2 sm:grid-cols-4 gap-3">
            <div class="bg-white/10 rounded-xl p-3 flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-slate-300 uppercase font-semibold">Time In</p>
                    <p id="my-att-in" class="text-sm font-bold text-white mt-0.5 tabular-nums">—</p>
                </div>
                <div id="thumb-in-wrap"></div>
            </div>
            <div class="bg-white/10 rounded-xl p-3 flex items-center justify-between gap-2">
                <div>
                    <p class="text-[11px] text-slate-300 uppercase font-semibold">Time Out</p>
                    <p id="my-att-out" class="text-sm font-bold text-white mt-0.5 tabular-nums">—</p>
                </div>
                <div id="thumb-out-wrap"></div>
            </div>
            <div class="bg-white/10 rounded-xl p-3">
                <p class="text-[11px] text-slate-300 uppercase font-semibold">Total Hours</p>
                <p id="my-att-hrs" class="text-sm font-bold text-white mt-0.5 tabular-nums">—</p>
            </div>
            <div class="bg-white/10 rounded-xl p-3">
                <p class="text-[11px] text-slate-300 uppercase font-semibold">Today's Status</p>
                <div id="my-att-status" class="mt-1">—</div>
            </div>
        </div>
    </div>

    <!-- Monthly Summary KPIs -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Present</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1" id="sum-present">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Late</p>
            <p class="text-2xl font-bold text-amber-600 mt-1" id="sum-late">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Absent</p>
            <p class="text-2xl font-bold text-red-500 mt-1" id="sum-absent">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">On Leave</p>
            <p class="text-2xl font-bold text-purple-600 mt-1" id="sum-leave">—</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <p class="text-xs text-slate-500 font-medium">Total Hours</p>
            <p class="text-2xl font-bold text-[#172B4D] mt-1" id="sum-hours">—</p>
        </div>
    </div>

    <!-- Calendar + Attendance History -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Monthly Attendance Calendar -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-bold text-[#172B4D]" id="att-cal-label">—</h3>
                <span class="text-[11px] font-medium text-slate-400">Monthly View</span>
            </div>
            <div class="grid grid-cols-7 gap-1 text-center mb-2">
                @foreach(['Su','Mo','Tu','We','Th','Fr','Sa'] as $d)
                    <div class="text-[11px] font-semibold text-slate-400 py-1">{{ $d }}</div>
                @endforeach
            </div>
            <div id="att-cal-grid" class="grid grid-cols-7 gap-1 text-center"></div>

            <div class="mt-5 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2 text-xs text-slate-600">
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>Present</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>Late</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>Absent</div>
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-purple-500"></span>On Leave</div>
            </div>
        </div>

        <!-- Attendance History Table -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-[#172B4D]">Attendance History</h3>
                <div class="flex items-center gap-2">
                    <select id="my-att-filter" class="h-8 px-3 text-xs border border-slate-200 rounded-lg bg-slate-50 focus:outline-none">
                        <option value="">All Status</option>
                        <option>Present</option><option>Late</option><option>Absent</option><option>Half-Day</option><option>On Leave</option><option>Rest Day</option>
                    </select>
                    <button onclick="window.print()" class="h-8 px-3 inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 transition">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i> Print
                    </button>
                </div>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50/80 border-b border-slate-200">
                        <tr>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Date</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Time In</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Time Out</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Hours</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Selfie Proof</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody id="my-att-tbody" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Live Selfie Camera Modal -->
<div id="selfie-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/70 backdrop-blur-[2px] z-[120] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
        <!-- Modal Header -->
        <div class="px-6 py-4 bg-[#172B4D] text-white flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-[#F59E0B] text-[#172B4D] flex items-center justify-center">
                    <i data-lucide="camera" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 id="selfie-modal-title" class="text-sm font-bold leading-tight">Time In — Live Selfie</h3>
                    <p class="text-[11px] text-slate-300">Take a clear selfie as proof of attendance</p>
                </div>
            </div>
            <button type="button" id="btn-close-selfie" class="p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10 transition">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="p-5 space-y-4">
            <!-- Camera Viewport / Captured Preview -->
            <div class="relative rounded-2xl overflow-hidden bg-slate-900 aspect-[4/3] flex items-center justify-center border border-slate-200">
                <video id="selfie-video" autoplay playsinline muted class="w-full h-full object-cover scale-x-[-1] hidden"></video>
                <img id="selfie-preview" alt="Captured selfie preview" class="w-full h-full object-cover hidden">
                <canvas id="selfie-canvas" class="hidden"></canvas>

                <!-- Camera Loading / Fallback State -->
                <div id="camera-status-box" class="text-center p-6 text-slate-300 space-y-2">
                    <i data-lucide="camera" class="w-8 h-8 mx-auto text-[#F59E0B]"></i>
                    <p id="camera-status-text" class="text-xs font-medium">Starting your camera...</p>
                </div>

                <!-- Live Timestamp Watermark Overlay -->
                <div id="camera-live-overlay" class="hidden absolute bottom-2.5 left-2.5 right-2.5 px-3 py-1.5 rounded-lg bg-slate-900/70 backdrop-blur-xs text-white flex items-center justify-between text-[11px] font-medium">
                    <span id="overlay-emp-label" class="truncate">—</span>
                    <span id="overlay-time-label" class="tabular-nums text-[#F59E0B] font-bold shrink-0">--:--:--</span>
                </div>
            </div>

            <!-- Fallback Upload Option (shown if camera is unavailable/denied) -->
            <div id="camera-fallback-box" class="hidden rounded-xl bg-amber-50 border border-amber-200 p-3.5 space-y-2.5">
                <p class="text-xs text-amber-900 font-medium leading-relaxed">
                    Camera access isn't available on this device or was blocked. You can still take/upload a selfie photo below:
                </p>
                <label class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-white border border-amber-300 hover:bg-amber-100/50 text-xs font-bold text-[#172B4D] cursor-pointer transition">
                    <i data-lucide="upload" class="w-4 h-4 text-[#F59E0B]"></i>
                    <span>Take or Upload Selfie Photo</span>
                    <input type="file" id="selfie-file-input" accept="image/*" capture="user" class="hidden">
                </label>
            </div>

            <!-- Step 1 Buttons: Capture -->
            <div id="selfie-capture-controls" class="flex gap-3">
                <button type="button" id="btn-cancel-selfie" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                    Cancel
                </button>
                <button type="button" id="btn-snap-selfie" class="flex-1 py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-bold transition inline-flex items-center justify-center gap-2">
                    <i data-lucide="aperture" class="w-4 h-4 text-[#F59E0B]"></i>
                    <span>Capture Selfie</span>
                </button>
            </div>

            <!-- Step 2 Buttons: Retake / Confirm -->
            <div id="selfie-confirm-controls" class="hidden flex gap-3">
                <button type="button" id="btn-retake-selfie" class="flex-1 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition inline-flex items-center justify-center gap-1.5">
                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                    <span>Retake</span>
                </button>
                <button type="button" id="btn-confirm-selfie" class="flex-1 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold transition inline-flex items-center justify-center gap-1.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span id="confirm-selfie-label">Confirm Time In</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Selfie Proof Viewer Modal -->
<div id="proof-viewer-modal" class="modal-backdrop hidden fixed inset-0 bg-slate-900/75 backdrop-blur-[2px] z-[130] flex items-center justify-center p-4">
    <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden">
        <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 id="proof-viewer-title" class="text-sm font-bold text-[#172B4D]">Attendance Selfie Proof</h3>
                <p id="proof-viewer-meta" class="text-xs text-slate-500">—</p>
            </div>
            <button type="button" onclick="document.getElementById('proof-viewer-modal').classList.add('hidden')" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="p-4 bg-slate-50">
            <img id="proof-viewer-img" alt="Selfie proof" class="w-full rounded-xl border border-slate-200 shadow-xs">
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const S = window.StaffingStore;
    const emp = S.getCurrentEmployee();
    if (!emp) return;

    const fullName = `${emp.firstName} ${emp.lastName}`;
    document.getElementById('clock-emp-name').textContent = fullName;
    document.getElementById('clock-emp-dept').textContent = `${emp.id} · ${emp.department}`;

    // ─── Live Digital Clock ──────────────────────────────────────────────────
    function updateClock() {
        const now = new Date();
        let h = now.getHours();
        const ampm = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        const hh = String(h).padStart(2, '0');
        const mm = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');
        document.getElementById('live-clock-time').textContent = `${hh}:${mm}:${ss}`;
        document.getElementById('live-clock-ampm').textContent = ampm;

        const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
        const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        document.getElementById('live-clock-date').textContent = `${days[now.getDay()]}, ${months[now.getMonth()]} ${now.getDate()}, ${now.getFullYear()}`;

        const overlayTime = document.getElementById('overlay-time-label');
        if (overlayTime) overlayTime.textContent = `${hh}:${mm}:${ss} ${ampm}`;
    }
    updateClock();
    setInterval(updateClock, 1000);

    // ─── Attendance Render Logic ─────────────────────────────────────────────
    function getTodayRecord() {
        const todayIso = S.todayStr(new Date());
        return S.getAttendance().find(r => r.empId === emp.id && r.date === todayIso) || null;
    }

    function renderAll() {
        const allRecs = S.getEmployeeAttendance(emp.id);
        const summary = S.getEmployeeAttendanceSummary(emp.id);
        const todayIso = S.todayStr(new Date());
        const todayRec = getTodayRecord();

        const btnIn  = document.getElementById('btn-open-timein');
        const btnOut = document.getElementById('btn-open-timeout');
        const statusLbl = document.getElementById('clock-status-label');

        const hasIn  = !!(todayRec && todayRec.timeIn);
        const hasOut = !!(todayRec && todayRec.timeOut);

        btnIn.disabled = hasIn;
        btnOut.disabled = !hasIn || hasOut;

        if (!hasIn) {
            statusLbl.textContent = 'Not Clocked In Yet Today';
        } else if (!hasOut) {
            statusLbl.textContent = `Clocked In since ${S.formatTime(todayRec.timeIn)}`;
        } else {
            statusLbl.textContent = `Shift Completed (${todayRec.hours || 0} hrs logged)`;
        }

        document.getElementById('my-att-in').textContent  = hasIn  ? S.formatTime(todayRec.timeIn)  : '—';
        document.getElementById('my-att-out').textContent = hasOut ? S.formatTime(todayRec.timeOut) : '—';
        document.getElementById('my-att-hrs').textContent = todayRec && todayRec.hours ? `${todayRec.hours} hrs` : '—';
        document.getElementById('my-att-status').innerHTML = todayRec ? S.attStatusBadge(todayRec.status) : '<span class="badge badge-neutral">Not Logged</span>';

        const thumbIn = document.getElementById('thumb-in-wrap');
        const thumbOut = document.getElementById('thumb-out-wrap');
        thumbIn.innerHTML = todayRec && todayRec.timeInPhoto
            ? `<button type="button" onclick="openProofViewer('Time In Selfie', '${S.formatDate(todayIso)} · ${S.formatTime(todayRec.timeIn)}', '${todayRec.timeInPhoto}')" class="w-10 h-10 rounded-lg overflow-hidden ring-2 ring-[#F59E0B] shrink-0" title="View Time In selfie"><img src="${todayRec.timeInPhoto}" class="w-full h-full object-cover"></button>`
            : '';
        thumbOut.innerHTML = todayRec && todayRec.timeOutPhoto
            ? `<button type="button" onclick="openProofViewer('Time Out Selfie', '${S.formatDate(todayIso)} · ${S.formatTime(todayRec.timeOut)}', '${todayRec.timeOutPhoto}')" class="w-10 h-10 rounded-lg overflow-hidden ring-2 ring-[#F59E0B] shrink-0" title="View Time Out selfie"><img src="${todayRec.timeOutPhoto}" class="w-full h-full object-cover"></button>`
            : '';

        // KPIs
        document.getElementById('sum-present').textContent = summary.present;
        document.getElementById('sum-late').textContent    = summary.late;
        document.getElementById('sum-absent').textContent  = summary.absent;
        document.getElementById('sum-leave').textContent   = summary.onLeave;
        document.getElementById('sum-hours').textContent   = `${summary.totalHours}h`;

        // Monthly Calendar
        const now = new Date();
        const year = now.getFullYear(), month = now.getMonth();
        const months = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        document.getElementById('att-cal-label').textContent = `${months[month]} ${year}`;
        const firstDay = new Date(year, month, 1).getDay();
        const daysInMonth = new Date(year, month + 1, 0).getDate();
        const recByDate = {};
        allRecs.forEach(r => { recByDate[r.date] = r; });

        const dotMap = { Present: 'bg-emerald-500', Late: 'bg-amber-500', Absent: 'bg-red-500', 'On Leave': 'bg-purple-500', 'Half-Day': 'bg-blue-500' };
        const grid = document.getElementById('att-cal-grid');
        grid.innerHTML = '';
        for (let i = 0; i < firstDay; i++) grid.innerHTML += '<div></div>';
        for (let d = 1; d <= daysInMonth; d++) {
            const iso = `${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
            const rec = recByDate[iso];
            const isToday = iso === todayIso;
            const dot = rec && dotMap[rec.status] ? `<span class="w-1.5 h-1.5 rounded-full ${dotMap[rec.status]} mx-auto mt-0.5"></span>` : '<span class="w-1.5 h-1.5 mx-auto mt-0.5"></span>';
            grid.innerHTML += `
                <div title="${rec ? rec.status : ''}" class="py-1.5 rounded-lg flex flex-col items-center text-xs font-medium ${isToday ? 'bg-[#172B4D] text-white' : 'text-slate-700 bg-slate-50/70'}">
                    <span>${d}</span>
                    ${dot}
                </div>`;
        }

        // History Table
        const filter = document.getElementById('my-att-filter').value;
        const rows = allRecs.filter(r => !filter || r.status === filter);
        const tbody = document.getElementById('my-att-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="6" class="text-center py-10 text-slate-400 text-xs">No records match this filter.</td></tr>'
            : rows.map(r => {
                const proofs = [];
                if (r.timeInPhoto)  proofs.push(`<button type="button" onclick="openProofViewer('Time In Selfie', '${S.formatDate(r.date)} · ${S.formatTime(r.timeIn)}', '${r.timeInPhoto}')" class="w-8 h-8 rounded-lg overflow-hidden border border-emerald-300 hover:scale-105 transition" title="View Time In Selfie"><img src="${r.timeInPhoto}" class="w-full h-full object-cover"></button>`);
                if (r.timeOutPhoto) proofs.push(`<button type="button" onclick="openProofViewer('Time Out Selfie', '${S.formatDate(r.date)} · ${S.formatTime(r.timeOut)}', '${r.timeOutPhoto}')" class="w-8 h-8 rounded-lg overflow-hidden border border-amber-300 hover:scale-105 transition" title="View Time Out Selfie"><img src="${r.timeOutPhoto}" class="w-full h-full object-cover"></button>`);
                return `
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">${S.formatDate(r.date)}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">${S.formatTime(r.timeIn)}</td>
                        <td class="px-4 py-3 text-sm text-slate-700">${S.formatTime(r.timeOut)}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">${r.hours ? r.hours + 'h' : '—'}</td>
                        <td class="px-4 py-3"><div class="flex items-center gap-1.5">${proofs.length ? proofs.join('') : '<span class="text-xs text-slate-400">—</span>'}</div></td>
                        <td class="px-4 py-3">${S.attStatusBadge(r.status)}</td>
                    </tr>`;
            }).join('');

        if (window.lucide) lucide.createIcons();
    }

    // ─── Selfie Camera Modal Logic ───────────────────────────────────────────
    const modal = document.getElementById('selfie-modal');
    const video = document.getElementById('selfie-video');
    const preview = document.getElementById('selfie-preview');
    const canvas = document.getElementById('selfie-canvas');
    const statusBox = document.getElementById('camera-status-box');
    const statusText = document.getElementById('camera-status-text');
    const liveOverlay = document.getElementById('camera-live-overlay');
    const fallbackBox = document.getElementById('camera-fallback-box');
    const captureControls = document.getElementById('selfie-capture-controls');
    const confirmControls = document.getElementById('selfie-confirm-controls');
    const snapBtn = document.getElementById('btn-snap-selfie');
    const fileInput = document.getElementById('selfie-file-input');

    let activeMode = 'in'; // 'in' | 'out'
    let mediaStream = null;
    let capturedDataUrl = '';

    function stopCamera() {
        if (mediaStream) {
            mediaStream.getTracks().forEach(t => t.stop());
            mediaStream = null;
        }
        video.srcObject = null;
    }

    async function startCamera() {
        stopCamera();
        capturedDataUrl = '';
        preview.classList.add('hidden');
        video.classList.add('hidden');
        liveOverlay.classList.add('hidden');
        fallbackBox.classList.add('hidden');
        statusBox.classList.remove('hidden');
        statusText.textContent = 'Starting your camera...';
        captureControls.classList.remove('hidden');
        confirmControls.classList.add('hidden');
        snapBtn.disabled = true;

        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            statusText.textContent = 'Live camera not supported in this browser.';
            fallbackBox.classList.remove('hidden');
            return;
        }

        try {
            mediaStream = await navigator.mediaDevices.getUserMedia({
                video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                audio: false,
            });
            video.srcObject = mediaStream;
            await video.play();
            statusBox.classList.add('hidden');
            video.classList.remove('hidden');
            liveOverlay.classList.remove('hidden');
            snapBtn.disabled = false;
        } catch (err) {
            statusText.textContent = 'Camera permission denied or no camera detected.';
            fallbackBox.classList.remove('hidden');
        }
    }

    function openSelfieModal(mode) {
        activeMode = mode;
        document.getElementById('selfie-modal-title').textContent = mode === 'in' ? 'Time In — Live Selfie' : 'Time Out — Live Selfie';
        document.getElementById('confirm-selfie-label').textContent = mode === 'in' ? 'Confirm Time In' : 'Confirm Time Out';
        document.getElementById('overlay-emp-label').textContent = `${fullName} (${emp.id})`;
        modal.classList.remove('hidden');
        if (window.lucide) lucide.createIcons({ target: modal });
        startCamera();
    }

    function closeSelfieModal() {
        stopCamera();
        modal.classList.add('hidden');
    }

    function stampAndShowPreview(sourceEl, srcW, srcH, mirror) {
        const maxW = 480;
        const scale = Math.min(1, maxW / (srcW || 480));
        const w = Math.round((srcW || 480) * scale);
        const h = Math.round((srcH || 360) * scale);
        canvas.width = w;
        canvas.height = h;
        const ctx = canvas.getContext('2d');
        ctx.save();
        if (mirror) {
            ctx.translate(w, 0);
            ctx.scale(-1, 1);
        }
        ctx.drawImage(sourceEl, 0, 0, w, h);
        ctx.restore();

        // Stamp date/time proof bar onto the captured image
        const now = new Date();
        const stamp = `${fullName} (${emp.id}) • ${S.formatDate(S.todayStr(now))} ${now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}`;
        ctx.fillStyle = 'rgba(23, 43, 77, 0.78)';
        ctx.fillRect(0, h - 30, w, 30);
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '600 12px Inter, sans-serif';
        ctx.fillText(stamp, 10, h - 11);

        capturedDataUrl = canvas.toDataURL('image/jpeg', 0.72);
        stopCamera();
        video.classList.add('hidden');
        statusBox.classList.add('hidden');
        liveOverlay.classList.add('hidden');
        fallbackBox.classList.add('hidden');
        preview.src = capturedDataUrl;
        preview.classList.remove('hidden');
        captureControls.classList.add('hidden');
        confirmControls.classList.remove('hidden');
    }

    snapBtn.addEventListener('click', () => {
        if (!video.videoWidth) return;
        stampAndShowPreview(video, video.videoWidth, video.videoHeight, true);
    });

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = () => {
            const img = new Image();
            img.onload = () => stampAndShowPreview(img, img.width, img.height, false);
            img.src = reader.result;
        };
        reader.readAsDataURL(file);
        fileInput.value = '';
    });

    document.getElementById('btn-retake-selfie').addEventListener('click', startCamera);
    document.getElementById('btn-close-selfie').addEventListener('click', closeSelfieModal);
    document.getElementById('btn-cancel-selfie').addEventListener('click', closeSelfieModal);

    document.getElementById('btn-confirm-selfie').addEventListener('click', () => {
        if (!capturedDataUrl) return;
        const now = new Date();
        const todayIso = S.todayStr(now);
        const timeHHMM = `${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}`;
        const records = S.getAttendance();
        let idx = records.findIndex(r => r.empId === emp.id && r.date === todayIso);

        if (activeMode === 'in') {
            const isLate = now.getHours() > 8 || (now.getHours() === 8 && now.getMinutes() > 15);
            const status = isLate ? 'Late' : 'Present';
            if (idx > -1) {
                records[idx].timeIn = timeHHMM;
                records[idx].status = status;
                records[idx].timeInPhoto = capturedDataUrl;
            } else {
                records.unshift({
                    id: S.generateId('ATT', records, 'id'),
                    date: todayIso,
                    empId: emp.id,
                    empName: fullName,
                    department: emp.department,
                    timeIn: timeHHMM,
                    timeOut: '',
                    hours: 0,
                    status,
                    timeInPhoto: capturedDataUrl,
                });
            }
            S.saveAttendance(records);
            S.pushHrNotification({
                icon: 'camera',
                color: 'text-emerald-500',
                title: `${fullName} timed in`,
                body: `Clocked in at ${S.formatTime(timeHHMM)} with selfie proof (${status}).`,
            });
            S.showToast(`Timed in at ${S.formatTime(timeHHMM)} with selfie proof!`, 'success');
        } else {
            if (idx > -1) {
                records[idx].timeOut = timeHHMM;
                records[idx].timeOutPhoto = capturedDataUrl;
                if (records[idx].timeIn) {
                    const [h1, m1] = records[idx].timeIn.split(':').map(Number);
                    const [h2, m2] = timeHHMM.split(':').map(Number);
                    const diffHrs = Math.max(0, ((h2 * 60 + m2) - (h1 * 60 + m1)) / 60);
                    records[idx].hours = Math.round(diffHrs * 100) / 100;
                }
                S.saveAttendance(records);
                S.pushHrNotification({
                    icon: 'log-out',
                    color: 'text-blue-500',
                    title: `${fullName} timed out`,
                    body: `Clocked out at ${S.formatTime(timeHHMM)} (${records[idx].hours || 0} hrs) with selfie proof.`,
                });
                S.showToast(`Timed out at ${S.formatTime(timeHHMM)} with selfie proof!`, 'success');
            }
        }

        closeSelfieModal();
        renderAll();
    });

    document.getElementById('btn-open-timein').addEventListener('click', () => openSelfieModal('in'));
    document.getElementById('btn-open-timeout').addEventListener('click', () => openSelfieModal('out'));
    document.getElementById('my-att-filter').addEventListener('change', renderAll);

    window.openProofViewer = function (title, meta, imgSrc) {
        document.getElementById('proof-viewer-title').textContent = title;
        document.getElementById('proof-viewer-meta').textContent = meta;
        document.getElementById('proof-viewer-img').src = imgSrc;
        document.getElementById('proof-viewer-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    renderAll();
});
</script>
@endpush
