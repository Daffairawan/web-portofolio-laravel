<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SkillController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ExperienceController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\MessageController;

/*
|--------------------------------------------------------------------------
| API Routes - Praktikum Pemrograman Web 2 (Latihan 5A, 5B, & 7)
|--------------------------------------------------------------------------
| Public Endpoints    : GET Portofolio Publik, POST Pesan Kontak, POST Login
| Protected Endpoints : Laravel Sanctum Token (CRUD Proyek, Skills, Pesan, Logout)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. AUTENTIKASI ADMIN PUBLIK (LATIHAN 7)
// ==========================================
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('api.login');


// ==========================================
// 2. ENDPOINTS GET PUBLIK (LATIHAN 5A)
// ==========================================
Route::get('/profile', [ProfileController::class, 'index'])->name('api.profile');
Route::get('/skills', [SkillController::class, 'index'])->name('api.skills');
Route::get('/projects', [ProjectController::class, 'index'])->name('api.projects');
Route::get('/projects/{idOrSlug}', [ProjectController::class, 'show'])->name('api.projects.show');
Route::get('/experiences', [ExperienceController::class, 'index'])->name('api.experiences');
Route::get('/certificates', [CertificateController::class, 'index'])->name('api.certificates');


// ==========================================
// 3. ENDPOINT POST PESAN KONTAK PUBLIK (LATIHAN 5B)
// ==========================================
Route::post('/portfolio/messages', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('api.portfolio.messages.store');

Route::post('/messages', [MessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('api.messages.store');


// ==========================================
// 4. ENDPOINTS ADMIN TERPROTEKSI (AUTH:SANCTUM - LATIHAN 7)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {
    // Sesi & Profil Admin
    Route::get('/me', [AuthController::class, 'me'])->name('api.me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD Proyek Portofolio
    Route::post('/projects', [ProjectController::class, 'store'])->name('api.projects.store');
    Route::match(['put', 'patch'], '/projects/{id}', [ProjectController::class, 'update'])->name('api.projects.update');
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy'])->name('api.projects.destroy');

    // CRUD Keahlian (Skills)
    Route::post('/skills', [SkillController::class, 'store'])->name('api.skills.store');
    Route::match(['put', 'patch'], '/skills/{id}', [SkillController::class, 'update'])->name('api.skills.update');
    Route::delete('/skills/{id}', [SkillController::class, 'destroy'])->name('api.skills.destroy');

    // Manajemen Pesan Masuk
    Route::get('/portfolio/messages', [MessageController::class, 'index'])->name('api.portfolio.messages.index');
    Route::patch('/portfolio/messages/{id}/read', [MessageController::class, 'markAsRead'])->name('api.portfolio.messages.read');
    Route::delete('/portfolio/messages/{id}', [MessageController::class, 'destroy'])->name('api.portfolio.messages.destroy');
});
