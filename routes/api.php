<?php

// API Routes are disabled
// To enable, uncomment the routes below and ensure you have the necessary controllers

// Safeguard to prevent accidental API usage
if (env('ENABLE_API_ROUTES', false) !== true) {
    return;
}

/*
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes (authentication - token based)
Route::post('/login', [App\Http\Controllers\Api\AuthController::class, 'login']);
Route::post('/register', [App\Http\Controllers\Api\AuthController::class, 'register']);

// Protected routes
Route::middleware(['auth:sanctum'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [App\Http\Controllers\Api\DashboardController::class, 'index']);

    // Users
    Route::get('/user', function () {
        return response()->json(auth()->user()->load(['eleve', 'professeur', 'parent']));
    });
    Route::get('/me', [App\Http\Controllers\Api\AuthController::class, 'me']);
    Route::post('/logout', [App\Http\Controllers\Api\AuthController::class, 'logout']);

    // Admin-only management
    Route::middleware(['role:Administrateur'])->group(function () {
        Route::apiResource('classes', App\Http\Controllers\Api\ClasseController::class);
        Route::get('/classes/{classe}/eleves', [App\Http\Controllers\Api\ClasseController::class, 'eleves']);
        Route::apiResource('eleves', App\Http\Controllers\Api\EleveController::class);
        Route::apiResource('parents', App\Http\Controllers\Api\ParentController::class);
        Route::get('/parents/{parent}/eleves', [App\Http\Controllers\Api\ParentController::class, 'eleves']);
        Route::apiResource('professeurs', App\Http\Controllers\Api\ProfesseurController::class);
        Route::apiResource('matieres', App\Http\Controllers\Api\MatiereController::class);
        Route::apiResource('specialites', App\Http\Controllers\Api\SpecialiteController::class);
        Route::apiResource('annee-scolaires', App\Http\Controllers\Api\AnneeScolaireController::class);
    });

    // Professor/Director/Admin
    Route::middleware(['role:Administrateur|Directeur|Professeur'])->group(function () {
        Route::apiResource('emploi-du-temps', App\Http\Controllers\Api\EmploiDuTempsController::class);
        Route::get('/emploi-du-temps/jour/{jour}', [App\Http\Controllers\Api\EmploiDuTempsController::class, 'getByDay']);

        Route::apiResource('evaluations', App\Http\Controllers\Api\EvaluationController::class);
        Route::get('/evaluations/{evaluation}/notes', [App\Http\Controllers\Api\EvaluationController::class, 'getNotes']);
        Route::post('/evaluations/{evaluation}/validate', [App\Http\Controllers\Api\EvaluationController::class, 'validateEvaluation']);

        Route::apiResource('notes', App\Http\Controllers\Api\NoteController::class);
        Route::post('/notes/bulk', [App\Http\Controllers\Api\NoteController::class, 'storeMultiple']);
        Route::get('/eleves/{eleve}/notes', [App\Http\Controllers\Api\NoteController::class, 'getEleveNotes']);

        Route::apiResource('absences', App\Http\Controllers\Api\AbsenceController::class);
        Route::get('/eleves/{eleve}/absences', [App\Http\Controllers\Api\AbsenceController::class, 'getEleveAbsences']);
        Route::post('/absences/{absence}/justify', [App\Http\Controllers\Api\AbsenceController::class, 'justify']);

        Route::apiResource('documents', App\Http\Controllers\Api\DocumentController::class);
        Route::get('/documents/classe/{classe}', [App\Http\Controllers\Api\DocumentController::class, 'getByClasse']);
        Route::get('/documents/matiere/{matiere}', [App\Http\Controllers\Api\DocumentController::class, 'getByMatiere']);

        Route::apiResource('conversations', App\Http\Controllers\Api\ConversationController::class);
        Route::get('/conversations/{conversation}/messages', [App\Http\Controllers\Api\MessageController::class, 'index']);
        Route::post('/conversations/{conversation}/messages', [App\Http\Controllers\Api\MessageController::class, 'store']);
        
        // Quick grade entry endpoint
        Route::get('/classes/{classe}/eleves', [App\Http\Controllers\Api\ClasseController::class, 'getStudents']);
    });

    Route::apiResource('bulletins', App\Http\Controllers\Api\BulletinController::class);
    Route::get('/eleves/{eleve}/bulletins', [App\Http\Controllers\Api\BulletinController::class, 'getByEleve']);

    Route::get('/notifications', function () {
        return response()->json(auth()->user()->notifications);
    });
    Route::put('/notifications/{notification}/read', function ($id) {
        auth()->user()->notifications()->where('id', $id)->update(['read_at' => now()]);
        return response()->json(['message' => 'Notification marked as read']);
    });
});
