<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkController;
use App\Http\Middleware\AdminAuth;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');

Route::middleware(AdminAuth::class)->group(function () {
    Route::get('/', fn () => redirect()->route('dashboard'));
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/karya', [WorkController::class, 'index'])->name('works.index');
    Route::get('/karya/{id}', [WorkController::class, 'show'])->whereUuid('id')->name('works.show');
    Route::post('/karya/{id}/setujui', [WorkController::class, 'approve'])->whereUuid('id')->name('works.approve');
    Route::post('/karya/{id}/tolak', [WorkController::class, 'reject'])->whereUuid('id')->name('works.reject');
    Route::delete('/karya/{id}', [WorkController::class, 'destroy'])->whereUuid('id')->name('works.destroy');

    Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');

    Route::get('/ulasan', [ReviewController::class, 'index'])->name('reviews.index');
    Route::delete('/ulasan/{id}', [ReviewController::class, 'destroy'])->whereUuid('id')->name('reviews.destroy');
});
