<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MedecinController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/profil', [AuthController::class, 'updateProfile']);

    // ----- Espace patient -----
    Route::middleware('role:patient')->prefix('patient')->group(function () {
        Route::get('/dashboard', [PatientController::class, 'dashboard']);
        Route::get('/carnet', [PatientController::class, 'carnet']);
        Route::get('/rendez-vous', [PatientController::class, 'rendezVous']);
        Route::get('/consultations', [PatientController::class, 'consultations']);
    });

    // ----- Espace médecin -----
    Route::middleware('role:medecin')->prefix('medecin')->group(function () {
        Route::get('/dashboard', [MedecinController::class, 'dashboard']);

        Route::get('/patients', [MedecinController::class, 'patients']);
        Route::get('/patients/{patient}', [MedecinController::class, 'showPatient']);
        Route::post('/patients/{patient}/traitements', [MedecinController::class, 'storeTraitement']);
        Route::post('/patients/{patient}/consultations', [MedecinController::class, 'storeConsultation']);

        Route::get('/consultations', [MedecinController::class, 'consultations']);

        Route::get('/rendez-vous', [MedecinController::class, 'rendezVous']);
        Route::post('/rendez-vous', [MedecinController::class, 'storeRendezVous']);
        Route::patch('/rendez-vous/{rendezVous}', [MedecinController::class, 'updateRendezVous']);
    });
});
