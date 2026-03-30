<?php

use App\Http\Controllers\RegulationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Routes de l'API de Conformité (Kabapulse-Compliance).
 */
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Ingestion de documents légaux et extraction de règles.
 */
Route::prefix('regulation')->group(function () {
    Route::post('/ingest', [RegulationController::class, 'ingest']);
    Route::get('/rules/{country}', [RegulationController::class, 'getActiveRules']);
});

/**
 * Endpoint de check rapide (sera appelé par KabaInformal via Guzzle).
 */
Route::post('/compliance/check', function (Request $request) {
    // Comm: Utile pour une vérification à chaud d'une action.
    return response()->json([
        'status' => 'PASS', 
        'governing_rule' => 'MAX_DAILY_TRANSFER_CIV'
    ]);
});
