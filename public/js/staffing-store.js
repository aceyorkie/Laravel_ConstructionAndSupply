/**
 * BuildCore Staffing Management System — Phase 2 Front-End Store
 * Uses localStorage to persist demo data and power all UI interactions.
 */
(function (window) {
    'use strict';

    const STORAGE_KEY = 'cs_erp_staffing_v1';

    // ─── Seed Data ────────────────────────────────────────────────────────────

    const DEPARTMENTS = [
        { id: 'DEPT-001', name: 'Administration',       head: 'Maria Aquino',      status: 'Active' },
        { id: 'DEPT-002', name: 'Human Resources',      head: 'Maria Aquino',      status: 'Active' },
        { id: 'DEPT-003', name: 'Warehouse',            head: 'Roberto Lim',       status: 'Active' },
        { id: 'DEPT-004', name: 'Purchasing',           head: 'Elena Santos',      status: 'Active' },
        { id: 'DEPT-005', name: 'Sales',                head: 'Carlo Reyes',       status: 'Active' },
        { id: 'DEPT-006', name: 'Finance',              head: 'Lorna Cruz',        status: 'Active' },
        { id: 'DEPT-007', name: 'Delivery & Logistics', head: 'Danilo Flores',     status: 'Active' },
        { id: 'DEPT-008', name: 'Operations',           head: 'Juan Dela Cruz',    status: 'Active' },
        { id: 'DEPT-009', name: 'Management',           head: 'Ramon Villanueva',  status: 'Active' },
    ];

    const POSITIONS = [
        { id: 'POS-001', title: 'General Manager',          department: 'Management',           description: 'Oversees all business operations and strategic direction.' },
        { id: 'POS-002', title: 'HR Officer',               department: 'Human Resources',      description: 'Manages employee records, recruitment, and HR policies.' },
        { id: 'POS-003', title: 'Administrative Assistant', department: 'Administration',       description: 'Handles administrative tasks, documentation, and office coordination.' },
        { id: 'POS-004', title: 'Warehouse Manager',        department: 'Warehouse',            description: 'Manages warehouse operations, inventory, and logistics.' },
        { id: 'POS-005', title: 'Warehouse Staff',          department: 'Warehouse',            description: 'Handles receiving, storing, and dispatching of goods.' },
        { id: 'POS-006', title: 'Purchasing Officer',       department: 'Purchasing',           description: 'Manages procurement and supplier relationships.' },
        { id: 'POS-007', title: 'Sales Representative',     department: 'Sales',                description: 'Handles customer inquiries, quotations, and order processing.' },
        { id: 'POS-008', title: 'Delivery Driver',          department: 'Delivery & Logistics', description: 'Responsible for delivering products to customers.' },
        { id: 'POS-009', title: 'Inventory Clerk',          department: 'Warehouse',            description: 'Monitors and records stock levels and inventory transactions.' },
        { id: 'POS-010', title: 'Accounting Staff',         department: 'Finance',              description: 'Handles financial records, billing, and accounting tasks.' },
        { id: 'POS-011', title: 'Operations Supervisor',    department: 'Operations',           description: 'Supervises day-to-day operational activities.' },
    ];

    const EMPLOYEES = [
        { id: 'EMP-001', firstName: 'Juan',    lastName: 'Dela Cruz',  middleName: 'Santos',   department: 'Operations',           position: 'Operations Supervisor',   type: 'Regular',      status: 'Active',   gender: 'Male',   dob: '1985-03-14', civil: 'Married',  contact: '0917-842-1900', email: 'juan@buildcoresupply.ph',    address: 'Blk 3 Lot 5, San Isidro, San Fernando, Pampanga', hired: '2018-06-01', supervisor: 'Ramon Villanueva', location: 'Main Office', emergency: 'Ana Dela Cruz',    emergencyContact: '0917-111-2222' },
        { id: 'EMP-002', firstName: 'Maria',   lastName: 'Aquino',     middleName: 'Reyes',    department: 'Human Resources',      position: 'HR Officer',              type: 'Regular',      status: 'Active',   gender: 'Female', dob: '1990-07-22', civil: 'Single',   contact: '0918-333-4444', email: 'maria@buildcoresupply.ph',   address: 'Blk 1 Lot 2, Angeles City, Pampanga',           hired: '2019-01-15', supervisor: 'Ramon Villanueva', location: 'Main Office', emergency: 'Jose Aquino',      emergencyContact: '0918-222-3333' },
        { id: 'EMP-003', firstName: 'Roberto', lastName: 'Lim',        middleName: 'Garcia',   department: 'Warehouse',            position: 'Warehouse Manager',       type: 'Regular',      status: 'Active',   gender: 'Male',   dob: '1982-11-05', civil: 'Married',  contact: '0919-555-6666', email: 'roberto@buildcoresupply.ph', address: 'Purok 4, Bacolor, Pampanga',                     hired: '2017-03-20', supervisor: 'Juan Dela Cruz',   location: 'Warehouse', emergency: 'Rose Lim',         emergencyContact: '0919-444-5555' },
        { id: 'EMP-004', firstName: 'Elena',   lastName: 'Santos',     middleName: 'Bautista', department: 'Purchasing',           position: 'Purchasing Officer',      type: 'Regular',      status: 'Active',   gender: 'Female', dob: '1993-05-30', civil: 'Single',   contact: '0920-777-8888', email: 'elena@buildcoresupply.ph',   address: 'Blk 7 Lot 9, Mabalacat, Pampanga',              hired: '2020-08-10', supervisor: 'Juan Dela Cruz',   location: 'Main Office', emergency: 'Pedro Santos',     emergencyContact: '0920-666-7777' },
        { id: 'EMP-005', firstName: 'Carlo',   lastName: 'Reyes',      middleName: 'Mendoza',  department: 'Sales',                position: 'Sales Representative',    type: 'Regular',      status: 'Active',   gender: 'Male',   dob: '1995-02-18', civil: 'Single',   contact: '0921-999-0000', email: 'carlo@buildcoresupply.ph',   address: 'Purok 2, Lubao, Pampanga',                       hired: '2021-04-05', supervisor: 'Juan Dela Cruz',   location: 'Main Office', emergency: 'Linda Reyes',      emergencyContact: '0921-888-9999' },
        { id: 'EMP-006', firstName: 'Lorna',   lastName: 'Cruz',       middleName: 'Tolentino',department: 'Finance',              position: 'Accounting Staff',        type: 'Regular',      status: 'Active',   gender: 'Female', dob: '1988-09-12', civil: 'Married',  contact: '0922-111-2222', email: 'lorna@buildcoresupply.ph',   address: 'Blk 2 Lot 4, Floridablanca, Pampanga',          hired: '2018-11-01', supervisor: 'Ramon Villanueva', location: 'Main Office', emergency: 'Noel Cruz',        emergencyContact: '0922-000-1111' },
        { id: 'EMP-007', firstName: 'Danilo',  lastName: 'Flores',     middleName: 'Ramos',    department: 'Delivery & Logistics', position: 'Delivery Driver',         type: 'Regular',      status: 'Active',   gender: 'Male',   dob: '1987-04-25', civil: 'Married',  contact: '0923-333-4444', email: 'danilo@buildcoresupply.ph',  address: 'Purok 3, Porac, Pampanga',                       hired: '2016-07-15', supervisor: 'Roberto Lim',      location: 'Warehouse', emergency: 'Mila Flores',      emergencyContact: '0923-222-3333' },
        { id: 'EMP-008', firstName: 'Ramon',   lastName: 'Villanueva', middleName: 'Torres',   department: 'Management',           position: 'General Manager',         type: 'Regular',      status: 'Active',   gender: 'Male',   dob: '1975-01-08', civil: 'Married',  contact: '0924-555-6666', email: 'ramon@buildcoresupply.ph',   address: 'Blk 5 Lot 7, San Fernando, Pampanga',           hired: '2010-01-01', supervisor: '',                 location: 'Main Office', emergency: 'Gloria Villanueva', emergencyContact: '0924-444-5555' },
        { id: 'EMP-009', firstName: 'Ana',     lastName: 'Morales',    middleName: 'Garcia',   department: 'Warehouse',            position: 'Inventory Clerk',         type: 'Probationary', status: 'Active',   gender: 'Female', dob: '1998-06-14', civil: 'Single',   contact: '0925-777-8888', email: 'ana@buildcoresupply.ph',     address: 'Purok 1, Sta. Rita, Pampanga',                   hired: '2024-07-01', supervisor: 'Roberto Lim',      location: 'Warehouse', emergency: 'Jose Morales',     emergencyContact: '0925-666-7777' },
        { id: 'EMP-010', firstName: 'Rico',    lastName: 'Pascual',    middleName: 'Dizon',    department: 'Warehouse',            position: 'Warehouse Staff',         type: 'Contractual',  status: 'Active',   gender: 'Male',   dob: '1999-10-30', civil: 'Single',   contact: '0926-999-0000', email: 'rico@buildcoresupply.ph',    address: 'Blk 4 Lot 6, Guagua, Pampanga',                 hired: '2024-09-15', supervisor: 'Roberto Lim',      location: 'Warehouse', emergency: 'Nena Pascual',     emergencyContact: '0926-888-9999' },
        { id: 'EMP-011', firstName: 'Shirley', lastName: 'Navarro',    middleName: 'Castillo', department: 'Administration',       position: 'Administrative Assistant',type: 'Regular',      status: 'On Leave', gender: 'Female', dob: '1991-08-03', civil: 'Married',  contact: '0927-111-2222', email: 'shirley@buildcoresupply.ph', address: 'Purok 5, Mexico, Pampanga',                      hired: '2019-03-01', supervisor: 'Maria Aquino',     location: 'Main Office', emergency: 'Ben Navarro',      emergencyContact: '0927-000-1111' },
        { id: 'EMP-012', firstName: 'Mark',    lastName: 'Espiritu',   middleName: 'Santos',   department: 'Sales',                position: 'Sales Representative',    type: 'Part-Time',    status: 'Active',   gender: 'Male',   dob: '1997-12-20', civil: 'Single',   contact: '0928-333-4444', email: 'mark@buildcoresupply.ph',    address: 'Blk 6 Lot 8, Macabebe, Pampanga',               hired: '2023-11-01', supervisor: 'Carlo Reyes',      location: 'Main Office', emergency: 'Gloria Espiritu',   emergencyContact: '0928-222-3333' },
    ];

    const TODAY = new Date();
    const todayStr = (d) => {
        const pad = n => String(n).padStart(2,'0');
        return `${d.getFullYear()}-${pad(d.getMonth()+1)}-${pad(d.getDate())}`;
    };

    const ATTENDANCE = [
        { id: 'ATT-001', date: todayStr(TODAY), empId: 'EMP-001', empName: 'Juan Dela Cruz',    department: 'Operations',           timeIn: '07:58', timeOut: '17:02', hours: 9.0, status: 'Present' },
        { id: 'ATT-002', date: todayStr(TODAY), empId: 'EMP-002', empName: 'Maria Aquino',       department: 'Human Resources',      timeIn: '08:01', timeOut: '17:00', hours: 8.98, status: 'Present' },
        { id: 'ATT-003', date: todayStr(TODAY), empId: 'EMP-003', empName: 'Roberto Lim',        department: 'Warehouse',            timeIn: '07:45', timeOut: '16:55', hours: 9.17, status: 'Present' },
        { id: 'ATT-004', date: todayStr(TODAY), empId: 'EMP-004', empName: 'Elena Santos',       department: 'Purchasing',           timeIn: '08:22', timeOut: '',      hours: 0,    status: 'Late' },
        { id: 'ATT-005', date: todayStr(TODAY), empId: 'EMP-005', empName: 'Carlo Reyes',        department: 'Sales',                timeIn: '07:55', timeOut: '17:00', hours: 9.08, status: 'Present' },
        { id: 'ATT-006', date: todayStr(TODAY), empId: 'EMP-006', empName: 'Lorna Cruz',         department: 'Finance',              timeIn: '08:00', timeOut: '17:00', hours: 9.0,  status: 'Present' },
        { id: 'ATT-007', date: todayStr(TODAY), empId: 'EMP-007', empName: 'Danilo Flores',      department: 'Delivery & Logistics', timeIn: '06:55', timeOut: '16:00', hours: 9.08, status: 'Present' },
        { id: 'ATT-008', date: todayStr(TODAY), empId: 'EMP-008', empName: 'Ramon Villanueva',   department: 'Management',           timeIn: '09:10', timeOut: '',      hours: 0,    status: 'Late' },
        { id: 'ATT-009', date: todayStr(TODAY), empId: 'EMP-009', empName: 'Ana Morales',        department: 'Warehouse',            timeIn: '08:00', timeOut: '17:00', hours: 9.0,  status: 'Present' },
        { id: 'ATT-010', date: todayStr(TODAY), empId: 'EMP-010', empName: 'Rico Pascual',       department: 'Warehouse',            timeIn: '',      timeOut: '',      hours: 0,    status: 'Absent' },
        { id: 'ATT-011', date: todayStr(TODAY), empId: 'EMP-011', empName: 'Shirley Navarro',    department: 'Administration',       timeIn: '',      timeOut: '',      hours: 0,    status: 'On Leave' },
        { id: 'ATT-012', date: todayStr(TODAY), empId: 'EMP-012', empName: 'Mark Espiritu',      department: 'Sales',                timeIn: '13:00', timeOut: '17:00', hours: 4.0,  status: 'Half-Day' },
    ];

    const SCHEDULES = [
        { id: 'SCH-001', name: 'Morning Shift',    shift: 'Morning',   startTime: '06:00', endTime: '14:00', breakTime: '30 min', employees: ['EMP-003','EMP-007','EMP-009'], restDays: ['Sunday'], color: '#F59E0B', notes: 'Warehouse and delivery morning shift.' },
        { id: 'SCH-002', name: 'Day Shift',        shift: 'Day',       startTime: '08:00', endTime: '17:00', breakTime: '1 hour', employees: ['EMP-001','EMP-002','EMP-004','EMP-005','EMP-006','EMP-008','EMP-011','EMP-012'], restDays: ['Sunday'], color: '#3B82F6', notes: 'Standard office day shift.' },
        { id: 'SCH-003', name: 'Afternoon Shift',  shift: 'Afternoon', startTime: '14:00', endTime: '22:00', breakTime: '30 min', employees: ['EMP-010'], restDays: ['Sunday'], color: '#8B5CF6', notes: 'Warehouse afternoon shift.' },
    ];

    const LEAVE_APPLICATIONS = [
        { id: 'LEA-001', empId: 'EMP-011', empName: 'Shirley Navarro',  department: 'Administration', type: 'Sick Leave',      startDate: '2026-11-25', endDate: '2026-11-29', days: 5, submitted: '2026-11-24', status: 'Approved',  reason: 'Medical check-up and recuperation.' },
        { id: 'LEA-002', empId: 'EMP-005', empName: 'Carlo Reyes',       department: 'Sales',          type: 'Vacation Leave',  startDate: '2026-12-20', endDate: '2026-12-27', days: 6, submitted: '2026-11-28', status: 'Pending',   reason: 'Year-end family vacation.' },
        { id: 'LEA-003', empId: 'EMP-004', empName: 'Elena Santos',      department: 'Purchasing',     type: 'Emergency Leave', startDate: '2026-11-26', endDate: '2026-11-26', days: 1, submitted: '2026-11-26', status: 'Approved',  reason: 'Family emergency.' },
        { id: 'LEA-004', empId: 'EMP-012', empName: 'Mark Espiritu',     department: 'Sales',          type: 'Personal Leave',  startDate: '2026-12-05', endDate: '2026-12-05', days: 1, submitted: '2026-11-27', status: 'Pending',   reason: 'Personal matters.' },
        { id: 'LEA-005', empId: 'EMP-009', empName: 'Ana Morales',       department: 'Warehouse',      type: 'Vacation Leave',  startDate: '2026-12-23', endDate: '2026-12-25', days: 3, submitted: '2026-11-20', status: 'Approved',  reason: 'Christmas holiday travel.' },
        { id: 'LEA-006', empId: 'EMP-010', empName: 'Rico Pascual',      department: 'Warehouse',      type: 'Sick Leave',      startDate: '2026-11-28', endDate: '2026-11-28', days: 1, submitted: '2026-11-28', status: 'Pending',   reason: 'Not feeling well.' },
        { id: 'LEA-007', empId: 'EMP-007', empName: 'Danilo Flores',     department: 'Delivery',       type: 'Vacation Leave',  startDate: '2026-12-30', endDate: '2027-01-02', days: 4, submitted: '2026-11-15', status: 'Approved',  reason: 'New Year holiday.' },
        { id: 'LEA-008', empId: 'EMP-006', empName: 'Lorna Cruz',        department: 'Finance',        type: 'Personal Leave',  startDate: '2026-12-01', endDate: '2026-12-01', days: 1, submitted: '2026-11-28', status: 'Rejected',  reason: 'Denied due to end-of-month reporting.' },
    ];

    const NOTIFICATIONS = [
        { id: 1, icon: 'user-plus',    color: 'text-blue-500',   title: 'New employee added',                body: 'Rico Pascual has been added to Warehouse.',          time: '5m ago',  read: false },
        { id: 2, icon: 'file-check',   color: 'text-green-500',  title: 'Leave approved',                    body: 'Shirley Navarro\'s sick leave has been approved.',    time: '30m ago', read: false },
        { id: 3, icon: 'alert-circle', color: 'text-amber-500',  title: 'Late check-in',                     body: 'Ramon Villanueva checked in at 09:10 AM.',           time: '1h ago',  read: false },
        { id: 4, icon: 'x-circle',     color: 'text-red-500',    title: 'Absent today',                      body: 'Rico Pascual did not clock in today.',               time: '2h ago',  read: true  },
        { id: 5, icon: 'calendar',     color: 'text-purple-500', title: 'Leave request submitted',           body: 'Carlo Reyes submitted a vacation leave request.',    time: '3h ago',  read: true  },
    ];

    const ANNOUNCEMENTS = [
        {
            id: 'ANN-001',
            category: 'Company Announcement',
            title: 'Year-End Inventory Count & Warehouse Schedule',
            body: 'Please be advised that the annual warehouse inventory audit will take place on December 18–19. All Warehouse and Operations staff are required to coordinate with their supervisors for shift assignments.',
            author: 'Ramon Villanueva (General Manager)',
            date: '2026-11-28',
            pinned: true,
        },
        {
            id: 'ANN-002',
            category: 'HR Announcement',
            title: 'Updated Leave Filing Guidelines for December',
            body: 'Employees planning vacation leaves during the holiday period are reminded to submit applications through the Staff Portal at least 7 working days in advance for proper workforce coverage.',
            author: 'Maria Aquino (HR Administrator)',
            date: '2026-11-26',
            pinned: true,
        },
        {
            id: 'ANN-003',
            category: 'Schedule Update',
            title: 'Early Dispatch Shift Adjustment — Delivery & Logistics',
            body: 'Starting Monday, morning delivery dispatch begins at 6:00 AM to avoid highway congestion. Please check My Schedule for your updated shift details.',
            author: 'Juan Dela Cruz (Operations Supervisor)',
            date: '2026-11-24',
            pinned: false,
        },
        {
            id: 'ANN-004',
            category: 'Company Event',
            title: 'BuildCore Annual Thanksgiving & Safety Awards Night',
            body: 'Join us on December 12 at 6:00 PM at the San Fernando Events Hall as we celebrate our milestones and recognize our top safety performers of the year.',
            author: 'Administration Office',
            date: '2026-11-22',
            pinned: false,
        },
        {
            id: 'ANN-005',
            category: 'Important Reminder',
            title: 'PPE & Warehouse Safety Compliance Check',
            body: 'Hard hats, safety vests, and steel-toe boots are mandatory inside Warehouse B and the loading bay at all times. Random safety inspections will be conducted weekly.',
            author: 'Roberto Lim (Warehouse Manager)',
            date: '2026-11-19',
            pinned: false,
        },
    ];

    const STAFF_NOTIFICATIONS = [
        { id: 'SN-001', empId: 'ALL',     category: 'HR Announcement',   icon: 'megaphone',    color: 'text-blue-600',    title: 'Updated December Leave Guidelines',     body: 'Please submit holiday leave requests at least 7 working days in advance.', time: '2h ago',   read: false },
        { id: 'SN-002', empId: 'EMP-005', category: 'Leave Approval',    icon: 'clock',        color: 'text-amber-600',   title: 'Leave Request Pending Review',          body: 'Your Vacation Leave (Dec 20–27) is currently under HR review.',            time: '5h ago',   read: false },
        { id: 'SN-003', empId: 'EMP-011', category: 'Leave Approval',    icon: 'check-circle', color: 'text-emerald-600', title: 'Sick Leave Approved',                   body: 'Your Sick Leave (Nov 25–29) has been approved by HR.',                     time: '2d ago',   read: false },
        { id: 'SN-004', empId: 'ALL',     category: 'Schedule Update',   icon: 'calendar',     color: 'text-purple-600',  title: 'Weekly Work Schedule Published',        body: 'Your assigned shift schedule for this week is now available in My Schedule.', time: '1d ago', read: true },
        { id: 'SN-005', empId: 'EMP-004', category: 'Attendance Update', icon: 'alert-circle', color: 'text-amber-600',   title: 'Late Check-In Recorded',                body: 'Time-in recorded at 08:22 AM today. Contact HR if this needs review.',     time: '3h ago',   read: false },
    ];

    const PROFILE_UPDATE_REQUESTS = [
        {
            id: 'PUR-001',
            empId: 'EMP-005',
            empName: 'Carlo Reyes',
            field: 'Contact Number',
            currentValue: '0921-999-0000',
            requestedValue: '0921-999-1122',
            reason: 'Switched to a new mobile number.',
            submittedAt: '2026-11-25',
            status: 'Pending',
        },
    ];

    const STAFF_SESSION_KEY = 'cs_staff_session_v1';

    // ─── Store Initialization ─────────────────────────────────────────────────

    function initStore() {
        const existing = localStorage.getItem(STORAGE_KEY);
        if (!existing) {
            const seed = {
                employees: EMPLOYEES,
                departments: DEPARTMENTS,
                positions: POSITIONS,
                attendance: ATTENDANCE,
                schedules: SCHEDULES,
                leaveApplications: LEAVE_APPLICATIONS,
                notifications: NOTIFICATIONS,
                announcements: ANNOUNCEMENTS,
                staffNotifications: STAFF_NOTIFICATIONS,
                profileUpdateRequests: PROFILE_UPDATE_REQUESTS,
            };
            localStorage.setItem(STORAGE_KEY, JSON.stringify(seed));
        } else {
            // Backfill new Staff Portal keys without overwriting existing HR data
            try {
                const parsed = JSON.parse(existing);
                let changed = false;
                if (!parsed.announcements) { parsed.announcements = ANNOUNCEMENTS; changed = true; }
                if (!parsed.staffNotifications) { parsed.staffNotifications = STAFF_NOTIFICATIONS; changed = true; }
                if (!parsed.profileUpdateRequests) { parsed.profileUpdateRequests = PROFILE_UPDATE_REQUESTS; changed = true; }
                if (changed) localStorage.setItem(STORAGE_KEY, JSON.stringify(parsed));
            } catch (e) {}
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

    // ─── CRUD Helpers ─────────────────────────────────────────────────────────

    function getEmployees() { return getStore().employees || []; }
    function getDepartments() { return getStore().departments || []; }
    function getPositions() { return getStore().positions || []; }
    function getAttendance() { return getStore().attendance || []; }
    function getSchedules() { return getStore().schedules || []; }
    function getLeaveApplications() { return getStore().leaveApplications || []; }
    function getNotifications() { return getStore().notifications || []; }

    function saveEmployees(list) { const s = getStore(); s.employees = list; saveStore(s); }
    function saveDepartments(list) { const s = getStore(); s.departments = list; saveStore(s); }
    function savePositions(list) { const s = getStore(); s.positions = list; saveStore(s); }
    function saveAttendance(list) { const s = getStore(); s.attendance = list; saveStore(s); }
    function saveSchedules(list) { const s = getStore(); s.schedules = list; saveStore(s); }
    function saveLeaveApplications(list) { const s = getStore(); s.leaveApplications = list; saveStore(s); }
    function saveNotifications(list) { const s = getStore(); s.notifications = list; saveStore(s); }

    function generateId(prefix, list, field) {
        const nums = list.map(x => parseInt((x[field]||'').replace(prefix+'-',''))||0);
        const max = nums.length ? Math.max(...nums) : 0;
        return `${prefix}-${String(max+1).padStart(3,'0')}`;
    }

    // ─── Attendance helpers ───────────────────────────────────────────────────

    function getTodayAttendance() {
        const today = todayStr(new Date());
        return getAttendance().filter(a => a.date === today);
    }

    function getAttendanceSummary() {
        const records = getTodayAttendance();
        return {
            present: records.filter(r => r.status === 'Present').length,
            absent:  records.filter(r => r.status === 'Absent').length,
            late:    records.filter(r => r.status === 'Late').length,
            onLeave: records.filter(r => r.status === 'On Leave').length,
            halfDay: records.filter(r => r.status === 'Half-Day').length,
        };
    }

    function getLeaveStats() {
        const apps = getLeaveApplications();
        const today = todayStr(new Date());
        return {
            total:     apps.length,
            pending:   apps.filter(a => a.status === 'Pending').length,
            approved:  apps.filter(a => a.status === 'Approved').length,
            rejected:  apps.filter(a => a.status === 'Rejected').length,
            onLeave:   apps.filter(a => a.status === 'Approved' && a.startDate <= today && a.endDate >= today).length,
        };
    }

    // ─── Toast Utility ────────────────────────────────────────────────────────

    function showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const colors = {
            success: 'bg-emerald-600',
            error:   'bg-red-600',
            warning: 'bg-amber-500',
            info:    'bg-blue-600',
        };
        const icons = { success: 'check-circle', error: 'x-circle', warning: 'alert-triangle', info: 'info' };
        const toast = document.createElement('div');
        toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl text-white text-sm font-medium shadow-lg ${colors[type]||colors.info} translate-y-2 opacity-0 transition-all duration-200`;
        toast.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><use href="#lucide-${icons[type]||'info'}"/></svg><span>${message}</span>`;
        container.appendChild(toast);
        requestAnimationFrame(() => { toast.classList.remove('translate-y-2','opacity-0'); });
        setTimeout(() => {
            toast.classList.add('opacity-0','translate-y-2');
            setTimeout(() => toast.remove(), 250);
        }, 3200);
    }

    // ─── Confirmation Dialog ──────────────────────────────────────────────────

    function showConfirm(title, message, onConfirm, type = 'danger') {
        const existing = document.getElementById('staffing-confirm-modal');
        if (existing) existing.remove();
        const btnClass = type === 'danger' ? 'bg-red-600 hover:bg-red-700 text-white' : 'bg-[#172B4D] hover:bg-[#0F1E38] text-white';
        const modal = document.createElement('div');
        modal.id = 'staffing-confirm-modal';
        modal.className = 'modal-backdrop fixed inset-0 bg-slate-900/60 backdrop-blur-[2px] z-[200] flex items-center justify-center p-4';
        modal.innerHTML = `
        <div class="modal-panel bg-white rounded-2xl shadow-2xl max-w-sm w-full p-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full ${type==='danger'?'bg-red-100':'bg-blue-100'} flex items-center justify-center shrink-0">
                    <i data-lucide="${type==='danger'?'trash-2':'info'}" class="w-5 h-5 ${type==='danger'?'text-red-600':'text-blue-600'}"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-[#172B4D]">${title}</h3>
                </div>
            </div>
            <p class="text-sm text-slate-600 mb-5 leading-relaxed">${message}</p>
            <div class="flex gap-3 justify-end">
                <button id="confirm-cancel" class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">Cancel</button>
                <button id="confirm-ok" class="px-4 py-2 rounded-xl text-sm font-semibold transition ${btnClass}">${type==='danger'?'Delete':'Confirm'}</button>
            </div>
        </div>`;
        document.body.appendChild(modal);
        if (window.lucide) lucide.createIcons();
        document.getElementById('confirm-cancel').addEventListener('click', () => modal.remove());
        document.getElementById('confirm-ok').addEventListener('click', () => { modal.remove(); onConfirm(); });
    }

    // ─── Date Formatting ──────────────────────────────────────────────────────

    function formatDate(isoStr) {
        if (!isoStr) return '—';
        const [y, m, d] = isoStr.split('-');
        return `${d}/${m}/${y}`;
    }

    function formatTime(t) {
        if (!t) return '—';
        const [h, min] = t.split(':').map(Number);
        const ampm = h >= 12 ? 'PM' : 'AM';
        const hour = h % 12 || 12;
        return `${hour}:${String(min).padStart(2,'0')} ${ampm}`;
    }

    // ─── Navbar Notifications renderer ───────────────────────────────────────

    function renderNavNotifications() {
        const list = document.getElementById('notif-list');
        const badge = document.getElementById('notif-unread-badge');
        if (!list) return;
        const notifs = getNotifications();
        const unread = notifs.filter(n => !n.read).length;
        if (badge) {
            badge.textContent = unread;
            badge.classList.toggle('hidden', unread === 0);
        }
        list.innerHTML = notifs.map(n => `
        <div class="flex items-start gap-3 px-4 py-3 border-b border-slate-100 last:border-0 hover:bg-slate-50 cursor-pointer ${n.read?'opacity-60':''}" data-notif-id="${n.id}">
            <i data-lucide="${n.icon}" class="w-4 h-4 ${n.color} mt-0.5 shrink-0"></i>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-slate-800 truncate">${n.title}</p>
                <p class="text-xs text-slate-500 mt-0.5 leading-snug">${n.body}</p>
                <p class="text-[11px] text-slate-400 mt-1">${n.time}</p>
            </div>
            ${!n.read ? '<span class="w-2 h-2 rounded-full bg-[#F59E0B] shrink-0 mt-1"></span>' : ''}
        </div>`).join('');
        if (window.lucide) lucide.createIcons({ target: list });
        list.querySelectorAll('[data-notif-id]').forEach(el => {
            el.addEventListener('click', () => {
                const nf = getNotifications();
                const idx = nf.findIndex(n => n.id === parseInt(el.dataset.notifId));
                if (idx > -1) { nf[idx].read = true; saveNotifications(nf); renderNavNotifications(); }
            });
        });
    }

    // ─── Navbar Mark All Read ─────────────────────────────────────────────────

    document.addEventListener('DOMContentLoaded', function () {
        const markBtn = document.getElementById('mark-all-read-btn');
        if (markBtn) {
            markBtn.addEventListener('click', () => {
                const nf = getNotifications().map(n => ({ ...n, read: true }));
                saveNotifications(nf);
                renderNavNotifications();
            });
        }
        renderNavNotifications();
    });

    // ─── Status Badge Helpers ─────────────────────────────────────────────────

    function empStatusBadge(status) {
        const map = {
            'Active':     'badge badge-success',
            'Inactive':   'badge badge-neutral',
            'On Leave':   'badge badge-warning',
            'Resigned':   'badge badge-info',
            'Terminated': 'badge badge-danger',
        };
        return `<span class="${map[status]||'badge badge-neutral'}"><span class="badge-dot"></span>${status}</span>`;
    }

    function empTypeBadge(type) {
        const map = {
            'Regular':      'badge badge-success',
            'Probationary': 'badge badge-warning',
            'Contractual':  'badge badge-info',
            'Part-Time':    'badge badge-purple',
            'Project-Based':'badge badge-neutral',
        };
        return `<span class="${map[type]||'badge badge-neutral'}">${type}</span>`;
    }

    function attStatusBadge(status) {
        const map = {
            'Present':  'badge badge-success',
            'Late':     'badge badge-warning',
            'Absent':   'badge badge-danger',
            'Half-Day': 'badge badge-info',
            'On Leave': 'badge badge-purple',
            'Rest Day': 'badge badge-neutral',
        };
        return `<span class="${map[status]||'badge badge-neutral'}"><span class="badge-dot"></span>${status}</span>`;
    }

    function leaveStatusBadge(status) {
        const map = {
            'Pending':  'badge badge-warning',
            'Approved': 'badge badge-success',
            'Rejected': 'badge badge-danger',
        };
        return `<span class="${map[status]||'badge badge-neutral'}"><span class="badge-dot"></span>${status}</span>`;
    }

    function deptStatusBadge(status) {
        return status === 'Active'
            ? '<span class="badge badge-success"><span class="badge-dot"></span>Active</span>'
            : '<span class="badge badge-neutral"><span class="badge-dot"></span>Inactive</span>';
    }

    // ─── Staff Portal Session & Employee-Scoped Helpers ───────────────────────

    function getCurrentStaffSession() {
        try {
            return JSON.parse(localStorage.getItem(STAFF_SESSION_KEY)) || null;
        } catch (e) {
            return null;
        }
    }

    function setCurrentStaffSession(empId) {
        const emp = getEmployees().find(e => e.id === empId);
        if (!emp) return null;
        const session = {
            authenticated: true,
            role: 'staff',
            empId: emp.id,
            name: `${emp.firstName} ${emp.lastName}`,
            email: emp.email || '',
            signedInAt: new Date().toISOString(),
        };
        localStorage.setItem(STAFF_SESSION_KEY, JSON.stringify(session));
        return session;
    }

    function clearCurrentStaffSession() {
        localStorage.removeItem(STAFF_SESSION_KEY);
    }

    function getCurrentEmployee() {
        const emps = getEmployees();
        if (!emps.length) return null;
        const sess = getCurrentStaffSession();
        if (sess && sess.empId) {
            const found = emps.find(e => e.id === sess.empId);
            if (found) return found;
        }
        return emps.find(e => e.id === 'EMP-005') || emps[0];
    }

    function getAnnouncements() { return getStore().announcements || []; }
    function saveAnnouncements(list) { const s = getStore(); s.announcements = list; saveStore(s); }

    function getAllStaffNotifications() { return getStore().staffNotifications || []; }
    function saveAllStaffNotifications(list) { const s = getStore(); s.staffNotifications = list; saveStore(s); }

    function getEmployeeNotifications(empId) {
        return getAllStaffNotifications().filter(n => n.empId === empId || n.empId === 'ALL');
    }

    function pushStaffNotification(empId, payload) {
        const list = getAllStaffNotifications();
        list.unshift({
            id: 'SN-' + Date.now() + '-' + Math.floor(Math.random() * 1000),
            empId: empId,
            category: payload.category || 'HR Announcement',
            icon: payload.icon || 'bell',
            color: payload.color || 'text-blue-600',
            title: payload.title || 'Update',
            body: payload.body || '',
            time: 'Just now',
            read: false,
        });
        saveAllStaffNotifications(list);
    }

    function pushHrNotification(payload) {
        const list = getNotifications();
        const maxId = list.reduce((m, n) => Math.max(m, Number(n.id) || 0), 0);
        list.unshift({
            id: maxId + 1,
            icon: payload.icon || 'bell',
            color: payload.color || 'text-blue-500',
            title: payload.title || 'Staff Update',
            body: payload.body || '',
            time: 'Just now',
            read: false,
        });
        saveNotifications(list);
    }

    function markEmployeeNotificationRead(id) {
        const list = getAllStaffNotifications();
        const idx = list.findIndex(n => String(n.id) === String(id));
        if (idx > -1) {
            list[idx].read = true;
            saveAllStaffNotifications(list);
        }
    }

    function markAllEmployeeNotificationsRead(empId) {
        const list = getAllStaffNotifications().map(n =>
            (n.empId === empId || n.empId === 'ALL') ? { ...n, read: true } : n
        );
        saveAllStaffNotifications(list);
    }

    function getEmployeeSchedules(empId) {
        return getSchedules().filter(s => Array.isArray(s.employees) && s.employees.includes(empId));
    }

    function getEmployeeAttendance(empId) {
        const stored = getAttendance().filter(a => a.empId === empId);
        const emp = getEmployees().find(e => e.id === empId);
        const empName = emp ? `${emp.firstName} ${emp.lastName}` : empId;
        const dept = emp ? emp.department : 'Operations';

        // Build realistic past workday history for the current month if only today exists
        const existingDates = new Set(stored.map(r => r.date));
        const now = new Date();
        const year = now.getFullYear();
        const month = now.getMonth();
        const todayDate = now.getDate();
        const seedNum = parseInt((empId || '1').replace(/\D/g, ''), 10) || 1;
        const generated = [];

        for (let d = 1; d <= todayDate; d++) {
            const dt = new Date(year, month, d);
            const iso = todayStr(dt);
            if (existingDates.has(iso)) continue;
            const dow = dt.getDay();
            if (dow === 0) {
                generated.push({ id: `GEN-${empId}-${d}`, date: iso, empId, empName, department: dept, timeIn: '', timeOut: '', hours: 0, status: 'Rest Day' });
            } else {
                const hash = (d * 7 + seedNum * 3) % 19;
                if (hash === 0) {
                    generated.push({ id: `GEN-${empId}-${d}`, date: iso, empId, empName, department: dept, timeIn: '', timeOut: '', hours: 0, status: 'Absent' });
                } else if (hash === 1 || hash === 2) {
                    generated.push({ id: `GEN-${empId}-${d}`, date: iso, empId, empName, department: dept, timeIn: '08:19', timeOut: '17:05', hours: 8.77, status: 'Late' });
                } else {
                    generated.push({ id: `GEN-${empId}-${d}`, date: iso, empId, empName, department: dept, timeIn: '07:56', timeOut: '17:01', hours: 9.08, status: 'Present' });
                }
            }
        }

        return [...stored, ...generated].sort((a, b) => b.date.localeCompare(a.date));
    }

    function getEmployeeAttendanceSummary(empId) {
        const recs = getEmployeeAttendance(empId);
        return {
            present: recs.filter(r => r.status === 'Present').length,
            late:    recs.filter(r => r.status === 'Late').length,
            absent:  recs.filter(r => r.status === 'Absent').length,
            onLeave: recs.filter(r => r.status === 'On Leave').length,
            halfDay: recs.filter(r => r.status === 'Half-Day').length,
            totalHours: Math.round(recs.reduce((s, r) => s + (Number(r.hours) || 0), 0) * 10) / 10,
        };
    }

    function getEmployeeLeaveApplications(empId) {
        return getLeaveApplications().filter(l => l.empId === empId);
    }

    function getEmployeeLeaveBalance(empId) {
        const approved = getEmployeeLeaveApplications(empId).filter(l => l.status === 'Approved');
        const usedVacation  = approved.filter(l => l.type === 'Vacation Leave').reduce((s, l) => s + (Number(l.days) || 0), 0);
        const usedSick      = approved.filter(l => l.type === 'Sick Leave').reduce((s, l) => s + (Number(l.days) || 0), 0);
        const usedEmergency = approved.filter(l => l.type === 'Emergency Leave').reduce((s, l) => s + (Number(l.days) || 0), 0);
        const alloc = { vacation: 12, sick: 10, emergency: 5 };
        const remVacation  = Math.max(0, alloc.vacation - usedVacation);
        const remSick      = Math.max(0, alloc.sick - usedSick);
        const remEmergency = Math.max(0, alloc.emergency - usedEmergency);
        return {
            vacation: remVacation,
            sick: remSick,
            emergency: remEmergency,
            usedVacation,
            usedSick,
            usedEmergency,
            totalRemaining: remVacation + remSick + remEmergency,
        };
    }

    function getProfileUpdateRequests(empId = null) {
        const all = getStore().profileUpdateRequests || [];
        return empId ? all.filter(r => r.empId === empId) : all;
    }

    function submitProfileUpdateRequest(req) {
        const s = getStore();
        const list = s.profileUpdateRequests || [];
        const entry = {
            id: generateId('PUR', list, 'id'),
            empId: req.empId,
            empName: req.empName,
            field: req.field,
            currentValue: req.currentValue || '—',
            requestedValue: req.requestedValue,
            reason: req.reason || '',
            submittedAt: todayStr(new Date()),
            status: 'Pending',
        };
        list.unshift(entry);
        s.profileUpdateRequests = list;
        saveStore(s);
        pushHrNotification({
            icon: 'user-check',
            color: 'text-blue-500',
            title: 'Profile update requested',
            body: `${req.empName} requested an update to ${req.field}.`,
        });
        return entry;
    }

    // ─── Export namespace ─────────────────────────────────────────────────────

    window.StaffingStore = {
        init: initStore,
        reset: resetStore,
        getEmployees, saveEmployees,
        getDepartments, saveDepartments,
        getPositions, savePositions,
        getAttendance, saveAttendance, getTodayAttendance, getAttendanceSummary,
        getSchedules, saveSchedules,
        getLeaveApplications, saveLeaveApplications, getLeaveStats,
        getNotifications, saveNotifications,
        // Staff Portal APIs
        getCurrentStaffSession, setCurrentStaffSession, clearCurrentStaffSession, getCurrentEmployee,
        getAnnouncements, saveAnnouncements,
        getEmployeeNotifications, pushStaffNotification, pushHrNotification,
        markEmployeeNotificationRead, markAllEmployeeNotificationsRead,
        getEmployeeSchedules, getEmployeeAttendance, getEmployeeAttendanceSummary,
        getEmployeeLeaveApplications, getEmployeeLeaveBalance,
        getProfileUpdateRequests, submitProfileUpdateRequest,
        generateId,
        showToast, showConfirm,
        formatDate, formatTime,
        empStatusBadge, empTypeBadge, attStatusBadge, leaveStatusBadge, deptStatusBadge,
        renderNavNotifications,
        todayStr,
    };

    initStore();

})(window);
