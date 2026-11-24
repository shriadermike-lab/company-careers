<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CareerController;
use Illuminate\Support\Facades\Route;

// الواجهة العامة للزوار
Route::get('/', [CareerController::class, 'index'])->name('home');
Route::get('/careers', [CareerController::class, 'index'])->name('careers.index');
Route::get('/careers/{job:slug}', [CareerController::class, 'show'])->name('careers.show');
Route::post('/careers/{job:slug}/apply', [CareerController::class, 'apply'])->name('careers.apply');

// مسارات تسجيل الدخول (للزوار فقط)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// مسارات لوحة التحكم المحمية (للمدير المسجل فقط)
Route::middleware('auth')->group(function () {
    Route::post('/dashboard/departments', [AdminDashboardController::class, 'storeDepartment'])->name('admin.departments.store');
    Route::patch('/dashboard/jobs/{job}/toggle', [AdminDashboardController::class, 'toggleJobStatus'])->name('admin.jobs.toggle');
    Route::delete('/dashboard/jobs/{job}', [AdminDashboardController::class, 'destroyJob'])->name('admin.jobs.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::post('/dashboard/jobs', [AdminDashboardController::class, 'storeJob'])->name('admin.jobs.store');
    Route::get('/dashboard/applications/{application}/cv', [AdminDashboardController::class, 'downloadCv'])->name('admin.cv.download');
    Route::patch('/dashboard/applications/{application}/status', [AdminDashboardController::class, 'updateStatus'])->name('admin.applications.status');
});