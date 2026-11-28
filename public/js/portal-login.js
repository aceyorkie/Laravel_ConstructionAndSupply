/**
 * Centralized Portal Login UI Handler
 * Structured for future centralized backend authentication integration.
 */
(function (window) {
    'use strict';

    const SESSION_KEY = 'cs_portal_session_v1';
    const REMEMBER_KEY = 'cs_portal_remember_identity';

    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('portal-login-form');
        const identityInput = document.getElementById('login-identity');
        const passwordInput = document.getElementById('login-password');
        const rememberCheckbox = document.getElementById('login-remember');
        const togglePassBtn = document.getElementById('toggle-password-btn');
        const togglePassIcon = document.getElementById('toggle-password-icon');
        const fillDemoBtn = document.getElementById('fill-demo-btn');
        const forgotBtn = document.getElementById('forgot-password-btn');
        const forgotModal = document.getElementById('forgot-password-modal');
        const closeForgotBtn = document.getElementById('close-forgot-modal');
        const submitBtn = document.getElementById('login-submit-btn');
        const alertBox = document.getElementById('login-alert');

        if (window.lucide) window.lucide.createIcons();

        // Restore remembered identity if previously saved
        try {
            const remembered = localStorage.getItem(REMEMBER_KEY);
            if (remembered) {
                identityInput.value = remembered;
                rememberCheckbox.checked = true;
            }
        } catch (e) {}

        // Show / Hide Password toggle
        if (togglePassBtn && passwordInput) {
            togglePassBtn.addEventListener('click', () => {
                const isPassword = passwordInput.type === 'password';
                passwordInput.type = isPassword ? 'text' : 'password';
                togglePassBtn.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
                if (togglePassIcon) {
                    togglePassIcon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                    if (window.lucide) window.lucide.createIcons();
                }
            });
        }

        // Fill Demo Account button
        if (fillDemoBtn) {
            fillDemoBtn.addEventListener('click', () => {
                identityInput.value = fillDemoBtn.getAttribute('data-demo-email') || 'juan@buildcoresupply.ph';
                passwordInput.value = 'demo1234';
                clearAlert();
                identityInput.focus();
            });
        }

        // Forgot Password UI modal
        if (forgotBtn && forgotModal) {
            forgotBtn.addEventListener('click', () => forgotModal.classList.remove('hidden'));
            if (closeForgotBtn) {
                closeForgotBtn.addEventListener('click', () => forgotModal.classList.add('hidden'));
            }
            forgotModal.addEventListener('click', (e) => {
                if (e.target === forgotModal) forgotModal.classList.add('hidden');
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') forgotModal.classList.add('hidden');
            });
        }

        function showAlert(message, type) {
            if (!alertBox) return;
            const styles = type === 'success'
                ? 'bg-emerald-50 border border-emerald-200 text-emerald-800'
                : 'bg-red-50 border border-red-200 text-red-700';
            const icon = type === 'success' ? 'check-circle-2' : 'alert-circle';
            alertBox.className = `mb-4 px-3.5 py-2.5 rounded-xl text-xs font-medium flex items-start gap-2 ${styles}`;
            alertBox.innerHTML = `<i data-lucide="${icon}" class="w-4 h-4 shrink-0 mt-0.5"></i><span>${escapeHtml(message)}</span>`;
            alertBox.classList.remove('hidden');
            if (window.lucide) window.lucide.createIcons();
        }

        function clearAlert() {
            if (!alertBox) return;
            alertBox.classList.add('hidden');
            alertBox.innerHTML = '';
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        // Demo Login Submission (designed for easy swap to centralized auth API later)
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                clearAlert();

                const identity = identityInput.value.trim();
                const password = passwordInput.value;
                const moduleKey = form.getAttribute('data-target-module') || 'operations';
                const targetName = form.getAttribute('data-target-name') || 'Operations Management';
                const redirectUrl = form.getAttribute('data-redirect-url') || '/dashboard';

                if (!identity) {
                    showAlert('Please enter your email address or username.', 'error');
                    identityInput.focus();
                    return;
                }

                if (!password || password.length < 4) {
                    showAlert('Please enter your password (at least 4 characters for demo login).', 'error');
                    passwordInput.focus();
                    return;
                }

                // Persist Remember Me & demo session state
                try {
                    if (rememberCheckbox.checked) {
                        localStorage.setItem(REMEMBER_KEY, identity);
                    } else {
                        localStorage.removeItem(REMEMBER_KEY);
                    }
                    localStorage.setItem(SESSION_KEY, JSON.stringify({
                        authenticated: true,
                        username: identity,
                        module: moduleKey,
                        signedInAt: new Date().toISOString()
                    }));
                } catch (err) {}

                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-80', 'cursor-wait');
                    submitBtn.innerHTML = `<i data-lucide="loader-2" class="w-4 h-4 animate-spin"></i><span>Signing in...</span>`;
                    if (window.lucide) window.lucide.createIcons();
                }

                showAlert(`Signed in successfully. Redirecting to ${targetName}...`, 'success');
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 450);
            });
        }
    });
})(window);
