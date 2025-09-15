<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\EnrollController;
use App\Http\Controllers\LoadController;
use App\Http\Controllers\StudentEnrollmentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store']);

//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

// routes/web.php
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function ()     {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::patch('/profile/update-info', [ProfileController::class, 'updateInfo'])->name('profile.update.info');
    Route::patch('/profile/update-avatar', [ProfileController::class, 'updateAvatar'])->name('profile.update.avatar');
});

Route::get('/enrollments/pdf', [StudentEnrollmentController::class, 'generatePDF'])
    ->name('studentEnrollment.generatePDF')
    ->middleware('auth');
Route::get('/student-enrollment/export-pdf', [StudentEnrollmentController::class, 'exportPDF'])->name('student-enrollment.export-pdf');
Route::get('/student-schedule', [StudentEnrollmentController::class, 'schedule'])
    ->name('studentEnrollment.schedule')
    ->middleware('auth');
Route::get('/student-schedule/print', [StudentEnrollmentController::class, 'printSchedule'])
    ->name('student-schedule.printSchedule')
    ->middleware('auth');
//////////////////////////////////

Route::get('/subjects/pdf', [SubjectController::class, 'exportPDF'])->name('subjects.exportPDF');
Route::get('/instructors/pdf', [InstructorController::class, 'exportPDF'])->name('instructors.exportPDF');
//Route::get('/loads/instructors/{department}', [LoadController::class, 'getInstructorsByDepartment']);
//Route::get('/loads/pdf', [LoadController::class, 'exportPDF'])->name('loads.exportPDF');
//Route::get('/loads/generate-pdf', [LoadController::class, 'generatePDF'])->name('loads.generatePDF');
Route::resource('students', StudentController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('instructors', InstructorController::class);
Route::resource('enroll', EnrollController::class);
Route::resource('loads', LoadController::class);

// Student Enrollment Routes
Route::get('/student-enrollment', [StudentEnrollmentController::class, 'index'])->name('studentEnrollment.index')->middleware('auth');

require __DIR__.'/auth.php';

require __DIR__.'/admin-auth.php';
