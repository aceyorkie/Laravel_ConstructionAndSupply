/**
 * Finance Attendance Monitoring Controller
 * Displays Phase 2 attendance & live selfie evidence with human-review workflow.
 */
document.addEventListener('DOMContentLoaded', () => {
    const A = window.FinanceAttendanceStore;
    const F = window.FinanceStore;
    if (!A || !F) return;

    const deptSel = document.getElementById('fa-dept');
    const depts = [...new Set(A.getEmployees().map(e => e.department).filter(Boolean))];
    depts.forEach(d => { deptSel.innerHTML += `<option value="${A.escapeHtml(d)}">${A.escapeHtml(d)}</option>`; });

    const dateInput = document.getElementById('fa-date');
    dateInput.value = A.todayStr(new Date());

    function render() {
        const all = A.getEnrichedAttendance();
        const emps = A.getEmployees();
        const todayIso = A.todayStr(new Date());
        const todayRecs = all.filter(r => r.date === todayIso);

        // KPIs
        document.getElementById('fa-kpi-total').textContent      = emps.length;
        document.getElementById('fa-kpi-present').textContent    = todayRecs.filter(r => r.effectiveStatus === 'Present').length;
        document.getElementById('fa-kpi-late').textContent       = todayRecs.filter(r => r.effectiveStatus === 'Late' || r.lateMinutes > 0).length;
        document.getElementById('fa-kpi-absent').textContent     = todayRecs.filter(r => r.effectiveStatus === 'Absent').length;
        document.getElementById('fa-kpi-incomplete').textContent = all.filter(r => r.effectiveStatus === 'Incomplete').length;

        // Filtered rows
        const q = document.getElementById('fa-search').value.toLowerCase();
        const dateVal = dateInput.value;
        const deptVal = deptSel.value;
        const verVal  = document.getElementById('fa-verify').value;

        const rows = all.filter(r => {
            if (q && !`${r.empId} ${r.empName} ${r.department} ${r.position}`.toLowerCase().includes(q)) return false;
            if (dateVal && r.date !== dateVal) return false;
            if (deptVal && r.department !== deptVal) return false;
            if (verVal && r.verificationStatus !== verVal) return false;
            return true;
        });

        const tbody = document.getElementById('fa-tbody');
        tbody.innerHTML = rows.length === 0
            ? '<tr><td colspan="10" class="text-center py-12 text-sm text-slate-400">No attendance records found for the selected filter. Click <strong>Show All Dates</strong> to view all logs.</td></tr>'
            : rows.map(r => {
                const selfieIndicator = (r.timeInPhoto || r.timeOutPhoto)
                    ? `<div class="flex items-center gap-1">
                         ${r.timeInPhoto  ? `<img src="${r.timeInPhoto}"  class="w-7 h-7 rounded-md object-cover border border-emerald-300" title="Time-In Selfie">` : ''}
                         ${r.timeOutPhoto ? `<img src="${r.timeOutPhoto}" class="w-7 h-7 rounded-md object-cover border border-amber-300" title="Time-Out Selfie">` : ''}
                       </div>`
                    : '<span class="text-xs text-slate-400">None</span>';
                return `
                    <tr class="hover:bg-slate-50/60">
                        <td class="px-4 py-3.5 text-xs font-mono font-semibold text-slate-500">${A.escapeHtml(r.empId)}</td>
                        <td class="px-4 py-3.5">
                            <p class="text-sm font-semibold text-slate-800">${A.escapeHtml(r.empName)}</p>
                            <p class="text-[11px] text-slate-400">${A.formatDate(r.date)}</p>
                        </td>
                        <td class="px-4 py-3.5">
                            <p class="text-sm text-slate-700">${A.escapeHtml(r.department)}</p>
                            <p class="text-[11px] text-slate-400">${A.escapeHtml(r.position)}</p>
                        </td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-slate-700 tabular-nums">${A.formatTime(r.timeIn)}</td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-slate-700 tabular-nums">${A.formatTime(r.timeOut)}</td>
                        <td class="px-4 py-3.5 text-xs font-semibold text-[#172B4D] tabular-nums">${r.totalHours ? r.totalHours + 'h' : '—'}</td>
                        <td class="px-4 py-3.5">${selfieIndicator}</td>
                        <td class="px-4 py-3.5">${A.attStatusBadge(r.effectiveStatus)}</td>
                        <td class="px-4 py-3.5">${A.verifyBadge(r.verificationStatus)}</td>
                        <td class="px-4 py-3.5 text-center">
                            <button onclick="openAttVerifyModal('${r.id}')" class="px-3 py-1.5 rounded-lg bg-[#172B4D]/10 hover:bg-[#172B4D]/20 text-[#172B4D] text-xs font-semibold transition">
                                Inspect
                            </button>
                        </td>
                    </tr>`;
            }).join('');

        if (window.lucide) lucide.createIcons({ target: tbody });
    }

    window.enlargeSelfie = function (title, meta, src) {
        document.getElementById('lb-title').textContent = title;
        document.getElementById('lb-meta').textContent = meta;
        document.getElementById('lb-img').src = src;
        document.getElementById('selfie-lightbox').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.openAttVerifyModal = function (attId) {
        const r = A.getRecordById(attId);
        if (!r) return;
        const initials = r.empName.split(' ').map(w => w[0]).slice(0, 2).join('').toUpperCase();
        document.getElementById('av-sub').textContent = `${r.empName} (${r.empId}) · ${A.formatDate(r.date)}`;

        const renderPhotoCard = (label, timeVal, photoData, accentClass) => `
            <div class="rounded-2xl border border-slate-200 overflow-hidden bg-white flex flex-col">
                <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <span class="text-xs font-bold text-[#172B4D] uppercase tracking-wider">${label}</span>
                    <span class="text-xs font-bold ${accentClass} tabular-nums">${A.formatTime(timeVal)}</span>
                </div>
                <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                    ${photoData
                        ? `<button type="button" onclick="enlargeSelfie('${label} Selfie — ${A.escapeHtml(r.empName)}', '${A.formatDate(r.date)} · ${A.formatTime(timeVal)}', '${photoData}')" class="group relative rounded-xl overflow-hidden border border-slate-200 aspect-[4/3] bg-slate-900">
                               <img src="${photoData}" alt="${label} Selfie" class="w-full h-full object-cover group-hover:scale-105 transition duration-200">
                               <span class="absolute bottom-2 right-2 px-2.5 py-1 rounded-lg bg-slate-900/75 text-white text-[11px] font-semibold inline-flex items-center gap-1">
                                   <i data-lucide="zoom-in" class="w-3 h-3 text-[#F59E0B]"></i> Enlarge
                               </span>
                           </button>`
                        : `<div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 aspect-[4/3] flex flex-col items-center justify-center text-center p-4 text-slate-400">
                               <i data-lucide="camera-off" class="w-7 h-7 mb-2"></i>
                               <p class="text-xs font-medium">No live selfie photo submitted</p>
                               <p class="text-[11px] mt-0.5">Employee must time in/out via Staff Portal camera</p>
                           </div>`}
                    <div class="grid grid-cols-2 gap-2 text-xs text-slate-600 pt-1">
                        <div><span class="text-[10px] uppercase text-slate-400 block">Date</span><strong>${A.formatDate(r.date)}</strong></div>
                        <div><span class="text-[10px] uppercase text-slate-400 block">Location</span><strong>${A.escapeHtml(r.location)}</strong></div>
                    </div>
                </div>
            </div>`;

        document.getElementById('av-body').innerHTML = `
            <!-- Employee Header -->
            <div class="flex flex-wrap items-center justify-between gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-[#172B4D] text-[#F59E0B] font-bold text-sm flex items-center justify-center shrink-0">${initials}</div>
                    <div>
                        <h4 class="text-sm font-bold text-[#172B4D]">${A.escapeHtml(r.empName)} <span class="text-xs font-mono font-normal text-slate-500">(${A.escapeHtml(r.empId)})</span></h4>
                        <p class="text-xs text-slate-500">${A.escapeHtml(r.department)} &bull; ${A.escapeHtml(r.position)}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    ${A.attStatusBadge(r.effectiveStatus)}
                    ${A.verifyBadge(r.verificationStatus)}
                </div>
            </div>

            <!-- Side-by-Side Live Selfie Comparison -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                ${renderPhotoCard('Time-In Record', r.timeIn, r.timeInPhoto, 'text-emerald-700')}
                ${renderPhotoCard('Time-Out Record', r.timeOut, r.timeOutPhoto, 'text-[#3B5B7A]')}
            </div>

            <!-- Working Hours Summary -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 text-xs">
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70"><span class="text-slate-400 block">Total Hours</span><strong class="text-sm text-[#172B4D]">${r.totalHours}h</strong></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70"><span class="text-slate-400 block">Break</span><strong class="text-sm text-[#172B4D]">${r.breakDuration}</strong></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70"><span class="text-slate-400 block">Overtime</span><strong class="text-sm text-emerald-700">${r.overtimeHours}h</strong></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70"><span class="text-slate-400 block">Late Minutes</span><strong class="text-sm text-amber-600">${r.lateMinutes}m</strong></div>
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70"><span class="text-slate-400 block">Undertime</span><strong class="text-sm text-red-600">${r.undertimeHours}h</strong></div>
            </div>

            <!-- Review & Approval Controls -->
            <div class="p-5 rounded-2xl border border-slate-200 bg-slate-50/50 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A]">Finance Review &amp; Payroll Approval</h4>
                    <label class="inline-flex items-center gap-2 text-xs font-semibold text-slate-700 cursor-pointer">
                        <input type="checkbox" id="av-ot-approved" ${r.overtimeApproved ? 'checked' : ''} class="w-4 h-4 rounded border-slate-300 text-[#172B4D]">
                        <span>Approve Overtime for Payroll (${r.overtimeHours}h)</span>
                    </label>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Finance Remarks / Reason (Required for Flagging or Correction Request)</label>
                    <textarea id="av-remarks" rows="2" placeholder="Add review notes, verification remarks, or reason for flagging..." class="w-full px-3 py-2 text-sm border border-slate-200 rounded-xl bg-white resize-none">${A.escapeHtml(r.remarks)}</textarea>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="applyAttAction('${r.id}','Verified')" class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">Verify Attendance</button>
                    <button type="button" onclick="applyAttAction('${r.id}','Approved')" class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition">Approve for Payroll</button>
                    <button type="button" onclick="applyAttAction('${r.id}','Flagged')" class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold transition">Flag for Review</button>
                    <button type="button" onclick="applyAttAction('${r.id}','Corrected')" class="px-3.5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-semibold transition">Request Correction</button>
                </div>
                <p class="text-[11px] text-slate-400">Original Phase 2 Time-In and Time-Out timestamps are permanently preserved. Flagging marks a record for human review and does not auto-deduct salary.</p>
            </div>

            <!-- Audit History -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-[#3B5B7A] mb-2">Verification Audit Trail</h4>
                <div class="space-y-2">
                    ${r.auditTrail.length === 0
                        ? '<p class="text-xs text-slate-400">No review actions recorded yet.</p>'
                        : r.auditTrail.map(log => `
                            <div class="flex items-start justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                                <div>
                                    <p class="font-semibold text-slate-800">${A.escapeHtml(log.action)} <span class="font-normal text-slate-500">by ${A.escapeHtml(log.by)}</span></p>
                                    <p class="text-slate-500 mt-0.5">${A.escapeHtml(log.reason)}</p>
                                </div>
                                <span class="text-[11px] text-slate-400 shrink-0 tabular-nums">${A.escapeHtml(log.at)}</span>
                            </div>`).join('')}
                </div>
            </div>`;

        document.getElementById('att-verify-modal').classList.remove('hidden');
        if (window.lucide) lucide.createIcons();
    };

    window.applyAttAction = function (attId, newStatus) {
        const remarks = document.getElementById('av-remarks').value.trim();
        const otApproved = document.getElementById('av-ot-approved').checked;
        if ((newStatus === 'Flagged' || newStatus === 'Corrected') && !remarks) {
            F.showToast('Please enter a reason/remark before flagging or requesting a correction.', 'error');
            document.getElementById('av-remarks').focus();
            return;
        }
        A.updateReview(attId, { status: newStatus, remarks, reason: remarks || `Marked as ${newStatus}`, overtimeApproved: otApproved });
        F.showToast(`Attendance marked as ${newStatus}.`, newStatus === 'Flagged' ? 'warning' : 'success');
        window.openAttVerifyModal(attId);
        render();
    };

    document.getElementById('fa-clear-date').addEventListener('click', () => {
        dateInput.value = '';
        render();
    });

    ['fa-search', 'fa-date', 'fa-dept', 'fa-verify'].forEach(id => document.getElementById(id).addEventListener('input', render));
    render();
});
