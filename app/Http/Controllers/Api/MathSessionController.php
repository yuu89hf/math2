<?php

namespace App\Http\Controllers\Api;

use App\Enums\MathSessionMode;
use App\Http\Controllers\Controller;
use App\Http\Requests\MathSession\StoreMathSessionRequest;
use App\Http\Resources\MathSessionResource;
use App\Services\MathSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MathSessionController extends Controller
{
    public function __construct(
        private readonly MathSessionService $mathSessionService
    ) {}

    public function store(StoreMathSessionRequest $request): JsonResponse
    {
        $validated = $request->validated();

        // Mode 'auto' tidak disimpan ke database
        if (($validated['mode'] ?? '') === MathSessionMode::Auto->value) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi mode otomatis tidak disimpan ke database.',
            ], 422);
        }

        $sessionId = $request->header('X-Session-ID') ?: $request->session()->getId();

        $session = $this->mathSessionService->storeSession($validated, $sessionId);

        return response()->json([
            'success' => true,
            'message' => 'Sesi pengerjaan berhasil disimpan ke MySQL!',
            'data' => new MathSessionResource($session),
        ], 201);
    }

    /**
     * Clear sessions history (Disabled: Users cannot delete their history)
     */
    public function clearHistory(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Penghapusan riwayat tidak diperbolehkan.',
        ], 403);
    }
}
