<?php

// ════════════════════════════════════════════════════════════════════════════
//  routes/web.php
//
//  CORRECTIONS appliquées :
//    1. DossierWebController SUPPRIMÉ de l'import et de toutes les routes
//       → ses méthodes sont maintenant dans DossierMedicalWebController
//    2. JitsiWebController conservé (fichier corrigé séparément)
//    3. Casse des noms de routes inchangée (web.php était correct)
// ════════════════════════════════════════════════════════════════════════════

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\HomeWebController;
use App\Http\Controllers\Web\AdminWebController;
use App\Http\Controllers\Web\RendezVousWebController;
use App\Http\Controllers\Web\DossierMedicalWebController; // ← absorbe DossierWebController
use App\Http\Controllers\Web\TourneeWebController;
use App\Http\Controllers\Web\PaiementWebController;
use App\Http\Controllers\Web\JitsiWebController;
use App\Http\Controllers\Api\AdminController;

// ══════════════════════════════════════════════════════════════════
// ROUTES PUBLIQUES
// ══════════════════════════════════════════════════════════════════

Route::get('/',         [HomeWebController::class, 'boarding'])->name('boarding');
Route::get('/login',    [AuthWebController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthWebController::class, 'login'])->name('login.post');
Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthWebController::class, 'register']);
Route::post('/logout',  [AuthWebController::class, 'logout'])->name('logout')->middleware('auth');

// Jitsi — lien partageable (pas de guard de rôle, juste auth)
Route::get('/jitsi', [JitsiWebController::class, 'index'])->name('jitsi')->middleware('auth');

