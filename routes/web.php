<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ReportController;

// Authentication Routes (should use 'guest' middleware)
Route::middleware(['guest'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
    
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

// Logout route (should be accessible to authenticated users)
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Home route (accessible to everyone)

// All authenticated routes - PROTECTED ROUTES
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    
    // Assets
    Route::resource('assets', AssetController::class);
    
    // Categories
    Route::resource('categories', CategoryController::class);
    
    // Departments
    Route::resource('departments', DepartmentController::class);
    
    // Assignments
    Route::resource('assignments', AssignmentController::class);
    Route::post('assignments/{assignment}/return', [AssignmentController::class, 'returnAsset'])->name('assignments.return');
    
    // Maintenance
    Route::resource('maintenances', MaintenanceController::class);
    Route::post('maintenances/{maintenance}/complete', [MaintenanceController::class, 'complete'])->name('maintenances.complete');
    
    // Reports
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/assets', [ReportController::class, 'assets'])->name('reports.assets');
    Route::get('reports/assignments', [ReportController::class, 'assignments'])->name('reports.assignments');
    Route::get('reports/maintenances', [ReportController::class, 'maintenances'])->name('reports.maintenances');
});