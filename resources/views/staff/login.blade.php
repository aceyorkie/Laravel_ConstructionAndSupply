<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Staff Portal Login — Construction &amp; Supply</title>

    <!-- Inter Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] }
                }
            }
        };
    </script>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#F5F7FA] text-[#263238] min-h-screen flex flex-col antialiased">

    <!-- Top Navigation Bar -->
    <header class="w-full px-4 sm:px-8 py-4 flex items-center justify-between max-w-6xl mx-auto">
        <a href="{{ route('portal.index') }}"
           class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#3B5B7A] hover:text-[#172B4D] transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Back to Main Portal</span>
        </a>
        <a href="{{ route('portal.login', ['module' => 'staffing']) }}"
           class="text-xs font-semibold text-[#718096] hover:text-[#172B4D] transition">
            Looking for HR / Admin Login?
        </a>
    </header>

    <!-- Centered Staff Login Card -->
    <main class="flex-1 flex items-center justify-center px-4 py-6 sm:py-10">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

                <!-- Distinct Employee Self-Service Banner -->
                <div class="bg-gradient-to-br from-[#3B5B7A] to-[#172B4D] px-6 sm:px-8 py-6 text-white">
                    <div class="flex items-center gap-3.5 mb-5">
                        <img src="{{ asset('images/logo.svg') }}" alt="Construction & Supply Logo" class="w-11 h-11 rounded-xl shrink-0 bg-white/10">
                        <div class="min-w-0">
                            <p class="text-base font-bold tracking-tight text-white truncate">Construction &amp; Supply</p>
                            <p class="text-xs text-slate-200 truncate">Staff Portal &bull; Employee Self-Service</p>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 rounded-xl bg-white/10 border border-white/15">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <i data-lucide="user-round" class="w-4 h-4 text-[#F59E0B] shrink-0"></i>
                            <div class="min-w-0">
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-200 leading-none">Employee Access Only</p>
                                <p class="text-xs sm:text-sm font-bold text-white truncate mt-1">
                                    Phase 02 &mdash; Staff Portal
                                </p>
                            </div>
                        </div>
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#F59E0B] text-[#172B4D] shrink-0">
                            Employee
                        </span>
                    </div>
                </div>

                <!-- Form Section -->
                <div class="p-6 sm:p-8">
                    <div class="mb-5">
                        <h1 class="text-2xl font-bold text-[#172B4D] tracking-tight">Staff Portal Sign In</h1>
                        <p class="text-sm text-[#718096] mt-1">
                            Sign in with your Employee ID or company email to view your attendance, schedule, and leave requests.
                        </p>
                    </div>

                    <!-- Notice differentiating from HR/Admin -->
                    <div class="mb-5 px-3.5 py-2.5 rounded-xl bg-blue-50 border border-blue-200/80 text-xs text-blue-800 flex items-start gap-2">
                        <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                        <span>This is the <strong>Employee Login</strong> interface. HR personnel and supervisors should use the <a href="{{ route('portal.login', ['module' => 'staffing']) }}" class="underline font-semibold">HR / Admin Dashboard</a>.</span>
                    </div>

                    <!-- Inline Alert -->
                    <div id="staff-login-alert" class="hidden mb-4 px-3.5 py-2.5 rounded-xl text-xs font-medium flex items-start gap-2"></div>

                    <form id="staff-login-form" novalidate class="space-y-4">
                        <!-- Employee ID or Email -->
                        <div>
                            <label for="staff-identity" class="block text-xs font-semibold text-[#263238] mb-1.5">
                                Employee ID or Email Address
                            </label>
                            <div class="relative">
                                <i data-lucide="id-card" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="text"
                                       id="staff-identity"
                                       name="identity"
                                       autocomplete="username"
                                       required
                                       placeholder="e.g., EMP-005 or carlo@buildcoresupply.ph"
                                       class="w-full h-11 pl-10 pr-3.5 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15 transition">
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="staff-password" class="block text-xs font-semibold text-[#263238] mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                <input type="password"
                                       id="staff-password"
                                       name="password"
                                       autocomplete="current-password"
                                       required
                                       placeholder="Enter your password"
                                       class="w-full h-11 pl-10 pr-11 text-sm border border-slate-200 rounded-xl bg-slate-50/70 focus:bg-white focus:outline-none focus:border-[#3B5B7A] focus:ring-2 focus:ring-[#3B5B7A]/15 transition">
                                <button type="button"
                                        id="staff-toggle-pass"
                                        aria-label="Show password"
                                        class="absolute right-2.5 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-slate-400 hover:text-[#172B4D] hover:bg-slate-100 transition">
                                    <i data-lucide="eye" id="staff-toggle-icon" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between gap-2 pt-0.5">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" id="staff-remember" class="w-4 h-4 rounded border-slate-300 text-[#172B4D] focus:ring-[#3B5B7A]">
                                <span class="text-xs font-medium text-[#718096]">Remember Me</span>
                            </label>
                            <button type="button" id="staff-forgot-btn" class="text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D] hover:underline">
                                Forgot Password?
                            </button>
                        </div>

                        <!-- Sign In Button -->
                        <button type="submit"
                                id="staff-submit-btn"
                                class="w-full h-11 mt-2 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] font-bold text-sm shadow-xs transition flex items-center justify-center gap-2">
                            <span>Sign In to Staff Portal</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </form>

                    <!-- Dynamic Demo Employee Account Selector (Connected to HR Store) -->
                    <div class="mt-6 pt-5 border-t border-slate-100">
                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-3.5 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <p class="text-xs font-bold text-[#172B4D]">Demo Employee Account Selector</p>
                                <span class="text-[10px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded-full">Synced with HR</span>
                            </div>
                            <p class="text-[11px] text-[#718096] leading-relaxed">
                                Select any employee (including newly added HR records) to auto-fill credentials. Demo password: <span class="font-mono text-[#263238]">staff1234</span>
                            </p>
                            <div class="flex gap-2">
                                <select id="demo-employee-select" class="flex-1 h-9 px-2.5 text-xs border border-slate-200 rounded-lg bg-white text-slate-700 focus:outline-none focus:border-[#3B5B7A]"></select>
                                <button type="button" id="use-demo-emp-btn" class="px-3 h-9 rounded-lg bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition shrink-0">
                                    Fill
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Back to Main Portal -->
                    <div class="mt-5 text-center">
                        <a href="{{ route('portal.index') }}"
                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#3B5B7A] hover:text-[#172B4D] transition">
                            <i data-lucide="layout-grid" class="w-3.5 h-3.5"></i>
                            <span>Back to Main Portal</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Forgot Password Info Modal (UI Only) -->
    <div id="staff-forgot-modal" class="hidden fixed inset-0 z-50 bg-slate-900/55 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-sm p-6">
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-[#F59E0B] flex items-center justify-center mb-3">
                <i data-lucide="key-round" class="w-5 h-5"></i>
            </div>
            <h2 class="text-base font-bold text-[#172B4D]">Employee Password Assistance</h2>
            <p class="text-xs text-[#718096] mt-1.5 leading-relaxed">
                This is a front-end demo portal. Select any employee from the Demo Employee Account Selector and enter any password (4+ characters) to sign in.
            </p>
            <div class="mt-5 flex justify-end">
                <button type="button" id="close-staff-forgot" class="px-4 py-2 rounded-xl bg-[#172B4D] hover:bg-[#0F1E38] text-white text-xs font-semibold transition">
                    Got it
                </button>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/staffing-store.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const S = window.StaffingStore;
            const REMEMBER_KEY = 'cs_staff_remember_identity';

            const form = document.getElementById('staff-login-form');
            const idInput = document.getElementById('staff-identity');
            const passInput = document.getElementById('staff-password');
            const rememberCb = document.getElementById('staff-remember');
            const toggleBtn = document.getElementById('staff-toggle-pass');
            const toggleIcon = document.getElementById('staff-toggle-icon');
            const empSelect = document.getElementById('demo-employee-select');
            const fillBtn = document.getElementById('use-demo-emp-btn');
            const alertBox = document.getElementById('staff-login-alert');
            const submitBtn = document.getElementById('staff-submit-btn');
            const forgotBtn = document.getElementById('staff-forgot-btn');
            const forgotModal = document.getElementById('staff-forgot-modal');
            const closeForgot = document.getElementById('close-staff-forgot');

            if (window.lucide) lucide.createIcons();

            // Populate demo employee selector from shared StaffingStore
            const employees = S.getEmployees();
            empSelect.innerHTML = employees.map(e =>
                `<option value="${e.id}" ${e.id === 'EMP-005' ? 'selected' : ''}>${e.id} — ${e.firstName} ${e.lastName} (${e.department})</option>`
            ).join('');

            // Restore remembered identity
            try {
                const rem = localStorage.getItem(REMEMBER_KEY);
                if (rem) { idInput.value = rem; rememberCb.checked = true; }
            } catch (e) {}

            // Show / Hide password
            toggleBtn.addEventListener('click', () => {
                const isPwd = passInput.type === 'password';
                passInput.type = isPwd ? 'text' : 'password';
                toggleIcon.setAttribute('data-lucide', isPwd ? 'eye-off' : 'eye');
                if (window.lucide) lucide.createIcons();
            });

            // Fill selected demo employee
            fillBtn.addEventListener('click', () => {
                const emp = employees.find(e => e.id === empSelect.value);
                if (emp) {
                    idInput.value = emp.email || emp.id;
                    passInput.value = 'staff1234';
                    alertBox.classList.add('hidden');
                    idInput.focus();
                }
            });

            // Forgot modal
            forgotBtn.addEventListener('click', () => forgotModal.classList.remove('hidden'));
            closeForgot.addEventListener('click', () => forgotModal.classList.add('hidden'));
            forgotModal.addEventListener('click', e => { if (e.target === forgotModal) forgotModal.classList.add('hidden'); });

            function showAlert(msg, type) {
                const cls = type === 'success'
                    ? 'bg-emerald-50 border border-emerald-200 text-emerald-800'
                    : 'bg-red-50 border border-red-200 text-red-700';
                alertBox.className = `mb-4 px-3.5 py-2.5 rounded-xl text-xs font-medium flex items-start gap-2 ${cls}`;
                alertBox.innerHTML = `<i data-lucide="${type === 'success' ? 'check-circle-2' : 'alert-circle'}" class="w-4 h-4 shrink-0 mt-0.5"></i><span>${msg}</span>`;
                alertBox.classList.remove('hidden');
                if (window.lucide) lucide.createIcons({ target: alertBox });
            }

            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const identity = idInput.value.trim();
                const password = passInput.value;

                if (!identity) {
                    showAlert('Please enter your Employee ID or Email Address.', 'error');
                    idInput.focus();
                    return;
                }
                if (!password || password.length < 4) {
                    showAlert('Please enter your password (at least 4 characters for demo login).', 'error');
                    passInput.focus();
                    return;
                }

                // Match employee by ID, email, or full name
                const lower = identity.toLowerCase();
                const matched = S.getEmployees().find(emp =>
                    emp.id.toLowerCase() === lower ||
                    (emp.email && emp.email.toLowerCase() === lower) ||
                    `${emp.firstName} ${emp.lastName}`.toLowerCase() === lower
                );

                if (!matched) {
                    showAlert('Employee record not found. Use the Demo Employee Account Selector below or enter a valid Employee ID / email.', 'error');
                    return;
                }

                if (rememberCb.checked) localStorage.setItem(REMEMBER_KEY, identity);
                else localStorage.removeItem(REMEMBER_KEY);

                S.setCurrentStaffSession(matched.id);

                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-80', 'cursor-wait');
                submitBtn.innerHTML = `<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i><span>Signing in...</span>`;
                if (window.lucide) lucide.createIcons({ target: submitBtn });

                showAlert(`Welcome, ${matched.firstName} ${matched.lastName}! Redirecting to Staff Portal...`, 'success');
                setTimeout(() => {
                    window.location.href = "{{ route('staff.attendance') }}";
                }, 450);
            });
        });
    </script>
</body>
</html>
