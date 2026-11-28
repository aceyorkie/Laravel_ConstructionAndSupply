/**
 * BuildCore Staff Portal Layout Interactions
 * Handles sidebar collapse/expand, mobile drawer, topbar date,
 * employee profile hydration, notifications bell, and logout.
 */
(function () {
    'use strict';

    const SIDEBAR_COLLAPSED_KEY = 'cs_staff_sidebar_collapsed';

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

        // Date display (DD/MM/YYYY)
        const dateEl = document.getElementById('navbar-date-display');
        if (dateEl) {
            const now = new Date();
            const days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            const dd = String(now.getDate()).padStart(2, '0');
            const mm = String(now.getMonth() + 1).padStart(2, '0');
            const yyyy = now.getFullYear();
            dateEl.textContent = `${days[now.getDay()]}, ${dd}/${mm}/${yyyy}`;
        }

        // Hydrate logged-in employee info in sidebar & navbar
        const emp = S ? S.getCurrentEmployee() : null;
        if (emp) {
            const fullName = `${emp.firstName} ${emp.lastName}`;
            const initials = `${(emp.firstName || 'E')[0]}${(emp.lastName || 'M')[0]}`.toUpperCase();

            document.querySelectorAll('[data-staff-name]').forEach(el => { el.textContent = fullName; });
            document.querySelectorAll('[data-staff-initials]').forEach(el => { el.textContent = initials; });
            document.querySelectorAll('[data-staff-position]').forEach(el => { el.textContent = emp.position || 'Employee'; });
            document.querySelectorAll('[data-staff-email]').forEach(el => { el.textContent = emp.email || emp.id; });
            document.querySelectorAll('[data-staff-id]').forEach(el => { el.textContent = emp.id; });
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

        function renderStaffNavNotifs() {
            if (!S || !emp) return;
            const list = document.getElementById('staff-notif-list');
            const badge = document.getElementById('staff-notif-unread-badge');
            const sidebarBadge = document.getElementById('sidebar-notif-badge');
            const notifs = S.getEmployeeNotifications(emp.id);
            const unread = notifs.filter(n => !n.read).length;

            if (badge) {
                badge.textContent = unread;
                badge.classList.toggle('hidden', unread === 0);
            }
            if (sidebarBadge) {
                sidebarBadge.textContent = unread;
                sidebarBadge.classList.toggle('hidden', unread === 0);
            }
            if (!list) return;

            if (notifs.length === 0) {
                list.innerHTML = `<div class="p-6 text-center text-xs text-slate-400">No notifications yet.</div>`;
                return;
            }

            list.innerHTML = notifs.slice(0, 6).map(n => `
                <div class="flex items-start gap-3 px-4 py-3 border-b border-slate-100 last:border-0 hover:bg-slate-50 cursor-pointer transition ${n.read ? 'opacity-65' : 'bg-blue-50/30'}" data-staff-notif-id="${n.id}">
                    <i data-lucide="${n.icon || 'bell'}" class="w-4 h-4 ${n.color || 'text-[#3B5B7A]'} mt-0.5 shrink-0"></i>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-slate-800 truncate">${n.title}</p>
                        <p class="text-xs text-slate-500 mt-0.5 leading-snug">${n.body}</p>
                        <p class="text-[11px] text-slate-400 mt-1">${n.time}</p>
                    </div>
                    ${!n.read ? '<span class="w-2 h-2 rounded-full bg-[#F59E0B] shrink-0 mt-1.5"></span>' : ''}
                </div>
            `).join('');

            if (window.lucide) lucide.createIcons({ target: list });
            list.querySelectorAll('[data-staff-notif-id]').forEach(el => {
                el.addEventListener('click', () => {
                    S.markEmployeeNotificationRead(el.dataset.staffNotifId);
                    renderStaffNavNotifs();
                });
            });
        }

        window.renderStaffNavNotifs = renderStaffNavNotifs;
        renderStaffNavNotifs();

        if (notifBtn && notifMenu) {
            notifBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isHidden = notifMenu.classList.contains('hidden');
                closeAllDropdowns();
                if (isHidden) {
                    renderStaffNavNotifs();
                    notifMenu.classList.remove('hidden');
                }
            });
        }

        const markAllBtn = document.getElementById('staff-mark-all-read-btn');
        if (markAllBtn && S && emp) {
            markAllBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                S.markAllEmployeeNotificationsRead(emp.id);
                renderStaffNavNotifs();
                S.showToast('All notifications marked as read.', 'info');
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

        // Logout handlers
        document.querySelectorAll('[data-staff-logout]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                if (S) S.clearCurrentStaffSession();
                window.location.href = btn.getAttribute('href') || '/staff/login';
            });
        });

        if (window.lucide) lucide.createIcons();
    });
})();
