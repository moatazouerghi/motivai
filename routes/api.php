<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AIController;
use App\Http\Controllers\API\LetterController;

Route::prefix('v1')->group(function () {

    // 🔹 Santé du service IA
    Route::get('/ai/health', [AIController::class, 'health']);

    // 🔹 Endpoint de test IA (OpenAI)
    Route::get('/ai/test', [AIController::class, 'test']);

    // 🔹 Lettres (CRUD minimal pour l’instant)
    Route::get('/letters', [LetterController::class, 'index']);
    Route::get('/letters/{id}', [LetterController::class, 'show']);
    Route::post('/letters', [LetterController::class, 'store']);
    Route::delete('/letters/{id}', [LetterController::class, 'destroy']);
});
