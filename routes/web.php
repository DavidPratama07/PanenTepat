<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\EncyclopediaController;
use App\Http\Controllers\ForumController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - PanenTepat Web
|--------------------------------------------------------------------------
*/

// Rute Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('auth.login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('auth.register.submit');
});

// Rute Pengguna Terautentikasi (Auth)
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Beranda & Dasbor
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Deteksi Penyakit (Diagnoses)
    Route::get('/diagnoses', [DiagnosisController::class, 'index'])->name('diagnoses.index');
    Route::get('/diagnoses/create', [DiagnosisController::class, 'create'])->name('diagnoses.create');
    Route::post('/diagnoses', [DiagnosisController::class, 'store'])->middleware('throttle:10,1')->name('diagnoses.store');
    Route::get('/diagnoses/{diagnosis}/image', [DiagnosisController::class, 'image'])->name('diagnoses.image');
    Route::get('/diagnoses/{diagnosis}', [DiagnosisController::class, 'show'])->name('diagnoses.show');
    Route::patch('/diagnoses/{diagnosis}', [DiagnosisController::class, 'update'])->name('diagnoses.update');
    Route::delete('/diagnoses/{diagnosis}', [DiagnosisController::class, 'destroy'])->name('diagnoses.destroy');

    // Ensiklopedia Penyakit Sayuran
    Route::get('/encyclopedia', [EncyclopediaController::class, 'index'])->name('encyclopedia.index');
    Route::get('/encyclopedia/{disease}', [EncyclopediaController::class, 'show'])->name('encyclopedia.show');

    // Forum Tani
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::get('/forum/create', [ForumController::class, 'create'])->name('forum.create');
    Route::post('/forum', [ForumController::class, 'store'])->middleware('throttle:10,1')->name('forum.store');
    Route::get('/forum/{post}', [ForumController::class, 'show'])->name('forum.show');
    Route::post('/forum/{post}/comments', [ForumController::class, 'storeComment'])->middleware('throttle:20,1')->name('forum.comments.store');

    // Verifikasi Solusi oleh Pakar / Admin
    Route::patch('/forum/comments/{comment}/verify', [ForumController::class, 'markSolution'])
        ->middleware('role:pakar,admin')
        ->name('forum.comments.verify');

    // Chat AI Konsultasi Pertanian
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/send', [ChatController::class, 'send'])->middleware('throttle:20,1')->name('chat.send');
    Route::delete('/chat/{session}', [ChatController::class, 'destroy'])->name('chat.destroy');
    Route::delete('/chat', [ChatController::class, 'clearAll'])->name('chat.clear');
});
