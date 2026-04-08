<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AnalystAuthController;
use App\Http\Controllers\Auth\ApplicantAuthController;
use App\Http\Controllers\Auth\ManagerAuthController;
use App\Http\Controllers\Auth\VerifierAuthController;


// LOGIN LOGIN 
Route::prefix('auth')->group(function () {
    Route::post('/admin/login', [AdminAuthController::class, 'login']);
    Route::post('/analyst/login', [AnalystAuthController::class, 'login']);
    Route::post('/manager/login', [ManagerAuthController::class, 'login']);
    Route::post('/verifier/login', [VerifierAuthController::class, 'login']);
    Route::post('/applicant/login', [ApplicantAuthController::class, 'login']);
    Route::post('/applicant/register', [ApplicantAuthController::class, 'register']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::prefix('admin')->middleware('can:IsAdmin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout']);
    });
    
    Route::prefix('analyst')->middleware('can:IsAnalyst')->group(function () {
        Route::post('/logout', [AnalystAuthController::class, 'logout']);
    });

    Route::prefix('manager')->middleware('can:IsManager')->group(function () {
        Route::post('/logout', [ManagerAuthController::class, 'logout']);
    });

    Route::prefix('verifier')->middleware('can:IsVerifier')->group(function () {
        Route::post('/logout', [VerifierAuthController::class, 'logout']);
    });

    Route::prefix('applicant')->middleware('can:IsApplicant')->group(function () {
        Route::post('/logout', [ApplicantAuthController::class, 'logout']);
    });

});


// ROUTE LOGIC

