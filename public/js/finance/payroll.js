/**
 * Phase 3 Finance — Payroll Management Controller
 * Handles Overview, Employee Salary Configuration, Payroll Processing,
 * Approval/Release workflow with Audit Logs, and Payslip Management.
 */
document.addEventListener('DOMContentLoaded', () => {
    const P = window.PayrollStore;
    const F = window.FinanceStore;
    if (!P || !F) return;

    let draftItems = [];
    let activePayslip = null;

    // ─── Tab Switching ───────────────────────────────────────────────────────
    window.switchPayrollTab = function (tab) {
        document.querySelectorAll('.pr-tab-btn').forEach(btn => {
            const isActive = btn.dataset.prTab === tab;
            btn.className = isActive
                ? 'pr-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold bg-[#172B4D] text-white transition'
                : 'pr-tab-btn px-3.5 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D] transition';
        });
        ['overview', 'employees', 'process', 'payslips'].forEach(panel => {
            document.getElementById(`pr-panel-${panel}`).classList.toggle('hidden', panel !== tab);
        });
        if (tab === 'overview')  renderOverview();
        if (tab === 'employees') renderEmployees();
        if (tab === 'process')   computeDraftPayroll();
        if (tab === 'payslips')  renderPayslips();
    };

    document.querySelectorAll('.pr-tab-btn').forEach(btn => {
        btn.addEventListener('click', () => window.switchPayrollTab(btn.dataset.prTab));
    });

    // ─── TAB 1: Overview ─────────────────────────────────────────────────────
    function renderOverview() {
        const emps = P.getPhase2Employees();
        const runs = P.getPayrollRuns();
        const latestActive = runs.find(r => r.status !== 'Cancelled') || { totalGross: 0, totalDeductions: 0, totalNet: 0 };
        const pendingCount = runs.filter(r => ['Draft', 'For Review', 'Pending Approval', 'Approved'].includes(r.status)).length;

        document.getElementById('pr-kpi-emps').textContent    = emps.length;
        document.getElementById('pr-kpi-gross').textContent   = P.formatPeso(latestActive.totalGross);
        document.getElementById('pr-kpi-ded').textContent     = P.formatPeso(latestActive.totalDeductions);
        document.getElementById('pr-kpi-net').textContent     = P.formatPeso(latestActive.totalNet);
        document.getElementById('pr-kpi-pending').textContent = pendingCount;

        const tbody = document.getElementById('pr-runs-tbody');
        tbody.innerHTML = runs.length === 0
            ? '<tr><td colspan="5" class="text-center py-10 text-xs text-slate-400">No payroll runs yet.</td></tr>'
            : runs.map(r => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${P.escapeHtml(r.id)}</td>
                    <td class="px-4 py-3.5">
                        <p class="text-sm font-semibold text-slate-800">${P.escapeHtml(r.periodLabel)}</p>
                        <p class="text-[11px] text-slate-400">${P.escapeHtml(r.periodType)} &bull; ${r.employeeCount} employees</p>
                    </td>
                    <td class="px-4 py-3.5 text-right text-sm font-bold text-[#172B4D] tabular-nums">${P.formatPeso(r.totalNet)}</td>
                    <td class="px-4 py-3.5">${P.payrollStatusBadge(r.status)}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-1.5">
                            <button onclick="openRunDetail('${r.id}')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">Review</button>
                            ${r.status === 'Pending Approval' ? `<button onclick="changeRunStatus('${r.id}','Approved')" class="px-2.5 py-1 rounded-lg bg-purple-100 hover:bg-purple-200 text-purple-700 text-xs font-semibold transition">Approve</button>` : ''}
                            ${r.status === 'Approved' ? `<button onclick="changeRunStatus('${r.id}','Released')" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">Release</button>` : ''}
                        </div>
                    </td>
                </tr>`).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.changeRunStatus = function (runId, newStatus) {
        const msgMap = {
            'For Review':       'Move this payroll run to For Review?',
            'Pending Approval': 'Submit this payroll run for Finance approval?',
            'Approved':         'Approve this payroll run? Once approved, it can be released to employees.',
            'Released':         'Release this payroll run? This will generate official payslips visible in the Staff Portal and record the payroll expense in Finance Transactions.',
            'Draft':            'Reject and return this payroll run back to Draft?',
            'Cancelled':        'Cancel this payroll run? This cannot be undone.',
        };
        F.showConfirm(`${newStatus} Payroll`, msgMap[newStatus] || `Change status to ${newStatus}?`, () => {
            P.transitionPayrollStatus(runId, newStatus);
            F.showToast(
                newStatus === 'Released'
                    ? 'Payroll released! Payslips are now available in the Staff Portal.'
                    : `Payroll status updated to ${newStatus}.`,
                newStatus === 'Cancelled' ? 'warning' : 'success'
            );
            document.getElementById('run-detail-modal').classList.add('hidden');
            renderOverview();
            renderPayslips();
        }, newStatus === 'Cancelled' ? 'danger' : 'info');
    };

    window.openRunDetail = function (runId) {
        const run = P.getPayrollRuns().find(r => r.id === runId);
        if (!run) return;
        document.getElementById('rd-title').textContent = `${run.id} — ${run.periodLabel}`;
        document.getElementById('rd-meta').textContent = `${run.periodType} · Pay Date: ${P.formatDate(run.payDate)} · Created by ${run.createdBy}`;

        const actions = [];
        if (run.status === 'Draft')            actions.push(`<button onclick="changeRunStatus('${run.id}','For Review')" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold">Move to Review</button>`);
        if (run.status === 'Draft' || run.status === 'For Review') actions.push(`<button onclick="changeRunStatus('${run.id}','Pending Approval')" class="px-3.5 py-2 rounded-xl bg-[#F59E0B] hover:bg-[#D97706] text-[#172B4D] text-xs font-bold">Submit for Approval</button>`);
        if (run.status === 'Pending Approval') {
            actions.push(`<button onclick="changeRunStatus('${run.id}','Approved')" class="px-3.5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold">Approve Payroll</button>`);
            actions.push(`<button onclick="changeRunStatus('${run.id}','Draft')" class="px-3.5 py-2 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold">Reject to Draft</button>`);
        }
        if (run.status === 'Approved')         actions.push(`<button onclick="changeRunStatus('${run.id}','Released')" class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Release Payroll &amp; Generate Payslips</button>`);
        if (!['Released', 'Cancelled'].includes(run.status)) actions.push(`<button onclick="changeRunStatus('${run.id}','Cancelled')" class="px-3.5 py-2 rounded-xl border border-red-200 text-red-600 hover:bg-red-50 text-xs font-semibold">Cancel Run</button>`);

        document.getElementById('rd-body').innerHTML = `
            <div class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200">
                <div class="flex items-center gap-3">
                    ${P.payrollStatusBadge(run.status)}
                    <span class="text-xs text-slate-600">Gross: <strong>${P.formatPeso(run.totalGross)}</strong> &bull; Deductions: <strong class="text-red-600">${P.formatPeso(run.totalDeductions)}</strong> &bull; Net: <strong class="text-emerald-700">${P.formatPeso(run.totalNet)}</strong></span>
                </div>
                <div class="flex flex-wrap gap-2">${actions.join('')}</div>
            </div>

            <div class="border border-slate-200 rounded-xl overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="text-left px-3 py-2.5 font-semibold text-slate-500">Employee</th>
                                <th class="text-right px-3 py-2.5 font-semibold text-slate-500">Basic</th>
                                <th class="text-right px-3 py-2.5 font-semibold text-slate-500">OT + Hol.</th>
                                <th class="text-right px-3 py-2.5 font-semibold text-slate-500">Allowances</th>
                                <th class="text-right px-3 py-2.5 font-semibold text-slate-500">Gross Pay</th>
                                <th class="text-right px-3 py-2.5 font-semibold text-slate-500">Deductions</th>
                                <th class="text-right px-3 py-2.5 font-semibold text-slate-500">Net Pay</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            ${(run.items || []).map(it => `
                                <tr>
                                    <td class="px-3 py-2.5 font-semibold text-slate-800">${P.escapeHtml(it.empName)} <span class="text-slate-400 font-normal">(${P.escapeHtml(it.empId)})</span></td>
                                    <td class="px-3 py-2.5 text-right tabular-nums">${P.formatPeso(it.basicPay)}</td>
                                    <td class="px-3 py-2.5 text-right tabular-nums">${P.formatPeso((Number(it.overtimePay)||0) + (Number(it.holidayPay)||0) + (Number(it.nightDiff)||0))}</td>
                                    <td class="px-3 py-2.5 text-right tabular-nums">${P.formatPeso(it.allowances)}</td>
                                    <td class="px-3 py-2.5 text-right font-semibold tabular-nums">${P.formatPeso(it.grossPay)}</td>
                                    <td class="px-3 py-2.5 text-right text-red-600 tabular-nums">${P.formatPeso(it.totalDeductions)}</td>
                                    <td class="px-3 py-2.5 text-right font-bold text-emerald-700 tabular-nums">${P.formatPeso(it.netPay)}</td>
                                </tr>`).join('')}
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A] mb-2">Payroll Audit History</h4>
                <div class="space-y-2">
                    ${(run.auditLog || []).map(log => `
                        <div class="flex items-start justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                            <div>
                                <p class="font-semibold text-slate-800">${P.escapeHtml(log.action)} <span class="font-normal text-slate-500">by ${P.escapeHtml(log.by)}</span></p>
                                <p class="text-slate-500 mt-0.5">${P.escapeHtml(log.note)}</p>
                            </div>
                            <span class="text-[11px] text-slate-400 shrink-0 tabular-nums">${P.escapeHtml(log.at)}</span>
                        </div>`).join('')}
                </div>
            </div>`;
        document.getElementById('run-detail-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    // ─── TAB 2: Employee Salaries ────────────────────────────────────────────
    function renderEmployees() {
        const q = document.getElementById('pr-emp-search').value.toLowerCase();
        const freq = document.getElementById('pr-emp-freq-filter').value;
        const emps = P.getPhase2Employees();

        const rows = emps.filter(emp => {
            const cfg = P.getEmployeeSalaryConfig(emp.id);
            const full = `${emp.id} ${emp.firstName} ${emp.lastName} ${emp.department} ${emp.position}`.toLowerCase();
            if (q && !full.includes(q)) return false;
            if (freq && cfg.payFrequency !== freq) return false;
            return true;
        });

        const tbody = document.getElementById('pr-emps-tbody');
        tbody.innerHTML = rows.map(emp => {
            const cfg = P.getEmployeeSalaryConfig(emp.id);
            return `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3.5 text-xs font-mono font-semibold text-slate-500">${P.escapeHtml(emp.id)}</td>
                    <td class="px-4 py-3.5 text-sm font-semibold text-slate-800">${P.escapeHtml(emp.firstName)} ${P.escapeHtml(emp.lastName)}</td>
                    <td class="px-4 py-3.5">
                        <p class="text-sm text-slate-700">${P.escapeHtml(emp.department)}</p>
                        <p class="text-[11px] text-slate-400">${P.escapeHtml(emp.position)}</p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-600">${P.escapeHtml(emp.type)}</td>
                    <td class="px-4 py-3.5 text-right text-sm font-bold text-[#172B4D] tabular-nums">${P.formatPeso(cfg.basicSalary)}</td>
                    <td class="px-4 py-3.5 text-xs font-medium text-slate-700">${P.escapeHtml(cfg.payFrequency)}</td>
                    <td class="px-4 py-3.5">${P.payrollStatusBadge(cfg.payrollStatus)}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-1.5">
                            <button onclick="openSalaryModal('${emp.id}')" class="px-2.5 py-1 rounded-lg bg-[#172B4D]/10 hover:bg-[#172B4D]/20 text-[#172B4D] text-xs font-semibold transition">Configure</button>
                        </div>
                    </td>
                </tr>`;
        }).join('');
    }

    window.openSalaryModal = function (empId) {
        const emp = P.getPhase2Employees().find(e => e.id === empId);
        const cfg = P.getEmployeeSalaryConfig(empId);
        if (!emp || !cfg) return;
        document.getElementById('sal-emp-label').textContent = `${emp.id} — ${emp.firstName} ${emp.lastName} (${emp.department} · ${emp.position})`;
        document.getElementById('sf-empId').value    = empId;
        document.getElementById('sf-basic').value    = cfg.basicSalary;
        document.getElementById('sf-freq').value     = cfg.payFrequency;
        document.getElementById('sf-status').value   = cfg.payrollStatus;
        document.getElementById('sf-al-rice').value  = cfg.allowances?.rice || 0;
        document.getElementById('sf-al-trans').value = cfg.allowances?.transport || 0;
        document.getElementById('sf-al-meal').value  = cfg.allowances?.meal || 0;
        document.getElementById('sf-al-other').value = cfg.allowances?.other || 0;
        document.getElementById('sf-d-sss').value    = cfg.deductions?.sss || 0;
        document.getElementById('sf-d-ph').value     = cfg.deductions?.philhealth || 0;
        document.getElementById('sf-d-pi').value     = cfg.deductions?.pagibig || 0;
        document.getElementById('sf-d-tax').value    = cfg.deductions?.tax || 0;
        document.getElementById('sf-d-ca').value     = cfg.deductions?.cashAdvance || 0;
        document.getElementById('sf-d-loan').value   = cfg.deductions?.loan || 0;
        document.getElementById('salary-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    document.getElementById('salary-form').addEventListener('submit', (e) => {
        e.preventDefault();
        const empId = document.getElementById('sf-empId').value;
        P.saveEmployeeSalaryConfig(empId, {
            basicSalary: Number(document.getElementById('sf-basic').value) || 0,
            payFrequency: document.getElementById('sf-freq').value,
            payrollStatus: document.getElementById('sf-status').value,
            allowances: {
                rice: Number(document.getElementById('sf-al-rice').value) || 0,
                transport: Number(document.getElementById('sf-al-trans').value) || 0,
                meal: Number(document.getElementById('sf-al-meal').value) || 0,
                other: Number(document.getElementById('sf-al-other').value) || 0,
            },
            deductions: {
                sss: Number(document.getElementById('sf-d-sss').value) || 0,
                philhealth: Number(document.getElementById('sf-d-ph').value) || 0,
                pagibig: Number(document.getElementById('sf-d-pi').value) || 0,
                tax: Number(document.getElementById('sf-d-tax').value) || 0,
                cashAdvance: Number(document.getElementById('sf-d-ca').value) || 0,
                loan: Number(document.getElementById('sf-d-loan').value) || 0,
                other: 0,
            },
        });
        document.getElementById('salary-modal').classList.add('hidden');
        F.showToast('Employee salary configuration updated.', 'success');
        renderEmployees();
    });

    // ─── TAB 3: Payroll Processing ───────────────────────────────────────────
    function renderPayrollAttendanceSummary(emps) {
        const A = window.FinanceAttendanceStore;
        const tbody = document.getElementById('proc-att-summary-tbody');
        if (!A || !tbody) return;
        const start = document.getElementById('proc-start').value;
        const end   = document.getElementById('proc-end').value;

        tbody.innerHTML = emps.map(emp => {
            const sum = A.getEmployeePeriodAttendanceSummary(emp.id, start, end);
            return `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-3 py-2.5 font-semibold text-slate-800">${P.escapeHtml(emp.firstName)} ${P.escapeHtml(emp.lastName)} <span class="text-[10px] text-slate-400 font-normal">(${P.escapeHtml(emp.id)})</span></td>
                    <td class="px-2 py-2.5 text-center tabular-nums">${sum.workingDays}</td>
                    <td class="px-2 py-2.5 text-center font-semibold text-emerald-600 tabular-nums">${sum.daysPresent}</td>
                    <td class="px-2 py-2.5 text-center font-semibold text-red-500 tabular-nums">${sum.daysAbsent}</td>
                    <td class="px-2 py-2.5 text-center text-amber-600 tabular-nums">${sum.lateInstances} / ${sum.totalLateMinutes}m</td>
                    <td class="px-2 py-2.5 text-right tabular-nums">${sum.regularHours}h</td>
                    <td class="px-2 py-2.5 text-right font-semibold text-emerald-700 tabular-nums" title="Approved OT: ${sum.approvedOvertime}h">${sum.totalOvertime}h</td>
                    <td class="px-2 py-2.5 text-center tabular-nums">${sum.approvedLeaveDays}d</td>
                    <td class="px-2 py-2.5 text-center">${sum.exceptions > 0 ? `<span class="badge badge-warning">${sum.exceptions} Review</span>` : '<span class="badge badge-success">Approved</span>'}</td>
                    <td class="px-3 py-2.5 text-center">
                        <button type="button" onclick="openPayrollAttDetails('${emp.id}')" class="px-2.5 py-1 rounded-lg bg-[#172B4D]/10 hover:bg-[#172B4D]/20 text-[#172B4D] text-[11px] font-semibold transition whitespace-nowrap">
                            View Attendance Details
                        </button>
                    </td>
                </tr>`;
        }).join('');
    }

    window.openPayrollAttDetails = function (empId) {
        const A = window.FinanceAttendanceStore;
        if (!A) return;
        const emp = P.getPhase2Employees().find(e => e.id === empId);
        const start = document.getElementById('proc-start').value;
        const end   = document.getElementById('proc-end').value;
        const sum   = A.getEmployeePeriodAttendanceSummary(empId, start, end);

        document.getElementById('pea-title').textContent = `${emp ? emp.firstName + ' ' + emp.lastName : empId} — Attendance Evidence`;
        document.getElementById('pea-sub').textContent   = `${empId} · ${sum.records.length} record(s) · Approved Overtime: ${sum.approvedOvertime}h`;
        document.getElementById('pea-body').innerHTML = sum.records.length === 0
            ? '<p class="text-sm text-slate-400 text-center py-8">No attendance records found for this employee.</p>'
            : sum.records.map(r => `
                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs">
                            <strong class="text-[#172B4D]">${A.formatDate(r.date)}</strong>
                            <span class="text-slate-500 ml-2">In: ${A.formatTime(r.timeIn)} &bull; Out: ${A.formatTime(r.timeOut)} &bull; ${r.totalHours}h (OT: ${r.overtimeHours}h, Late: ${r.lateMinutes}m)</span>
                        </div>
                        <div class="flex items-center gap-1.5">${A.attStatusBadge(r.effectiveStatus)} ${A.verifyBadge(r.verificationStatus)}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div class="bg-white rounded-xl border border-slate-200 p-2.5">
                            <p class="text-[10px] font-bold uppercase text-slate-400 mb-1.5">Time-In Selfie</p>
                            ${r.timeInPhoto ? `<img src="${r.timeInPhoto}" class="w-full h-36 object-cover rounded-lg border border-slate-200">` : '<p class="text-xs text-slate-400 py-8 text-center">No selfie uploaded</p>'}
                        </div>
                        <div class="bg-white rounded-xl border border-slate-200 p-2.5">
                            <p class="text-[10px] font-bold uppercase text-slate-400 mb-1.5">Time-Out Selfie</p>
                            ${r.timeOutPhoto ? `<img src="${r.timeOutPhoto}" class="w-full h-36 object-cover rounded-lg border border-slate-200">` : '<p class="text-xs text-slate-400 py-8 text-center">No selfie uploaded</p>'}
                        </div>
                    </div>
                </div>`).join('');

        document.getElementById('pr-emp-att-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    function computeDraftPayroll() {
        const periodType = document.getElementById('proc-type').value;
        const emps = P.getPhase2Employees().filter(e => {
            const cfg = P.getEmployeeSalaryConfig(e.id);
            return cfg && cfg.payrollStatus === 'Active';
        });
        const A = window.FinanceAttendanceStore;
        const start = document.getElementById('proc-start').value;
        const end   = document.getElementById('proc-end').value;

        renderPayrollAttendanceSummary(emps);

        draftItems = emps.map(emp => {
            const cfg = P.getEmployeeSalaryConfig(emp.id);
            // Only approved overtime from Attendance Monitoring is auto-included
            const overrides = {};
            if (A) {
                const sum = A.getEmployeePeriodAttendanceSummary(emp.id, start, end);
                overrides.overtimeHours = sum.approvedOvertime;
            }
            return P.calculateEmployeePayItem(emp, cfg, periodType, overrides);
        });
        renderDraftTable();
    }

    function renderDraftTable() {
        const tbody = document.getElementById('proc-tbody');
        tbody.innerHTML = draftItems.map((it, idx) => `
            <tr class="hover:bg-slate-50/50">
                <td class="px-3 py-2.5">
                    <p class="font-semibold text-slate-800">${P.escapeHtml(it.empName)}</p>
                    <p class="text-[10px] text-slate-400">${P.escapeHtml(it.empId)} · ${P.escapeHtml(it.department)}</p>
                </td>
                <td class="px-3 py-2.5 text-right tabular-nums">${P.formatPeso(it.basicPay)}</td>
                <td class="px-3 py-2.5 text-right">
                    <input type="number" step="10" min="0" value="${it.overtimePay}" data-idx="${idx}" data-field="overtimePay" class="proc-adj w-24 h-8 px-2 text-right text-xs border border-slate-200 rounded-lg">
                </td>
                <td class="px-3 py-2.5 text-right">
                    <input type="number" step="10" min="0" value="${it.holidayPay}" data-idx="${idx}" data-field="holidayPay" class="proc-adj w-24 h-8 px-2 text-right text-xs border border-slate-200 rounded-lg">
                </td>
                <td class="px-3 py-2.5 text-right tabular-nums">${P.formatPeso(it.allowances)}</td>
                <td class="px-3 py-2.5 text-right font-semibold tabular-nums">${P.formatPeso(it.grossPay)}</td>
                <td class="px-3 py-2.5 text-right text-red-600 tabular-nums">${P.formatPeso(it.totalDeductions)}</td>
                <td class="px-3 py-2.5 text-right font-bold text-emerald-700 tabular-nums">${P.formatPeso(it.netPay)}</td>
            </tr>`).join('');

        tbody.querySelectorAll('.proc-adj').forEach(inp => {
            inp.addEventListener('change', () => {
                const i = Number(inp.dataset.idx);
                const field = inp.dataset.field;
                draftItems[i][field] = Math.max(0, Number(inp.value) || 0);
                draftItems[i].grossPay = Math.round((draftItems[i].basicPay + draftItems[i].overtimePay + draftItems[i].holidayPay + draftItems[i].nightDiff + draftItems[i].allowances + draftItems[i].otherEarnings) * 100) / 100;
                draftItems[i].netPay = Math.round(Math.max(0, draftItems[i].grossPay - draftItems[i].totalDeductions) * 100) / 100;
                renderDraftTable();
            });
        });

        const sumGross = draftItems.reduce((s, i) => s + i.grossPay, 0);
        const sumDed   = draftItems.reduce((s, i) => s + i.totalDeductions, 0);
        const sumNet   = draftItems.reduce((s, i) => s + i.netPay, 0);
        document.getElementById('proc-sum-gross').textContent = P.formatPeso(sumGross);
        document.getElementById('proc-sum-ded').textContent   = P.formatPeso(sumDed);
        document.getElementById('proc-sum-net').textContent   = P.formatPeso(sumNet);

        // Validate duplicates live
        const periodLabel = document.getElementById('proc-label').value.trim();
        const dupes = P.findDuplicatePayroll(periodLabel, draftItems.map(i => i.empId));
        const dupAlert = document.getElementById('proc-dup-alert');
        if (dupes.length) {
            dupAlert.textContent = `Duplicate Payroll Detected: A payroll run for "${periodLabel}" already exists for ${dupes.length} employee(s). Change the period label to avoid duplicate processing.`;
            dupAlert.classList.remove('hidden');
        } else {
            dupAlert.classList.add('hidden');
        }
    }

    function saveProcessedPayroll(status) {
        const periodLabel = document.getElementById('proc-label').value.trim();
        if (!periodLabel) { F.showToast('Please enter a payroll period label.', 'error'); return; }
        if (!draftItems.length) { F.showToast('No active employees to process.', 'error'); return; }

        const dupes = P.findDuplicatePayroll(periodLabel, draftItems.map(i => i.empId));
        if (dupes.length) {
            F.showToast('Cannot process duplicate payroll for the same period.', 'error');
            return;
        }

        const run = P.createPayrollRun({
            periodType:  document.getElementById('proc-type').value,
            periodLabel,
            startDate:   document.getElementById('proc-start').value,
            endDate:     document.getElementById('proc-end').value,
            payDate:     document.getElementById('proc-paydate').value,
            items:       draftItems,
            status,
        });
        F.showToast(`Payroll run ${run.id} saved as ${status}.`, 'success');
        window.switchPayrollTab('overview');
    }

    document.getElementById('btn-compute-payroll').addEventListener('click', () => { computeDraftPayroll(); F.showToast('Recomputed from Phase 2 attendance & salary configs.', 'info'); });
    document.getElementById('proc-type').addEventListener('change', computeDraftPayroll);
    document.getElementById('proc-label').addEventListener('input', renderDraftTable);
    document.getElementById('btn-save-draft').addEventListener('click', () => saveProcessedPayroll('Draft'));
    document.getElementById('btn-submit-approval').addEventListener('click', () => saveProcessedPayroll('Pending Approval'));

    // ─── TAB 4: Payslip Management ───────────────────────────────────────────
    function renderPayslips() {
        const all = P.getPayslips();
        const periodSel = document.getElementById('ps-period-filter');
        const currentVal = periodSel.value;
        const periods = [...new Set(all.map(p => p.periodLabel))];
        periodSel.innerHTML = '<option value="">All Payroll Periods</option>' + periods.map(pr => `<option value="${P.escapeHtml(pr)}" ${pr === currentVal ? 'selected' : ''}>${P.escapeHtml(pr)}</option>`).join('');

        const q = document.getElementById('ps-search').value.toLowerCase();
        const selPeriod = periodSel.value;
        const rows = all.filter(p => {
            if (q && !`${p.payslipNo} ${p.empName} ${p.empId}`.toLowerCase().includes(q)) return false;
            if (selPeriod && p.periodLabel !== selPeriod) return false;
            return true;
        });

        const tbody = document.getElementById('ps-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="9" class="text-center py-12 text-sm text-slate-400">No released payslips found. Release an approved payroll run to generate payslips.</td></tr>'
            : rows.map(p => `
                <tr class="hover:bg-slate-50/60">
                    <td class="px-4 py-3.5 text-xs font-mono font-semibold text-[#172B4D]">${P.escapeHtml(p.payslipNo)}</td>
                    <td class="px-4 py-3.5">
                        <p class="text-sm font-semibold text-slate-800">${P.escapeHtml(p.empName)}</p>
                        <p class="text-[11px] text-slate-400">${P.escapeHtml(p.empId)} · ${P.escapeHtml(p.department)}</p>
                    </td>
                    <td class="px-4 py-3.5 text-xs text-slate-700">${P.escapeHtml(p.periodLabel)}</td>
                    <td class="px-4 py-3.5 text-right text-sm tabular-nums">${P.formatPeso(p.grossPay)}</td>
                    <td class="px-4 py-3.5 text-right text-sm text-red-600 tabular-nums">${P.formatPeso(p.totalDeductions)}</td>
                    <td class="px-4 py-3.5 text-right text-sm font-bold text-emerald-700 tabular-nums">${P.formatPeso(p.netPay)}</td>
                    <td class="px-4 py-3.5 text-xs text-slate-500">${P.formatDate(p.releaseDate)}</td>
                    <td class="px-4 py-3.5">${P.payrollStatusBadge(p.status)}</td>
                    <td class="px-4 py-3.5">
                        <div class="flex items-center justify-center gap-1">
                            <button onclick="openPayslipPreview('${p.id}')" class="p-1.5 rounded-lg hover:bg-blue-50 text-slate-500 hover:text-blue-600" title="View / Print / PDF"><i data-lucide="file-text" class="w-4 h-4"></i></button>
                        </div>
                    </td>
                </tr>`).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.openPayslipPreview = function (id) {
        const p = P.getPayslips().find(x => x.id === id);
        if (!p) return;
        activePayslip = p;
        document.getElementById('ps-printable-doc').innerHTML = P.renderPayslipDocumentHTML(p);
        document.getElementById('payslip-preview-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    document.getElementById('btn-ps-print').addEventListener('click', () => {
        const area = document.getElementById('print-area');
        area.innerHTML = document.getElementById('ps-printable-doc').innerHTML;
        document.body.classList.add('printing-modal');
        window.print();
        setTimeout(() => { document.body.classList.remove('printing-modal'); area.innerHTML = ''; }, 300);
    });

    document.getElementById('btn-ps-pdf').addEventListener('click', () => {
        if (!window.html2pdf) { window.print(); return; }
        const fname = `${activePayslip ? activePayslip.payslipNo : 'payslip'}.pdf`;
        html2pdf().set({ margin: 10, filename: fname, image: { type: 'jpeg', quality: 0.98 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' } })
            .from(document.getElementById('ps-printable-doc')).save();
        F.showToast(`Downloading ${fname}...`, 'info');
    });

    ['pr-emp-search', 'pr-emp-freq-filter'].forEach(id => document.getElementById(id).addEventListener('input', renderEmployees));
    ['ps-search', 'ps-period-filter'].forEach(id => document.getElementById(id).addEventListener('input', renderPayslips));

    renderOverview();
});
