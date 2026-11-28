@extends('layouts.staffing')

@section('title', 'HR Settings')
@section('page_title', 'HR Settings')
@section('breadcrumb', 'Settings')

@section('content')
<div class="max-w-2xl space-y-6">

    <div>
        <h2 class="text-xl font-bold text-[#172B4D]">HR Settings</h2>
        <p class="text-sm text-slate-500 mt-0.5">Configure staffing module preferences and HR system settings.</p>
    </div>

    <!-- Settings Placeholder Cards -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-100">
        <div class="p-5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center shrink-0"><i data-lucide="bell" class="w-5 h-5 text-blue-600"></i></div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Leave Request Notifications</p>
                    <p class="text-xs text-slate-500 mt-0.5">Notify HR when new leave applications are submitted.</p>
                </div>
            </div>
            <button onclick="toggleSetting(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#172B4D] transition-colors focus:outline-none" aria-label="toggle">
                <span class="inline-block h-4 w-4 translate-x-6 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
        <div class="p-5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center shrink-0"><i data-lucide="clock" class="w-5 h-5 text-amber-600"></i></div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Late Attendance Alerts</p>
                    <p class="text-xs text-slate-500 mt-0.5">Generate alerts when employees clock in after 8:15 AM.</p>
                </div>
            </div>
            <button onclick="toggleSetting(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#172B4D] transition-colors focus:outline-none" aria-label="toggle">
                <span class="inline-block h-4 w-4 translate-x-6 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
        <div class="p-5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0"><i data-lucide="shield-check" class="w-5 h-5 text-emerald-600"></i></div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Auto-Approve Regular Leaves</p>
                    <p class="text-xs text-slate-500 mt-0.5">Auto-approve vacation leave for regular employees under 3 days.</p>
                </div>
            </div>
            <button onclick="toggleSetting(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-slate-200 transition-colors focus:outline-none" aria-label="toggle">
                <span class="inline-block h-4 w-4 translate-x-1 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
        <div class="p-5 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0"><i data-lucide="calendar" class="w-5 h-5 text-purple-600"></i></div>
                <div>
                    <p class="text-sm font-semibold text-slate-800">Contract Expiry Reminders</p>
                    <p class="text-xs text-slate-500 mt-0.5">Remind HR 30 days before contractual employee contracts expire.</p>
                </div>
            </div>
            <button onclick="toggleSetting(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#172B4D] transition-colors focus:outline-none" aria-label="toggle">
                <span class="inline-block h-4 w-4 translate-x-6 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
    </div>

    <!-- Work Hours Configuration -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-bold text-[#172B4D] mb-4 flex items-center gap-2"><i data-lucide="settings-2" class="w-4 h-4 text-[#3B5B7A]"></i> Work Hour Configuration</h3>
        <div class="grid grid-cols-2 gap-4">
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Default Start Time</label><input type="time" value="08:00" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Default End Time</label><input type="time" value="17:00" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Late Threshold (minutes)</label><input type="number" value="15" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
            <div><label class="block text-xs font-semibold text-slate-600 mb-1.5">Required Work Hours/Day</label><input type="number" value="8" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B5B7A]/20 focus:border-[#3B5B7A]"></div>
        </div>
        <div class="mt-4 flex justify-end">
            <button onclick="window.StaffingStore.showToast('Settings saved (demo only).','success')" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-[#172B4D] hover:bg-[#0F1E38] transition">Save Settings</button>
        </div>
    </div>

    <!-- Phase Info Banner -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl px-5 py-4 flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-blue-600 shrink-0 mt-0.5"></i>
        <div>
            <p class="text-sm font-semibold text-blue-800 mb-1">Phase 2 – Front-End Demo</p>
            <p class="text-xs text-blue-700 leading-relaxed">This is a front-end only demonstration. All settings and configurations displayed here are UI placeholders. Backend integration, role-based access control, and actual system configuration will be implemented in the backend development phase.</p>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function toggleSetting(btn) {
    const knob = btn.querySelector('span');
    const isOn = btn.classList.contains('bg-[#172B4D]');
    if (isOn) {
        btn.classList.replace('bg-[#172B4D]', 'bg-slate-200');
        knob.classList.replace('translate-x-6', 'translate-x-1');
    } else {
        btn.classList.replace('bg-slate-200', 'bg-[#172B4D]');
        knob.classList.replace('translate-x-1', 'translate-x-6');
    }
    window.StaffingStore.showToast('Setting updated (demo only).', 'info');
}
document.addEventListener('DOMContentLoaded', () => { if(window.lucide) lucide.createIcons(); });
</script>
@endpush
