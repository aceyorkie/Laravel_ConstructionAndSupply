/**
 * BuildCore Phase 2 & Phase 3 — Integrated Payroll & Payslip Store
 * Connects Phase 2 Staffing (employees & attendance in cs_erp_staffing_v1)
 * with Phase 3 Finance (transactions in cs_erp_finance_v1) and persists
 * salary configs, payroll runs, audit logs, and released payslips in cs_erp_payroll_v1.
 */
(function (window) {
    'use strict';

    const PAYROLL_KEY  = 'cs_erp_payroll_v1';
    const STAFFING_KEY = 'cs_erp_staffing_v1';
    const FINANCE_KEY  = 'cs_erp_finance_v1';

    // Default salary table by position so Phase 2 employees get realistic initial salary configs
    const POSITION_SALARY_MAP = {
        'General Manager':          65000,
        'Operations Supervisor':    38000,
        'Warehouse Manager':        34000,
        'HR Officer':               30000,
        'Purchasing Officer':       28000,
        'Accounting Staff':         26000,
        'Sales Representative':     24000,
        'Administrative Assistant': 22000,
        'Inventory Clerk':          20000,
        'Delivery Driver':          19500,
        'Warehouse Staff':          18000,
    };

    const FALLBACK_EMPLOYEES = [
        { id: 'EMP-001', firstName: 'Juan',    lastName: 'Dela Cruz',  department: 'Operations',           position: 'Operations Supervisor',   type: 'Regular',      status: 'Active' },
        { id: 'EMP-002', firstName: 'Maria',   lastName: 'Aquino',     department: 'Human Resources',      position: 'HR Officer',              type: 'Regular',      status: 'Active' },
        { id: 'EMP-003', firstName: 'Roberto', lastName: 'Lim',        department: 'Warehouse',            position: 'Warehouse Manager',       type: 'Regular',      status: 'Active' },
        { id: 'EMP-004', firstName: 'Elena',   lastName: 'Santos',     department: 'Purchasing',           position: 'Purchasing Officer',      type: 'Regular',      status: 'Active' },
        { id: 'EMP-005', firstName: 'Carlo',   lastName: 'Reyes',      department: 'Sales',                position: 'Sales Representative',    type: 'Regular',      status: 'Active' },
        { id: 'EMP-006', firstName: 'Lorna',   lastName: 'Cruz',       department: 'Finance',              position: 'Accounting Staff',        type: 'Regular',      status: 'Active' },
        { id: 'EMP-007', firstName: 'Danilo',  lastName: 'Flores',     department: 'Delivery & Logistics', position: 'Delivery Driver',         type: 'Regular',      status: 'Active' },
        { id: 'EMP-008', firstName: 'Ramon',   lastName: 'Villanueva', department: 'Management',           position: 'General Manager',         type: 'Regular',      status: 'Active' },
        { id: 'EMP-009', firstName: 'Ana',     lastName: 'Morales',    department: 'Warehouse',            position: 'Inventory Clerk',         type: 'Probationary', status: 'Active' },
        { id: 'EMP-010', firstName: 'Rico',    lastName: 'Pascual',    department: 'Warehouse',            position: 'Warehouse Staff',         type: 'Contractual',  status: 'Active' },
        { id: 'EMP-011', firstName: 'Shirley', lastName: 'Navarro',    department: 'Administration',       position: 'Administrative Assistant',type: 'Regular',      status: 'On Leave' },
        { id: 'EMP-012', firstName: 'Mark',    lastName: 'Espiritu',   department: 'Sales',                position: 'Sales Representative',    type: 'Part-Time',    status: 'Active' },
    ];

    // ─── Cross-Module Readers ────────────────────────────────────────────────

    function getPhase2Employees() {
        try {
            if (window.StaffingStore && typeof window.StaffingStore.getEmployees === 'function') {
                const list = window.StaffingStore.getEmployees();
                if (list && list.length) return list;
            }
            const raw = localStorage.getItem(STAFFING_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && Array.isArray(parsed.employees) && parsed.employees.length) {
                    return parsed.employees;
                }
            }
        } catch (e) {}
        return FALLBACK_EMPLOYEES;
    }

    function getPhase2Attendance() {
        try {
            if (window.StaffingStore && typeof window.StaffingStore.getAttendance === 'function') {
                return window.StaffingStore.getAttendance() || [];
            }
            const raw = localStorage.getItem(STAFFING_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                return Array.isArray(parsed.attendance) ? parsed.attendance : [];
            }
        } catch (e) {}
        return [];
    }

    function getCompanyInfo() {
        try {
            if (window.FinanceStore && typeof window.FinanceStore.getSettings === 'function') {
                return window.FinanceStore.getSettings();
            }
            const raw = localStorage.getItem(FINANCE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                if (parsed && parsed.settings) return parsed.settings;
            }
        } catch (e) {}
        return {
            companyName: 'BuildCore Construction & Supply',
            address: 'Lot 14 Block 3, McArthur Highway, Brgy. San Isidro, San Fernando, Pampanga',
            phone: '(045) 961-4820 / +63 917 842 1900',
            email: 'finance@buildcoresupply.ph',
            tin: '248-910-532-000',
            currencySymbol: '₱',
        };
    }

    // ─── Salary Config Builder ───────────────────────────────────────────────

    function buildDefaultConfigForEmployee(emp) {
        const monthlyBasic = POSITION_SALARY_MAP[emp.position] || 20000;
        const sss = Math.round(Math.min(1350, monthlyBasic * 0.045));
        const philhealth = Math.round(monthlyBasic * 0.025);
        const pagibig = 200;
        const tax = monthlyBasic > 25000 ? Math.round((monthlyBasic - 25000) * 0.15) : 0;

        return {
            empId: emp.id,
            basicSalary: monthlyBasic,
            payFrequency: 'Semi-Monthly',
            allowances: {
                rice: 1500,
                transport: 1000,
                meal: 0,
                other: 0,
            },
            deductions: {
                sss,
                philhealth,
                pagibig,
                tax,
                cashAdvance: 0,
                loan: 0,
                other: 0,
            },
            payrollStatus: emp.status === 'Terminated' || emp.status === 'Resigned' ? 'On Hold' : 'Active',
            updatedAt: '2026-11-01',
        };
    }

    function computePeriodFactor(periodType) {
        if (periodType === 'Semi-Monthly') return 0.5;
        if (periodType === 'Weekly') return 0.25;
        return 1;
    }

    function calculateEmployeePayItem(emp, config, periodType, overrides = {}) {
        const factor = computePeriodFactor(periodType);
        const baseForPeriod = Math.round((Number(config.basicSalary) || 0) * factor * 100) / 100;
        const hourlyRate = (Number(config.basicSalary) || 0) / (22 * 8);

        // Pull attendance info from Phase 2
        const attRecords = getPhase2Attendance().filter(a => a.empId === emp.id);
        const otHoursFromAtt = attRecords.reduce((sum, r) => sum + Math.max(0, (Number(r.hours) || 0) - 8), 0);
        const overtimeHours = overrides.overtimeHours !== undefined ? Number(overrides.overtimeHours) : Math.round(otHoursFromAtt * 10) / 10;

        const overtimePay = overrides.overtimePay !== undefined
            ? Number(overrides.overtimePay)
            : Math.round(overtimeHours * hourlyRate * 1.25 * 100) / 100;
        const holidayPay = Number(overrides.holidayPay || 0);
        const nightDiff  = Number(overrides.nightDiff  || 0);

        const totalMonthlyAllowances =
            (Number(config.allowances?.rice) || 0) +
            (Number(config.allowances?.transport) || 0) +
            (Number(config.allowances?.meal) || 0) +
            (Number(config.allowances?.other) || 0);
        const allowances = overrides.allowances !== undefined
            ? Number(overrides.allowances)
            : Math.round(totalMonthlyAllowances * factor * 100) / 100;
        const otherEarnings = Number(overrides.otherEarnings || 0);

        const grossPay = Math.round((baseForPeriod + overtimePay + holidayPay + nightDiff + allowances + otherEarnings) * 100) / 100;

        const sss        = overrides.sss        !== undefined ? Number(overrides.sss)        : Math.round((Number(config.deductions?.sss) || 0) * factor * 100) / 100;
        const philhealth = overrides.philhealth !== undefined ? Number(overrides.philhealth) : Math.round((Number(config.deductions?.philhealth) || 0) * factor * 100) / 100;
        const pagibig    = overrides.pagibig    !== undefined ? Number(overrides.pagibig)    : Math.round((Number(config.deductions?.pagibig) || 0) * factor * 100) / 100;
        const tax        = overrides.tax        !== undefined ? Number(overrides.tax)        : Math.round((Number(config.deductions?.tax) || 0) * factor * 100) / 100;
        const cashAdvance = overrides.cashAdvance !== undefined ? Number(overrides.cashAdvance) : Number(config.deductions?.cashAdvance || 0);
        const loan        = overrides.loan        !== undefined ? Number(overrides.loan)        : Number(config.deductions?.loan || 0);
        const otherDed    = overrides.otherDed    !== undefined ? Number(overrides.otherDed)    : Number(config.deductions?.other || 0);

        const totalDeductions = Math.round((sss + philhealth + pagibig + tax + cashAdvance + loan + otherDed) * 100) / 100;
        const netPay = Math.round(Math.max(0, grossPay - totalDeductions) * 100) / 100;

        return {
            empId: emp.id,
            empName: `${emp.firstName} ${emp.lastName}`,
            department: emp.department,
            position: emp.position,
            employmentType: emp.type,
            basicPay: baseForPeriod,
            overtimeHours,
            overtimePay,
            holidayPay,
            nightDiff,
            allowances,
            otherEarnings,
            grossPay,
            sss,
            philhealth,
            pagibig,
            tax,
            cashAdvance,
            loan,
            otherDed,
            totalDeductions,
            netPay,
        };
    }

    // ─── Store Init & Seed ───────────────────────────────────────────────────

    function initStore() {
        const raw = localStorage.getItem(PAYROLL_KEY);
        if (raw) {
            // Ensure any newly created Phase 2 employees automatically get a salary config
            try {
                const parsed = JSON.parse(raw);
                const emps = getPhase2Employees();
                let changed = false;
                parsed.salaryConfigs = parsed.salaryConfigs || {};
                emps.forEach(emp => {
                    if (!parsed.salaryConfigs[emp.id]) {
                        parsed.salaryConfigs[emp.id] = buildDefaultConfigForEmployee(emp);
                        changed = true;
                    }
                });
                if (changed) localStorage.setItem(PAYROLL_KEY, JSON.stringify(parsed));
            } catch (e) {}
            return;
        }

        const emps = getPhase2Employees();
        const salaryConfigs = {};
        emps.forEach(emp => { salaryConfigs[emp.id] = buildDefaultConfigForEmployee(emp); });

        // Seed 1 Released Historical Payroll Run (Nov 1–15, 2026) + its Released Payslips
        const run1Items = emps.map((emp, idx) =>
            calculateEmployeePayItem(emp, salaryConfigs[emp.id], 'Semi-Monthly', {
                overtimeHours: idx % 3 === 0 ? 4 : 2,
                holidayPay: idx % 4 === 0 ? 850 : 0,
            })
        );
        const run1 = summarizeRun({
            id: 'PR-2026-001',
            periodType: 'Semi-Monthly',
            periodLabel: 'Nov 1–15, 2026',
            startDate: '2026-11-01',
            endDate: '2026-11-15',
            payDate: '2026-11-15',
            status: 'Released',
            items: run1Items,
            createdBy: 'Lorna Cruz (Finance Officer)',
            createdAt: '2026-11-13 09:30',
            releasedAt: '2026-11-15 10:00',
            auditLog: [
                { action: 'Created Payroll Draft',  by: 'Lorna Cruz', at: '2026-11-13 09:30', note: 'Generated from Phase 2 attendance records.' },
                { action: 'Submitted for Approval', by: 'Lorna Cruz', at: '2026-11-14 14:10', note: 'Verified overtime & statutory contributions.' },
                { action: 'Approved Payroll',       by: 'Ramon Villanueva', at: '2026-11-14 16:45', note: 'Approved for release.' },
                { action: 'Released Payroll',       by: 'Lorna Cruz', at: '2026-11-15 10:00', note: 'Payslips generated and published to Staff Portal.' },
            ],
        });

        const seedPayslips = run1Items.map((it, idx) => ({
            id: `PS-00${idx + 1}`.replace('PS-0010', 'PS-010').replace('PS-0011', 'PS-011').replace('PS-0012', 'PS-012'),
            payslipNo: `PS-2026-${String(idx + 1).padStart(4, '0')}`,
            runId: run1.id,
            empId: it.empId,
            empName: it.empName,
            department: it.department,
            position: it.position,
            employmentType: it.employmentType,
            periodType: run1.periodType,
            periodLabel: run1.periodLabel,
            paymentDate: run1.payDate,
            releaseDate: '2026-11-15',
            status: 'Released',
            ...it,
        }));

        // Seed 1 Pending Approval Run (Nov 16–30, 2026) — NOT visible in Staff Portal until Released!
        const run2Items = emps.map((emp, idx) =>
            calculateEmployeePayItem(emp, salaryConfigs[emp.id], 'Semi-Monthly', {
                overtimeHours: idx % 2 === 0 ? 3 : 1,
            })
        );
        const run2 = summarizeRun({
            id: 'PR-2026-002',
            periodType: 'Semi-Monthly',
            periodLabel: 'Nov 16–30, 2026',
            startDate: '2026-11-16',
            endDate: '2026-11-30',
            payDate: '2026-11-30',
            status: 'Pending Approval',
            items: run2Items,
            createdBy: 'Lorna Cruz (Finance Officer)',
            createdAt: '2026-11-29 11:15',
            releasedAt: null,
            auditLog: [
                { action: 'Created Payroll Draft',  by: 'Lorna Cruz', at: '2026-11-29 11:15', note: 'Computed from Phase 2 attendance records.' },
                { action: 'Submitted for Approval', by: 'Lorna Cruz', at: '2026-11-29 15:20', note: 'Ready for Finance approval and release.' },
            ],
        });

        saveStore({
            salaryConfigs,
            payrollRuns: [run2, run1],
            payslips: seedPayslips,
        });
    }

    function summarizeRun(run) {
        const items = run.items || [];
        return {
            ...run,
            employeeCount: items.length,
            totalGross:      Math.round(items.reduce((s, i) => s + (Number(i.grossPay) || 0), 0) * 100) / 100,
            totalDeductions: Math.round(items.reduce((s, i) => s + (Number(i.totalDeductions) || 0), 0) * 100) / 100,
            totalNet:        Math.round(items.reduce((s, i) => s + (Number(i.netPay) || 0), 0) * 100) / 100,
        };
    }

    function getStore() {
        try {
            return JSON.parse(localStorage.getItem(PAYROLL_KEY)) || {};
        } catch (e) {
            return {};
        }
    }

    function saveStore(data) {
        localStorage.setItem(PAYROLL_KEY, JSON.stringify(data));
    }

    // ─── Accessors ───────────────────────────────────────────────────────────

    function getSalaryConfigs() {
        initStore();
        return getStore().salaryConfigs || {};
    }

    function getEmployeeSalaryConfig(empId) {
        const configs = getSalaryConfigs();
        if (configs[empId]) return configs[empId];
        const emp = getPhase2Employees().find(e => e.id === empId);
        return emp ? buildDefaultConfigForEmployee(emp) : null;
    }

    function saveEmployeeSalaryConfig(empId, config) {
        const s = getStore();
        s.salaryConfigs = s.salaryConfigs || {};
        s.salaryConfigs[empId] = { ...config, empId, updatedAt: todayStr(new Date()) };
        saveStore(s);
    }

    function getPayrollRuns() {
        return getStore().payrollRuns || [];
    }

    function savePayrollRuns(runs) {
        const s = getStore();
        s.payrollRuns = runs;
        saveStore(s);
    }

    function getPayslips() {
        return getStore().payslips || [];
    }

    function savePayslips(list) {
        const s = getStore();
        s.payslips = list;
        saveStore(s);
    }

    // Strictly scoped for Staff Portal: ONLY Released payslips belonging to that empId
    function getReleasedPayslipsForEmployee(empId) {
        if (!empId) return [];
        return getPayslips()
            .filter(p => p.empId === empId && p.status === 'Released')
            .sort((a, b) => String(b.releaseDate || '').localeCompare(String(a.releaseDate || '')));
    }

    // Duplicate prevention: checks if any employee in empIds already has a non-cancelled run for the same periodLabel
    function findDuplicatePayroll(periodLabel, empIds) {
        const activeRuns = getPayrollRuns().filter(r => r.status !== 'Cancelled' && r.periodLabel.toLowerCase() === periodLabel.toLowerCase());
        const duplicates = [];
        activeRuns.forEach(r => {
            (r.items || []).forEach(it => {
                if (empIds.includes(it.empId)) duplicates.push(`${it.empName} (${r.id})`);
            });
        });
        return duplicates;
    }

    function createPayrollRun({ periodType, periodLabel, startDate, endDate, payDate, items, status = 'Draft' }) {
        const runs = getPayrollRuns();
        const nextNum = runs.reduce((m, r) => Math.max(m, parseInt(String(r.id).replace(/\D/g, ''), 10) || 0), 2026000) + 1;
        const id = `PR-2026-${String(runs.length + 1).padStart(3, '0')}`;
        const nowStamp = `${todayStr(new Date())} ${new Date().toTimeString().slice(0, 5)}`;

        const run = summarizeRun({
            id: runs.some(r => r.id === id) ? `PR-${nextNum}` : id,
            periodType,
            periodLabel,
            startDate,
            endDate,
            payDate,
            status,
            items,
            createdBy: 'Lorna Cruz (Finance Officer)',
            createdAt: nowStamp,
            releasedAt: null,
            auditLog: [
                { action: `Created Payroll (${status})`, by: 'Lorna Cruz', at: nowStamp, note: `${items.length} employee(s) included for ${periodLabel}.` },
            ],
        });

        runs.unshift(run);
        savePayrollRuns(runs);
        return run;
    }

    function transitionPayrollStatus(runId, newStatus, note = '') {
        const runs = getPayrollRuns();
        const idx = runs.findIndex(r => r.id === runId);
        if (idx === -1) return null;

        const run = runs[idx];
        const nowStamp = `${todayStr(new Date())} ${new Date().toTimeString().slice(0, 5)}`;
        run.status = newStatus;
        run.auditLog = run.auditLog || [];
        run.auditLog.push({
            action: `Status changed to ${newStatus}`,
            by: 'Lorna Cruz (Finance Officer)',
            at: nowStamp,
            note: note || `Payroll run ${run.id} marked as ${newStatus}.`,
        });

        if (newStatus === 'Released') {
            run.releasedAt = nowStamp;
            generatePayslipsForRun(run);
            recordPayrollInFinanceLedger(run);
            notifyEmployeesOfPayslip(run);
        }

        runs[idx] = run;
        savePayrollRuns(runs);
        return run;
    }

    function generatePayslipsForRun(run) {
        const existing = getPayslips();
        const alreadyForRun = new Set(existing.filter(p => p.runId === run.id).map(p => p.empId));
        let seq = existing.length;
        const relDate = todayStr(new Date());

        const added = [];
        (run.items || []).forEach(it => {
            if (alreadyForRun.has(it.empId)) return;
            seq++;
            added.push({
                id: `PS-${Date.now()}-${seq}`,
                payslipNo: `PS-2026-${String(seq).padStart(4, '0')}`,
                runId: run.id,
                empId: it.empId,
                empName: it.empName,
                department: it.department,
                position: it.position,
                employmentType: it.employmentType,
                periodType: run.periodType,
                periodLabel: run.periodLabel,
                paymentDate: run.payDate,
                releaseDate: relDate,
                status: 'Released',
                ...it,
            });
        });

        if (added.length) {
            savePayslips([...added, ...existing]);
        }
    }

    function recordPayrollInFinanceLedger(run) {
        try {
            if (window.FinanceStore && typeof window.FinanceStore.getTransactions === 'function') {
                const txns = window.FinanceStore.getTransactions();
                if (!txns.some(t => t.sourceId === run.id)) {
                    txns.unshift({
                        id: window.FinanceStore.generateId('TXN', txns, 'id'),
                        refNo: `PAY-${run.id}`,
                        date: todayStr(new Date()),
                        type: 'Expense',
                        category: 'Salaries and Wages',
                        description: `Released Payroll ${run.id} (${run.periodLabel} — ${run.employeeCount} staff)`,
                        amount: run.totalNet,
                        method: 'Bank Transfer',
                        status: 'Completed',
                        sourceId: run.id,
                    });
                    window.FinanceStore.saveTransactions(txns);
                }
            }
        } catch (e) {}
    }

    function notifyEmployeesOfPayslip(run) {
        try {
            const raw = localStorage.getItem(STAFFING_KEY);
            if (!raw) return;
            const parsed = JSON.parse(raw);
            parsed.staffNotifications = parsed.staffNotifications || [];
            (run.items || []).forEach(it => {
                parsed.staffNotifications.unshift({
                    id: `SN-PAY-${run.id}-${it.empId}`,
                    empId: it.empId,
                    category: 'HR Announcement',
                    icon: 'wallet',
                    color: 'text-emerald-600',
                    title: `Payslip Released (${run.periodLabel})`,
                    body: `Your payslip for ${run.periodLabel} (Net Pay: ${formatPeso(it.netPay)}) is now available in My Payslips.`,
                    time: 'Just now',
                    read: false,
                });
            });
            localStorage.setItem(STAFFING_KEY, JSON.stringify(parsed));
        } catch (e) {}
    }

    // ─── Shared Professional Payslip Document Renderer ───────────────────────

    function renderPayslipDocumentHTML(p) {
        const company = getCompanyInfo();
        return `
        <div class="bg-white text-[#263238] space-y-6">
            <!-- Company Header -->
            <div class="flex flex-col sm:flex-row justify-between items-start gap-4 pb-5 border-b-2 border-[#172B4D]">
                <div class="flex items-center gap-3.5">
                    <img src="/images/logo.svg" alt="Company Logo" class="w-12 h-12 rounded-xl border border-slate-200 shrink-0">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#172B4D] tracking-tight">${escapeHtml(company.companyName)}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">${escapeHtml(company.address)}</p>
                        <p class="text-xs text-slate-500">${escapeHtml(company.phone)} &bull; ${escapeHtml(company.email)}</p>
                    </div>
                </div>
                <div class="sm:text-right">
                    <p class="text-xl font-extrabold text-[#172B4D] tracking-tight">PAYSLIP</p>
                    <p class="text-xs font-mono font-bold text-[#F59E0B] mt-0.5">${escapeHtml(p.payslipNo)}</p>
                    <p class="text-[11px] text-slate-400 mt-1">Generated: ${formatDate(p.releaseDate || todayStr(new Date()))}</p>
                </div>
            </div>

            <!-- Employee Information -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 bg-slate-50 rounded-xl p-4 border border-slate-200/80 text-xs">
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Employee Name</p><p class="font-bold text-[#172B4D] mt-0.5">${escapeHtml(p.empName)}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Employee ID</p><p class="font-mono font-semibold text-slate-800 mt-0.5">${escapeHtml(p.empId)}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Department</p><p class="font-semibold text-slate-800 mt-0.5">${escapeHtml(p.department)}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Position</p><p class="font-semibold text-slate-800 mt-0.5">${escapeHtml(p.position)}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Employment Type</p><p class="font-semibold text-slate-800 mt-0.5">${escapeHtml(p.employmentType || 'Regular')}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Payroll Period</p><p class="font-semibold text-slate-800 mt-0.5">${escapeHtml(p.periodLabel)}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Payment Date</p><p class="font-semibold text-slate-800 mt-0.5">${formatDate(p.paymentDate)}</p></div>
                <div><p class="text-[10px] font-semibold uppercase text-slate-400">Pay Frequency</p><p class="font-semibold text-slate-800 mt-0.5">${escapeHtml(p.periodType || 'Semi-Monthly')}</p></div>
            </div>

            <!-- Earnings & Deductions Side by Side -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Earnings -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-[#172B4D] text-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider">Earnings</div>
                    <div class="divide-y divide-slate-100 text-xs">
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Basic Salary</span><span class="font-semibold tabular-nums">${formatPeso(p.basicPay)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Overtime Pay (${p.overtimeHours || 0} hrs)</span><span class="font-semibold tabular-nums">${formatPeso(p.overtimePay)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Holiday Pay</span><span class="font-semibold tabular-nums">${formatPeso(p.holidayPay)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Night Differential</span><span class="font-semibold tabular-nums">${formatPeso(p.nightDiff)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Allowances</span><span class="font-semibold tabular-nums">${formatPeso(p.allowances)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Other Earnings</span><span class="font-semibold tabular-nums">${formatPeso(p.otherEarnings)}</span></div>
                        <div class="flex justify-between px-4 py-3 bg-emerald-50/70 font-bold text-emerald-800"><span>Total Gross Pay</span><span class="tabular-nums">${formatPeso(p.grossPay)}</span></div>
                    </div>
                </div>

                <!-- Deductions -->
                <div class="border border-slate-200 rounded-xl overflow-hidden">
                    <div class="bg-[#3B5B7A] text-white px-4 py-2.5 text-xs font-bold uppercase tracking-wider">Deductions</div>
                    <div class="divide-y divide-slate-100 text-xs">
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">SSS Contribution</span><span class="font-semibold tabular-nums">${formatPeso(p.sss)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">PhilHealth Contribution</span><span class="font-semibold tabular-nums">${formatPeso(p.philhealth)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Pag-IBIG Contribution</span><span class="font-semibold tabular-nums">${formatPeso(p.pagibig)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Withholding Tax</span><span class="font-semibold tabular-nums">${formatPeso(p.tax)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Cash Advances</span><span class="font-semibold tabular-nums">${formatPeso(p.cashAdvance)}</span></div>
                        <div class="flex justify-between px-4 py-2.5"><span class="text-slate-600">Loans &amp; Other Deductions</span><span class="font-semibold tabular-nums">${formatPeso((Number(p.loan) || 0) + (Number(p.otherDed) || 0))}</span></div>
                        <div class="flex justify-between px-4 py-3 bg-red-50/70 font-bold text-red-700"><span>Total Deductions</span><span class="tabular-nums">${formatPeso(p.totalDeductions)}</span></div>
                    </div>
                </div>
            </div>

            <!-- Final Computation -->
            <div class="rounded-2xl bg-[#172B4D] text-white p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex flex-wrap gap-6 text-xs">
                    <div><p class="text-slate-300 uppercase">Gross Pay</p><p class="text-sm font-bold tabular-nums mt-0.5">${formatPeso(p.grossPay)}</p></div>
                    <div><p class="text-slate-300 uppercase">Total Deductions</p><p class="text-sm font-bold text-amber-300 tabular-nums mt-0.5">-${formatPeso(p.totalDeductions)}</p></div>
                </div>
                <div class="sm:text-right">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-[#F59E0B]">Net Pay</p>
                    <p class="text-2xl font-extrabold tabular-nums">${formatPeso(p.netPay)}</p>
                </div>
            </div>

            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-2 border-t border-slate-100">
                <span>This is a computer-generated payslip from BuildCore Finance Management.</span>
                <span>Run Ref: ${escapeHtml(p.runId)}</span>
            </div>
        </div>`;
    }

    // ─── Formatting Helpers ──────────────────────────────────────────────────

    function todayStr(d) {
        const pad = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    }

    function formatDate(isoStr) {
        if (!isoStr) return '—';
        const parts = String(isoStr).split('-');
        return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : isoStr;
    }

    function formatPeso(amount) {
        const num = Number(amount) || 0;
        const sign = num < 0 ? '-' : '';
        return `${sign}₱${Math.abs(num).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function payrollStatusBadge(status) {
        const map = {
            'Draft':            'badge badge-neutral',
            'For Review':       'badge badge-info',
            'Pending Approval': 'badge badge-warning',
            'Approved':         'badge badge-purple',
            'Released':         'badge badge-success',
            'Cancelled':        'badge badge-danger',
            'Active':           'badge badge-success',
            'On Hold':          'badge badge-warning',
        };
        return `<span class="${map[status] || 'badge badge-neutral'}"><span class="badge-dot"></span>${escapeHtml(status)}</span>`;
    }

    window.PayrollStore = {
        init: initStore,
        getPhase2Employees,
        getPhase2Attendance,
        getSalaryConfigs,
        getEmployeeSalaryConfig,
        saveEmployeeSalaryConfig,
        calculateEmployeePayItem,
        getPayrollRuns,
        createPayrollRun,
        transitionPayrollStatus,
        findDuplicatePayroll,
        getPayslips,
        getReleasedPayslipsForEmployee,
        renderPayslipDocumentHTML,
        payrollStatusBadge,
        formatPeso,
        formatDate,
        todayStr,
        escapeHtml,
    };

    initStore();
})(window);
