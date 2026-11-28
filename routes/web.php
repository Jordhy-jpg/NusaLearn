<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearningMaterialController;
use App\Http\Controllers\ProgressResetController;
use App\Http\Controllers\StepController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/progress/reset', [ProgressResetController::class, 'store'])->name('progress.reset');

Route::get('/catalog', [CourseController::class, 'index'])->name('catalog.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

Route::scopeBindings()->group(function (): void {
    Route::get('/courses/{course}/materials/{learningMaterial}', [LearningMaterialController::class, 'show'])
        ->name('materials.show');
    Route::get('/courses/{course}/materials/{learningMaterial}/finish', [LearningMaterialController::class, 'finish'])
        ->name('materials.finish');
    Route::get('/courses/{course}/materials/{learningMaterial}/steps/{step}', [StepController::class, 'show'])
        ->name('steps.show');
    Route::post('/courses/{course}/materials/{learningMaterial}/steps/{step}/complete', [StepController::class, 'complete'])
        ->name('steps.complete');
});
