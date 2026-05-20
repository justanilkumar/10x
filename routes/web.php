<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    
    Route::get('/register/verify', [AuthController::class, 'showOtpVerification'])->name('register.verify');
    Route::post('/register/verify', [AuthController::class, 'verifyOtp']);
});

use App\Http\Controllers\ProgressController;
use App\Http\Controllers\CertificateController;

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Progress Tracking
    Route::post('/progress/toggle', [ProgressController::class, 'toggle'])->name('progress.toggle');
    
    // Certificate Route
    Route::get('/certificate/{language}', [CertificateController::class, 'show'])->name('certificate.show');
});

// Contact form handling
Route::post('/contact/send', [\App\Http\Controllers\ContactController::class, 'send'])->name('contact.send');

Route::prefix('languages')->group(function () {
    // Original Languages
    Route::view('cpp', 'languages.cpp.index')->name('cpp');
    Route::view('java', 'languages.java.index')->name('java');
    Route::view('c', 'languages.c.index')->name('c');
    Route::view('php', 'languages.php.index')->name('php');
    
    // Web Development Languages
    Route::view('html', 'languages.html.index')->name('html');
    Route::view('css', 'languages.css.index')->name('css');
    Route::view('js', 'languages.js.index')->name('js');
});
