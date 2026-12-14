<?php

use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LearningMaterialController;
use App\Http\Controllers\Admin\StepController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::resource('courses', CourseController::class)->except('show');
    Route::prefix('courses/{course}/materials')->name('courses.materials.')->group(function (): void {
        Route::get('/', [LearningMaterialController::class, 'index'])->name('index');
        Route::get('/create', [LearningMaterialController::class, 'create'])->name('create');
        Route::post('/', [LearningMaterialController::class, 'store'])->name('store');
        Route::get('/{material}/edit', [LearningMaterialController::class, 'edit'])->name('edit');
        Route::put('/{material}', [LearningMaterialController::class, 'update'])->name('update');
        Route::delete('/{material}', [LearningMaterialController::class, 'destroy'])->name('destroy');
        Route::post('/{material}/move/{direction}', [LearningMaterialController::class, 'move'])->name('move');
    });
    Route::prefix('materials/{material:id}/steps')->name('materials.steps.')->group(function (): void {
        Route::get('/', [StepController::class, 'index'])->name('index');
        Route::get('/create', [StepController::class, 'create'])->name('create');
        Route::post('/', [StepController::class, 'store'])->name('store');
        Route::get('/{step}/edit', [StepController::class, 'edit'])->name('edit');
        Route::put('/{step}', [StepController::class, 'update'])->name('update');
        Route::delete('/{step}', [StepController::class, 'destroy'])->name('destroy');
        Route::post('/{step}/move/{direction}', [StepController::class, 'move'])->name('move');
    });
});
