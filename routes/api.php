<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthenticationController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\ProSanteController;
use App\Http\Controllers\Api\DossierMedicalController;
use App\Http\Controllers\Api\RendezVousController;
use App\Http\Controllers\Api\TeleconsultationController;
use App\Http\Controllers\Api\PaiementController;
use App\Http\Controllers\Api\JitsiTokenController;
use App\Http\Controllers\Api\NotificationController;
Route::post('/auth/register', [AuthenticationController::class, 'register']);
Route::post('/auth/login', [AuthenticationController::class, 'login']);

// Callback PayTech (doit rester public pour la passerelle de paiement)
Route::post('/paytech/callback', [PaiementController::class, 'callback']);

// ═══════════════════════════════════════════════════
// ROUTES PROTÉGÉES (Bearer token Sanctum requis)
// ═══════════════════════════════════════════════════
Route::middleware('auth:sanctum')->group(function () {

    // ── AUTH ──────────────────────────────────────────
    Route::post('/auth/logout', [AuthenticationController::class, 'logout']);
    Route::get('/auth/me', [AuthenticationController::class, 'me']);
    Route::post('/auth/refresh', [AuthenticationController::class, 'refresh']);
    Route::post('/auth/change-password', [AuthenticationController::class, 'changePassword']);

    // ── ADMIN (Angular appelle /admin/users, /admin/stats) ──────
    Route::prefix('admin')->group(function () {
        Route::get('/users', [AdminController::class, 'getAllUsers']);
        Route::post('/users', [AdminController::class, 'createUser']);
        Route::put('/users/{id}/status', [AdminController::class, 'toggleStatus']);
        Route::put('/users/{id}/role', [AdminController::class, 'updateRole']);
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser']);
        Route::get('/stats', [AdminController::class, 'getUserStats']);
    }, );

    // ── PATIENTS ─────────────────────────────────────
    Route::apiResource('patients', PatientController::class);
    Route::get('/patients/search/matricule/{matricule}', [PatientController::class, 'searchByMatricule']);
    Route::get('/patients/{id}/statistiques', [PatientController::class, 'statistiques']);

    // ── PROFESSIONNELS DE SANTÉ ───────────────────────
    Route::apiResource('pro-santes', ProSanteController::class);
    Route::get('/pro-santes/{id}/creneaux-disponibles', [ProSanteController::class, 'creneauxDisponibles']);
    Route::post('/pro-santes/recherche', [ProSanteController::class, 'recherche']);
    Route::get('/pro-santes/{id}/statistiques', [ProSanteController::class, 'statistiques']);

    // ── DOSSIERS MÉDICAUX ─────────────────────────────
    Route::get('/dossier/all', [DossierMedicalController::class, 'index']);
    Route::get('/dossier/mes-dossiers', [DossierMedicalController::class, 'mesDossiers']);
    Route::get('/dossier/search', [DossierMedicalController::class, 'search']);
    Route::get('/dossier/patient/{patientId}', [DossierMedicalController::class, 'byPatient']);
    Route::post('/dossier/creer/{patientId}', [DossierMedicalController::class, 'creerPourPatient']);
    Route::get('/dossier/{id}', [DossierMedicalController::class, 'show']);
    Route::put('/dossier/{id}/antecedents', [DossierMedicalController::class, 'updateAntecedents']);
    Route::put('/dossier/{id}/examen-clinique', [DossierMedicalController::class, 'updateExamenClinique']);
    Route::put('/dossier/{id}/infos-urgence', [DossierMedicalController::class, 'updateInfosUrgence']);
    Route::put('/dossier/{id}/examens-complementaires', [DossierMedicalController::class, 'updateExamensComplementaires']);
    Route::put('/dossier/{id}/traitements', [DossierMedicalController::class, 'updateTraitements']);
    Route::put('/dossier/{id}/diagnostic', [DossierMedicalController::class, 'updateDiagnosticMedical']);
    Route::put('/dossier/{id}/evolution', [DossierMedicalController::class, 'updateEvolutionSuivi']);
    Route::put('/dossier/{id}/correspondances', [DossierMedicalController::class, 'updateCorrespondances']);
    Route::get('/dossier/fiche/{id}', [DossierMedicalController::class, 'generateFiche']);

    // ── RENDEZ-VOUS (path avec tiret comme dans Angular) ──────
    Route::get('/rendezvous/patient/{patientId}', [RendezVousController::class, 'byPatient']);
    Route::get('/rendezvous/pro/{proSanteId}', [RendezVousController::class, 'byProSante']);
    Route::get('/rendezvous/creneaux-disponibles', [RendezVousController::class, 'creneauxDisponibles']); // ?proId=&date=
    Route::apiResource('rendezvous', RendezVousController::class);
    Route::post('/rendezvous/{id}/annuler', [RendezVousController::class, 'annuler']);

    // ── TÉLÉCONSULTATIONS ─────────────────────────────
    Route::apiResource('teleconsultations', TeleconsultationController::class);
    Route::post('/teleconsultations/{id}/annuler', [TeleconsultationController::class, 'annuler']);
    Route::post('/teleconsultations/{id}/messages', [TeleconsultationController::class, 'envoyerMessage']);
    Route::get('/teleconsultations/{id}/messages', [TeleconsultationController::class, 'getMessages']);
    Route::post('/teleconsultations/{id}/commencer', [TeleconsultationController::class, 'commencer']);
    Route::post('/teleconsultations/{id}/terminer', [TeleconsultationController::class, 'terminer']);
    Route::get('/teleconsultations/patient/{patientId}', [TeleconsultationController::class, 'byPatient']);
    Route::get('/teleconsultations/pro/{proSanteId}', [TeleconsultationController::class, 'byProSante']);

    // ── PAIEMENTS ─────────────────────────────────────
    Route::get('/paiements', [PaiementController::class, 'index']);
    Route::get('/paiements/{id}', [PaiementController::class, 'show']);
    Route::post('/paiements/initier', [PaiementController::class, 'initierPaiement']);
    Route::post('/paiements/initier/{factureId}', [PaiementController::class, 'initierPourFacture']); // Alias pour Angular
    Route::get('/paiements/patient/{patientId}', [PaiementController::class, 'byPatient']);
    Route::get('/paiements/montant/{patientId}', [PaiementController::class, 'montantAPayer']);
    Route::get('/paiements/details/{id}', [PaiementController::class, 'show']); // Alias pour Angular
    Route::get('/paiements/factures/{patientId}', [PaiementController::class, 'facturesPatient']);
    Route::delete('/paiements/factures/{id}', [PaiementController::class, 'deleteFacture']);
    Route::get('/paiements/factures/{id}/pdf', [PaiementController::class, 'generateFacturePDF']);
    Route::get('/paiements/statistiques', [PaiementController::class, 'statistiques']);

    // ── JITSI ─────────────────────────────────────────
    Route::post('/jitsi/generate-token', [JitsiTokenController::class, 'generateToken']);
    Route::get('/jitsi-token', [JitsiTokenController::class, 'generateTokenCompat']); // Compat Angular GET
    Route::post('/jitsi/create-room', [JitsiTokenController::class, 'createRoom']);
    Route::get('/jitsi/room-info/{roomId}', [JitsiTokenController::class, 'roomInfo']);
    Route::post('/jitsi/end-room/{roomId}', [JitsiTokenController::class, 'endRoom']);

    // ── NOTIFICATIONS ─────────────────────────────────
    Route::get('/notifications/user/{userId}', [NotificationController::class, 'byUser']);
    Route::post('/notifications', [NotificationController::class, 'store']);
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::patch('/notifications/user/{userId}/read-all', [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);

});