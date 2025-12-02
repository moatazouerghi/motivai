<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\AI\AIService;

class AIController extends Controller
{
    public function __construct(
        protected AIService $aiService
    ) {}

    public function healthCheck()
    {
        // Simple endpoint de test pour l'API IA
        return response()->json([
            'status' => 'ok',
            'service' => 'motivai-ai',
        ]);
    }

    public function test()
{
    $result = $this->aiService->testSimple();

    return response()->json([
        'status' => 'ok',
        'message' => $result
    ]);
}

}
