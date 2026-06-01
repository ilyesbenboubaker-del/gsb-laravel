<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RapportApiController;
use App\Http\Controllers\Api\OffrirApiController;

// Authentification
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// Rapports de visite
Route::get('/rapports', [RapportApiController::class, 'index']);
Route::get('/rapports/{id_rapport}', [RapportApiController::class, 'show']);
Route::post('/rapports', [RapportApiController::class, 'store']);
Route::put('/rapports/{id_rapport}', [RapportApiController::class, 'update']);
Route::delete('/rapports/{id_rapport}', [RapportApiController::class, 'destroy']);

// Praticiens (liste pour formulaire)
Route::get('/praticiens', [RapportApiController::class, 'praticiens']);

// Médicaments offerts
Route::get('/offrir/{id_rapport}', [OffrirApiController::class, 'index']);
Route::post('/offrir', [OffrirApiController::class, 'store']);
Route::delete('/offrir/{id_rapport}/{id_medicament}', [OffrirApiController::class, 'destroy']);

// Médicaments (liste pour formulaire)
Route::get('/medicaments', [OffrirApiController::class, 'medicaments']);
