(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', () => {
        const state = CSStore.loadState();
        const company = state.company || CSStore.DEFAULT_COMPANY;
        const settings = state.settings || {};

        document.getElementById('set-company-name').value = company.name || '';
        document.getElementById('set-company-phone').value = company.phone || '';
        document.getElementById('set-company-tin').value = company.tin || '';
        document.getElementById('set-company-address').value = company.address || '';
        document.getElementById('set-warehouse-address').value = company.warehouseAddress || '';

        const lowChk = document.getElementById('set-low-stock-alerts');
        const ordChk = document.getElementById('set-order-alerts');
        lowChk.checked = settings.lowStockAlerts !== false;
        ordChk.checked = settings.orderStatusAlerts !== false;

        document.getElementById('settings-company-form').addEventListener('submit', (e) => {
            e.preventDefault();
            const st = CSStore.loadState();
            st.company = Object.assign({}, st.company, {
                name: document.getElementById('set-company-name').value.trim(),
                phone: document.getElementById('set-company-phone').value.trim(),
                tin: document.getElementById('set-company-tin').value.trim(),
                address: document.getElementById('set-company-address').value.trim(),
                warehouseAddress: document.getElementById('set-warehouse-address').value.trim()
            });
            CSStore.saveState(st);
            CSStore.toast('Business profile saved for printed documents.', 'success');
        });

        [lowChk, ordChk].forEach((chk) => {
            chk.addEventListener('change', () => {
                const st = CSStore.loadState();
                st.settings = Object.assign({}, st.settings, {
                    lowStockAlerts: lowChk.checked,
                    orderStatusAlerts: ordChk.checked
                });
                CSStore.saveState(st);
                CSStore.toast('Notification preference updated.', 'info');
            });
        });

        document.getElementById('settings-reset-data').addEventListener('click', () => {
            CSStore.resetState();
            CSStore.toast('Default sample data restored.', 'success');
            setTimeout(() => window.location.reload(), 650);
        });
    });
})();
