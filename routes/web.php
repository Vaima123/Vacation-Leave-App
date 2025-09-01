<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController; // Import AuthController
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PublicLeaveController;
use Illuminate\Support\Facades\Session; // Import Session facade
use Illuminate\Support\Facades\Auth; // Import Auth facade for check in fallback route

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// --- Authentication Routes (COMMENTED OUT FOR PUBLIC ACCESS) ---
// These routes are for guest users (not logged in) - DISABLED FOR PUBLIC ACCESS
/*
Route::middleware('guest:employee')->group(function () {
    // Show login form
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Employee Registration Routes (accessible to guests)
    Route::get('/employees/register', [EmployeeController::class, 'registerForm'])->name('employees.register_form');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
});
*/

// --- Root Route (No Authentication Required) ---
// Direct access to main page without login requirement
Route::get('/', function () {
    return view('public_home');
})->name('home');

// --- Public Access by Employee Number (No Auth) ---
// Access personal leave area via URL like /leaves/1054
// Direct access to specific leave request via URL like /leaves/1054/requests/123
Route::prefix('leaves')->group(function () {
    Route::get('/{employeeNo}', [PublicLeaveController::class, 'index'])
        ->where(['employeeNo' => '[0-9]+'])
        ->name('public_leaves.index');
    Route::get('/{employeeNo}/create', [PublicLeaveController::class, 'create'])
        ->where(['employeeNo' => '[0-9]+'])
        ->name('public_leaves.create');
    Route::post('/{employeeNo}', [PublicLeaveController::class, 'store'])
        ->where(['employeeNo' => '[0-9]+'])
        ->name('public_leaves.store');
    Route::get('/{employeeNo}/requests/{id}', [PublicLeaveController::class, 'show'])
        ->where(['employeeNo' => '[0-9]+', 'id' => '[0-9]+'])
        ->name('public_leaves.show');
    
    // Draft editing routes
    Route::get('/{employeeNo}/drafts/{id}/edit', [PublicLeaveController::class, 'edit'])
        ->where(['employeeNo' => '[0-9]+', 'id' => '[0-9]+'])
        ->name('public_leaves.edit');
    Route::put('/{employeeNo}/drafts/{id}', [PublicLeaveController::class, 'update'])
        ->where(['employeeNo' => '[0-9]+', 'id' => '[0-9]+'])
        ->name('public_leaves.update');
});

// --- MA Dashboard Routes ---
Route::prefix('MADashboard')->name('ma.')->group(function () {
    Route::get('/', [App\Http\Controllers\MaDashboardController::class, 'index'])->name('dashboard');
    Route::get('/applications/{id}', [App\Http\Controllers\MaDashboardController::class, 'show'])->name('show');
    Route::post('/applications/{id}/process', [App\Http\Controllers\MaDashboardController::class, 'process'])->name('process');
    Route::post('/applications/{id}/final-review', [App\Http\Controllers\MaDashboardController::class, 'finalReview'])->name('final-review');
    Route::get('/personal', [App\Http\Controllers\MaDashboardController::class, 'personal'])->name('personal');
    Route::get('/export', [App\Http\Controllers\MaDashboardController::class, 'export'])->name('export');
    Route::get('/test', [App\Http\Controllers\MaDashboardController::class, 'test'])->name('test');
    
    // Employee Management Routes
    Route::get('/employees/{employeeNo}', [App\Http\Controllers\MaDashboardController::class, 'showEmployee'])->name('employee.show');
    Route::put('/employees/{employeeNo}', [App\Http\Controllers\MaDashboardController::class, 'updateEmployee'])->name('employee.update');
});

// --- HOD Dashboard Routes ---
Route::prefix('HODDashboard')->name('hod.')->group(function () {
    Route::get('/', [App\Http\Controllers\HodDashboardController::class, 'index'])->name('dashboard');
    Route::get('/applications/{id}', [App\Http\Controllers\HodDashboardController::class, 'show'])->name('show');
    Route::post('/applications/{id}/process', [App\Http\Controllers\HodDashboardController::class, 'process'])->name('process');
    Route::get('/export', [App\Http\Controllers\HodDashboardController::class, 'export'])->name('export');
    
    // Employee Management Routes
    Route::get('/employees/{employeeNo}', [App\Http\Controllers\HodDashboardController::class, 'showEmployee'])->name('employee.show');
    Route::put('/employees/{employeeNo}', [App\Http\Controllers\HodDashboardController::class, 'updateEmployee'])->name('employee.update');
});

