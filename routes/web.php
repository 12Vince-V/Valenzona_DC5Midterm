<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Jobs
    Route::get('/jobs', [\App\Http\Controllers\JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/create', [\App\Http\Controllers\JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [\App\Http\Controllers\JobController::class, 'store'])->name('jobs.store');
    Route::post('/jobs/autosave', [\App\Http\Controllers\JobController::class, 'autosave'])->name('jobs.autosave');
    Route::get('/jobs/{job}', [\App\Http\Controllers\JobController::class, 'show'])->name('jobs.show');
    Route::get('/jobs/{job}/applicants', [\App\Http\Controllers\ApplicantController::class, 'index'])->name('jobs.applicants');
    Route::get('/applicants', [\App\Http\Controllers\ApplicantController::class, 'indexAll'])->name('applicants.index');
    Route::post('/applicants', [\App\Http\Controllers\ApplicantController::class, 'store'])->name('applicants.store');
});

require __DIR__.'/auth.php';
