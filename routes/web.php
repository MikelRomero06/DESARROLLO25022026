<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrrollmentController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/estudiante', [StudentController::class, 'index'])->name('student.index');
Route::get('/estudiantes', [StudentController::class, 'create'])->name('student.create');
Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::post('/students', [StudentController::class, 'store'])->name('student.store');
Route::get('/cursos', [CourseController::class, 'index'])->name('courses.index');
Route::get('/curso', [CourseController::class, 'create'])->name('courses.create');
Route::get('/enrollment', [EnrrollmentController::class, 'index'])->name('enrollment.index');
Route::get('/enrollments', [EnrrollmentController::class, 'create'])->name('enrollment.create');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
