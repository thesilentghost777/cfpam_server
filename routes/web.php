<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EtudiantController;
use App\Http\Controllers\Admin\PaiementController;
use App\Http\Controllers\Admin\StatistiqueController;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\ListingController;
use App\Http\Controllers\Admin\RapportController;

/*
|--------------------------------------------------------------------------
| Routes CFPAM Admin
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('welcome');
});

  // Générateur de rapports
    Route::prefix('rapports')->name('rapports.')->group(function () {
        Route::get('/', [RapportController::class, 'index'])->name('index');
        Route::post('/generer', [RapportController::class, 'generer'])->name('generer');
    });

// Dans le groupe des routes admin/cfpam
Route::get('/admin/etudiants/search', [PaiementController::class, 'searchEtudiants'])
    ->name('admin.etudiants.search');
    
Route::prefix('admin/cfpam')->middleware(['auth'])->name('admin.')->group(function () {
    
   
    // Dashboard et statistiques
    Route::get('/dashboard', [StatistiqueController::class, 'dashboard'])->name('cfpam.dashboard');
    Route::get('/statistiques/entite/{entite}', [StatistiqueController::class, 'parEntite'])->name('cfpam.stats.entite');
    Route::get('/statistiques/paiements', [StatistiqueController::class, 'rapportPaiements'])->name('cfpam.stats.paiements');
    
    // Gestion des étudiants
    Route::prefix('etudiants')->name('etudiants.')->group(function () {
        Route::get('/', [EtudiantController::class, 'index'])->name('index');
        Route::get('/en-attente', [EtudiantController::class, 'enAttente'])->name('en-attente');
        Route::get('/create', [EtudiantController::class, 'create'])->name('create');
        Route::post('/', [EtudiantController::class, 'store'])->name('store');
        Route::get('/{id}', [EtudiantController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [EtudiantController::class, 'edit'])->name('edit');
        Route::put('/{id}', [EtudiantController::class, 'update'])->name('update');
        Route::post('/{id}/valider', [EtudiantController::class, 'valider'])->name('valider');
        Route::post('/{id}/toggle-actif', [EtudiantController::class, 'toggleActif'])->name('toggle-actif');
        Route::delete('/{id}', [EtudiantController::class, 'destroy'])->name('destroy');
    });
    
    // Gestion des paiements
    Route::prefix('paiements')->name('paiements.')->group(function () {
        Route::get('/', [PaiementController::class, 'index'])->name('index');
        Route::get('/create', [PaiementController::class, 'create'])->name('create');
        Route::post('/', [PaiementController::class, 'store'])->name('store');
        Route::get('/{id}', [PaiementController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PaiementController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PaiementController::class, 'update'])->name('update');
        Route::delete('/{id}', [PaiementController::class, 'destroy'])->name('destroy');
        Route::get('/{id}/recu', [PaiementController::class, 'genererRecu'])->name('recu');
    });
});

Route::prefix('admin/statistiques')->name('admin.statistiques.')->middleware(['auth'])->group(function () {
    Route::get('/kpi', [StatistiqueController::class, 'kpi'])->name('kpi');
    Route::get('/evolution', [StatistiqueController::class, 'evolution'])->name('evolution');
    Route::get('/parrainage', [StatistiqueController::class, 'parrainage'])->name('parrainage');
    Route::get('/entite/{entite}', [StatistiqueController::class, 'parEntite'])->name('par-entite');
    Route::get('/paiements', [StatistiqueController::class, 'rapportPaiements'])->name('paiements');
});

