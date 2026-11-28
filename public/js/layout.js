/**
 * Global Layout Interactions:
 * - Sidebar collapse/expand (desktop + mobile drawer)
 * - Notification bell dropdown + mark all read
 * - User profile dropdown + demo reset
 * - Global quick search jump
 * - Modal backdrop & Escape key close
 */
(function () {
    'use strict';

    const SIDEBAR_COLLAPSED_KEY = 'cs_sidebar_collapsed';

    document.addEventListener('DOMContentLoaded', () => {
        const body = document.body;
        const desktopToggle = document.getElementById('sidebar-collapse-btn');
        const mobileOpenBtn = document.getElementById('mobile-menu-btn');
        const mobileCloseBtn = document.getElementById('mobile-sidebar-close');
        const mobileBackdrop = document.getElementById('mobile-sidebar-backdrop');
        const sidebar = document.getElementById('app-sidebar');

        // Restore desktop collapsed preference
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

        // Dropdown toggles (Notifications & User Profile)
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
                    renderNotifications();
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

        // Notifications rendering
        function renderNotifications() {
            const state = CSStore.loadState();
            const listEl = document.getElementById('notif-list');
            const badgeEl = document.getElementById('notif-unread-badge');
            const unreadCount = state.notifications.filter((n) => !n.read).length;

            if (badgeEl) {
                badgeEl.textContent = unreadCount;
                badgeEl.classList.toggle('hidden', unreadCount === 0);
            }
            if (!listEl) return;

            if (state.notifications.length === 0) {
                listEl.innerHTML = `<div class="p-6 text-center text-xs text-slate-500">All caught up! No notifications.</div>`;
                return;
            }

            const dotColors = {
                danger: 'bg-red-500',
                warning: 'bg-amber-500',
                success: 'bg-emerald-500',
                info: 'bg-blue-500'
            };

            listEl.innerHTML = state.notifications.map((n) => `
                <a href="${CSStore.escapeHtml(n.link || '/')}" data-notif-id="${CSStore.escapeHtml(n.id)}"
                   class="flex items-start gap-3 px-4 py-3 hover:bg-slate-50 border-b border-slate-100 last:border-b-0 transition ${n.read ? 'opacity-70' : 'bg-blue-50/30'}">
                    <span class="mt-1.5 w-2 h-2 rounded-full shrink-0 ${dotColors[n.type] || 'bg-slate-400'}"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold text-slate-800">${CSStore.escapeHtml(n.title)}</p>
                        <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">${CSStore.escapeHtml(n.message)}</p>
                        <span class="text-[11px] text-slate-400 mt-1 inline-block">${CSStore.escapeHtml(n.time)}</span>
                    </div>
                </a>
            `).join('');

            listEl.querySelectorAll('a[data-notif-id]').forEach((a) => {
                a.addEventListener('click', () => {
                    const id = a.getAttribute('data-notif-id');
                    const st = CSStore.loadState();
                    const found = st.notifications.find((x) => x.id === id);
                    if (found) {
                        found.read = true;
                        CSStore.saveState(st);
                    }
                });
            });
        }

        const markAllBtn = document.getElementById('mark-all-read-btn');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const st = CSStore.loadState();
                st.notifications.forEach((n) => { n.read = true; });
                CSStore.saveState(st);
                renderNotifications();
                CSStore.toast('All notifications marked as read', 'info');
            });
        }

        renderNotifications();

        // Reset Demo Data action from User Dropdown
        const resetDemoBtn = document.getElementById('navbar-reset-demo');
        if (resetDemoBtn) {
            resetDemoBtn.addEventListener('click', () => {
                CSStore.resetState();
                CSStore.toast('Sample business data restored to defaults.', 'success');
                setTimeout(() => window.location.reload(), 650);
            });
        }

        // Global Search Bar (forwards query to page search input or navigates; '/' focuses)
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
                    const pageSearch = document.querySelector('[data-page-search]');
                    if (pageSearch) {
                        pageSearch.value = q;
                        pageSearch.dispatchEvent(new Event('input', { bubbles: true }));
                        pageSearch.focus();
                    } else if (q) {
                        window.location.href = `/inventory?q=${encodeURIComponent(q)}`;
                    }
                }
            });
        }

        // Modal close buttons & backdrop click & Escape key
        document.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const modalId = btn.getAttribute('data-close-modal');
                CSStore.closeModal(modalId);
            });
        });

        document.querySelectorAll('[data-modal]').forEach((modal) => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    CSStore.closeModal(modal.id);
                }
            });
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[data-modal]:not(.hidden)').forEach((modal) => {
                    CSStore.closeModal(modal.id);
                });
                closeAllDropdowns();
            }
        });

        CSStore.refreshIcons();
    });
})();
