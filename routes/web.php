<?php
// routes/web.php - ENHANCED VERSION

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResumeController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [ResumeController::class, 'catalog'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/public-resume/{id}', [ResumeController::class, 'publicResume'])->name('public.resume');

// Protected routes (require authentication)
Route::middleware('auth')->group(function () {
    Route::get('/resume', [ResumeController::class, 'show'])->name('resume.show');
    Route::get('/edit-resume', [ResumeController::class, 'edit'])->name('resume.edit');
    Route::post('/update-resume', [ResumeController::class, 'update'])->name('resume.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});