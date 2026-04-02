<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\AssignmentsController;
use App\Http\Controllers\RepairsController;
use App\Http\Controllers\ChecklistsController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\Auth\LoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Role switching route
// Route::get('/switch-role/{role}', function ($role) {
//     session(['current_user_role' => $role]);
//     return redirect()->back();
// })->name('switch-role');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // Inventory
    Route::get('/inventory', [InventoryController::class, 'index'])->middleware('check.role:view inventory')->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->middleware('check.role:create inventory')->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->middleware('check.role:create inventory')->name('inventory.store');
    Route::get('/inventory/{id}', [InventoryController::class, 'show'])->middleware('check.role:view inventory')->name('inventory.show');
    Route::get('/inventory/{id}/edit', [InventoryController::class, 'edit'])->middleware('check.role:edit inventory')->name('inventory.edit');
    Route::put('/inventory/{id}', [InventoryController::class, 'update'])->middleware('check.role:edit inventory')->name('inventory.update');
    Route::delete('/inventory/{id}', [InventoryController::class, 'destroy'])->middleware('check.role:delete inventory')->name('inventory.destroy');
    Route::post('/inventory/{id}/change-status', [InventoryController::class, 'changeStatus'])->middleware('check.role:edit inventory')->name('inventory.changeStatus');
    Route::post('/inventory/{id}/assign', [InventoryController::class, 'assign'])->middleware('check.role:assign items')->name('inventory.assign');
    Route::post('/inventory/{id}/return', [InventoryController::class, 'returnItem'])->middleware('check.role:return items')->name('inventory.return');
    
    // Assignments
    Route::resource('assignments', AssignmentsController::class)->middleware('check.role:assign items');
    Route::post('/assignments/{id}/return', [AssignmentsController::class, 'return'])->middleware('check.role:return items')->name('assignments.return');
    
    // Repairs
    Route::resource('repairs', RepairsController::class)->middleware('check.role:view inventory'); // assuming repairs need view inventory
    
    // Checklist
    Route::resource('checklist', ChecklistsController::class)->except(['show', 'edit', 'update'])->middleware('check.role:assign items');
    
    // Reports
    Route::get('/reports', [ReportsController::class, 'index'])->middleware('check.role:view reports')->name('reports.index');
    Route::get('/reports/inventory', [ReportsController::class, 'inventoryReport'])->middleware('check.role:generate reports')->name('reports.inventory');
    Route::get('/reports/inventory/pdf', [ReportsController::class, 'inventoryReportPdf'])->middleware('check.role:generate reports')->name('reports.inventory.pdf');
    Route::get('/reports/assignments', [ReportsController::class, 'assignmentsReport'])->middleware('check.role:generate reports')->name('reports.assignments');
    Route::get('/reports/assignments/pdf', [ReportsController::class, 'assignmentsReportPdf'])->middleware('check.role:generate reports')->name('reports.assignments.pdf');
    Route::get('/reports/repairs', [ReportsController::class, 'repairsReport'])->middleware('check.role:generate reports')->name('reports.repairs');
    Route::get('/reports/repairs/pdf', [ReportsController::class, 'repairsReportPdf'])->middleware('check.role:generate reports')->name('reports.repairs.pdf');
    Route::get('/reports/activity', [ReportsController::class, 'activityReport'])->middleware('check.role:generate reports')->name('reports.activity');
    Route::get('/reports/activity/pdf', [ReportsController::class, 'activityReportPdf'])->middleware('check.role:generate reports')->name('reports.activity.pdf');
});
