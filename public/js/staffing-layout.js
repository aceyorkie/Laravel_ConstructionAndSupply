/**
 * BuildCore HR / Admin Staffing Layout Interactions
 * Handles sidebar collapse/expand, mobile drawer, topbar date,
 * HR notifications dropdown, user menu, and global search.
 */
(function () {
    'use strict';

    const SIDEBAR_COLLAPSED_KEY = 'cs_staffing_sidebar_collapsed';

    document.addEventListener('DOMContentLoaded', () => {
        const S = window.StaffingStore;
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

        // Today's Date in Top Navbar (DD/MM/YYYY)
        const dateEl = document.getElementById('navbar-date-display');
        if (dateEl) {
            const now = new Date();
            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const dd = String(now.getDate()).padStart(2, '0');
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const yyyy = now.getFullYear();
            dateEl.textContent = `${days[now.getDay()]}, ${dd}/${mm}/${yyyy}`;
        }

        // Dropdown toggles
        const notifBtn = document.getElementById('notif-btn');
        const notifMenu = document.getElementById('notif-dropdown');
        const userBtn = document.getElementById('user-menu-btn');
        const userMenu = document.getElementById('user-menu-dropdown');

        function closeAllDropdowns() {
            if (notifMenu) notifMenu.classList.add('hidden');
            if (userMenu) userMenu.classList.add('hidden');
        }

        if (notifBtn && notifMenu) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notifMenu.classList.contains('hidden');
                closeAllDropdowns();
                if (isHidden) {
                    if (S && S.renderNavNotifications) S.renderNavNotifications();
                    notifMenu.classList.remove('hidden');
                }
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
            if (notifMenu && !notifMenu.contains(e.target) && e.target !== notifBtn) {
                notifMenu.classList.add('hidden');
            }
            if (userMenu && !userMenu.contains(e.target) && e.target !== userBtn) {
                userMenu.classList.add('hidden');
            }
        });

        // Global search shortcut '/' and jump to Employees
        const globalSearch = document.getElementById('global-search-input');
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
                    const pageSearch = document.getElementById('emp-search') || document.getElementById('att-search') || document.getElementById('lv-search');
                    if (pageSearch) {
                        pageSearch.value = q;
                        pageSearch.dispatchEvent(new Event('input', { bubbles: true }));
                        pageSearch.focus();
                    } else if (q) {
                        window.location.href = `/staffing/employees`;
                    }
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeAllDropdowns();
        });

        if (window.lucide) lucide.createIcons();
    });
})();
