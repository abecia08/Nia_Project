<?php

use App\Http\Controllers\Admin\ArchiveController;
use App\Http\Controllers\Admin\ComputerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProblemRequestController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SoftwareController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Employee\AssessmentRequestController;
use App\Http\Controllers\Employee\ComputerController as EmployeeComputerController;
use App\Http\Controllers\Employee\DashboardController;
use App\Http\Controllers\Employee\SoftwareController as EmployeeSoftwareController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.submit');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notificationId}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/archive', [ArchiveController::class, 'index'])->name('archive');
    Route::delete('/archive/users/{user}', [ArchiveController::class, 'destroyUser'])
        ->withTrashed()
        ->name('archive.users.destroy');
    Route::delete('/archive/computers/{computer}', [ArchiveController::class, 'destroyComputer'])
        ->withTrashed()
        ->name('archive.computers.destroy');
    Route::delete('/archive/software/{software}', [ArchiveController::class, 'destroySoftware'])
        ->withTrashed()
        ->name('archive.software.destroy');
    Route::delete('/archive/problem-requests/{problemRequest}', [ArchiveController::class, 'destroyProblemRequest'])
        ->withTrashed()
        ->name('archive.problem-requests.destroy');

    Route::get('/computers', [ComputerController::class, 'index'])->name('computers');
    Route::post('/computers', [ComputerController::class, 'store'])->name('computers.store');
    Route::delete('/computers/{computer}/archive', [ComputerController::class, 'archive'])->name('computers.archive');
    Route::patch('/computers/{computer}/restore', [ComputerController::class, 'restore'])
        ->withTrashed()
        ->name('computers.restore');

    Route::get('/software', [SoftwareController::class, 'index'])->name('software');
    Route::post('/software', [SoftwareController::class, 'store'])->name('software.store');
    Route::patch('/software/{software}', [SoftwareController::class, 'update'])->name('software.update');
    Route::post('/software/{software}/assignments/{assignment}/release', [SoftwareController::class, 'releaseAssignment'])
        ->name('software.assignments.release');
    Route::post('/software/{software}/accounts', [SoftwareController::class, 'storeAccount'])
        ->name('software.accounts.store');
    Route::delete('/software/{software}/archive', [SoftwareController::class, 'archive'])->name('software.archive');
    Route::patch('/software/{software}/restore', [SoftwareController::class, 'restore'])
        ->withTrashed()
        ->name('software.restore');

    Route::get('/problem-requests', [ProblemRequestController::class, 'index'])
        ->name('problem-requests');
    Route::get('/problem-requests/{problemRequest}/attachment', [ProblemRequestController::class, 'downloadAttachment'])
        ->name('problem-requests.attachment');
    Route::get('/problem-requests/{problemRequest}/ticket', [ProblemRequestController::class, 'ticket'])
        ->name('problem-requests.ticket');
    Route::post('/problem-requests/message', [ProblemRequestController::class, 'sendMessage'])
        ->name('problem-requests.message');
    Route::patch('/problem-requests/{problemRequest}', [ProblemRequestController::class, 'update'])
        ->name('problem-requests.update');
    Route::delete('/problem-requests/{problemRequest}/archive', [ProblemRequestController::class, 'archive'])
        ->name('problem-requests.archive');
    Route::patch('/problem-requests/{problemRequest}/restore', [ProblemRequestController::class, 'restore'])
        ->withTrashed()
        ->name('problem-requests.restore');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::delete('/users/archive', [UserManagementController::class, 'bulkArchive'])
        ->name('users.bulk-archive');
    Route::patch('/users/{user}/restore', [UserManagementController::class, 'restore'])
        ->withTrashed()
        ->name('users.restore');
    Route::delete('/users/{user}/archive', [UserManagementController::class, 'archive'])
        ->name('users.archive');
    Route::patch('/settings', [UserManagementController::class, 'updateSettings'])->name('settings.update');
    Route::patch('/users/{user}/password', [UserManagementController::class, 'updatePassword'])
        ->name('users.password.update');
});

Route::middleware(['auth', 'role:employee'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/computers', [EmployeeComputerController::class, 'index'])->name('computers.index');
    Route::get('/computers/{computer}', [EmployeeComputerController::class, 'show'])->name('computers.show');

    Route::get('/software', [EmployeeSoftwareController::class, 'index'])->name('software.index');
    Route::get('/software/assignments/{assignment}', [EmployeeSoftwareController::class, 'show'])
        ->name('software.show');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/request-assessment', [AssessmentRequestController::class, 'create'])
        ->name('request-assessment.create');
    Route::post('/request-assessment', [AssessmentRequestController::class, 'store'])
        ->name('request-assessment.store');
});

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => to_route('admin.dashboard'),
        'employee' => to_route('employee.dashboard'),
        default => abort(403),
    };
})->middleware('auth')->name('dashboard');
