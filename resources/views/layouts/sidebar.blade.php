@php
    $navItems = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
            'icon' => 'layout-dashboard',
        ],
        [
            'label' => 'Inventory',
            'route' => 'inventory.index',
            'active' => request()->routeIs('inventory.*'),
            'icon' => 'boxes',
        ],
        [
            'label' => 'Sales Orders',
            'route' => 'sales.index',
            'active' => request()->routeIs('sales.*'),
            'icon' => 'shopping-cart',
        ],
        [
            'label' => 'Purchasing',
            'route' => 'purchasing.index',
            'active' => request()->routeIs('purchasing.*'),
            'icon' => 'clipboard-list',
        ],
        [
            'label' => 'Purchase Orders (P.O.)',
            'route' => 'purchase-orders.index',
            'active' => request()->routeIs('purchase-orders.*'),
            'icon' => 'file-text',
        ],
        [
            'label' => 'Reports',
            'route' => 'reports.index',
            'active' => request()->routeIs('reports.*'),
            'icon' => 'bar-chart-3',
        ],
    ];
@endphp

<aside id="app-sidebar"
       class="app-sidebar no-print fixed lg:static inset-y-0 left-0 z-50 -translate-x-full lg:translate-x-0 bg-[#172B4D] text-white flex flex-col shrink-0 transition-transform duration-200 ease-in-out shadow-xl lg:shadow-none">

    <!-- Brand / Logo -->
    <div class="sidebar-brand h-16 px-5 flex items-center justify-between border-b border-white/10 shrink-0">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 min-w-0">
            <img src="{{ asset('images/logo.svg') }}" alt="BuildCore Logo" class="w-9 h-9 rounded-lg shrink-0 shadow-sm">
            <div class="sidebar-brand-text min-w-0">
                <p class="text-sm font-bold tracking-tight text-white truncate">BuildCore</p>
                <p class="text-[11px] text-[#F59E0B] truncate font-semibold">Operations Management</p>
            </div>
        </a>
        <button type="button" id="mobile-sidebar-close" class="lg:hidden p-1.5 rounded-lg text-slate-300 hover:text-white hover:bg-white/10" aria-label="Close sidebar">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 overflow-y-auto custom-scrollbar px-3 py-5 space-y-1">
        <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
            Operations
        </p>

        @foreach ($navItems as $item)
            <a href="{{ route($item['route']) }}"
               title="{{ $item['label'] }}"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ $item['active'] ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5 shrink-0 {{ $item['active'] ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">{{ $item['label'] }}</span>
            </a>
        @endforeach

        <div class="pt-4 mt-4 border-t border-white/10">
            <p class="sidebar-section-label px-3 pb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                System
            </p>
            <a href="{{ route('settings.index') }}"
               title="Settings"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors {{ request()->routeIs('settings.*') ? 'bg-[#3B5B7A] text-white shadow-sm ring-1 ring-white/10' : 'text-slate-200 hover:bg-white/10 hover:text-white' }}">
                <i data-lucide="settings" class="w-5 h-5 shrink-0 {{ request()->routeIs('settings.*') ? 'text-[#F59E0B]' : 'text-slate-300 group-hover:text-white' }}"></i>
                <span class="sidebar-label truncate">Settings</span>
            </a>
            <a href="{{ route('portal.index') }}"
               title="Main System Portal"
               class="sidebar-nav-link group flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                <i data-lucide="layout-grid" class="w-5 h-5 shrink-0 text-slate-300 group-hover:text-[#F59E0B]"></i>
                <span class="sidebar-label truncate">Main Portal</span>
            </a>
        </div>
    </nav>

    <!-- Bottom User Profile -->
    <div class="p-3 border-t border-white/10 shrink-0">
        <div class="sidebar-user-box flex items-center gap-3 px-2.5 py-2 rounded-xl bg-white/5">
            <div class="w-9 h-9 rounded-full bg-[#F59E0B] text-[#172B4D] font-bold text-xs flex items-center justify-center shrink-0">
                JD
            </div>
            <div class="sidebar-user-meta min-w-0 flex-1">
                <p class="text-xs font-semibold text-white truncate">Juan Dela Cruz</p>
                <p class="text-[11px] text-slate-300 truncate">Operations Manager</p>
            </div>
        </div>
    </div>
</aside>