// --- Dean Dashboard Routes ---
Route::prefix('DeanDashboard')->name('dean.')->group(function () {
    Route::get('/', [App\Http\Controllers\DeanDashboardController::class, 'index'])->name('dashboard');
    Route::get('/applications/{id}', [App\Http\Controllers\DeanDashboardController::class, 'show'])->name('show');
    Route::post('/applications/{id}/process', [App\Http\Controllers\DeanDashboardController::class, 'process'])->name('process');
    Route::get('/export', [App\Http\Controllers\DeanDashboardController::class, 'export'])->name('export');
    
    // Employee Management Routes
    Route::get('/employees/{employeeNo}', [App\Http\Controllers\DeanDashboardController::class, 'showEmployee'])->name('employee.show');
    Route::put('/employees/{employeeNo}', [App\Http\Controllers\DeanDashboardController::class, 'updateEmployee'])->name('employee.update');
});

// --- VC Dashboard Routes ---
Route::prefix('VCDashboard')->name('vc.')->group(function () {
    Route::get('/', [App\Http\Controllers\VcDashboardController::class, 'index'])->name('dashboard');
    Route::get('/applications/{id}', [App\Http\Controllers\VcDashboardController::class, 'show'])->name('show');
    Route::post('/applications/{id}/process', [App\Http\Controllers\VcDashboardController::class, 'process'])->name('process');
    Route::get('/export', [App\Http\Controllers\VcDashboardController::class, 'export'])->name('export');
    
    // Employee Management Routes
    Route::get('/employees/{employeeNo}', [App\Http\Controllers\VcDashboardController::class, 'showEmployee'])->name('employee.show');
    Route::put('/employees/{employeeNo}', [App\Http\Controllers\VcDashboardController::class, 'updateEmployee'])->name('employee.update');
});

// --- Authenticated Routes (COMMENTED OUT FOR PUBLIC ACCESS) ---
// These routes require an authenticated employee - DISABLED FOR PUBLIC ACCESS
/*
Route::middleware('auth:employee')->group(function () {
    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Main application index (dashboard after login)
    // This route is the primary entry point after successful login.
    Route::get('/leaves', [LeaveController::class, 'index'])->name('leaves.index');

    // Leave Application Routes (Resourceful, excluding destroy)
    // 'edit' and 'update' are specifically for MA's conditional editing
    Route::resource('leaves', LeaveController::class)->except(['destroy'])->parameters(['leaves' => 'leave']);

    // MA (Manager/Admin) Initial Review Routes
    Route::get('/leaves/{leave}/ma-approve', [LeaveController::class, 'maApproveForm'])->name('leaves.ma_approve_form');
    Route::post('/leaves/{leave}/ma-approve', [LeaveController::class, 'maApprove'])->name('leaves.ma_approve');

    // HOD Approval Routes
    Route::get('/leaves/{leave}/hod-approve', [LeaveController::class, 'hodApproveForm'])->name('leaves.hod_approve_form');
    Route::post('/leaves/{leave}/hod-approve', [LeaveController::class, 'hodApprove'])->name('leaves.hod_approve');

    // Dean Approval Routes
    Route::get('/leaves/{leave}/dean-approve', [LeaveController::class, 'deanApproveForm'])->name('leaves.dean_approve_form');
    Route::post('/leaves/{leave}/dean-approve', [LeaveController::class, 'deanApprove'])->name('leaves.dean_approve');

    // VC Approval Routes (Final Decision)
    Route::get('/leaves/{leave}/vc-approve', [LeaveController::class, 'vcApproveForm'])->name('leaves.vc_approve_form');
    Route::post('/leaves/{leave}/vc-approve', [LeaveController::class, 'vcApprove'])->name('leaves.vc_approve');

    // MA Final Review Routes (For MA to acknowledge VC's final decision)
    Route::get('/ma-final-review', [LeaveController::class, 'maFinalReviewIndex'])->name('leaves.ma_final_review_index');
    Route::get('/leaves/{leave}/ma-final-review-form', [LeaveController::class, 'maFinalReviewForm'])->name('leaves.ma_final_review_form');
    Route::post('/leaves/{leave}/ma-final-review-acknowledge', [LeaveController::class, 'maFinalReviewAcknowledge'])->name('leaves.ma_final_review_acknowledge');

    // Employee Summary Table Route
    Route::get('/employee-summary', [LeaveController::class, 'employeeSummary'])->name('leaves.employee_summary');

    // MA Personal Leaves View (NEW)
    Route::get('/ma-personal-leaves', [LeaveController::class, 'maPersonalLeavesIndex'])->name('leaves.ma_personal_leaves_index');

    Route::post('/leaves/{leave}/upload-work-coverage-pdf', [LeaveController::class, 'uploadWorkCoveragePdf'])->name('leaves.upload_work_coverage_pdf');
Route::post('/leaves/save-draft', [LeaveController::class, 'saveDraft'])->name('leaves.save_draft');
Route::post('/leaves/{leave}/requests/{id}', [LeaveController::class, 'cancelLeave'])->name('leaves.cancel');

});
*/

