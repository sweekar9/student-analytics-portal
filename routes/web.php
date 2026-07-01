<?php

use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Attendance
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])
        ->middleware('role:admin,teacher')->name('attendance.store');

    // Assignments
    Route::get('/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
    Route::post('/assignments/{submission}/submit', [AssignmentController::class, 'submit'])
        ->middleware('role:student')->name('assignments.submit');
    Route::post('/assignments/{submission}/grade', [AssignmentController::class, 'grade'])
        ->middleware('role:admin,teacher')->name('assignments.grade');

    // Exams
    Route::get('/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{exam}', [ExamController::class, 'show'])
        ->middleware('role:admin,teacher')->name('exams.show');

    // Report cards
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{student}', [ReportController::class, 'show'])->name('reports.show');
    Route::get('/reports/{student}/download', [ReportController::class, 'download'])->name('reports.download');

    // Notifications / alerts
    Route::get('/alerts', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/alerts/read', [NotificationController::class, 'markAllRead'])->name('notifications.read');
});
