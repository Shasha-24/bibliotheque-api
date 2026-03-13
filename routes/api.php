<?php

use App\Http\Controllers\Api\LivreController;
use App\Http\Controllers\Api\ExemplaireController;
use Illuminate\Support\Facades\Route;

// Route de test
Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Bibliothèque fonctionne !'
    ]);
});

// Routes Livres
Route::apiResource('livres', LivreController::class);

// Routes Exemplaires
Route::apiResource('exemplaires', ExemplaireController::class);
