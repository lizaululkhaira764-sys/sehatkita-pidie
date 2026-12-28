<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\MythFactController;
use App\Http\Controllers\Admin\TipController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ToolController;
use Illuminate\Support\Facades\Route;

// Route Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/edukasi', [HomeController::class, 'educations'])->name('educations.index');
Route::get('/edukasi/{slug}', [HomeController::class, 'showEducation'])->name('educations.show');
Route::get('/alat-kesehatan', [ToolController::class, 'index'])->name('tools.index');
Route::get('/mitos-fakta', [ToolController::class, 'quiz'])->name('myth-facts.index');
Route::get('/darurat', [EmergencyController::class, 'index'])->name('emergency.index');

// Route Auth Publik (Multi-Role)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profil', [AuthController::class, 'profile'])->name('user.profile');
});

// Route Admin (Wajib Auth + Role Admin)
Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    });

    Route::middleware(['auth', 'admin'])->name('admin.')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show', 'create', 'edit']);
        Route::resource('educations', EducationController::class)->except(['show']);
        Route::resource('myth-facts', MythFactController::class)->except(['show', 'create', 'edit']);
        Route::resource('tips', TipController::class)->except(['show', 'create', 'edit']);
        Route::resource('users', UserController::class)->except(['show', 'create', 'edit']);
    });
});
