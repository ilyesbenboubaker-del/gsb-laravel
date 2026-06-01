<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisiteurController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\OffrirController;

// Page d'accueil
Route::get('/', function () {
    return view('home');
});

// Authentification
Route::get('/connecter', [VisiteurController::class, 'login']);
Route::post('/authentifier', [VisiteurController::class, 'auth']);
Route::get('/deconnecter', [VisiteurController::class, 'logout']);

// Rapports de visite
Route::get('/listerRapports', [RapportController::class, 'listRapports']);
Route::get('/ajouterRapport', [RapportController::class, 'addRapport']);
Route::get('/editerRapport/{id_rapport}', [RapportController::class, 'editRapport']);
Route::post('/validerRapport', [RapportController::class, 'validRapport']);
Route::get('/supprimerRapport/{id_rapport}', [RapportController::class, 'deleteRapport']);

// Médicaments offerts (table associative)
Route::get('/listerOffrir/{id_rapport}', [OffrirController::class, 'listOffrir']);
Route::get('/ajouterOffrir/{id_rapport}', [OffrirController::class, 'addOffrir']);
Route::get('/editerOffrir/{id_rapport}/{id_medicament}', [OffrirController::class, 'editOffrir']);
Route::post('/validerOffrir', [OffrirController::class, 'validOffrir']);
Route::get('/supprimerOffrir/{id_rapport}/{id_medicament}', [OffrirController::class, 'deleteOffrir']);
