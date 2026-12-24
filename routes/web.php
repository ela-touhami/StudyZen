<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MatiereController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PomodoroController;
use App\Http\Controllers\IAController;
use Illuminate\Support\Facades\Route;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes protégées → utilisateur connecté
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
         ->name('dashboard');

    // Matières CRUD complet
    Route::resource('/matieres', MatiereController::class);

    // Examens CRUD complet
    Route::resource('/examens', ExamenController::class);

    // Planning
    Route::get('/planning', [PlanningController::class, 'index'])
         ->name('planning.index');
    Route::post('/planning/generer', [PlanningController::class, 'generer'])
         ->name('planning.generer');

    // Pomodoro
    Route::get('/pomodoro', [PomodoroController::class, 'index'])
         ->name('pomodoro.index');

    // AI Assistant
    Route::get('/ia/chatbot',  [IAController::class, 'chatbot'])
         ->name('ia.chatbot');
    Route::post('/ia/chatbot', [IAController::class, 'envoyerMessage'])
         ->name('ia.envoyer');
    Route::get('/ia/fiche',    [IAController::class, 'fiche'])
         ->name('ia.fiche');
    Route::post('/ia/fiche',   [IAController::class, 'genererFiche'])
         ->name('ia.generer');
    Route::get('/ia/stress',   [IAController::class, 'stress'])
         ->name('ia.stress');
    Route::post('/ia/stress',  [IAController::class, 'analyserStress'])
         ->name('ia.analyser');
});

// Routes Admin uniquement
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard admin
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
         ->name('admin.dashboard');

    // CRUD Utilisateurs
    Route::get('/admin/users', [AdminController::class, 'users'])
         ->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'store'])
         ->name('admin.users.store');
    Route::put('/admin/users/{id}', [AdminController::class, 'update'])
         ->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AdminController::class, 'destroy'])
         ->name('admin.users.destroy');

    // CRUD Examens admin
    Route::get('/admin/examens', [AdminController::class, 'examens'])
         ->name('admin.examens');
    Route::post('/admin/examens', [AdminController::class, 'examensStore'])
         ->name('admin.examens.store');
    Route::put('/admin/examens/{id}', [AdminController::class, 'examensUpdate'])
         ->name('admin.examens.update');
    Route::delete('/admin/examens/{id}', [AdminController::class, 'examensDestroy'])
         ->name('admin.examens.destroy');
});

require __DIR__.'/auth.php';