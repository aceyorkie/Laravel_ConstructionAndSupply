/**
 * BuildCore Phase 3 — Finance Attendance Monitoring Store
 * Reads Phase 2 Staffing attendance records & live selfie photos directly from
 * localStorage (cs_erp_staffing_v1) without duplicating attendance recording.
 * Preserves original timestamps and stores Finance verification/audit metadata in cs_erp_att_reviews_v1.
 */
(function (window) {
    'use strict';

    const STAFFING_KEY = 'cs_erp_staffing_v1';
    const REVIEW_KEY   = 'cs_erp_att_reviews_v1';

    function getStaffingRaw() {
        try {
            return JSON.parse(localStorage.getItem(STAFFING_KEY)) || {};
        } catch (e) {
            return {};
        }
    }

    function getEmployees() {
        const s = getStaffingRaw();
        if (Array.isArray(s.employees) && s.employees.length) return s.employees;
        if (window.PayrollStore) return window.PayrollStore.getPhase2Employees();
        return [];
    }

    function getRawAttendance() {
        const s = getStaffingRaw();
        return Array.isArray(s.attendance) ? s.attendance : [];
    }

    function getLeaveApplications() {
        const s = getStaffingRaw();
        return Array.isArray(s.leaveApplications) ? s.leaveApplications : [];
    }

    function getReviewsMap() {
        try {
            return JSON.parse(localStorage.getItem(REVIEW_KEY)) || {};
        } catch (e) {
            return {};
        }
    }

    function saveReviewsMap(map) {
        localStorage.setItem(REVIEW_KEY, JSON.stringify(map));
    }

    // ─── Time & Working Hours Calculations ───────────────────────────────────

    function parseMinutes(hhmm) {
        if (!hhmm || !String(hhmm).includes(':')) return null;
        const [h, m] = String(hhmm).split(':').map(Number);
        if (Number.isNaN(h) || Number.isNaN(m)) return null;
        return h * 60 + m;
    }

    function computeRecordMetrics(rec, emp, review) {
        const inMin  = parseMinutes(rec.timeIn);
        const outMin = parseMinutes(rec.timeOut);
        const shiftStart = 8 * 60;  // 08:00 AM
        const shiftEnd   = 17 * 60; // 05:00 PM

        const lateMinutes = inMin !== null && inMin > shiftStart ? (inMin - shiftStart) : 0;
        let totalHours = Number(rec.hours) || 0;
        if (totalHours === 0 && inMin !== null && outMin !== null && outMin > inMin) {
            totalHours = Math.round(((outMin - inMin) / 60) * 100) / 100;
        }

        const breakHours = totalHours >= 5 ? 1 : 0;
        const netWorkHours = Math.max(0, Math.round((totalHours - breakHours) * 100) / 100);
        const overtimeHours = netWorkHours > 8 ? Math.round((netWorkHours - 8) * 100) / 100 : 0;
        const undertimeHours = (inMin !== null && outMin !== null && netWorkHours < 8 && rec.status !== 'Half-Day')
            ? Math.round((8 - netWorkHours) * 100) / 100
            : 0;

        // Detect Incomplete record (Time-In without Time-Out)
        let effectiveStatus = rec.status || 'Present';
        if (rec.timeIn && !rec.timeOut && !['On Leave', 'Absent', 'Rest Day'].includes(effectiveStatus)) {
            effectiveStatus = 'Incomplete';
        }

        const defaultVerification = (rec.timeInPhoto || rec.timeOutPhoto || effectiveStatus === 'Incomplete')
            ? 'Pending Review'
            : (effectiveStatus === 'Present' ? 'Verified' : 'Pending Review');

        const rev = review || {};
        return {
            ...rec,
            empName: rec.empName || (emp ? `${emp.firstName} ${emp.lastName}` : rec.empId),
            department: rec.department || (emp ? emp.department : '—'),
            position: emp ? emp.position : '—',
            location: emp ? (emp.location || 'Main Office') : 'Main Office',
            effectiveStatus,
            lateMinutes,
            totalHours: Math.round(totalHours * 100) / 100,
            breakDuration: breakHours ? '1 hr' : '0 hr',
            netWorkHours,
            overtimeHours,
            undertimeHours,
            verificationStatus: rev.status || defaultVerification,
            overtimeApproved: !!rev.overtimeApproved,
            remarks: rev.remarks || '',
            auditTrail: Array.isArray(rev.auditTrail) ? rev.auditTrail : [],
        };
    }

    function getEnrichedAttendance() {
        const emps = getEmployees();
        const empById = {};
        emps.forEach(e => { empById[e.id] = e; });
        const reviews = getReviewsMap();

        // Deduplicate by empId + date (keep latest record if duplicate exists)
        const seen = new Map();
        getRawAttendance().forEach(rec => {
            const key = `${rec.empId}__${rec.date}`;
            if (!seen.has(key)) {
                seen.set(key, computeRecordMetrics(rec, empById[rec.empId], reviews[rec.id]));
            }
        });
        return Array.from(seen.values()).sort((a, b) => String(b.date).localeCompare(String(a.date)));
    }

    function getRecordById(attId) {
        return getEnrichedAttendance().find(r => r.id === attId) || null;
    }

    // ─── Review & Approval Workflow (Preserves Original Timestamps) ──────────

    function updateReview(attId, { status, remarks, reason, overtimeApproved }) {
        const reviews = getReviewsMap();
        const current = reviews[attId] || { auditTrail: [] };
        const nowStamp = `${todayStr(new Date())} ${new Date().toTimeString().slice(0, 5)}`;

        const nextStatus = status || current.status || 'Pending Review';
        const entry = {
            action: status ? `Marked as ${status}` : (overtimeApproved !== undefined ? `Overtime ${overtimeApproved ? 'Approved' : 'Unapproved'}` : 'Updated Remarks'),
            by: 'Lorna Cruz (Finance Officer)',
            at: nowStamp,
            reason: reason || remarks || 'Reviewed by Finance.',
        };

        reviews[attId] = {
            ...current,
            status: nextStatus,
            remarks: remarks !== undefined ? remarks : (current.remarks || ''),
            overtimeApproved: overtimeApproved !== undefined ? !!overtimeApproved : !!current.overtimeApproved,
            auditTrail: [entry, ...(current.auditTrail || [])],
        };
        saveReviewsMap(reviews);
        return getRecordById(attId);
    }

    // ─── Payroll Period Attendance Summary ───────────────────────────────────

    function getEmployeePeriodAttendanceSummary(empId, startDate, endDate) {
        const allRecs = getEnrichedAttendance().filter(r => r.empId === empId);
        const periodRecs = allRecs.filter(r => (!startDate || r.date >= startDate) && (!endDate || r.date <= endDate));
        const recs = periodRecs.length ? periodRecs : allRecs; // fallback to available Phase 2 records for demo periods

        const approvedLeaves = getLeaveApplications()
            .filter(l => l.empId === empId && l.status === 'Approved')
            .reduce((s, l) => s + (Number(l.days) || 0), 0);

        const daysPresent     = recs.filter(r => ['Present', 'Late', 'Half-Day'].includes(r.effectiveStatus)).length;
        const daysAbsent      = recs.filter(r => r.effectiveStatus === 'Absent').length;
        const lateInstances   = recs.filter(r => r.lateMinutes > 0 || r.effectiveStatus === 'Late').length;
        const totalLateMinutes= recs.reduce((s, r) => s + (r.lateMinutes || 0), 0);
        const regularHours    = Math.round(recs.reduce((s, r) => s + Math.min(8, r.netWorkHours || 0), 0) * 100) / 100;
        const totalOvertime   = Math.round(recs.reduce((s, r) => s + (r.overtimeHours || 0), 0) * 100) / 100;
        const approvedOvertime= Math.round(recs.filter(r => r.overtimeApproved && ['Verified', 'Approved'].includes(r.verificationStatus)).reduce((s, r) => s + (r.overtimeHours || 0), 0) * 100) / 100;
        const exceptions      = recs.filter(r => ['Pending Review', 'Flagged'].includes(r.verificationStatus) || r.effectiveStatus === 'Incomplete').length;

        return {
            empId,
            workingDays: Math.max(daysPresent + daysAbsent, recs.length),
            daysPresent,
            daysAbsent,
            lateInstances,
            totalLateMinutes,
            regularHours,
            totalOvertime,
            approvedOvertime,
            approvedLeaveDays: approvedLeaves,
            exceptions,
            records: recs,
        };
    }

    // ─── Helpers ─────────────────────────────────────────────────────────────

    function todayStr(d) {
        const pad = n => String(n).padStart(2, '0');
        return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    }

    function formatDate(iso) {
        if (!iso) return '—';
        const p = String(iso).split('-');
        return p.length === 3 ? `${p[2]}/${p[1]}/${p[0]}` : iso;
    }

    function formatTime(t) {
        if (!t) return '—';
        const [h, m] = String(t).split(':').map(Number);
        const ampm = h >= 12 ? 'PM' : 'AM';
        return `${h % 12 || 12}:${String(m).padStart(2, '0')} ${ampm}`;
    }

    function escapeHtml(str) {
        return String(str ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function attStatusBadge(status) {
        const map = {
            'Present':    'badge badge-success',
            'Late':       'badge badge-warning',
            'Absent':     'badge badge-danger',
            'Half-Day':   'badge badge-info',
            'Incomplete': 'badge badge-danger',
            'On Leave':   'badge badge-purple',
            'Rest Day':   'badge badge-neutral',
        };
        return `<span class="${map[status] || 'badge badge-neutral'}"><span class="badge-dot"></span>${escapeHtml(status)}</span>`;
    }

    function verifyBadge(status) {
        const map = {
            'Approved':       'badge badge-success',
            'Verified':       'badge badge-info',
            'Pending Review': 'badge badge-warning',
            'Flagged':        'badge badge-danger',
            'Corrected':      'badge badge-purple',
        };
        return `<span class="${map[status] || 'badge badge-neutral'}"><span class="badge-dot"></span>${escapeHtml(status)}</span>`;
    }

    window.FinanceAttendanceStore = {
        getEmployees,
        getEnrichedAttendance,
        getRecordById,
        updateReview,
        getEmployeePeriodAttendanceSummary,
        todayStr,
        formatDate,
        formatTime,
        escapeHtml,
        attStatusBadge,
        verifyBadge,
    };
})(window);
