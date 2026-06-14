<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\PatientController;
use App\Http\Controllers\API\MedecinController;
use App\Http\Controllers\API\ConsultationController;

// Routes publiques (sans authentification)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Routes protégées (authentification requise)
Route::middleware('auth:sanctum')->group(function () {

    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);

    // Patients
    Route::get('/patients/search',      [PatientController::class, 'search']);
    Route::get('/patients',             [PatientController::class, 'index']);
    Route::post('/patients',            [PatientController::class, 'store']);
    Route::get('/patients/{id}',        [PatientController::class, 'show']);
    Route::put('/patients/{id}',        [PatientController::class, 'update']);
    Route::delete('/patients/{id}',     [PatientController::class, 'destroy']);

    // Médecins
    Route::get('/medecins',             [MedecinController::class, 'index']);
    Route::post('/medecins',            [MedecinController::class, 'store']);
    Route::get('/medecins/{id}',        [MedecinController::class, 'show']);
    Route::put('/medecins/{id}',        [MedecinController::class, 'update']);
    Route::delete('/medecins/{id}',     [MedecinController::class, 'destroy']);

    // Consultations
    Route::get('/consultations',                        [ConsultationController::class, 'index']);
    Route::post('/consultations',                       [ConsultationController::class, 'store']);
    Route::get('/consultations/{id}',                   [ConsultationController::class, 'show']);
    Route::put('/consultations/{id}',                   [ConsultationController::class, 'update']);
    Route::delete('/consultations/{id}',                [ConsultationController::class, 'destroy']);
    Route::get('/consultations/patient/{patient_id}',   [ConsultationController::class, 'historique']);
});
