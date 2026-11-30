<aside id="app-sidebar"
       class="app-sidebar no-print fixed lg:static inset-y-0 left-0 z-50 -translate-x-full lg:translate-x-0 bg-[#172B4D] text-white flex flex-col shrink-0 transition-transform duration-200 ease-in-out shadow-xl lg:shadow-none">

    <!-- Brand / Logo -->
    <div class="sidebar-brand h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('staff.attendance') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo.svg') }}" alt="BuildCore Logo" class="w-9 h-9 rounded-lg shrink-0 shadow-sm">
            <div class="sidebar-brand-text min-w-0">
                <p class="text-sm font-bold tracking-tight text-white truncate">BuildCore</p>
                <p class="text-[11px] text-[#F59E0B] truncate font-semibold">Staff Portal</p>
            </div>
        </a>
        <button type="button" id="mobile-sidebar-close" class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10" aria-label="Close sidebar">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto custom-scrollbar px-3 py-5 space-y-0.5">

        <!-- MY WORKSPACE -->
        <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">My Workspace</p>
        <a href="{{ route('staff.attendance') }}" title="My Attendance"
           class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('staff.attendance') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="clock" class="w-5 h-5 shrink-0 {{ request()->routeIs('staff.attendance') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
            <span class="sidebar-label truncate">My Attendance</span>
        </a>
        <a href="{{ route('staff.schedule') }}" title="My Schedule"
           class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('staff.schedule') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="calendar-days" class="w-5 h-5 shrink-0 {{ request()->routeIs('staff.schedule') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
            <span class="sidebar-label truncate">My Schedule</span>
        </a>
        <a href="{{ route('staff.leave') }}" title="My Leave"
           class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('staff.leave') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="file-check" class="w-5 h-5 shrink-0 {{ request()->routeIs('staff.leave') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
            <span class="sidebar-label truncate">My Leave</span>
        </a>
        <a href="{{ route('staff.payslips') }}" title="My Payslips"
           class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('staff.payslips') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="receipt" class="w-5 h-5 shrink-0 {{ request()->routeIs('staff.payslips') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
            <span class="sidebar-label truncate">My Payslips</span>
        </a>

        <!-- OTHER -->
        <div class="pt-4 mt-2 border-t border-white/10">
            <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Other</p>
            <a href="{{ route('staff.settings') }}" title="Account Settings"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('staff.settings') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="settings" class="w-5 h-5 shrink-0 {{ request()->routeIs('staff.settings') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Account Settings</span>
            </a>
            <a href="{{ route('portal.index') }}" title="Back to Main Portal"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                <i data-lucide="layout-grid" class="w-5 h-5 shrink-0 text-slate-300 group-hover:text-[#F59E0B]"></i>
                <span class="sidebar-label truncate">Back to Main Portal</span>
            </a>
            <a href="{{ route('staff.login') }}" data-staff-logout title="Logout"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-200 hover:bg-red-500/20 hover:text-red-200 transition-colors">
                <i data-lucide="log-out" class="w-5 h-5 shrink-0 text-slate-300 group-hover:text-red-300"></i>
                <span class="sidebar-label truncate">Logout</span>
            </a>
        </div>
    </nav>

    <!-- Bottom Logged-In Employee Profile -->
    <div class="p-3 border-t border-white/10 shrink-0">
        <div class="sidebar-user-box flex items-center gap-3 px-2.5 py-2 rounded-xl bg-white/5">
            <div data-staff-initials class="w-9 h-9 rounded-full bg-[#F59E0B] text-[#172B4D] font-bold text-xs flex items-center justify-center shrink-0">
                CR
            </div>
            <div class="sidebar-user-meta min-w-0 flex-1">
                <p data-staff-name class="text-xs font-semibold text-white truncate">Employee</p>
                <p data-staff-position class="text-[11px] text-slate-300 truncate">Staff Member</p>
            </div>
        </div>
    </div>
</aside>
