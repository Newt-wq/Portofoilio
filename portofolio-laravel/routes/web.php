<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

// ─── Admin Routes (butuh login) ───────────────────────────────────
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [ProjectController::class, 'dashboard'])->name('dashboard');

    // Project CRUD
    Route::get('/projects',              [ProjectController::class, 'index'])->name('projects.index');
    Route::get('/projects/create',       [ProjectController::class, 'create'])->name('projects.create');
    Route::post('/projects',             [ProjectController::class, 'store'])->name('projects.store');
    Route::get('/projects/{project}/edit',   [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{project}',        [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{project}',     [ProjectController::class, 'destroy'])->name('projects.destroy');

});

// ─── Breeze Auth Routes ───────────────────────────────────────────
require __DIR__.'/auth.php';
