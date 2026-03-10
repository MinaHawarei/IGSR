<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\Student\CourseController as StudentCourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LiveClassController;
use App\Http\Controllers\CourseDashboardController;
use App\Http\Controllers\SemesterController;
use App\Http\Controllers\CourseOfferingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\RoleManagementController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserManagementController::class);
        Route::put('users/{user}/roles', [UserManagementController::class, 'updateRoles'])
            ->name('users.roles.update');

        Route::middleware(['role:superAdmin'])->group(function () {
            Route::resource('roles', RoleManagementController::class);
            Route::put('roles/{role}/permissions', [RoleManagementController::class, 'updatePermissions'])
                ->name('roles.permissions.update');
        });
    });

    // Admin structural modules
    Route::resource('departments', DepartmentController::class);
    Route::resource('programs', ProgramController::class);
    Route::resource('semesters', SemesterController::class);

    // Admin course management (definition)
    Route::resource('admin-courses', CourseController::class);

    // Admin course offerings management
    Route::resource('CourseOffering', CourseOfferingController::class);

    // Student-facing course browsing
    Route::resource('courses', StudentCourseController::class)->only(['index', 'show']);

    // Enrollment (students + admins)
    Route::resource('enrollments', EnrollmentController::class)->except(['edit', 'update']);

    // Grading (professors + admins)
    Route::resource('grades', GradeController::class)->except(['destroy']);

    // Assignments
    Route::resource('assignments', AssignmentController::class);

    // Exams
    Route::resource('exams', ExamController::class);

    // Lessons
    Route::resource('lessons', LessonController::class);

    // Live classes
    Route::resource('live-classes', LiveClassController::class);

    // Course dashboard (nested view)
    Route::prefix('courses-dashboard')->name('coursesDashboard.')->group(function () {
        Route::get('/', [CourseDashboardController::class, 'index'])->name('index');
        Route::get('/active', [CourseDashboardController::class, 'activeCourses'])->name('active');
    });
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
