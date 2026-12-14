<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressResetController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1')->name('register.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/progress/reset', [ProgressResetController::class, 'store'])->name('progress.reset');

    Route::scopeBindings()->group(function (): void {
        Route::get('/courses/{course}/materials/{learningMaterial}/finish', [LearningMaterialController::class, 'finish'])
            ->name('materials.finish');
        Route::get('/courses/{course}/materials/{learningMaterial}/steps/{step}', [StepController::class, 'show'])
            ->name('steps.show');
        Route::post('/courses/{course}/materials/{learningMaterial}/steps/{step}/complete', [StepController::class, 'complete'])
            ->name('steps.complete');
    });
});

Route::get('/catalog', [CourseController::class, 'index'])->name('catalog.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
Route::scopeBindings()->group(function (): void {
    Route::get('/courses/{course}/materials/{learningMaterial}', [LearningMaterialController::class, 'show'])
        ->name('materials.show');
});

require __DIR__.'/admin.php';
