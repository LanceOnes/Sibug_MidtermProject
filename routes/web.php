<?php

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard redirects to employees
    Route::get('dashboard', [EmployeeController::class, 'index'])->name('dashboard');
    
    // Employees routes - custom routes first to avoid conflicts
    Route::get('employees/positions/{departmentId}', [EmployeeController::class, 'getPositionsByDepartment'])->name('employees.positions');
    Route::get('employees/trash', [EmployeeController::class, 'trash'])->name('employees.trash');
    Route::get('employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.export-pdf');
    Route::post('employees/{id}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');
    Route::delete('employees/{id}/force-delete', [EmployeeController::class, 'forceDelete'])->name('employees.force-delete');
    
    // Employees resource routes (excluding show method since we don't need it)
    Route::resource('employees', EmployeeController::class)->except(['show']);
    
    // Departments routes - custom routes first to avoid conflicts
    Route::get('departments/trash', [DepartmentController::class, 'trash'])->name('departments.trash');
    Route::get('departments/export/pdf', [DepartmentController::class, 'exportPdf'])->name('departments.export-pdf');
    Route::post('departments/{id}/restore', [DepartmentController::class, 'restore'])->name('departments.restore');
    Route::delete('departments/{id}/force-delete', [DepartmentController::class, 'forceDelete'])->name('departments.force-delete');
    
    // Departments resource routes (excluding show method since we don't need it)
    Route::resource('departments', DepartmentController::class)->except(['show']);
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
