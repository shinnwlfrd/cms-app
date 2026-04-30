<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ChartDataController;
use App\Http\Controllers\ChartPreviewController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/pages');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/pages', [PageController::class, 'index'])->name('pages.index');
    Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::post('/pages', [PageController::class, 'store'])->name('pages.store');
    Route::get('/pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
    Route::put('/pages/{page}', [PageController::class, 'update'])->name('pages.update');
    Route::delete('/pages/{page}', [PageController::class, 'destroy'])->name('pages.destroy');

    Route::get('/pages/{page}/revisions', [PageController::class, 'revisions'])->name('pages.revisions');
    Route::post('/pages/{page}/revisions/{revision}/rollback', [PageController::class, 'rollback'])->name('pages.rollback');

    Route::get('/theme', [ThemeController::class, 'show'])->name('theme.show');
    Route::put('/theme', [ThemeController::class, 'update'])->name('theme.update');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
});

Route::get('/page/{slug}', [PageController::class, 'show'])->name('pages.show');
Route::get('/cms/chart-data', ChartDataController::class)->name('cms.chart-data');
Route::get('/cms/chart-preview', ChartPreviewController::class)->name('cms.chart-preview');
