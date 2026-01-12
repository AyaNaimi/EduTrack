<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EleveController;
use App\Http\Controllers\ProfesseurController;
use App\Http\Controllers\ClasseController;
use App\Http\Controllers\AbsenceController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\SpecialiteController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\AnneeScolaireController;
use App\Http\Controllers\EmploiDuTempsController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\BulletinController;
use App\Http\Controllers\NoteController;

// Landing page - accessible à tous
Route::get('/', function () {
    return view('welcome');
});

// Auth routes
require __DIR__.'/auth.php';

// Protected routes
Route::middleware(['auth'])->group(function () {
    // Dashboard - Accessible par tous les utilisateurs authentifiés
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');
    
    // Bulletins - Accessible selon permissions
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Eleve|Parent'])->group(function () {
        Route::get('/bulletins/generate/form', [BulletinController::class, 'generateForm'])->name('bulletins.generate.form');
        Route::post('/bulletins/generate', [BulletinController::class, 'generate'])->name('bulletins.generate')->middleware('role:Administrateur|Directeur|Secretaire');
        Route::get('bulletins/export', [BulletinController::class, 'export'])->name('bulletins.export');
        Route::resource('bulletins', BulletinController::class);
    });

    // Eleves - Admin, Directeur, Secrétaire, Professeur (view only), Parent (view only)
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Parent'])->group(function () {
        Route::get('eleves/export', [EleveController::class, 'export'])->name('eleves.export')->middleware('role:Administrateur|Directeur|Secretaire');
        Route::get('eleves/import', [EleveController::class, 'importForm'])->name('eleves.import-form')->middleware('role:Administrateur|Directeur|Secretaire');
        Route::post('eleves/import', [EleveController::class, 'import'])->name('eleves.import')->middleware('role:Administrateur|Directeur|Secretaire');
        Route::delete('eleves/bulk-delete', [EleveController::class, 'bulkDelete'])->name('eleves.bulk-delete')->middleware('role:Administrateur|Directeur');
        Route::post('eleves/bulk-status', [EleveController::class, 'bulkStatus'])->name('eleves.bulk-status')->middleware('role:Administrateur|Directeur|Secretaire');
        Route::resource('eleves', EleveController::class);
    });
    
    // Professeurs - Admin, Directeur, Secrétaire
    Route::middleware(['role:Administrateur|Directeur|Secretaire'])->group(function () {
        Route::resource('professeurs', ProfesseurController::class);
    });
    
    // Classes - Admin, Directeur, Secrétaire, Professeur (view only)
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur'])->group(function () {
        Route::resource('classes', ClasseController::class);
    });
    
    // Absences - Tous sauf Élève et Parent (création seulement)
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Eleve|Parent'])->group(function () {
        Route::resource('absences', AbsenceController::class);
    });
    
    // Evaluations - Admin, Directeur, Secrétaire, Professeur
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur'])->group(function () {
        Route::get('evaluations/export', [EvaluationController::class, 'export'])->name('evaluations.export');
        Route::get('evaluations/{evaluation}/notes', [EvaluationController::class, 'saisirNotes'])->name('evaluations.saisir-notes');
        Route::post('evaluations/{evaluation}/notes', [EvaluationController::class, 'storeNotes'])->name('evaluations.store-notes');
        Route::resource('evaluations', EvaluationController::class);
    });

    // Specialites - Admin, Directeur, Secrétaire
    Route::middleware(['role:Administrateur|Directeur|Secretaire'])->group(function () {
        Route::resource('specialites', SpecialiteController::class);
    });

    // Matieres - Admin, Directeur, Secrétaire, Professeur (view only)
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur'])->group(function () {
        Route::resource('matieres', MatiereController::class);
    });

    // Annees Scolaires - Admin, Directeur, Secrétaire
    Route::middleware(['role:Administrateur|Directeur|Secretaire'])->group(function () {
        Route::resource('annees-scolaires', AnneeScolaireController::class);
    });

    // Emploi du Temps - Tous peuvent voir, Admin et Directeur peuvent modifier
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Eleve|Parent'])->group(function () {
        Route::get('emploi-du-temps/calendar', [EmploiDuTempsController::class, 'calendar'])->name('emploi-du-temps.calendar');
        Route::get('emploi-du-temps/export', [EmploiDuTempsController::class, 'export'])->name('emploi-du-temps.export');
        Route::get('emploi-du-temps/import', [EmploiDuTempsController::class, 'importForm'])->name('emploi-du-temps.import-form')->middleware('role:Administrateur|Directeur');
        Route::post('emploi-du-temps/import', [EmploiDuTempsController::class, 'import'])->name('emploi-du-temps.import')->middleware('role:Administrateur|Directeur');
        Route::delete('emploi-du-temps/bulk-delete', [EmploiDuTempsController::class, 'bulkDelete'])->name('emploi-du-temps.bulk-delete')->middleware('role:Administrateur|Directeur');
        Route::resource('emploi-du-temps', EmploiDuTempsController::class);
    });

    // Documents - Tous peuvent voir, Professeurs peuvent créer
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Eleve|Parent'])->group(function () {
        Route::resource('documents', DocumentController::class);
    });

    // Messages - Tous sauf Élève
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Parent'])->group(function () {
        Route::resource('messages', MessageController::class);
    });

    // Notes - Accessible par Élève et Parent
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur|Eleve|Parent'])->group(function () {
        Route::resource('notes', NoteController::class)->only(['index']);
        Route::get('notes/statistics', [NoteController::class, 'statistics'])->name('notes.statistics');
    });

    // Notes management for teachers/admin - requires specific permissions
    Route::middleware(['role:Administrateur|Directeur|Secretaire|Professeur'])->group(function () {
        Route::get('notes/create-bulk', [NoteController::class, 'createBulk'])->name('notes.create.bulk');
        Route::post('notes/store-bulk', [NoteController::class, 'storeBulk'])->name('notes.store.bulk');
        Route::get('notes/export', [NoteController::class, 'export'])->name('notes.export');
        Route::get('notes/import', [NoteController::class, 'showImportForm'])->name('notes.import.form');
        Route::post('notes/import', [NoteController::class, 'import'])->name('notes.import');
    });
});
