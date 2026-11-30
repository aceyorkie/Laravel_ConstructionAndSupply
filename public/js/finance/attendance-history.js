document.addEventListener('DOMContentLoaded', () => {
    const A = window.FinanceAttendanceStore;
    const F = window.FinanceStore;
    if (!A || !F) return;

    let viewMode = 'daily';
    let lastExport = { headers: [], rows: [] };

    const empSel = document.getElementById('ah-emp');
    const deptSel = document.getElementById('ah-dept');
    A.getEmployees().forEach(e => {
        empSel.innerHTML += `<option value="${A.escapeHtml(e.id)}">${A.escapeHtml(e.firstName)} ${A.escapeHtml(e.lastName)} (${A.escapeHtml(e.id)})</option>`;
    });
    [...new Set(A.getEmployees().map(e => e.department).filter(Boolean))].forEach(d => {
        deptSel.innerHTML += `<option value="${A.escapeHtml(d)}">${A.escapeHtml(d)}</option>`;
    });

    function getFiltered() {
        const empId  = empSel.value;
        const dept   = deptSel.value;
        const from   = document.getElementById('ah-from').value;
        const to     = document.getElementById('ah-to').value;
        const month  = document.getElementById('ah-month').value;
        const status = document.getElementById('ah-status').value;

        return A.getEnrichedAttendance().filter(r => {
            if (empId  && r.empId !== empId) return false;
            if (dept   && r.department !== dept) return false;
            if (from   && r.date < from) return false;
            if (to     && r.date > to) return false;
            if (month  && String(r.date).split('-')[1] !== month) return false;
            if (status && r.effectiveStatus !== status) return false;
            return true;
        });
    }

    function render() {
        const recs = getFiltered();
        const thead = document.getElementById('ah-thead');
        const tbody = document.getElementById('ah-tbody');
        const title = document.getElementById('ah-table-title');
        const count = document.getElementById('ah-table-count');

        if (viewMode === 'daily') {
            title.textContent = 'Daily Attendance History';
            count.textContent = `${recs.length} attendance record(s)`;
            thead.innerHTML = `<tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Date</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Employee</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Time-In</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Time-Out</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Total Hours</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Late (min)</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Overtime</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Attendance</th>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Verification</th>
            </tr>`;
            tbody.innerHTML = recs.length === 0
                ? '<tr><td colspan="9" class="text-center py-12 text-sm text-slate-400">No attendance history records match your filters.</td></tr>'
                : recs.map(r => `
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">${A.formatDate(r.date)}</td>
                        <td class="px-4 py-3"><p class="text-sm font-semibold text-slate-800">${A.escapeHtml(r.empName)}</p><p class="text-[11px] text-slate-400">${A.escapeHtml(r.empId)} · ${A.escapeHtml(r.department)}</p></td>
                        <td class="px-4 py-3 text-xs font-semibold tabular-nums">${A.formatTime(r.timeIn)}</td>
                        <td class="px-4 py-3 text-xs font-semibold tabular-nums">${A.formatTime(r.timeOut)}</td>
                        <td class="px-4 py-3 text-right text-xs font-semibold tabular-nums">${r.totalHours}h</td>
                        <td class="px-4 py-3 text-right text-xs text-amber-600 font-semibold tabular-nums">${r.lateMinutes}m</td>
                        <td class="px-4 py-3 text-right text-xs text-emerald-700 font-semibold tabular-nums">${r.overtimeHours}h</td>
                        <td class="px-4 py-3">${A.attStatusBadge(r.effectiveStatus)}</td>
                        <td class="px-4 py-3">${A.verifyBadge(r.verificationStatus)}</td>
                    </tr>`).join('');
            lastExport = {
                headers: ['Date', 'Employee ID', 'Employee Name', 'Department', 'Time-In', 'Time-Out', 'Total Hours', 'Late Minutes', 'Overtime Hours', 'Attendance Status', 'Verification Status'],
                rows: recs.map(r => [A.formatDate(r.date), r.empId, r.empName, r.department, A.formatTime(r.timeIn), A.formatTime(r.timeOut), r.totalHours, r.lateMinutes, r.overtimeHours, r.effectiveStatus, r.verificationStatus]),
            };
        } else {
            // Group by Employee (Weekly or Monthly summary)
            title.textContent = viewMode === 'weekly' ? 'Weekly Attendance Summary (By Employee)' : 'Monthly Attendance Summary (By Employee)';
            const byEmp = {};
            recs.forEach(r => {
                if (!byEmp[r.empId]) {
                    byEmp[r.empId] = { empId: r.empId, empName: r.empName, department: r.department, present: 0, absent: 0, lateCount: 0, lateMins: 0, totalHours: 0, overtime: 0, exceptions: 0 };
                }
                const g = byEmp[r.empId];
                if (['Present', 'Late', 'Half-Day'].includes(r.effectiveStatus)) g.present++;
                if (r.effectiveStatus === 'Absent') g.absent++;
                if (r.lateMinutes > 0 || r.effectiveStatus === 'Late') g.lateCount++;
                g.lateMins += r.lateMinutes || 0;
                g.totalHours = Math.round((g.totalHours + (r.totalHours || 0)) * 100) / 100;
                g.overtime   = Math.round((g.overtime + (r.overtimeHours || 0)) * 100) / 100;
                if (['Pending Review', 'Flagged'].includes(r.verificationStatus) || r.effectiveStatus === 'Incomplete') g.exceptions++;
            });
            const grouped = Object.values(byEmp);
            count.textContent = `${grouped.length} employee summary row(s)`;
            thead.innerHTML = `<tr>
                <th class="text-left px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Employee</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Present</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Absent</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Late Count</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Late Mins</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Total Hours</th>
                <th class="text-right px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Overtime</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-500 uppercase">Exceptions</th>
            </tr>`;
            tbody.innerHTML = grouped.length === 0
                ? '<tr><td colspan="8" class="text-center py-12 text-sm text-slate-400">No summary data available.</td></tr>'
                : grouped.map(g => `
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3"><p class="text-sm font-semibold text-slate-800">${A.escapeHtml(g.empName)}</p><p class="text-[11px] text-slate-400">${A.escapeHtml(g.empId)} · ${A.escapeHtml(g.department)}</p></td>
                        <td class="px-4 py-3 text-center font-semibold text-emerald-600">${g.present}</td>
                        <td class="px-4 py-3 text-center font-semibold text-red-500">${g.absent}</td>
                        <td class="px-4 py-3 text-center font-semibold text-amber-600">${g.lateCount}</td>
                        <td class="px-4 py-3 text-right text-xs font-semibold tabular-nums">${g.lateMins}m</td>
                        <td class="px-4 py-3 text-right text-xs font-bold text-[#172B4D] tabular-nums">${g.totalHours}h</td>
                        <td class="px-4 py-3 text-right text-xs font-semibold text-emerald-700 tabular-nums">${g.overtime}h</td>
                        <td class="px-4 py-3 text-center">${g.exceptions > 0 ? `<span class="badge badge-warning">${g.exceptions} Pending/Flagged</span>` : '<span class="badge badge-success">Clear</span>'}</td>
                    </tr>`).join('');
            lastExport = {
                headers: ['Employee ID', 'Employee Name', 'Department', 'Days Present', 'Days Absent', 'Late Instances', 'Total Late Mins', 'Total Hours', 'Overtime Hours', 'Exceptions'],
                rows: grouped.map(g => [g.empId, g.empName, g.department, g.present, g.absent, g.lateCount, g.lateMins, g.totalHours, g.overtime, g.exceptions]),
            };
        }
    }

    document.querySelectorAll('.ah-view-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            viewMode = btn.dataset.ahView;
            document.querySelectorAll('.ah-view-btn').forEach(b => { b.className = 'ah-view-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-[#172B4D]'; });
            btn.className = 'ah-view-btn px-3.5 py-1.5 rounded-lg text-xs font-semibold bg-[#172B4D] text-white';
            render();
        });
    });

    ['ah-emp', 'ah-dept', 'ah-from', 'ah-to', 'ah-month', 'ah-status'].forEach(id => document.getElementById(id).addEventListener('change', render));
    document.getElementById('btn-ah-reset').addEventListener('click', () => {
        ['ah-emp', 'ah-dept', 'ah-from', 'ah-to', 'ah-month', 'ah-status'].forEach(id => { document.getElementById(id).value = ''; });
        render();
    });

    document.getElementById('btn-ah-excel').addEventListener('click', () => {
        F.exportCSV(`attendance_${viewMode}_${A.todayStr(new Date())}.csv`, lastExport.headers, lastExport.rows);
        F.showToast('Attendance report exported for Excel (CSV).', 'success');
    });

    document.getElementById('btn-ah-pdf').addEventListener('click', () => {
        if (!window.html2pdf) { window.print(); return; }
        html2pdf().set({ margin: 10, filename: `attendance_${viewMode}_report.pdf`, image: { type: 'jpeg', quality: 0.95 }, html2canvas: { scale: 2 }, jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' } })
            .from(document.getElementById('ah-export-area')).save();
        F.showToast('Downloading attendance PDF report...', 'info');
    });

    render();
});
