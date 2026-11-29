
<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentPortalController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Authenticated User Routes
Route::middleware('auth')->group(function () {
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Admin-only user management.
    Route::middleware('role:admin')->group(function () {
    Route::get('/users', [UserManagementController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UserManagementController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserManagementController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{id}', [UserManagementController::class, 'show'])
        ->name('users.show');

    Route::get('/users/{id}/edit', [UserManagementController::class, 'edit'])
    ->name('users.edit');

    Route::put('/users/{id}', [UserManagementController::class, 'update'])
    ->name('users.update');

    Route::delete('/users/{id}', [UserManagementController::class, 'destroy'])
    ->name('users.destroy');

    });

    // Admins have global access; teachers are scoped to their own assessments.
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/assessments/{type}', [AssessmentController::class, 'index'])
            ->where('type', 'quiz|assignment|exam')->name('assessments.index');
        Route::post('/assessments/{type}', [AssessmentController::class, 'store'])
            ->where('type', 'quiz|assignment|exam')->name('assessments.store');
        Route::put('/assessments/{assessment}', [AssessmentController::class, 'update'])->name('assessments.update');
        Route::delete('/assessments/{assessment}', [AssessmentController::class, 'destroy'])->name('assessments.destroy');

        Route::get('/grades', [GradeController::class, 'index'])->name('grades.index');
        Route::get('/grade-reports', [GradeController::class, 'reports'])->name('grades.reports');
        Route::post('/grades', [GradeController::class, 'store'])->name('grades.store');
        Route::put('/grades/{grade}', [GradeController::class, 'update'])->name('grades.update');
        Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])->name('grades.destroy');
    });

    Route::middleware('role:student')->group(function () {
        Route::get('/my-assessments', [StudentPortalController::class, 'assessments'])->name('student.assessments');
        Route::get('/my-grades', [StudentPortalController::class, 'grades'])->name('student.grades');
    });

});

require __DIR__.'/auth.php';

