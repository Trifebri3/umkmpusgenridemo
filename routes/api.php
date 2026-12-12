<?php

use App\Http\Controllers\Api\AdminWilayah\WilayahController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Buyer\BuyerController;
use App\Http\Controllers\Api\EcosystemController;
use App\Http\Controllers\Api\Mentor\MentorController;
use App\Http\Controllers\Api\Mitra\MitraController;
use App\Http\Controllers\Api\Public\PublicController;
use App\Http\Controllers\Api\Public\VerificationController;
use App\Http\Controllers\Api\SuperAdmin\PusatController;
use Illuminate\Support\Facades\Route;

// Auth & Multi-Role SSO (with session & rate-limit protection)
Route::middleware(['web', 'throttle:10,1'])->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
});
Route::middleware('web')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/auth/me', [AuthController::class, 'me']);
});
Route::get('/auth/demo-accounts', [AuthController::class, 'demoAccounts']);

// Verification Form (Google-Form-like customizer by PUSGENRI + UMKM submission) & Upload
Route::get('/verification/fields', [VerificationController::class, 'fields']);
Route::post('/verification/fields', [VerificationController::class, 'storeField']);
Route::delete('/verification/fields/{id}', [VerificationController::class, 'deleteField']);
Route::post('/public/verification/submit/{umkmId}', [VerificationController::class, 'submit']);
Route::post('/upload', [VerificationController::class, 'uploadImage']);

// Unified Ecosystem Data
Route::get('/ecosystem', [EcosystemController::class, 'index']);
Route::post('/demo/reset', [EcosystemController::class, 'resetDemo']);

// 1. Public & UMKM
Route::prefix('public')->group(function () {
    Route::get('/catalog', [PublicController::class, 'catalog']);
});
Route::post('/products', [EcosystemController::class, 'storeProduct']);
Route::delete('/products/{id}', [EcosystemController::class, 'deleteProduct']);
Route::patch('/products/{id}/stock', [EcosystemController::class, 'updateStock']);
Route::patch('/umkms/{id}/website', [EcosystemController::class, 'updateWebsite']);

// 2. Admin Wilayah PUSGENRI
Route::prefix('admin-wilayah')->group(function () {
    Route::get('/umkms', [WilayahController::class, 'index']);
    Route::patch('/umkms/{id}/verify', [WilayahController::class, 'verify']);
    Route::patch('/umkms/{id}/assign-mentor', [WilayahController::class, 'assignMentor']);
    Route::get('/mentors', [WilayahController::class, 'listMentors']);
    Route::post('/mentors', [WilayahController::class, 'createMentor']);
});

// 3. Superadmin PUSGENRI Pusat
Route::prefix('superadmin')->group(function () {
    Route::get('/summary', [PusatController::class, 'summary']);
    Route::get('/users', [PusatController::class, 'users']);
});

// 4. Mentor
Route::prefix('mentor')->group(function () {
    Route::get('/overview', [MentorController::class, 'index']);
});
Route::patch('/umkms/{id}/progress', [EcosystemController::class, 'updateProgress']);
Route::post('/consultations', [EcosystemController::class, 'storeConsultation']);

// 5. Mitra / Investor
Route::prefix('mitra')->group(function () {
    Route::get('/opportunities', [MitraController::class, 'opportunities']);
});

// 6. Buyer
Route::prefix('buyer')->group(function () {
    Route::get('/orders', [BuyerController::class, 'orders']);
});
Route::post('/checkout', [EcosystemController::class, 'checkout']);
Route::patch('/orders/{id}/status', [EcosystemController::class, 'updateOrderStatus']);
