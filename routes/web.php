<?php

use App\Http\Controllers\AssessmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FactorController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PredictionController;
use App\Http\Controllers\RecommendationController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:6,1');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:10,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Semua peran
    Route::get('/asesmen', [AssessmentController::class, 'show'])->name('assessment.show');
    Route::post('/asesmen', [AssessmentController::class, 'store'])->name('assessment.store');
    Route::post('/chat', [ChatController::class, 'store'])->middleware('throttle:20,1')->name('chat.store');

    // Owner dan admin
    Route::middleware('not.employee')->group(function () {
        Route::get('/ringkasan', DashboardController::class)->name('dashboard');

        Route::get('/faktor', [FactorController::class, 'index'])->name('factors.index');
        Route::get('/faktor/{factor}', [FactorController::class, 'show'])->whereNumber('factor')->name('factors.show');
        Route::get('/rekomendasi', RecommendationController::class)->name('recommendations');
        Route::get('/prediksi', [PredictionController::class, 'show'])->name('prediction.show');
        Route::post('/prediksi', [PredictionController::class, 'predict'])->name('prediction.predict');
        Route::get('/laporan.pdf', [AssessmentController::class, 'report'])->name('report');

        Route::get('/usaha', [UmkmController::class, 'index'])->name('umkm.index');
        Route::get('/usaha/baru', [UmkmController::class, 'create'])->name('umkm.create');
        Route::post('/usaha', [UmkmController::class, 'store'])->name('umkm.store');

        Route::get('/tim', [TeamController::class, 'index'])->name('team.index');
        Route::get('/tim/baru', [TeamController::class, 'create'])->name('team.create');
        Route::post('/tim', [TeamController::class, 'store'])->name('team.store');
    });
});
