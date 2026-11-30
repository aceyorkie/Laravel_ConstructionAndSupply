/**
 * BuildCore Phase 3 — Finance Management Layout Interactions
 * Sidebar collapse/expand, mobile drawer, topbar date, notifications,
 * quick search, demo data reset, and logout to centralized portal.
 */
(function () {
    'use strict';

    const SIDEBAR_COLLAPSED_KEY = 'cs_finance_sidebar_collapsed';

    document.addEventListener('DOMContentLoaded', () => {
        const F = window.FinanceStore;
        const body = document.body;
        const desktopToggle = document.getElementById('sidebar-collapse-btn');
        const mobileOpenBtn = document.getElementById('mobile-menu-btn');
        const mobileCloseBtn = document.getElementById('mobile-sidebar-close');
        const mobileBackdrop = document.getElementById('mobile-sidebar-backdrop');
        const sidebar = document.getElementById('app-sidebar');

        if (localStorage.getItem(SIDEBAR_COLLAPSED_KEY) === '1') {
            body.classList.add('sidebar-collapsed');
        }

        if (desktopToggle) {
            desktopToggle.addEventListener('click', () => {
                body.classList.toggle('sidebar-collapsed');
                localStorage.setItem(
                    SIDEBAR_COLLAPSED_KEY,
                    body.classList.contains('sidebar-collapsed') ? '1' : '0'
                );
            });
        }

        function openMobileSidebar() {
            if (!sidebar) return;
            sidebar.classList.remove('-translate-x-full');
            if (mobileBackdrop) mobileBackdrop.classList.remove('hidden');
            body.classList.add('overflow-hidden');
        }

        function closeMobileSidebar() {
            if (!sidebar) return;
            sidebar.classList.add('-translate-x-full');
            if (mobileBackdrop) mobileBackdrop.classList.add('hidden');
            body.classList.remove('overflow-hidden');
        }

        if (mobileOpenBtn) mobileOpenBtn.addEventListener('click', openMobileSidebar);
        if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', closeMobileSidebar);
        if (mobileBackdrop) mobileBackdrop.addEventListener('click', closeMobileSidebar);

        // Topbar Date (DD/MM/YYYY)
        const dateEl = document.getElementById('navbar-date-display');
        if (dateEl) {
            const now = new Date();
            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            dateEl.textContent = `${days[now.getDay()]}, ${String(now.getDate()).padStart(2, '0')}/${String(now.getMonth() + 1).padStart(2, '0')}/${now.getFullYear()}`;
        }

        // Notifications
        const notifBtn = document.getElementById('notif-btn');
        const notifMenu = document.getElementById('notif-dropdown');
        const userBtn = document.getElementById('user-menu-btn');
        const userMenu = document.getElementById('user-menu-dropdown');

        function closeAllDropdowns() {
            if (notifMenu) notifMenu.classList.add('hidden');
            if (userMenu) userMenu.classList.add('hidden');
        }

        function renderNotifs() {
            if (!F) return;
            const list = document.getElementById('finance-notif-list');
            const badge = document.getElementById('finance-notif-unread-badge');
            const notifs = F.getNotifications();
            const unread = notifs.filter(n => !n.read).length;

            if (badge) {
                badge.textContent = unread;
                badge.classList.toggle('hidden', unread === 0);
            }
            if (!list) return;

            list.innerHTML = notifs.length === 0
                ? '<div class="p-6 text-center text-xs text-slate-400">No alerts at this time.</div>'
                : notifs.map(n => `
                    <div class="flex items-start gap-3 px-4 py-3 border-b border-slate-100 last:border-0 hover:bg-slate-50 cursor-pointer ${n.read ? 'opacity-60' : 'bg-blue-50/30'}" data-fin-notif-id="${n.id}">
                        <i data-lucide="${n.icon || 'bell'}" class="w-4 h-4 ${n.color || 'text-[#3B5B7A]'} mt-0.5 shrink-0"></i>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-800 truncate">${F.escapeHtml(n.title)}</p>
                            <p class="text-xs text-slate-500 mt-0.5 leading-snug">${F.escapeHtml(n.body)}</p>
                            <p class="text-[11px] text-slate-400 mt-1">${F.escapeHtml(n.time)}</p>
                        </div>
                        ${!n.read ? '<span class="w-2 h-2 rounded-full bg-[#F59E0B] shrink-0 mt-1"></span>' : ''}
                    </div>`).join('');

            if (window.lucide) lucide.createIcons({ target: list });
            list.querySelectorAll('[data-fin-notif-id]').forEach(el => {
                el.addEventListener('click', () => {
                    const all = F.getNotifications();
                    const idx = all.findIndex(x => String(x.id) === String(el.dataset.finNotifId));
                    if (idx > -1) { all[idx].read = true; F.saveNotifications(all); renderNotifs(); }
                });
            });
        }

        renderNotifs();

        if (notifBtn && notifMenu) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notifMenu.classList.contains('hidden');
                closeAllDropdowns();
                if (isHidden) { renderNotifs(); notifMenu.classList.remove('hidden'); }
            });
        }

        const markAllBtn = document.getElementById('finance-mark-all-read-btn');
        if (markAllBtn && F) {
            markAllBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                F.saveNotifications(F.getNotifications().map(n => ({ ...n, read: true })));
                renderNotifs();
                F.showToast('All finance alerts marked as read.', 'info');
            });
        }

        if (userBtn && userMenu) {
            userBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = userMenu.classList.contains('hidden');
                closeAllDropdowns();
                if (isHidden) userMenu.classList.remove('hidden');
            });
        }

        document.addEventListener('click', (e) => {
            if (notifMenu && !notifMenu.contains(e.target) && e.target !== notifBtn) notifMenu.classList.add('hidden');
            if (userMenu && !userMenu.contains(e.target) && e.target !== userBtn) userMenu.classList.add('hidden');
        });

        // Reset Finance Demo Data
        const resetBtn = document.getElementById('finance-reset-demo-btn');
        if (resetBtn && F) {
            resetBtn.addEventListener('click', () => {
                F.reset();
                F.showToast('Finance demo data restored to defaults.', 'success');
                setTimeout(() => window.location.reload(), 550);
            });
        }

        // Global search '/'
        const globalSearch = document.getElementById('finance-global-search');
        if (globalSearch) {
            document.addEventListener('keydown', (e) => {
                if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) {
                    e.preventDefault();
                    globalSearch.focus();
                    globalSearch.select();
                }
            });
            globalSearch.addEventListener('keydown', (e) => {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const q = globalSearch.value.trim();
                    const pageInput = document.querySelector('[data-finance-search]');
                    if (pageInput) {
                        pageInput.value = q;
                        pageInput.dispatchEvent(new Event('input', { bubbles: true }));
                        pageInput.focus();
                    } else if (q) {
                        window.location.href = '/finance/transactions';
                    }
                }
            });
        }

        // Logout clears portal session and returns to Centralized Portal
        document.querySelectorAll('[data-finance-logout]').forEach(link => {
            link.addEventListener('click', () => {
                try { localStorage.removeItem('cs_portal_session_v1'); } catch (e) {}
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        if (window.lucide) lucide.createIcons();
    });
})();
