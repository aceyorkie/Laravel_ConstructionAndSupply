/**
 * BuildCore Phase 3 — Finance Management Shared Front-End Store
 * Single source of truth in localStorage (cs_erp_finance_v1) so all
 * KPIs, invoices, AR, AP, expenses, transactions, budgets, and reports stay synced.
 */
(function (window) {
    'use strict';

    const STORAGE_KEY = 'cs_erp_finance_v1';

    const EXPENSE_CATEGORIES = [
        'Office Supplies',
        'Transportation',
        'Fuel',
        'Equipment',
        'Construction Materials',
        'Utilities',
        'Maintenance',
        'Salaries and Wages',
        'Miscellaneous',
    ];

    const INCOME_CATEGORIES = [
        'Material Sales',
        'Contract Supply',
        'Equipment Rental',
        'Delivery Fees',
        'Invoice Collection',
        'Other Income',
    ];

    const PAYMENT_METHODS = ['Cash', 'Bank Transfer', 'Check', 'Other'];

    const DEFAULT_SETTINGS = {
        companyName: 'BuildCore Construction & Supply',
        tin: '248-910-532-000',
        address: 'Lot 14 Block 3, McArthur Highway, Brgy. San Isidro, San Fernando, Pampanga',
        email: 'finance@buildcoresupply.ph',
        phone: '(045) 961-4820 / +63 917 842 1900',
        currency: 'PHP',
        currencySymbol: '₱',
        defaultPaymentTerms: 30,
        invoicePrefix: 'INV-2026-',
        nextInvoiceNumber: 7,
        taxRate: 12,
        enableTax: true,
        fiscalYearStart: 'January',
        reportPeriodDefault: 'Monthly',
    };

    const SEED_INVOICES = [
        {
            id: 'INV-001',
            invoiceNo: 'INV-2026-001',
            customer: 'Pampanga Prime Builders Corp.',
            customerEmail: 'ap@pampangaprime.ph',
            customerAddress: 'MacArthur Hwy, Angeles City, Pampanga',
            date: '2026-11-02',
            dueDate: '2026-12-02',
            items: [
                { desc: 'Portland Cement Type 1 (40kg)', qty: 500, unitPrice: 255 },
                { desc: 'Deformed Steel Bar 12mm x 6m', qty: 300, unitPrice: 285 },
            ],
            taxRate: 12,
            subtotal: 213000,
            tax: 25560,
            total: 238560,
            amountPaid: 238560,
            status: 'Paid',
            notes: 'Delivered to Angeles City site.',
        },
        {
            id: 'INV-002',
            invoiceNo: 'INV-2026-002',
            customer: 'Clarkview Infrastructure Inc.',
            customerEmail: 'billing@clarkviewinfra.ph',
            customerAddress: 'Clark Freeport Zone, Pampanga',
            date: '2026-11-08',
            dueDate: '2026-12-08',
            items: [
                { desc: 'Marine Plywood 3/4" (4x8)', qty: 120, unitPrice: 1250 },
                { desc: 'Corrugated GI Roofing Sheet 10ft', qty: 200, unitPrice: 460 },
            ],
            taxRate: 12,
            subtotal: 242000,
            tax: 29040,
            total: 271040,
            amountPaid: 150000,
            status: 'Partially Paid',
            notes: '55% downpayment received via Bank Transfer.',
        },
        {
            id: 'INV-003',
            invoiceNo: 'INV-2026-003',
            customer: 'San Fernando Commercial Dev.',
            customerEmail: 'finance@sfcommercial.ph',
            customerAddress: 'Dolores, City of San Fernando, Pampanga',
            date: '2026-10-15',
            dueDate: '2026-11-14',
            items: [
                { desc: 'Washed Sand (Cu.m.)', qty: 80, unitPrice: 1350 },
                { desc: 'Crushed Gravel 3/4" (Cu.m.)', qty: 60, unitPrice: 1550 },
            ],
            taxRate: 12,
            subtotal: 201000,
            tax: 24120,
            total: 225120,
            amountPaid: 0,
            status: 'Overdue',
            notes: 'Follow-up reminder sent to accounting.',
        },
        {
            id: 'INV-004',
            invoiceNo: 'INV-2026-004',
            customer: 'NorthLuzon Hardware & Depot',
            customerEmail: 'orders@northluzondepot.ph',
            customerAddress: 'Tarlac City, Tarlac',
            date: '2026-11-18',
            dueDate: '2026-12-18',
            items: [
                { desc: 'Latex Flat White Paint (4L)', qty: 90, unitPrice: 680 },
                { desc: 'PVC Pipe 4" Sanitary (3m)', qty: 150, unitPrice: 340 },
            ],
            taxRate: 12,
            subtotal: 112200,
            tax: 13464,
            total: 125664,
            amountPaid: 0,
            status: 'Unpaid',
            notes: 'Net 30 terms.',
        },
        {
            id: 'INV-005',
            invoiceNo: 'INV-2026-005',
            customer: 'Bacolor Residential Estates',
            customerEmail: 'treasury@bacolorestates.ph',
            customerAddress: 'Cabambangan, Bacolor, Pampanga',
            date: '2026-11-22',
            dueDate: '2026-12-22',
            items: [
                { desc: 'THHN Electrical Wire #12 (150m Roll)', qty: 25, unitPrice: 3850 },
                { desc: 'Portland Cement Type 1 (40kg)', qty: 200, unitPrice: 255 },
            ],
            taxRate: 12,
            subtotal: 147250,
            tax: 17670,
            total: 164920,
            amountPaid: 164920,
            status: 'Paid',
            notes: 'Settled via Check #004982.',
        },
        {
            id: 'INV-006',
            invoiceNo: 'INV-2026-006',
            customer: 'Mabalacat Civic Contractors',
            customerEmail: 'accounts@mabalacatcivic.ph',
            customerAddress: 'Dau, Mabalacat City, Pampanga',
            date: '2026-11-25',
            dueDate: '2026-12-05',
            items: [
                { desc: 'Deformed Steel Bar 16mm x 6m', qty: 180, unitPrice: 495 },
            ],
            taxRate: 12,
            subtotal: 89100,
            tax: 10692,
            total: 99792,
            amountPaid: 40000,
            status: 'Partially Paid',
            notes: 'Remaining balance due Dec 5.',
        },
    ];

    const SEED_PAYABLES = [
        {
            id: 'BILL-001',
            billNo: 'SUP-2026-104',
            supplier: 'Holcim Philippines Cement Supply',
            poRef: 'PO-2026-011',
            date: '2026-11-01',
            dueDate: '2026-12-01',
            total: 195000,
            amountPaid: 195000,
            status: 'Paid',
            category: 'Construction Materials',
            notes: '1,000 bags Type 1 Portland Cement restock.',
        },
        {
            id: 'BILL-002',
            billNo: 'SUP-2026-109',
            supplier: 'SteelAsia Manufacturing Corp.',
            poRef: 'PO-2026-014',
            date: '2026-11-10',
            dueDate: '2026-12-04',
            total: 248000,
            amountPaid: 100000,
            status: 'Partially Paid',
            category: 'Construction Materials',
            notes: 'Rebar delivery batch B. Partial bank payment released.',
        },
        {
            id: 'BILL-003',
            billNo: 'SUP-2026-112',
            supplier: 'Central Luzon Aggregates & Quarry',
            poRef: 'PO-2026-016',
            date: '2026-10-20',
            dueDate: '2026-11-19',
            total: 86500,
            amountPaid: 0,
            status: 'Overdue',
            category: 'Construction Materials',
            notes: 'Sand & gravel hauling.',
        },
        {
            id: 'BILL-004',
            billNo: 'SUP-2026-118',
            supplier: 'Pacific Paint & Coatings Phils.',
            poRef: 'PO-2026-019',
            date: '2026-11-20',
            dueDate: '2026-12-10',
            total: 64200,
            amountPaid: 0,
            status: 'Unpaid',
            category: 'Construction Materials',
            notes: 'Assorted architectural paints.',
        },
        {
            id: 'BILL-005',
            billNo: 'SUP-2026-121',
            supplier: 'Petron Fleet Fuel Services',
            poRef: 'PO-2026-021',
            date: '2026-11-24',
            dueDate: '2026-12-06',
            total: 42800,
            amountPaid: 0,
            status: 'Unpaid',
            category: 'Fuel',
            notes: 'November delivery truck diesel statement.',
        },
    ];

    const SEED_EXPENSES = [
        { id: 'EXP-001', refNo: 'EXP-2026-001', date: '2026-11-05', category: 'Salaries and Wages',     description: 'First half November staff payroll',            vendor: 'Internal Payroll',              amount: 145000, method: 'Bank Transfer', receiptName: 'payroll_nov_1h.pdf',    status: 'Approved' },
        { id: 'EXP-002', refNo: 'EXP-2026-002', date: '2026-11-12', category: 'Fuel',                   description: 'Delivery fleet diesel replenishment',          vendor: 'Petron San Fernando',           amount: 34500,  method: 'Cash',          receiptName: 'petron_or_8821.jpg',    status: 'Approved' },
        { id: 'EXP-003', refNo: 'EXP-2026-003', date: '2026-11-15', category: 'Utilities',              description: 'Warehouse & main office electricity & water',  vendor: 'SFELAPCO & Water District',     amount: 26800,  method: 'Bank Transfer', receiptName: 'sfelapco_nov2026.pdf',  status: 'Approved' },
        { id: 'EXP-004', refNo: 'EXP-2026-004', date: '2026-11-18', category: 'Maintenance',            description: 'Forklift hydraulic service & tire replacement',vendor: 'Pampanga Heavy Machineries',    amount: 28400,  method: 'Check',         receiptName: 'forklift_svc.pdf',      status: 'Pending'  },
        { id: 'EXP-005', refNo: 'EXP-2026-005', date: '2026-11-21', category: 'Office Supplies',        description: 'Invoice booklets, printer toner, bond paper',  vendor: 'National Book Store Corporate', amount: 11200,  method: 'Cash',          receiptName: 'nbs_or_4412.jpg',       status: 'Approved' },
        { id: 'EXP-006', refNo: 'EXP-2026-006', date: '2026-11-24', category: 'Transportation',         description: 'Expressway toll RFID & third-party trucking',  vendor: 'NLEX Easytrip / JRS Hauling',   amount: 19600,  method: 'Bank Transfer', receiptName: 'hauling_nov24.pdf',     status: 'Pending'  },
        { id: 'EXP-007', refNo: 'EXP-2026-007', date: '2026-11-27', category: 'Equipment',              description: 'Heavy-duty pallet jack (2 units)',             vendor: 'Manila Industrial Tools',       amount: 38000,  method: 'Check',         receiptName: 'pallet_jack_quote.pdf', status: 'Pending'  },
        { id: 'EXP-008', refNo: 'EXP-2026-008', date: '2026-11-20', category: 'Miscellaneous',          description: 'Unapproved decorative signage request',        vendor: 'SignCraft Studio',              amount: 14500,  method: 'Cash',          receiptName: 'signcraft_est.pdf',     status: 'Rejected' },
    ];

    const SEED_TRANSACTIONS = [
        // Earlier months (Jul - Oct 2026) for realistic monthly trend charts
        { id: 'TXN-001', refNo: 'TXN-2026-0701', date: '2026-07-18', type: 'Income',  category: 'Material Sales',         description: 'July bulk hardware & cement sales',       amount: 640000, method: 'Bank Transfer', status: 'Completed' },
        { id: 'TXN-002', refNo: 'TXN-2026-0702', date: '2026-07-25', type: 'Expense', category: 'Construction Materials', description: 'July supplier stock replenishment',       amount: 410000, method: 'Bank Transfer', status: 'Completed' },
        { id: 'TXN-003', refNo: 'TXN-2026-0801', date: '2026-08-14', type: 'Income',  category: 'Contract Supply',        description: 'August contractor supply collections',    amount: 725000, method: 'Check',         status: 'Completed' },
        { id: 'TXN-004', refNo: 'TXN-2026-0802', date: '2026-08-26', type: 'Expense', category: 'Construction Materials', description: 'August steel & cement procurement',       amount: 468000, method: 'Bank Transfer', status: 'Completed' },
        { id: 'TXN-005', refNo: 'TXN-2026-0901', date: '2026-09-16', type: 'Income',  category: 'Material Sales',         description: 'September depot & project sales',         amount: 695000, method: 'Bank Transfer', status: 'Completed' },
        { id: 'TXN-006', refNo: 'TXN-2026-0902', date: '2026-09-28', type: 'Expense', category: 'Salaries and Wages',     description: 'September payroll & operating expenses',  amount: 442000, method: 'Bank Transfer', status: 'Completed' },
        { id: 'TXN-007', refNo: 'TXN-2026-1001', date: '2026-10-19', type: 'Income',  category: 'Contract Supply',        description: 'October commercial project collections',  amount: 810000, method: 'Bank Transfer', status: 'Completed' },
        { id: 'TXN-008', refNo: 'TXN-2026-1002', date: '2026-10-29', type: 'Expense', category: 'Construction Materials', description: 'October inventory & logistics costs',     amount: 515000, method: 'Check',         status: 'Completed' },

        // Current month (November 2026) aligned with Invoices, AP, and Approved Expenses
        { id: 'TXN-009', refNo: 'TXN-2026-1101', date: '2026-11-02', type: 'Income',  category: 'Invoice Collection',     description: 'Payment for INV-2026-001 (Pampanga Prime)', amount: 238560, method: 'Bank Transfer', status: 'Completed', sourceId: 'INV-001' },
        { id: 'TXN-010', refNo: 'TXN-2026-1102', date: '2026-11-03', type: 'Expense', category: 'Construction Materials', description: 'Bill SUP-2026-104 (Holcim Cement)',       amount: 195000, method: 'Bank Transfer', status: 'Completed', sourceId: 'BILL-001' },
        { id: 'TXN-011', refNo: 'TXN-2026-1103', date: '2026-11-05', type: 'Expense', category: 'Salaries and Wages',     description: 'First half November staff payroll',       amount: 145000, method: 'Bank Transfer', status: 'Completed', sourceId: 'EXP-001' },
        { id: 'TXN-012', refNo: 'TXN-2026-1104', date: '2026-11-09', type: 'Income',  category: 'Invoice Collection',     description: 'Partial payment INV-2026-002 (Clarkview)',amount: 150000, method: 'Bank Transfer', status: 'Completed', sourceId: 'INV-002' },
        { id: 'TXN-013', refNo: 'TXN-2026-1105', date: '2026-11-11', type: 'Expense', category: 'Construction Materials', description: 'Partial payment SUP-2026-109 (SteelAsia)',amount: 100000, method: 'Bank Transfer', status: 'Completed', sourceId: 'BILL-002' },
        { id: 'TXN-014', refNo: 'TXN-2026-1106', date: '2026-11-12', type: 'Expense', category: 'Fuel',                   description: 'Delivery fleet diesel replenishment',     amount: 34500,  method: 'Cash',          status: 'Completed', sourceId: 'EXP-002' },
        { id: 'TXN-015', refNo: 'TXN-2026-1107', date: '2026-11-15', type: 'Expense', category: 'Utilities',              description: 'Warehouse & office electricity & water',  amount: 26800,  method: 'Bank Transfer', status: 'Completed', sourceId: 'EXP-003' },
        { id: 'TXN-016', refNo: 'TXN-2026-1108', date: '2026-11-21', type: 'Expense', category: 'Office Supplies',        description: 'Invoice booklets, toner, bond paper',     amount: 11200,  method: 'Cash',          status: 'Completed', sourceId: 'EXP-005' },
        { id: 'TXN-017', refNo: 'TXN-2026-1109', date: '2026-11-23', type: 'Income',  category: 'Invoice Collection',     description: 'Payment for INV-2026-005 (Bacolor Est.)', amount: 164920, method: 'Check',         status: 'Completed', sourceId: 'INV-005' },
        { id: 'TXN-018', refNo: 'TXN-2026-1110', date: '2026-11-26', type: 'Income',  category: 'Invoice Collection',     description: 'Partial payment INV-2026-006 (Mabalacat)',amount: 40000,  method: 'Bank Transfer', status: 'Completed', sourceId: 'INV-006' },
        { id: 'TXN-019', refNo: 'TXN-2026-1111', date: '2026-11-28', type: 'Income',  category: 'Material Sales',         description: 'Walk-in retail hardware sales (Week 4)',  amount: 98400,  method: 'Cash',          status: 'Completed' },
    ];

    const SEED_BUDGETS = [
        { id: 'BDG-001', category: 'Construction Materials', period: 'November 2026', allocated: 350000, notes: 'Primary cement, rebar, and aggregates restock budget.' },
        { id: 'BDG-002', category: 'Salaries and Wages',     period: 'November 2026', allocated: 160000, notes: 'Staff payroll allocation.' },
        { id: 'BDG-003', category: 'Fuel',                   period: 'November 2026', allocated: 30000,  notes: 'Fleet diesel & gasoline cap (currently over budget).' },
        { id: 'BDG-004', category: 'Utilities',              period: 'November 2026', allocated: 35000,  notes: 'Power, water, and internet.' },
        { id: 'BDG-005', category: 'Maintenance',            period: 'November 2026', allocated: 30000,  notes: 'Forklift & delivery truck upkeep.' },
        { id: 'BDG-006', category: 'Office Supplies',        period: 'November 2026', allocated: 15000,  notes: 'Printed forms, stationery, toner.' },
        { id: 'BDG-007', category: 'Transportation',         period: 'November 2026', allocated: 25000,  notes: 'Tolls & external hauling.' },
    ];

    const SEED_NOTIFICATIONS = [
        { id: 1, icon: 'alert-triangle', color: 'text-red-500',    title: 'Overdue Customer Invoice',   body: 'INV-2026-003 (San Fernando Commercial Dev.) is overdue by ₱225,120.00.', time: '1h ago', read: false },
        { id: 2, icon: 'clock',          color: 'text-amber-600',  title: 'Pending Expense Approvals',  body: '3 expense requests totaling ₱86,000.00 await finance review.',           time: '2h ago', read: false },
        { id: 3, icon: 'credit-card',    color: 'text-red-500',    title: 'Overdue Supplier Bill',      body: 'SUP-2026-112 (Central Luzon Aggregates) of ₱86,500.00 is past due.',     time: '4h ago', read: false },
        { id: 4, icon: 'trending-up',    color: 'text-emerald-600',title: 'Invoice Payment Received',   body: '₱40,000.00 partial payment recorded for INV-2026-006.',                  time: '1d ago', read: true  },
    ];

    // ─── Storage Core ────────────────────────────────────────────────────────

    function initStore() {
        const raw = localStorage.getItem(STORAGE_KEY);
        if (!raw) {
            saveStore({
                settings: DEFAULT_SETTINGS,
                invoices: SEED_INVOICES,
                payables: SEED_PAYABLES,
                expenses: SEED_EXPENSES,
                transactions: SEED_TRANSACTIONS,
                budgets: SEED_BUDGETS,
                notifications: SEED_NOTIFICATIONS,
            });
        }
    }

    function getStore() {
        try {
            return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        } catch (e) {
            return {};
        }
    }

    function saveStore(data) {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    }

    function resetStore() {
        localStorage.removeItem(STORAGE_KEY);
        initStore();
    }

    // ─── Entity Accessors ────────────────────────────────────────────────────

    function getSettings()      { return { ...DEFAULT_SETTINGS, ...(getStore().settings || {}) }; }
    function saveSettings(obj)  { const s = getStore(); s.settings = obj; saveStore(s); }

    function getInvoices()      { return getStore().invoices || []; }
    function saveInvoices(l)    { const s = getStore(); s.invoices = l; saveStore(s); }

    function getPayables()      { return getStore().payables || []; }
    function savePayables(l)    { const s = getStore(); s.payables = l; saveStore(s); }

    function getExpenses()      { return getStore().expenses || []; }
    function saveExpenses(l)    { const s = getStore(); s.expenses = l; saveStore(s); }

    function getTransactions()  { return getStore().transactions || []; }
    function saveTransactions(l){ const s = getStore(); s.transactions = l; saveStore(s); }

    function getBudgets()       { return getStore().budgets || []; }
    function saveBudgets(l)     { const s = getStore(); s.budgets = l; saveStore(s); }

    function getNotifications() { return getStore().notifications || []; }
    function saveNotifications(l){ const s = getStore(); s.notifications = l; saveStore(s); }

    function generateId(prefix, list, field = 'id') {
        const nums = list.map(x => parseInt(String(x[field] || '').replace(/\D/g, ''), 10) || 0);
        const max = nums.length ? Math.max(...nums) : 0;
        return `${prefix}-${String(max + 1).padStart(3, '0')}`;
    }

    function generateNextInvoiceNo() {
        const settings = getSettings();
        const existing = getInvoices();
        let num = Number(settings.nextInvoiceNumber) || (existing.length + 1);
        const prefix = settings.invoicePrefix || 'INV-2026-';
        while (existing.some(i => i.invoiceNo === `${prefix}${String(num).padStart(3, '0')}`)) {
            num++;
        }
        return `${prefix}${String(num).padStart(3, '0')}`;
    }

    // ─── Consistent Cross-Module Computations ────────────────────────────────

    function computeInvoiceStatus(inv) {
        const total = Number(inv.total) || 0;
        const paid  = Number(inv.amountPaid) || 0;
        if (paid >= total && total > 0) return 'Paid';
        if (paid > 0 && paid < total) return 'Partially Paid';
        const today = todayStr(new Date());
        if (inv.dueDate && inv.dueDate < today) return 'Overdue';
        return 'Unpaid';
    }

    function computeDashboardMetrics() {
        const txns = getTransactions().filter(t => t.status !== 'Void');
        const invoices = getInvoices();
        const payables = getPayables();
        const expenses = getExpenses();

        const totalRevenue = txns.filter(t => t.type === 'Income').reduce((s, t) => s + (Number(t.amount) || 0), 0);
        const totalExpenses = txns.filter(t => t.type === 'Expense').reduce((s, t) => s + (Number(t.amount) || 0), 0);
        const netIncome = totalRevenue - totalExpenses;

        const totalAR = invoices.reduce((s, inv) => s + Math.max(0, (Number(inv.total) || 0) - (Number(inv.amountPaid) || 0)), 0);
        const totalAP = payables.reduce((s, b) => s + Math.max(0, (Number(b.total) || 0) - (Number(b.amountPaid) || 0)), 0);
        const outstandingInvoices = invoices.filter(inv => (Number(inv.total) || 0) - (Number(inv.amountPaid) || 0) > 0).length;
        const pendingExpenseCount = expenses.filter(e => e.status === 'Pending').length;

        return { totalRevenue, totalExpenses, netIncome, totalAR, totalAP, outstandingInvoices, pendingExpenseCount };
    }

    function getCategoryActualSpending(category) {
        // Compute current-month (2026-11) spending from completed Expense transactions for consistent Budget tracking
        return getTransactions()
            .filter(t => t.type === 'Expense' && t.status !== 'Void' && t.category === category && String(t.date || '').startsWith('2026-11'))
            .reduce((s, t) => s + (Number(t.amount) || 0), 0);
    }

    function recordInvoicePayment(invoiceId, amount, method = 'Bank Transfer', dateStr = null) {
        const invoices = getInvoices();
        const idx = invoices.findIndex(i => i.id === invoiceId);
        if (idx === -1) return false;
        const inv = invoices[idx];
        const balance = Math.max(0, Number(inv.total) - Number(inv.amountPaid));
        const pay = Math.min(balance, Math.max(0, Number(amount) || 0));
        if (pay <= 0) return false;

        inv.amountPaid = Math.round((Number(inv.amountPaid) + pay) * 100) / 100;
        inv.status = computeInvoiceStatus(inv);
        saveInvoices(invoices);

        // Mirror into Financial Transactions
        const txns = getTransactions();
        txns.unshift({
            id: generateId('TXN', txns, 'id'),
            refNo: `TXN-${new Date().getFullYear()}-${String(txns.length + 1101).padStart(4, '0')}`,
            date: dateStr || todayStr(new Date()),
            type: 'Income',
            category: 'Invoice Collection',
            description: `Payment for ${inv.invoiceNo} (${inv.customer})`,
            amount: pay,
            method,
            status: 'Completed',
            sourceId: inv.id,
        });
        saveTransactions(txns);
        return true;
    }

    function recordPayablePayment(billId, amount, method = 'Bank Transfer', dateStr = null) {
        const payables = getPayables();
        const idx = payables.findIndex(b => b.id === billId);
        if (idx === -1) return false;
        const bill = payables[idx];
        const balance = Math.max(0, Number(bill.total) - Number(bill.amountPaid));
        const pay = Math.min(balance, Math.max(0, Number(amount) || 0));
        if (pay <= 0) return false;

        bill.amountPaid = Math.round((Number(bill.amountPaid) + pay) * 100) / 100;
        bill.status = computeInvoiceStatus(bill);
        savePayables(payables);

        const txns = getTransactions();
        txns.unshift({
            id: generateId('TXN', txns, 'id'),
            refNo: `TXN-${new Date().getFullYear()}-${String(txns.length + 1101).padStart(4, '0')}`,
            date: dateStr || todayStr(new Date()),
            type: 'Expense',
            category: bill.category || 'Construction Materials',
            description: `Payment for ${bill.billNo} (${bill.supplier})`,
            amount: pay,
            method,
            status: 'Completed',
            sourceId: bill.id,
        });
        saveTransactions(txns);
        return true;
    }

    function syncApprovedExpenseToTransactions(exp) {
        const txns = getTransactions();
        const exists = txns.some(t => t.sourceId === exp.id);
        if (exp.status === 'Approved' && !exists) {
            txns.unshift({
                id: generateId('TXN', txns, 'id'),
                refNo: `TXN-${new Date().getFullYear()}-${String(txns.length + 1101).padStart(4, '0')}`,
                date: exp.date,
                type: 'Expense',
                category: exp.category,
                description: `${exp.description} (${exp.vendor})`,
                amount: Number(exp.amount) || 0,
                method: exp.method || 'Cash',
                status: 'Completed',
                sourceId: exp.id,
            });
            saveTransactions(txns);
        }
    }

    // ─── Formatting & UI Helpers ─────────────────────────────────────────────

    function todayStr(d) {
        const pad = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    }

    function formatDate(isoStr) {
        if (!isoStr) return '—';
        const parts = String(isoStr).split('-');
        if (parts.length !== 3) return isoStr;
        return `${parts[2]}/${parts[1]}/${parts[0]}`;
    }

    function formatPeso(amount) {
        const sym = getSettings().currencySymbol || '₱';
        const num = Number(amount) || 0;
        const sign = num < 0 ? '-' : '';
        return `${sign}${sym}${Math.abs(num).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function statusBadge(status) {
        const map = {
            'Paid':           'badge badge-success',
            'Completed':      'badge badge-success',
            'Approved':       'badge badge-success',
            'Income':         'badge badge-success',
            'Partially Paid': 'badge badge-info',
            'Pending':        'badge badge-warning',
            'Unpaid':         'badge badge-warning',
            'Overdue':        'badge badge-danger',
            'Rejected':       'badge badge-danger',
            'Expense':        'badge badge-danger',
            'Void':           'badge badge-neutral',
        };
        return `<span class="${map[status] || 'badge badge-neutral'}"><span class="badge-dot"></span>${escapeHtml(status)}</span>`;
    }

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const colors = { success: 'bg-emerald-600', error: 'bg-red-600', warning: 'bg-amber-500', info: 'bg-[#172B4D]' };
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-2.5 px-4 py-3 rounded-xl text-white text-sm font-medium shadow-lg ${colors[type] || colors.info} translate-y-2 opacity-0 transition-all duration-200`;
        toast.innerHTML = `<span>${escapeHtml(message)}</span>`;
        container.appendChild(toast);
        requestAnimationFrame(() => toast.classList.remove('translate-y-2', 'opacity-0'));
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2');
            setTimeout(() => toast.remove(), 250);
        }, 3200);
    }

    function showConfirm(title, message, onConfirm, type = 'danger') {
        const existing = document.getElementById('finance-confirm-modal');
        if (existing) existing.remove();
        const btnClass = type === 'danger' ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-[#172B4D] hover:bg-[#0F1E38] text-white';
        const modal = document.createElement('div');
        modal.id = 'finance-confirm-modal';
        modal.className = 'modal-backdrop fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[200] flex items-center justify-center p-4';
        modal.innerHTML = `
            <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full ${type === 'danger' ? 'bg-red-100' : 'bg-blue-100'} flex items-center justify-center shrink-0">
                        <i data-lucide="${type === 'danger' ? 'trash-2' : 'check-circle'}" class="w-5 h-5 ${type === 'danger' ? 'text-red-600' : 'text-blue-600'}"></i>
                    </div>
                    <h3 class="text-sm font-bold text-[#172B4D]">${escapeHtml(title)}</h3>
                </div>
                <p class="text-sm text-slate-600 mb-5 leading-relaxed">${escapeHtml(message)}</p>
                <div class="flex gap-3 justify-end">
                    <button id="fin-confirm-cancel" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                    <button id="fin-confirm-ok" class="px-4 py-2 rounded-xl text-sm font-semibold transition ${btnClass}">${type === 'danger' ? 'Delete' : 'Confirm'}</button>
                </div>
            </div>`;
        document.body.appendChild(modal);
        if (window.lucide) lucide.createIcons({ target: modal });
        document.getElementById('fin-confirm-cancel').addEventListener('click', () => modal.remove());
        document.getElementById('fin-confirm-ok').addEventListener('click', () => { modal.remove(); onConfirm(); });
    }

    function exportCSV(filename, headers, rows) {
        const csv = [headers, ...rows]
            .map(row => row.map(v => `"${String(v ?? '').replace(/"/g, '""')}"`).join(','))
            .join('\n');
        const a = document.createElement('a');
        a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent('\uFEFF' + csv);
        a.download = filename;
        a.click();
    }

    window.FinanceStore = {
        EXPENSE_CATEGORIES,
        INCOME_CATEGORIES,
        PAYMENT_METHODS,
        init: initStore,
        reset: resetStore,
        getSettings, saveSettings,
        getInvoices, saveInvoices,
        getPayables, savePayables,
        getExpenses, saveExpenses,
        getTransactions, saveTransactions,
        getBudgets, saveBudgets,
        getNotifications, saveNotifications,
        generateId, generateNextInvoiceNo,
        computeInvoiceStatus, computeDashboardMetrics, getCategoryActualSpending,
        recordInvoicePayment, recordPayablePayment, syncApprovedExpenseToTransactions,
        todayStr, formatDate, formatPeso, escapeHtml, statusBadge,
        showToast, showConfirm, exportCSV,
    };

    initStore();
})(window);
