<?php

use App\Http\Controllers\UssdController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/**
 * Routes de l'Interface Informelle (KabaInformal).
 */
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/**
 * Endpoint Callback USSD (Gateway Africa's Talking / Twilio).
 */
Route::post('/ussd/callback', [UssdController::class, 'handle']);

/**
 * Endpoint Voice pour transcription (Whisper branché ici plus tard).
 */
Route::post('/inventory/voice', function (Request $request) {
    return response()->json(['message' => 'Transcription vocale... en attente de Whisper.']);
});
