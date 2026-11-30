<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Centralized Portal & Authentication Entry Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('portal.index');
})->name('portal.index');

Route::get('/login', function (Request $request) {
    $module = $request->query('module', 'operations');

    if ($module === 'staff') {
        return redirect()->route('staff.login');
    }

    $modules = [
        'operations' => [
            'key' => 'operations',
            'phase' => 'Phase 01',
            'name' => 'Operations Management',
            'icon' => 'boxes',
            'redirect' => route('dashboard'),
            'demoEmail' => 'juan@buildcoresupply.ph',
        ],
        'staffing' => [
            'key' => 'staffing',
            'phase' => 'Phase 02',
            'name' => 'HR / Admin Dashboard (Staffing Management)',
            'icon' => 'users',
            'redirect' => route('staffing.dashboard'),
            'demoEmail' => 'maria@buildcoresupply.ph',
        ],
        'finance' => [
            'key' => 'finance',
            'phase' => 'Phase 03',
            'name' => 'Finance Management',
            'icon' => 'wallet',
            'redirect' => route('finance.dashboard'),
            'demoEmail' => 'finance@buildcoresupply.ph',
        ],
    ];

    if (!array_key_exists($module, $modules)) {
        return redirect()->route('portal.index');
    }

    return view('portal.login', [
        'selectedModule' => $modules[$module],
    ]);
})->name('portal.login');

/*
|--------------------------------------------------------------------------
| Phase 1 – Operations Management Routes (Preserved)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/inventory', function () {
    return view('inventory.index');
})->name('inventory.index');

Route::get('/sales', function () {
    return view('sales.index');
})->name('sales.index');

Route::get('/sales/create', function () {
    return view('sales.create');
})->name('sales.create');

Route::get('/purchasing', function () {
    return view('purchasing.index');
})->name('purchasing.index');

Route::get('/purchasing/suppliers', function () {
    return view('purchasing.suppliers');
})->name('purchasing.suppliers');

Route::get('/purchase-orders', function () {
    return view('purchase-orders.index');
})->name('purchase-orders.index');

Route::get('/purchase-orders/create', function () {
    return view('purchase-orders.create');
})->name('purchase-orders.create');

Route::get('/reports', function () {
    return view('reports.index');
})->name('reports.index');

Route::get('/settings', function () {
    return view('settings.index');
})->name('settings.index');

/*
|--------------------------------------------------------------------------
| Phase 2 – Staffing Management Routes
|--------------------------------------------------------------------------
*/
Route::prefix('staffing')->name('staffing.')->group(function () {
    Route::get('/dashboard', function () {
        return view('staffing.dashboard');
    })->name('dashboard');

    Route::get('/employees', function () {
        return view('staffing.employees.index');
    })->name('employees');

    Route::get('/attendance', function () {
        return view('staffing.attendance.index');
    })->name('attendance');

    Route::get('/schedules', function () {
        return view('staffing.schedules.index');
    })->name('schedules');

    Route::get('/leave', function () {
        return view('staffing.leave.index');
    })->name('leave');

    Route::get('/departments', function () {
        return view('staffing.organization.index');
    })->name('departments');

    Route::get('/positions', function () {
        return view('staffing.organization.index');
    })->name('positions');

    Route::get('/reports', function () {
        return view('staffing.reports.index');
    })->name('reports');

    Route::get('/settings', function () {
        return view('staffing.settings.index');
    })->name('settings');
});

/*
|--------------------------------------------------------------------------
| Phase 2 – Staff Portal (Employee Self-Service) Routes
|--------------------------------------------------------------------------
*/
Route::prefix('staff')->name('staff.')->group(function () {
    Route::get('/login', function () {
        return view('staff.login');
    })->name('login');

    Route::get('/dashboard', function () {
        return redirect()->route('staff.attendance');
    })->name('dashboard');

    Route::get('/attendance', function () {
        return view('staff.attendance');
    })->name('attendance');

    Route::get('/schedule', function () {
        return view('staff.schedule');
    })->name('schedule');

    Route::get('/leave', function () {
        return view('staff.leave');
    })->name('leave');

    Route::get('/payslips', function () {
        return view('staff.payslips');
    })->name('payslips');

    Route::get('/settings', function () {
        return view('staff.settings');
    })->name('settings');
});

/*
|--------------------------------------------------------------------------
| Phase 3 – Finance Management Routes
|--------------------------------------------------------------------------
*/
Route::prefix('finance')->name('finance.')->group(function () {
    Route::get('/dashboard', function () {
        return view('finance.dashboard');
    })->name('dashboard');

    Route::get('/transactions', function () {
        return view('finance.transactions.index');
    })->name('transactions');

    Route::get('/receivables', function () {
        return view('finance.receivables.index');
    })->name('receivables');

    Route::get('/payables', function () {
        return view('finance.payables.index');
    })->name('payables');

    Route::get('/invoices', function () {
        return view('finance.invoices.index');
    })->name('invoices');

    Route::get('/expenses', function () {
        return view('finance.expenses.index');
    })->name('expenses');

    Route::get('/budget', function () {
        return view('finance.budget.index');
    })->name('budget');

    Route::get('/attendance', function () {
        return view('finance.attendance.index');
    })->name('attendance');

    Route::get('/attendance/history', function () {
        return view('finance.attendance.history');
    })->name('attendance.history');

    Route::get('/payroll', function () {
        return view('finance.payroll.index');
    })->name('payroll');

    Route::get('/reports', function () {
        return view('finance.reports.index');
    })->name('reports');

    Route::get('/settings', function () {
        return view('finance.settings.index');
    })->name('settings');
});
