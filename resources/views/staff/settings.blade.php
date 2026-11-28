@extends('layouts.staff')

@section('title', 'Account Settings')
@section('page_title', 'Account Settings')
@section('breadcrumb', 'Account Settings')

@section('content')
<div class="max-w-2xl space-y-6">

    <div>
        <h2 class="text-xl font-bold text-[#172B4D]">Account Settings</h2>
        <p class="text-sm text-slate-500 mt-0.5">Manage your notification preferences, demo employee account, and password settings.</p>
    </div>

    <!-- Switch Demo Employee Account -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#172B4D]">Switch Demo Employee Account</h3>
                <p class="text-xs text-slate-500 mt-0.5">Preview the Staff Portal as any employee from the shared HR directory.</p>
            </div>
            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Demo Mode</span>
        </div>
        <div class="flex flex-col sm:flex-row gap-3">
            <select id="switch-emp-select" class="flex-1 h-10 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]"></select>
            <button type="button" id="switch-emp-btn" class="px-5 h-10 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition shrink-0">
                Switch Account
            </button>
        </div>
    </div>

    <!-- Notification Preferences -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm divide-y divide-slate-100">
        <div class="p-5 flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-slate-800">Leave Status Alerts</p>
                <p class="text-xs text-slate-500 mt-0.5">Receive notifications when HR approves or rejects your leave.</p>
            </div>
            <button onclick="togglePref(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#172B4D] transition-colors shrink-0">
                <span class="inline-block h-4 w-4 translate-x-6 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
        <div class="p-5 flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-slate-800">Schedule Change Reminders</p>
                <p class="text-xs text-slate-500 mt-0.5">Alert me when my assigned shift or rest day is updated.</p>
            </div>
            <button onclick="togglePref(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#172B4D] transition-colors shrink-0">
                <span class="inline-block h-4 w-4 translate-x-6 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
        <div class="p-5 flex items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-slate-800">Company Announcements</p>
                <p class="text-xs text-slate-500 mt-0.5">Receive HR and management memos in my notification bell.</p>
            </div>
            <button onclick="togglePref(this)" class="relative inline-flex h-6 w-11 items-center rounded-full bg-[#172B4D] transition-colors shrink-0">
                <span class="inline-block h-4 w-4 translate-x-6 transform rounded-full bg-white shadow-sm transition-transform"></span>
            </button>
        </div>
    </div>

    <!-- Change Password (UI Placeholder) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <h3 class="text-sm font-bold text-[#172B4D]">Change Password (UI Preview)</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Current Password</label>
                <input type="password" placeholder="••••••••" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">New Password</label>
                <input type="password" placeholder="••••••••" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Confirm New Password</label>
                <input type="password" placeholder="••••••••" class="w-full h-9 px-3 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:outline-none focus:border-[#3B5B7A]">
            </div>
        </div>
        <div class="flex justify-end">
            <button type="button" onclick="window.StaffingStore.showToast('Password updated (front-end demo only).', 'success')" class="px-5 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition">
                Update Password
            </button>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function togglePref(btn) {
    const knob = btn.querySelector('span');
    const isOn = btn.classList.contains('bg-[#172B4D]');
    if (isOn) {
        btn.classList.replace('bg-[#172B4D]', 'bg-slate-200');
        knob.classList.replace('translate-x-6', 'translate-x-1');
    } else {
        btn.classList.replace('bg-slate-200', 'bg-[#172B4D]');
        knob.classList.replace('translate-x-1', 'translate-x-6');
    }
    window.StaffingStore.showToast('Preference saved (demo only).', 'info');
}

document.addEventListener('DOMContentLoaded', () => {
    const S = window.StaffingStore;
    const current = S.getCurrentEmployee();
    const sel = document.getElementById('switch-emp-select');
    sel.innerHTML = S.getEmployees().map(e =>
        `<option value="${e.id}" ${current && e.id === current.id ? 'selected' : ''}>${e.id} — ${e.firstName} ${e.lastName} (${e.department})</option>`
    ).join('');

    document.getElementById('switch-emp-btn').addEventListener('click', () => {
        S.setCurrentStaffSession(sel.value);
        S.showToast('Switched demo employee account.', 'success');
        setTimeout(() => window.location.reload(), 500);
    });
});
</script>
@endpush
