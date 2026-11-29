
<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ProfileController;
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

    // Quiz and exam records are associated with users from User Management.
    Route::get('/assessments/{type}', [AssessmentController::class, 'index'])
        ->where('type', 'quiz|assignment|exam')
        ->name('assessments.index');

    Route::post('/assessments/{type}', [AssessmentController::class, 'store'])
        ->where('type', 'quiz|assignment|exam')
        ->name('assessments.store');

    Route::delete('/assessments/{assessment}', [AssessmentController::class, 'destroy'])
        ->name('assessments.destroy');

    Route::put('/assessments/{assessment}', [AssessmentController::class, 'update'])
        ->name('assessments.update');

    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // User Management Routes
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

    // Grades
    Route::get('/grades', [GradeController::class, 'index'])
    ->name('grades.index');

    Route::get('/grade-reports', [GradeController::class, 'reports'])
    ->name('grades.reports');

    Route::post('/grades', [GradeController::class, 'store'])
    ->name('grades.store');

    Route::put('/grades/{grade}', [GradeController::class, 'update'])
    ->name('grades.update');

    Route::delete('/grades/{grade}', [GradeController::class, 'destroy'])
    ->name('grades.destroy');

    // Faculties
    Route::get('/faculties', [FacultyController::class, 'index'])
        ->name('faculties.index');

    Route::post('/faculties', [FacultyController::class, 'store'])
        ->name('faculties.store');

    Route::delete('/faculties/{faculty}', [FacultyController::class, 'destroy'])
        ->name('faculties.destroy');

    // Courses
    Route::get('/courses', [CourseController::class, 'index'])
        ->name('courses.index');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->name('courses.destroy');

});

require __DIR__.'/auth.php';

