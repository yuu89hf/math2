<?php

namespace App\Http\Controllers;

use App\Http\Resources\MathSessionResource;
use App\Http\Resources\UserResource;
use App\Services\StatisticService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function __construct(
        private readonly StatisticService $statisticService
    ) {}

    public function index(): RedirectResponse
    {
        return redirect()->route('math2', ['stats' => 1]);
    }

    public function apiIndex(Request $request): JsonResponse
    {
        $stats = $this->statisticService->getStats($request);

        // Format user and recent sessions with API Resources
        if (isset($stats['user']) && $stats['user']) {
            $stats['user'] = new UserResource($stats['user']);
        }
        if (isset($stats['recentSessions'])) {
            $stats['recentSessions'] = MathSessionResource::collection($stats['recentSessions']);
        }

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }
}
