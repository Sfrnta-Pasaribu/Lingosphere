<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuestAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AiTutorController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\LearningLanguageController;
use App\Models\Language;
use App\Models\Section;

// 1. Halaman Utama (Welcome Page)
Route::get('/', function () { 
    $locale = session('locale', 'en');
    app()->setLocale($locale);

    $languages = Language::where('is_active', true)->get();
    $currentLanguage = Language::where('code', $locale)->first();

    return view('onboarding.welcome', compact('languages', 'currentLanguage')); 
})->name('home');

// Rute untuk mengubah bahasa target belajar
Route::get('/learning-language/{code}', [LearningLanguageController::class, 'switch'])->name('learning-language.switch');

// Rute untuk mengganti bahasa aplikasi (menyimpannya ke session)
Route::get('/language/{code}', [LocaleController::class, 'switch'])->name('language.switch');

// 2. Alur Masuk Akun Lama
Route::get('/login', function () { 
    return view('onboarding.login'); 
})->name('login'); 
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// 3. Alur Pendaftaran Akun Baru
Route::get('/register', function () { 
    return view('auth.register'); 
})->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');

// 4. Halaman Pilih Bahasa Target
Route::get('/choose-language', function () {
    return view('onboarding.choose-language');
})->name('onboarding.language');

// Guest & Logout
Route::post('/login/guest', [GuestAuthController::class, 'loginAsGuest'])->name('login.guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Khusus Pengguna yang sudah Login / Terautentikasi
Route::middleware(['auth'])->group(function () {
    
    // DASHBOARD UTAMA
    Route::get('/dashboard', function () {
        app()->setLocale(Auth::user()->ui_language ?? 'id');
        
        $sections = \App\Models\Section::with(['units' => function($query) {
            $query->orderBy('order');
        }])->orderBy('order')->get();

        return view('dashboard', compact('sections')); 
    })->name('dashboard');
    
    // HALAMAN PROFIL
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');
    Route::post('/profil/language', [ProfileController::class, 'updateLanguage'])->name('profile.language.update');

    // RUTE LATIHAN (LESSON)
    Route::get('/lesson/{language}/{unitId}', [LessonController::class, 'show'])->name('lesson.show');
    Route::post('/lesson/check', [LessonController::class, 'checkAnswer'])->name('lesson.check');

    // Fitur Pendukung Lainnya
    Route::get('/ai-tutor', [AiTutorController::class, 'index'])->name('ai');
    Route::post('/ai-tutor/send', [AiTutorController::class, 'sendMessage'])->name('ai.send');

    Route::get('/roleplay', function () {
        return view('roleplay');
    })->name('roleplay');

    Route::get('/quiz', function () {
        return view('quiz');
    })->name('quiz');
});