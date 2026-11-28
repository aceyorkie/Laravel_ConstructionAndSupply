<header class="app-navbar no-print sticky top-0 z-30 bg-white/95 backdrop-blur-sm border-b border-slate-200/90 px-4 sm:px-6 lg:px-8 h-[68px] flex items-center justify-between gap-4">
    <!-- Left: Sidebar Toggle + Breadcrumb & Page Title -->
    <div class="flex items-center gap-3.5 min-w-0">
        <!-- Mobile Menu Toggle -->
        <button type="button" id="mobile-menu-btn"
                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200 bg-white text-slate-600 hover:text-[#172B4D] hover:bg-slate-50 transition shrink-0"
                aria-label="Open menu">
            <i data-lucide="menu" class="w-4 h-4"></i>
        </button>

        <!-- Desktop Collapse Toggle -->
        <button type="button" id="sidebar-collapse-btn"
                class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-xl border border-slate-200/80 bg-slate-50/80 text-slate-500 hover:text-[#172B4D] hover:bg-slate-100 hover:border-slate-300 transition shrink-0"
                title="Toggle Sidebar" aria-label="Toggle Sidebar">
            <i data-lucide="panel-left" class="w-4 h-4"></i>
        </button>

        <div class="hidden sm:block h-7 w-px bg-slate-200/80 shrink-0"></div>

        <!-- Breadcrumb + Page Title -->
        <div class="min-w-0 flex flex-col justify-center">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-[11px] font-medium text-slate-400 leading-none mb-1.5">
                <a href="{{ route('dashboard') }}" class="hover:text-[#172B4D] transition-colors">BuildCore</a>
                @hasSection('breadcrumb')
                    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300 shrink-0"></i>
                    <span class="inline-flex items-center gap-1.5 truncate text-slate-500">@yield('breadcrumb')</span>
                @endif
            </nav>
            <h1 class="text-[17px] sm:text-lg font-bold tracking-tight text-[#172B4D] truncate leading-none">
                @yield('page_title', 'Dashboard')
            </h1>
        </div>
    </div>

    <!-- Right: Search, Date, Notifications, User Profile -->
    <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
        <!-- Global Search Field -->
        <div class="hidden md:flex items-center relative w-64 lg:w-72">
            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none"></i>
            <input type="text"
                   id="global-search-input"
                   placeholder="Search products, orders..."
                   class="w-full h-9 pl-9 pr-12 text-[13px] bg-slate-100/75 border border-slate-200/90 rounded-xl text-slate-700 placeholder:text-slate-400 focus:outline-none focus:bg-white focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15 transition">
            <kbd class="hidden lg:inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-white border border-slate-200 rounded-md absolute right-2.5 pointer-events-none shadow-2xs">/</kbd>
        </div>

        <!-- Date Display (Clean subtle metadata, not competing with inputs) -->
        <div class="hidden xl:flex items-center gap-2 px-3 h-9 rounded-xl bg-slate-50/90 text-xs font-medium text-slate-600">
            <i data-lucide="calendar" class="w-3.5 h-3.5 text-[#3B5B7A]"></i>
            <span id="navbar-date-display" class="tabular-nums">--/--/----</span>
        </div>

        <div class="hidden sm:block h-6 w-px bg-slate-200/80 mx-0.5"></div>

        <!-- Notification Dropdown -->
        <div class="relative">
            <button type="button" id="notif-btn"
                    class="relative inline-flex items-center justify-center w-9 h-9 rounded-xl border border-transparent text-slate-600 hover:bg-slate-100 hover:text-[#172B4D] transition"
                    aria-label="Notifications" title="Notifications">
                <i data-lucide="bell" class="w-[18px] h-[18px]"></i>
                <span id="notif-unread-badge"
                      class="hidden absolute top-1 right-1 min-w-[16px] h-[16px] px-1 rounded-full bg-[#F59E0B] text-[#172B4D] text-[10px] font-bold leading-none flex items-center justify-center ring-2 ring-white">0</span>
            </button>

            <div id="notif-dropdown" class="hidden absolute right-0 mt-2.5 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between bg-slate-50/70">
                    <span class="text-xs font-bold text-[#172B4D] uppercase tracking-wider">Notifications</span>
                    <button type="button" id="mark-all-read-btn" class="text-xs font-medium text-[#3B5B7A] hover:underline">Mark all read</button>
                </div>
                <div id="notif-list" class="max-h-80 overflow-y-auto custom-scrollbar"></div>
            </div>
        </div>

        <!-- User Avatar Dropdown -->
        <div class="relative">
            <button type="button" id="user-menu-btn"
                    class="flex items-center gap-2.5 pl-1.5 pr-2.5 h-10 rounded-xl hover:bg-slate-100/90 border border-transparent hover:border-slate-200/70 transition">
                <div class="w-8 h-8 rounded-full bg-[#172B4D] text-white text-xs font-bold flex items-center justify-center ring-2 ring-slate-100 shrink-0">
                    JD
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-[13px] font-semibold text-slate-800">Juan Dela Cruz</p>
                    <p class="text-[11px] text-slate-500">Operations Manager</p>
                </div>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 hidden sm:block ml-0.5"></i>
            </button>

            <div id="user-menu-dropdown" class="hidden absolute right-0 mt-2.5 w-56 bg-white rounded-xl shadow-xl border border-slate-200 py-1.5 z-50">
                <div class="px-4 py-2.5 border-b border-slate-100">
                    <p class="text-xs font-semibold text-slate-800">Juan Dela Cruz</p>
                    <p class="text-[11px] text-slate-500">juan@buildcoresupply.ph</p>
                </div>
                <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    <i data-lucide="settings" class="w-4 h-4 text-slate-400"></i>
                    System Settings
                </a>
                <a href="{{ route('reports.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-slate-400"></i>
                    View Reports
                </a>
                <a href="{{ route('portal.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    <i data-lucide="layout-grid" class="w-4 h-4 text-slate-400"></i>
                    Main System Portal
                </a>
                <div class="my-1 border-t border-slate-100"></div>
                <button type="button" id="navbar-reset-demo" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-amber-700 hover:bg-amber-50 text-left">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 text-amber-600"></i>
                    Reset Demo Data
                </button>
                <a href="{{ route('portal.login', ['module' => 'operations']) }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-slate-600 hover:bg-slate-50">
                    <i data-lucide="log-out" class="w-4 h-4 text-slate-400"></i>
                    Sign Out to Portal
                </a>
            </div>
        </div>
    </div>
</header>