// ══════════════════════════════════════════════════════════════════
// ROUTES PROTÉGÉES — utilisateur connecté
// ══════════════════════════════════════════════════════════════════
Route::middleware(['auth'])->group(function () {

    // Dashboard principal — dispatche selon le rôle
    Route::get('/home', [HomeWebController::class, 'index'])->name('home');

    // ── PATIENT ──────────────────────────────────────────────────────────────
    Route::middleware('role:PATIENT')->group(function () {
        Route::get('/rdv',           [RendezVousWebController::class, 'index'])->name('rdv');
        Route::get('/paiement/{id}', [PaiementWebController::class,  'show'])->name('paiement');

        // Vue lecture seule dossier patient
        Route::get('/patient/dossier', [DossierMedicalWebController::class, 'showPatient'])
            ->name('patient.dossier.show');

        // Historique dossiers (rôle PATIENT)
        Route::get('/dossiers-historique', [DossierMedicalWebController::class, 'historique'])
            ->name('patient.dossiers.historique');

        // Téléchargement PDF (PATIENT → son dossier uniquement)
        Route::get('/dossier/{id}/pdf', [DossierMedicalWebController::class, 'downloadPdf'])
            ->name('patient.dossier.pdf')
            ->whereNumber('id');
    });

    // ── PRO_SANTE ─────────────────────────────────────────────────────────────
    Route::middleware('role:PRO_SANTE')->group(function () {

        // ── Tournée ────────────────────────────────────────────────────────────
        Route::get('/tournee-optimisee', [TourneeWebController::class, 'index'])->name('tournee');
        Route::get('/tournee/download',  [TourneeWebController::class, 'downloadExport'])->name('tournee-optimisee.download');

        // ── Navigation dossiers ────────────────────────────────────────────────
        Route::get('/dossiers-historique',      [DossierMedicalWebController::class, 'historique'])->name('dossiers.historique');
        Route::get('/dossiers-medicaux/create', [DossierMedicalWebController::class, 'create'])->name('dossiers-medicaux.create');
        Route::get('/pro/dossiers-medicaux',    [DossierMedicalWebController::class, 'index'])->name('dossiers-medicaux.index');

        // ── Édition & détail ───────────────────────────────────────────────────
        Route::get('/pro/patients/{patientId}/dossier/edit', [DossierMedicalWebController::class, 'edit'])
            ->name('pro.dossier.edit')
            ->whereNumber('patientId');

        // Détail lecture seule — onglets Angular (PRO_SANTE + PATIENT via autoriserAcces)
        Route::get('/pro/dossiers/{id}', [DossierMedicalWebController::class, 'show'])
            ->name('pro.dossier.show')
            ->whereNumber('id');

        // Vue dossier médical complet
        Route::get('/medical-dossier/{id}', [DossierMedicalWebController::class, 'medical'])
            ->name('dossier.medical')
            ->whereNumber('id');

        // ⚠ Routes GET avec {id} simple → AVANT le prefix group /dossier/{dossierId}
        Route::get('/dossier/{id}',     [DossierMedicalWebController::class, 'detail'])->name('dossier.detail')->whereNumber('id');
        Route::get('/dossier/{id}/pdf', [DossierMedicalWebController::class, 'downloadPdf'])->name('dossier.pdf')->whereNumber('id');

        // ── Groupe AJAX par dossier ID ─────────────────────────────────────────
        Route::prefix('dossier/{dossierId}')->whereNumber('dossierId')->group(function () {

            // ANTÉCÉDENTS
            Route::put('antecedents',               [DossierMedicalWebController::class, 'updateAntecedents'])   ->name('dossier.antecedents.update');
            Route::post('antecedents/add-item',     [DossierMedicalWebController::class, 'addAntecedentItem'])   ->name('dossier.antecedents.addItem');
            Route::delete('antecedents/remove-item',[DossierMedicalWebController::class, 'removeAntecedentItem'])->name('dossier.antecedents.removeItem');

            // EXAMEN CLINIQUE
            Route::put('examen-clinique',           [DossierMedicalWebController::class, 'updateExamenClinique'])->name('dossier.examen.update');

            // INFOS URGENCE
            Route::put('infos-urgence',             [DossierMedicalWebController::class, 'updateInfosUrgence'])  ->name('dossier.infos-urgence.update');

            // EXAMENS COMPLÉMENTAIRES
            Route::put('examens-complementaires',   [DossierMedicalWebController::class, 'updateExamensComplementaires'])->name('dossier.examens-compl.update');

            // TRAITEMENTS
            Route::put('traitements',               [DossierMedicalWebController::class, 'updateTraitements'])   ->name('dossier.traitements.update');

            // DIAGNOSTIC
            Route::put('diagnostic',                [DossierMedicalWebController::class, 'updateDiagnostic'])    ->name('dossier.diagnostic.update');

            // ÉVOLUTION & SUIVI
            Route::put('evolution-suivi',                  [DossierMedicalWebController::class, 'updateEvolutionSuivi'])  ->name('dossier.evolution.update');
            Route::post('evolution-suivi/note',            [DossierMedicalWebController::class, 'addNote'])              ->name('dossier.evolution.addNote');
            Route::delete('evolution-suivi/note',          [DossierMedicalWebController::class, 'removeNote'])           ->name('dossier.evolution.removeNote');
            Route::post('evolution-suivi/courbe',          [DossierMedicalWebController::class, 'addCourbe'])            ->name('dossier.evolution.addCourbe');
            Route::delete('evolution-suivi/courbe',        [DossierMedicalWebController::class, 'removeCourbe'])         ->name('dossier.evolution.removeCourbe');
            Route::post('evolution-suivi/consultation',    [DossierMedicalWebController::class, 'addConsultation'])      ->name('dossier.evolution.addConsultation');
            Route::delete('evolution-suivi/consultation',  [DossierMedicalWebController::class, 'removeConsultation'])   ->name('dossier.evolution.removeConsultation');

            // CORRESPONDANCES
            Route::put('correspondances/crh', [DossierMedicalWebController::class, 'updateCRH'])->name('dossier.correspondances.crh');
            Route::put('correspondances/cro', [DossierMedicalWebController::class, 'updateCRO'])->name('dossier.correspondances.cro');

            // FINALISATION
            Route::post('finaliser', [DossierMedicalWebController::class, 'finaliser'])->name('dossier.finaliser');
        });
    });

    // ── ADMIN ─────────────────────────────────────────────────────────────────
    Route::middleware('role:ADMIN')->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [AdminWebController::class, 'dashboard'])->name('dashboard');
        Route::get('/',          fn() => redirect()->route('admin.dashboard'));

        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/stats',             [AdminController::class, 'getUserStats']);
            Route::get('/users',             [AdminController::class, 'getAllUsers']);
            Route::post('/users',            [AdminController::class, 'createUser']);
            Route::put('/users/{id}/status', [AdminController::class, 'toggleStatus']);
            Route::put('/users/{id}/role',   [AdminController::class, 'updateRole']);
            Route::put('/users/{id}',        [AdminController::class, 'updateUser']);
            Route::delete('/users/{id}',     [AdminController::class, 'deleteUser']);
        });
    });
});