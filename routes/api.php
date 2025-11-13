<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\InscriptionController;
use App\Http\Controllers\Api\ListingController;

/*
|--------------------------------------------------------------------------
| API Routes – CFPAM GROUP
|--------------------------------------------------------------------------
| Ces routes sont publiques et ne nécessitent pas de token CSRF.
| Elles doivent toutes être testables via Postman sans "Page Expired".
| Le préfixe "/api" est automatiquement ajouté par Laravel.
|--------------------------------------------------------------------------
*/
Route::get('/test', function () {
    return 'CFPAM ghost Test Route';
});
// 🟢 INSCRIPTION PUBLIQUE
Route::prefix('cfpam')->group(function () {
    Route::post('/pre-inscription', [InscriptionController::class, 'preInscrire'])->name('cfpam.pre-inscription');
    Route::get('/verifier-parrain/{code}', [InscriptionController::class, 'verifierParrain'])->name('cfpam.verifier-parrain');
    Route::get('/montants/{entite}/{type?}', [InscriptionController::class, 'getMontants'])->name('cfpam.montants');

    // 🟣 LISTINGS PUBLICS
    Route::get('/etudiants/entite/{entite}', [ListingController::class, 'parEntite'])->name('cfpam.listing.entite');
    Route::get('/etudiants/filiere/{filiere}', [ListingController::class, 'parFiliere'])->name('cfpam.listing.filiere');
    Route::get('/statistiques', [ListingController::class, 'statistiquesPubliques'])->name('cfpam.stats-publiques');
});
