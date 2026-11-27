<?php

use App\Http\Controllers\AppGymController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site ─────────────────────────────────────────────
Route::get('/', [SiteController::class, 'landing'])->name('home');
Route::get('/planos', [SiteController::class, 'plans'])->name('plans');
Route::get('/modalidades', [SiteController::class, 'modalities'])->name('modalities');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (auth-gated, mock) — /app/* → /login?redirect= ──────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppGymController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/alunos', [AppGymController::class, 'students'])->name('app.students');
    Route::get('/app/planos', [AppGymController::class, 'plans'])->name('app.plans');
    Route::get('/app/aulas', [AppGymController::class, 'classes'])->name('app.classes');
    Route::get('/app/treinos', [AppGymController::class, 'workouts'])->name('app.workouts');
    Route::get('/app/checkin', [AppGymController::class, 'checkin'])->name('app.checkin');
    Route::get('/app/financeiro', [AppGymController::class, 'finance'])->name('app.finance');
    Route::get('/app/configuracoes', [AppGymController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
