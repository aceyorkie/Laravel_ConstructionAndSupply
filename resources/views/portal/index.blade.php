
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Centralized System Portal — Construction & Supply</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        };
    </script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#F5F7FA] text-[#263238] min-h-screen flex flex-col antialiased">

    <!-- HEADER -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">

            <a href="{{ route('portal.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}"
                     alt="Company Logo"
                     class="w-10 h-10 rounded-xl">

                <div>
                    <p class="text-lg font-bold text-[#172B4D] tracking-tight">
                        Construction & Supply
                    </p>
                    <p class="text-xs text-[#718096]">
                        Business Management System
                    </p>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-full bg-slate-100 text-xs font-medium text-[#3B5B7A]">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Portal Access Ready
                </div>

                <a href="#system-modules"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold transition">
                    <i data-lucide="log-in" class="w-4 h-4 text-[#F59E0B]"></i>
                    Select System
                </a>
            </div>
        </div>
    </header>

    <!-- HERO -->
    <main class="flex-1">

        <section class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

                <div class="max-w-3xl">

                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-xs font-semibold text-[#172B4D] mb-5">
                        <i data-lucide="layers" class="w-4 h-4 text-[#F59E0B]"></i>
                        Centralized Business Platform
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-[#172B4D] tracking-tight leading-tight">
                        Welcome to Construction & Supply
                    </h1>

                    <p class="mt-4 text-base sm:text-lg text-[#718096] leading-relaxed">
                        One centralized platform for managing business operations,
                        workforce, and financial activities. Access the tools you
                        need through one integrated management system.
                    </p>

                    <a href="#system-modules"
                       class="inline-flex items-center gap-2 mt-7 px-5 py-3 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-bold text-sm transition">
                        Select a System to Continue
                        <i data-lucide="arrow-down" class="w-4 h-4"></i>
                    </a>

                </div>
            </div>
        </section>

        <!-- MODULE SELECTION -->
        <section id="system-modules"
                 class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A]">
                    System Modules
                </p>

                <h2 class="text-2xl font-bold text-[#172B4D] mt-1">
                    Select a System to Continue
                </h2>

                <p class="text-sm text-[#718096] mt-2">
                    Choose the appropriate system based on your role and responsibilities.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <!-- PHASE 01: OPERATIONS -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">

                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-bold tracking-wider text-[#3B5B7A]">
                            PHASE 01
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                            ACTIVE
                        </span>
                    </div>

                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="boxes" class="w-6 h-6 text-[#245B91]"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#172B4D]">
                        Operations Management
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2">
                        Manage daily business operations, inventory, sales orders,
                        purchasing, and purchase orders.
                    </p>

                    <div class="mt-5 space-y-2 text-xs text-[#526173] flex-1">
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Inventory Management</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Sales Orders</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Purchasing</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Purchase Orders</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Reports</p>
                    </div>

                    <a href="{{ route('portal.login', ['module' => 'operations']) }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-3 text-xs font-bold transition">
                        Access Operations
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

                <!-- PHASE 02: HR ADMIN -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">

                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-bold tracking-wider text-[#3B5B7A]">
                            PHASE 02
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                            ACTIVE
                        </span>
                    </div>

                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="users" class="w-6 h-6 text-[#245B91]"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#172B4D]">
                        HR / Admin
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2">
                        Manage employees, attendance, schedules, leave requests,
                        departments, and workforce records.
                    </p>

                    <div class="mt-5 space-y-2 text-xs text-[#526173] flex-1">
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Employee Management</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Attendance Monitoring</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Schedule Management</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Leave Approval</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Workforce Reports</p>
                    </div>

                    <a href="{{ route('portal.login', ['module' => 'staffing']) }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-3 text-xs font-bold transition">
                        Access HR Dashboard
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

                <!-- PHASE 02: STAFF PORTAL -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">

                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-bold tracking-wider text-[#3B5B7A]">
                            PHASE 02
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                            ACTIVE
                        </span>
                    </div>

                    <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="user-round" class="w-6 h-6 text-emerald-700"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#172B4D]">
                        Staff Portal
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2">
                        Access personal attendance, work schedules, leave applications,
                        employee information, and company announcements.
                    </p>

                    <div class="mt-5 space-y-2 text-xs text-[#526173] flex-1">
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> My Attendance</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> My Schedule</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> My Leave</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> My Profile</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Announcements</p>
                    </div>

                    <a href="{{ route('staff.login') }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-3 text-xs font-bold transition">
                        Access Staff Portal
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

                <!-- PHASE 03: FINANCE -->
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">

                    <div class="flex items-center justify-between mb-5">
                        <span class="text-xs font-bold tracking-wider text-[#3B5B7A]">
                            PHASE 03
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold">
                            ACTIVE
                        </span>
                    </div>

                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center mb-4">
                        <i data-lucide="wallet" class="w-6 h-6 text-purple-700"></i>
                    </div>

                    <h3 class="text-lg font-bold text-[#172B4D]">
                        Finance Management
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2">
                        Monitor company finances, expenses, income, payables,
                        receivables, and financial performance.
                    </p>

                    <div class="mt-5 space-y-2 text-xs text-[#526173] flex-1">
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Income Management</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Expense Management</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Accounts Payable</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Accounts Receivable</p>
                        <p class="flex items-center gap-2"><i data-lucide="check" class="w-3.5 h-3.5 text-emerald-600"></i> Financial Reports</p>
                    </div>

                    <a href="{{ route('portal.login', ['module' => 'finance']) }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-3 text-xs font-bold transition">
                        Access Finance
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row sm:justify-between gap-2 text-xs text-[#718096]">
            <span>&copy; {{ date('Y') }} Construction & Supply</span>
            <span>Centralized Business Management System</span>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                window.lucide.createIcons();
            }
        });
    </script>

</body>
</html>
