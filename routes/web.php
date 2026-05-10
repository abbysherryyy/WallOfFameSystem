<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SignupController;

// Home page
Route::get('/', function () {
    return view('home');
});

// Authentication
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);


Route::get('/signup', [SignupController::class, 'showForm'])->name('signup');
Route::post('/signup', [SignupController::class, 'signup']);


Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);


// Logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\CompetitionController;


Route::middleware(['auth', 'role:admin'])->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    // Achievements Management
    Route::get('/admin/achievements', [AdminController::class, 'achievements']);
    Route::get('/admin/achievements/{id}/edit', [AdminController::class, 'edit']);
    Route::put('/admin/achievements/{id}', [AdminController::class, 'update']);
    Route::get('/admin/achievements', [AdminController::class, 'achievements']);

    // Upcoming Competitions (Public View)
    Route::get('/admin/upcoming', [AdminController::class, 'showUpcoming']);
    Route::get('/upcoming', [CompetitionController::class, 'publicIndex']);


    // Competition Management
    Route::get('/competitions', [CompetitionController::class, 'index']);
    Route::post('/competitions', [CompetitionController::class, 'store']);
    Route::delete('/competitions/{id}', [CompetitionController::class, 'destroy']);
    Route::post('/competitions', [CompetitionController::class, 'store']);
    Route::delete('/competitions/{id}', [AdminController::class, 'deleteCompetition']);
});


use App\Http\Controllers\UserController;

// Public Achievements & Competitions
Route::get('/achievements', [UserController::class, 'publicAchievements'])->name('achievements');
Route::get('/achievements/search', [UserController::class, 'searchAchievements'])->name('achievements.search');
Route::get('/upcoming', [UserController::class, 'publicCompetitions'])->name('upcoming');

// User (Authenticated)
    Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/submit', [UserController::class, 'showSubmitForm']);
    Route::post('/submit', [UserController::class, 'submitAchievement'])->name('submit.achievement');
});

use App\Http\Controllers\Admin\AchievementController;

Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    // Admin main pages
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/achievements', [AdminController::class, 'achievements']);
    Route::get('/achievements/{id}/edit', [AdminController::class, 'edit']);
    Route::put('/achievements/{id}', [AdminController::class, 'update']);
    Route::delete('/achievements/{id}', [AdminController::class, 'destroy']);
    Route::get('/upcoming', [AdminController::class, 'showUpcoming']);

    // Admin actions (POST)
    Route::post('/achievements/{id}/approve', [AchievementController::class, 'approve']);
    Route::post('/achievements/{id}/reject', [AchievementController::class, 'reject']);

    // Competition
    Route::get('/competitions', [CompetitionController::class, 'index']);
    Route::post('/competitions', [CompetitionController::class, 'store']);
    Route::delete('/competitions/{id}', [CompetitionController::class, 'destroy']);
});
