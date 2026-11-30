
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sign In — Construction & Supply</title>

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

    @php
        $moduleKey = $selectedModule['key'] ?? 'operations';

        $moduleDetails = [
            'operations' => [
                'name' => 'Operations Management',
                'phase' => 'Phase 01',
                'icon' => 'boxes',
                'role' => 'Operations Personnel',
                'description' => 'Access inventory, sales orders, purchasing, and operational reports.',
                'email' => 'operations@buildcoresupply.ph',
                'password' => 'demo1234',
                'color' => 'blue',
                'redirect' => route('dashboard'),
            ],

            'staffing' => [
                'name' => 'HR / Admin Dashboard',
                'phase' => 'Phase 02',
                'icon' => 'users',
                'role' => 'HR Administrator',
                'description' => 'Manage employees, attendance, schedules, and workforce records.',
                'email' => 'hr@buildcoresupply.ph',
                'password' => 'demo1234',
                'color' => 'blue',
                'redirect' => route('staffing.dashboard'),
            ],

            'staff' => [
                'name' => 'Staff Portal',
                'phase' => 'Phase 02',
                'icon' => 'user-round',
                'role' => 'Employee Access',
                'description' => 'View your attendance, work schedule, leave applications, and employee information.',
                'email' => 'juan@buildcoresupply.ph',
                'password' => 'demo1234',
                'color' => 'green',
                'redirect' => route('staff.attendance'),
            ],

            'finance' => [
                'name' => 'Finance Management',
                'phase' => 'Phase 03',
                'icon' => 'wallet',
                'role' => 'Finance Personnel',
                'description' => 'Access company financial management, invoicing, receivables, payables, and reports.',
                'email' => 'finance@buildcoresupply.ph',
                'password' => 'demo1234',
                'color' => 'purple',
                'redirect' => route('finance.dashboard'),
            ],
        ];

        $selectedModule = $moduleDetails[$moduleKey] ?? $moduleDetails['operations'];
    @endphp

    <!-- HEADER -->
    <header class="w-full px-4 sm:px-8 py-4">
        <div class="max-w-6xl mx-auto flex items-center justify-between">

            <a href="{{ route('portal.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#3B5B7A] hover:text-[#172B4D] transition">

                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Back to Main Portal
            </a>

            <span class="text-xs text-[#718096] font-medium hidden sm:block">
                Centralized Access Portal
            </span>

        </div>
    </header>


    <!-- LOGIN CONTENT -->
    <main class="flex-1 flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <!-- BRAND HEADER -->
                <div class="bg-[#172B4D] px-6 sm:px-8 py-7 text-white">

                    <div class="flex items-center gap-3.5 mb-6">

                        <img src="{{ asset('images/logo.svg') }}"
                             alt="Construction & Supply"
                             class="w-12 h-12 rounded-xl bg-white/10">

                        <div>
                            <p class="text-base font-bold tracking-tight">
                                Construction & Supply
                            </p>

                            <p class="text-xs text-slate-300">
                                Business Management System
                            </p>
                        </div>

                    </div>

                    <!-- MODULE INDICATOR -->
                    <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-white/10 border border-white/15">

                        <div class="flex items-center gap-3 min-w-0">

                            <div class="w-10 h-10 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                                <i data-lucide="{{ $selectedModule['icon'] }}"
                                   class="w-5 h-5 text-[#F59E0B]"></i>
                            </div>

                            <div class="min-w-0">

                                <p class="text-[10px] uppercase tracking-wider font-semibold text-slate-300">
                                    {{ $selectedModule['phase'] }}
                                </p>

                                <p class="text-sm font-bold text-white truncate mt-1">
                                    {{ $selectedModule['name'] }}
                                </p>

                            </div>

                        </div>

                        <span class="text-[10px] font-bold bg-[#F59E0B] text-[#172B4D] px-2.5 py-1 rounded-full shrink-0">
                            ACCESS
                        </span>

                    </div>

                </div>


                <!-- FORM -->
                <div class="p-6 sm:p-8">

                    <div class="mb-6">

                        <p class="text-xs font-semibold text-[#3B5B7A] mb-2">
                            {{ $selectedModule['role'] }}
                        </p>

                        <h1 class="text-2xl font-bold text-[#172B4D] tracking-tight">
                            Welcome Back
                        </h1>

                        <p class="text-sm text-[#718096] mt-2 leading-relaxed">
                            {{ $selectedModule['description'] }}
                        </p>

                    </div>


                    <!-- ALERT -->
                    <div id="login-alert"
                         class="hidden mb-5 p-3.5 rounded-xl text-xs font-medium flex items-start gap-2"
                         role="alert">
                    </div>


                    <!-- LOGIN FORM -->
                    <form id="portal-login-form"
                          data-target-module="{{ $moduleKey }}"
                          data-target-name="{{ $selectedModule['name'] }}"
                          data-redirect-url="{{ $selectedModule['redirect'] ?? '' }}"
                          data-demo-email="{{ $selectedModule['email'] }}"
                          data-demo-password="{{ $selectedModule['password'] }}"
                          novalidate
                          class="space-y-4">

                        <input type="hidden" name="module" value="{{ $moduleKey }}">

                        <!-- EMAIL -->
                        <div>

                            <label for="login-identity"
                                   class="block text-xs font-semibold text-[#263238] mb-2">
                                Email Address / Username
                            </label>

                            <div class="relative">

                                <i data-lucide="user"
                                   class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">
                                </i>

                                <input type="text"
                                       id="login-identity"
                                       name="identity"
                                       autocomplete="username"
                                       required
                                       placeholder="Enter your email or username"
                                       class="w-full h-12 pl-10 pr-4 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15 transition">

                            </div>
                        </div>


                        <!-- PASSWORD -->
                        <div>

                            <label for="login-password"
                                   class="block text-xs font-semibold text-[#263238] mb-2">
                                Password
                            </label>

                            <div class="relative">

                                <i data-lucide="lock"
                                   class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2">
                                </i>

                                <input type="password"
                                       id="login-password"
                                       name="password"
                                       autocomplete="current-password"
                                       required
                                       placeholder="Enter your password"
                                       class="w-full h-12 pl-10 pr-12 text-sm border border-slate-200 rounded-xl bg-slate-50 focus:bg-white focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15 transition">

                                <button type="button"
                                        id="toggle-password-btn"
                                        aria-label="Show password"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 text-slate-400 hover:text-[#172B4D]">

                                    <i data-lucide="eye"
                                       id="toggle-password-icon"
                                       class="w-4 h-4">
                                    </i>

                                </button>

                            </div>
                        </div>


                        <!-- REMEMBER / FORGOT -->
                        <div class="flex items-center justify-between gap-2">

                            <label class="flex items-center gap-2 cursor-pointer">

                                <input type="checkbox"
                                       id="login-remember"
                                       class="w-4 h-4 rounded border-slate-300 text-[#172B4D]">

                                <span class="text-xs text-[#718096] font-medium">
                                    Remember Me
                                </span>

                            </label>

                            <button type="button"
                                    id="forgot-password-btn"
                                    class="text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">
                                Forgot Password?
                            </button>

                        </div>


                        <!-- SUBMIT -->
                        <button type="submit"
                                id="login-submit-btn"
                                class="w-full h-12 mt-2 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-bold text-sm transition flex items-center justify-center gap-2">

                            <span>Sign In</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>

                        </button>

                    </form>


                    <!-- DEMO CREDENTIALS -->
                    <div class="mt-6 pt-5 border-t border-slate-100">

                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4">

                            <div class="flex items-center gap-2 mb-3">

                                <i data-lucide="flask-conical"
                                   class="w-4 h-4 text-[#3B5B7A]">
                                </i>

                                <p class="text-xs font-bold text-[#172B4D]">
                                    Demo Account
                                </p>

                            </div>

                            <div class="space-y-1 text-xs text-[#718096]">

                                <p>
                                    Email:
                                    <span class="font-mono font-semibold text-[#263238]">
                                        {{ $selectedModule['email'] }}
                                    </span>
                                </p>

                                <p>
                                    Password:
                                    <span class="font-mono font-semibold text-[#263238]">
                                        {{ $selectedModule['password'] }}
                                    </span>
                                </p>

                            </div>

                            <button type="button"
                                    id="fill-demo-btn"
                                    class="mt-4 w-full py-2 rounded-lg bg-white border border-slate-200 hover:border-[#3B5B7A] text-xs font-semibold text-[#172B4D] transition">

                                Use Demo Account

                            </button>

                        </div>

                    </div>


                    <!-- BACK TO PORTAL -->
                    <div class="mt-6 text-center">

                        <a href="{{ route('portal.index') }}"
                           class="inline-flex items-center gap-2 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D]">

                            <i data-lucide="grid" class="w-4 h-4"></i>
                            Back to Main Portal

                        </a>

                    </div>

                </div>
            </div>


            <p class="text-center text-xs text-[#94A3B8] mt-5">
                &copy; {{ date('Y') }} Construction & Supply
                <br>
                Business Management System
            </p>

        </div>

    </main>


    <!-- FORGOT PASSWORD MODAL -->
    <div id="forgot-password-modal"
         class="hidden fixed inset-0 z-50 bg-slate-900/50 items-center justify-center p-4">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-sm p-6">

            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center mb-4">

                <i data-lucide="key-round" class="w-5 h-5 text-[#F59E0B]"></i>

            </div>

            <h2 class="text-lg font-bold text-[#172B4D]">
                Password Assistance
            </h2>

            <p class="text-sm text-[#718096] mt-2 leading-relaxed">
                This is currently a front-end demo login.
                Password recovery will be available when the
                centralized authentication backend is implemented.
            </p>

            <button type="button"
                    id="close-forgot-modal"
                    class="mt-6 w-full py-2.5 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-sm font-semibold">
                Got it
            </button>

        </div>

    </div>


    <!-- LOGIN SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            if (window.lucide) {
                window.lucide.createIcons();
            }

            const form = document.getElementById('portal-login-form');
            const identity = document.getElementById('login-identity');
            const password = document.getElementById('login-password');
            const alertBox = document.getElementById('login-alert');

            const submitBtn = document.getElementById('login-submit-btn');
            const fillDemoBtn = document.getElementById('fill-demo-btn');

            const togglePasswordBtn = document.getElementById('toggle-password-btn');
            const togglePasswordIcon = document.getElementById('toggle-password-icon');

            const forgotBtn = document.getElementById('forgot-password-btn');
            const forgotModal = document.getElementById('forgot-password-modal');
            const closeForgot = document.getElementById('close-forgot-modal');

            const module = form.dataset.targetModule;
            const moduleName = form.dataset.targetName;
            const redirectUrl = form.dataset.redirectUrl;

            const demoEmail = form.dataset.demoEmail;
            const demoPassword = form.dataset.demoPassword;

            function showAlert(message, type = 'error') {

                alertBox.classList.remove('hidden');

                alertBox.className =
                    'mb-5 p-3.5 rounded-xl text-xs font-medium flex items-start gap-2 ' +
                    (type === 'success'
                        ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                        : 'bg-red-50 text-red-700 border border-red-200');

                const icon = document.createElement('i');
                icon.setAttribute('data-lucide',
                    type === 'success' ? 'check-circle' : 'alert-circle');
                icon.className = 'w-4 h-4 shrink-0';

                const text = document.createElement('span');
                text.textContent = message;

                alertBox.replaceChildren(icon, text);

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            }

            // SHOW / HIDE PASSWORD
            togglePasswordBtn.addEventListener('click', function () {

                const isPassword = password.type === 'password';

                password.type = isPassword ? 'text' : 'password';

                togglePasswordIcon.setAttribute(
                    'data-lucide',
                    isPassword ? 'eye-off' : 'eye'
                );

                togglePasswordBtn.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );

                if (window.lucide) {
                    window.lucide.createIcons();
                }
            });


            // FILL DEMO ACCOUNT
            fillDemoBtn.addEventListener('click', function () {

                identity.value = demoEmail;
                password.value = demoPassword;

                showAlert('Demo credentials have been filled in.', 'success');
            });


            // FORGOT PASSWORD MODAL
            forgotBtn.addEventListener('click', function () {
                forgotModal.classList.remove('hidden');
                forgotModal.classList.add('flex');
            });

            closeForgot.addEventListener('click', function () {
                forgotModal.classList.add('hidden');
                forgotModal.classList.remove('flex');
            });

            forgotModal.addEventListener('click', function (e) {
                if (e.target === forgotModal) {
                    forgotModal.classList.add('hidden');
                    forgotModal.classList.remove('flex');
                }
            });


            // LOGIN SUBMISSION
            form.addEventListener('submit', function (e) {

                e.preventDefault();

                const username = identity.value.trim();
                const userPassword = password.value;

                if (!username || !userPassword) {
                    showAlert('Please enter your email/username and password.');
                    return;
                }

                if (userPassword.length < 4) {
                    showAlert('Password must contain at least 4 characters.');
                    return;
                }

                // Front-end demo validation
                if (
                    username.toLowerCase() !== demoEmail.toLowerCase() ||
                    userPassword !== demoPassword
                ) {
                    showAlert('Invalid demo credentials. Please use the provided demo account.');
                    return;
                }

                if (!redirectUrl) {
                    showAlert('The destination for this module has not been configured yet.');
                    return;
                }

                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <span>Signing In...</span>
                    <i data-lucide="loader-circle" class="w-4 h-4 animate-spin"></i>
                `;

                if (window.lucide) {
                    window.lucide.createIcons();
                }

                const session = {
                    authenticated: true,
                    username: username,
                    module: module,
                    moduleName: moduleName,
                    role: module === 'staff'
                        ? 'employee'
                        : module === 'staffing'
                            ? 'hr_admin'
                            : module === 'finance'
                                ? 'finance'
                                : 'operations',
                    loginTime: new Date().toISOString()
                };

                try {
                    localStorage.setItem(
                        'cs_portal_session_v1',
                        JSON.stringify(session)
                    );

                    localStorage.setItem(
                        'cs_portal_last_module',
                        module
                    );

                    window.location.href = redirectUrl;

                } catch (error) {

                    submitBtn.disabled = false;
                    submitBtn.innerHTML = `
                        <span>Sign In</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    `;

                    if (window.lucide) {
                        window.lucide.createIcons();
                    }

                    showAlert('Unable to create a demo session in this browser.');
                }

            });

        });
    </script>

</body>
</html>
