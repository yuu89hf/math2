<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\UpdateProfileRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    /**
     * Handle AJAX Login request
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $result = $this->authService->login($request->validated(), $request);

        if (! $result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], $result['status']);
        }

        return response()->json([
            'success' => true,
            'message' => $result['message'],
            'user' => new UserResource($result['user']),
        ]);
    }

    /**
     * Handle AJAX Register request
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $user = $this->authService->register($request->validated(), $request);

        return response()->json([
            'success' => true,
            'message' => 'Akun berhasil dibuat! Selamat datang @'.$user->username,
            'user' => new UserResource($user),
        ], 201);
    }

    /**
     * Handle AJAX Logout request
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request);

        return response()->json([
            'success' => true,
            'message' => 'Berhasil keluar dari akun.',
        ]);
    }

    /**
     * Handle AJAX Profile Update request
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = Auth::user();

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Tidak diizinkan.'], 401);
        }

        $updatedUser = $this->authService->updateProfile($user, $request->validated(), $request);

        return response()->json([
            'success' => true,
            'message' => 'Profil & Foto Profil berhasil diperbarui!',
            'user' => new UserResource($updatedUser),
        ]);
    }
}
