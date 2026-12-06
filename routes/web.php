<?php

use App\Http\Controllers\AttendanceScanController;
use App\Http\Controllers\Reports\ReportExportController;
use App\Http\Controllers\VolunteerPdfController;
use App\Http\Controllers\VolunteerPhotoController;
use App\Http\Controllers\VolunteerPrintController;
use App\Http\Controllers\VolunteerQrController;
use App\Livewire\Auth\SignIn;
use App\Livewire\RegisterVolunteer;
use Illuminate\Support\Facades\Route;

// Public: the marketing page, registration, and the one shared sign-in.
Route::view('/', 'marketing')->name('home');
Route::get('/register', RegisterVolunteer::class)->name('register');
Route::get('/login', SignIn::class)->name('login');

// Filament: /admin (administrators, by permission) and /volunteer (volunteers, own data only).
// Guests in either panel are sent to /login.

// Protected files. Each one checks the volunteer owns it, or an admin with volunteers.view.
Route::get('/volunteers/{volunteer}/qr', VolunteerQrController::class)->name('volunteers.qr');
Route::get('/volunteers/{volunteer}/photo', VolunteerPhotoController::class)->name('volunteers.photo');

// Admin downloads and prints. All require an admin session; each checks its own permission.
Route::middleware('auth')->group(function () {
    Route::get('/admin/volunteers/{volunteer}/print', VolunteerPrintController::class)->name('volunteers.print');
    Route::get('/admin/volunteers/{volunteer}/pdf', VolunteerPdfController::class)->name('volunteers.pdf');

    Route::get('/admin/reports/attendance.xlsx', [ReportExportController::class, 'attendanceExcel'])->name('reports.attendance.excel');
    Route::get('/admin/reports/attendance.pdf', [ReportExportController::class, 'attendancePdf'])->name('reports.attendance.pdf');
    Route::get('/admin/reports/volunteers.xlsx', [ReportExportController::class, 'volunteersExcel'])->name('reports.volunteers.excel');
});

// Called by the admin QR scanner. Needs an admin session and attendance.create.
Route::post('/admin-api/attendance/scan', AttendanceScanController::class)
    ->middleware(['auth', 'throttle:30,1'])
    ->name('attendance.scan');
