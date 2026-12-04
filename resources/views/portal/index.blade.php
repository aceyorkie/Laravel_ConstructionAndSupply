<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Centralized System Portal — Construction &amp; Supply</title>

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
    <header class="bg-white/95 backdrop-blur-sm border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[72px] flex items-center justify-between gap-4">

            <a href="{{ route('portal.index') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.svg') }}"
                     alt="Company Logo"
                     class="w-10 h-10 rounded-xl shadow-xs">

                <div>
                    <p class="text-base sm:text-lg font-bold text-[#172B4D] tracking-tight leading-tight">
                        Construction &amp; Supply
                    </p>
                    <p class="text-xs text-[#718096]">
                        Business Management System
                    </p>
                </div>
            </a>

            <div class="flex items-center gap-3">
                <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-full bg-slate-100 border border-slate-200/70 text-xs font-medium text-[#3B5B7A]">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    Portal Access Ready
                </div>

                <a href="#system-modules"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs sm:text-sm font-semibold shadow-xs transition">
                    <i data-lucide="log-in" class="w-4 h-4 text-[#F59E0B]"></i>
                    Select System
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN -->
    <main class="flex-1">

        <!-- HERO BANNER WITH IMAGE -->
        <section class="relative overflow-hidden bg-[#172B4D] border-b border-slate-200">
            <!-- Background Image -->
            <img src="{{ asset('images/portal-hero.jpg') }}"
                 alt="Construction & Supply Operations"
                 class="absolute inset-0 w-full h-full object-cover object-center">

            <!-- Clean Navy Readability Overlay -->
            <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(15, 30, 56, 0.93) 0%, rgba(23, 43, 77, 0.82) 52%, rgba(23, 43, 77, 0.40) 100%);"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
                <div class="max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900/60 border border-white/20 text-xs font-semibold text-white mb-5 shadow-xs">
                        <i data-lucide="layers" class="w-3.5 h-3.5 text-[#F59E0B]"></i>
                        Centralized Business Platform
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight leading-[1.12] drop-shadow-sm">
                        Welcome to Construction &amp; Supply
                    </h1>

                    <p class="mt-4 text-sm sm:text-base text-slate-100 leading-relaxed max-w-xl">
                        One centralized platform for managing business operations, workforce, and financial activities. Access the tools you need through one integrated management system.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="#system-modules"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-bold text-sm shadow-sm transition">
                            Select a System to Continue
                            <i data-lucide="arrow-down" class="w-4 h-4"></i>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- MODULE SELECTION -->
        <section id="system-modules"
                 class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">

            <div class="mb-8">
                <p class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A]">
                    System Modules
                </p>
                <h2 class="text-2xl font-bold text-[#172B4D] mt-1 tracking-tight">
                    Select a System to Continue
                </h2>
                <p class="text-sm text-[#718096] mt-1.5">
                    Choose the appropriate workspace based on your role and responsibilities.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <!-- OPERATIONS MANAGEMENT -->
                <div class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-[#172B4D] transition-colors">
                            <i data-lucide="boxes" class="w-6 h-6 text-[#245B91] group-hover:text-[#F59E0B] transition-colors"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold tracking-wide">
                            ACTIVE
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-[#172B4D]">
                        Operations Management
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2 flex-1">
                        Manage daily business operations, inventory, sales orders, purchasing, and purchase orders.
                    </p>

                    <a href="{{ route('portal.login', ['module' => 'operations']) }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-2.5 text-xs font-bold transition">
                        Access Operations
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

                <!-- HR / ADMIN -->
                <div class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center group-hover:bg-[#172B4D] transition-colors">
                            <i data-lucide="users" class="w-6 h-6 text-[#245B91] group-hover:text-[#F59E0B] transition-colors"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold tracking-wide">
                            ACTIVE
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-[#172B4D]">
                        HR / Admin
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2 flex-1">
                        Manage employees, attendance, schedules, leave requests, departments, and workforce records.
                    </p>

                    <a href="{{ route('portal.login', ['module' => 'staffing']) }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-2.5 text-xs font-bold transition">
                        Access HR Dashboard
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

                <!-- STAFF PORTAL -->
                <div class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center group-hover:bg-[#172B4D] transition-colors">
                            <i data-lucide="user-round" class="w-6 h-6 text-emerald-700 group-hover:text-[#F59E0B] transition-colors"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold tracking-wide">
                            ACTIVE
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-[#172B4D]">
                        Staff Portal
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2 flex-1">
                        Access personal attendance with live selfie time-in, work schedules, leave applications, and payslips.
                    </p>

                    <a href="{{ route('staff.login') }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-2.5 text-xs font-bold transition">
                        Access Staff Portal
                        <i data-lucide="arrow-right" class="w-4 h-4 text-[#F59E0B]"></i>
                    </a>
                </div>

                <!-- FINANCE MANAGEMENT -->
                <div class="group bg-white border border-slate-200 rounded-2xl p-6 shadow-xs hover:shadow-md hover:border-[#3B5B7A]/40 transition flex flex-col">
                    <div class="flex items-center justify-between mb-5">
                        <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center group-hover:bg-[#172B4D] transition-colors">
                            <i data-lucide="wallet" class="w-6 h-6 text-purple-700 group-hover:text-[#F59E0B] transition-colors"></i>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-bold tracking-wide">
                            ACTIVE
                        </span>
                    </div>

                    <h3 class="text-base font-bold text-[#172B4D]">
                        Finance Management
                    </h3>

                    <p class="text-xs text-[#718096] leading-relaxed mt-2 flex-1">
                        Monitor company finances, expenses, income, payables, receivables, attendance verification, and payroll.
                    </p>

                    <a href="{{ route('portal.login', ['module' => 'finance']) }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-[#172B4D] hover:bg-[#0F1E38] text-white rounded-xl py-2.5 text-xs font-bold transition">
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
            <span>&copy; {{ date('Y') }} Construction &amp; Supply</span>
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
