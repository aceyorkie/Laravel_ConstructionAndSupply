<aside id="app-sidebar"
       class="app-sidebar no-print fixed lg:static inset-y-0 left-0 z-50 -translate-x-full lg:translate-x-0 bg-[#172B4D] text-white flex flex-col shrink-0 transition-transform duration-200 ease-in-out shadow-xl lg:shadow-none">

    <!-- Brand / Logo -->
    <div class="sidebar-brand h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('finance.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo.svg') }}" alt="BuildCore Logo" class="w-9 h-9 rounded-lg shrink-0 shadow-sm">
            <div class="sidebar-brand-text min-w-0">
                <p class="text-sm font-bold tracking-tight text-white truncate">BuildCore</p>
                <p class="text-[11px] text-[#F59E0B] truncate font-semibold">Finance Management</p>
            </div>
        </a>
        <button type="button" id="mobile-sidebar-close" class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10" aria-label="Close sidebar">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto custom-scrollbar px-3 py-5 space-y-0.5">

        <!-- MAIN -->
        <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Main</p>
        <a href="{{ route('finance.dashboard') }}" title="Dashboard"
           class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.dashboard') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.dashboard') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
            <span class="sidebar-label truncate">Dashboard</span>
        </a>
        <a href="{{ route('finance.transactions') }}" title="Transactions"
           class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.transactions*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
            <i data-lucide="arrow-left-right" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.transactions*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
            <span class="sidebar-label truncate">Transactions</span>
        </a>

        <!-- FINANCIAL MANAGEMENT -->
        <div class="pt-4 mt-2">
            <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Financial Management</p>
            <a href="{{ route('finance.receivables') }}" title="Accounts Receivable"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.receivables*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="hand-coins" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.receivables*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Accounts Receivable</span>
            </a>
            <a href="{{ route('finance.payables') }}" title="Accounts Payable"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.payables*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="credit-card" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.payables*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Accounts Payable</span>
            </a>
            <a href="{{ route('finance.invoices') }}" title="Invoices"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.invoices*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="file-text" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.invoices*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Invoices</span>
            </a>
            <a href="{{ route('finance.expenses') }}" title="Expenses"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.expenses*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="receipt" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.expenses*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Expenses</span>
            </a>
            <a href="{{ route('finance.budget') }}" title="Budget Management"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.budget*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="piggy-bank" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.budget*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Budget Management</span>
            </a>
            <a href="{{ route('finance.attendance') }}" title="Attendance Monitoring"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.attendance*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="scan-face" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.attendance*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Attendance Monitoring</span>
            </a>
            <a href="{{ route('finance.payroll') }}" title="Payroll Management"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.payroll*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="banknote" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.payroll*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Payroll Management</span>
            </a>
        </div>

        <!-- REPORTS -->
        <div class="pt-4 mt-2">
            <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Reports</p>
            <a href="{{ route('finance.reports') }}" title="Financial Reports"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.reports*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.reports*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Financial Reports</span>
            </a>
        </div>

        <!-- SYSTEM -->
        <div class="pt-4 mt-2 border-t border-white/10">
            <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">System</p>
            <a href="{{ route('finance.settings') }}" title="Finance Settings"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('finance.settings*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="settings" class="w-5 h-5 shrink-0 {{ request()->routeIs('finance.settings*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Finance Settings</span>
            </a>
            <a href="{{ route('portal.index') }}" data-finance-logout title="Logout"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-200 hover:bg-red-500/20 hover:text-red-200 transition-colors">
                <i data-lucide="log-out" class="w-5 h-5 shrink-0 text-slate-300 group-hover:text-red-300"></i>
                <span class="sidebar-label truncate">Logout</span>
            </a>
        </div>
    </nav>

    <!-- Bottom User Profile -->
    <div class="p-3 border-t border-white/10 shrink-0">
        <div class="sidebar-user-box flex items-center gap-3 px-2.5 py-2 rounded-xl bg-white/5">
            <div class="w-9 h-9 rounded-full bg-[#F59E0B] text-[#172B4D] font-bold text-xs flex items-center justify-center shrink-0">
                LC
            </div>
            <div class="sidebar-user-meta min-w-0 flex-1">
                <p class="text-xs font-semibold text-white truncate">Lorna Cruz</p>
                <p class="text-[11px] text-slate-300 truncate">Finance Officer</p>
            </div>
        </div>
    </div>
</aside>
