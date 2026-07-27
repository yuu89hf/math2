<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthService
{
    public function __construct(
        private readonly MathSessionService $mathSessionService
    ) {}

    /**
     * Authenticate user with either username or email.
     */
    public function login(array $credentialsData, Request $request): array
    {
        $login = trim($credentialsData['login']);
        $fieldType = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $userExists = User::where($fieldType, $login)->exists();
        if (! $userExists) {
            $label = $fieldType === 'email' ? 'Email' : 'Username';

            return [
                'success' => false,
                'status' => 422,
                'message' => "Akun dengan {$label} '{$login}' tidak ditemukan.",
            ];
        }

        $credentials = [
            $fieldType => $login,
            'password' => $credentialsData['password'],
        ];

        $remember = (bool) ($request->boolean('remember') ?? false);

        if (Auth::attempt($credentials, $remember)) {
            $sessionId = $request->header('X-Session-ID') ?: $request->session()->getId();
            $request->session()->regenerate();
            $user = Auth::user();

            $this->mathSessionService->transferGuestSessions($sessionId, $user->id);

            return [
                'success' => true,
                'status' => 200,
                'message' => 'Berhasil masuk! Selamat belajar, @'.$user->username.'.',
                'user' => $user,
            ];
        }

        return [
            'success' => false,
            'status' => 422,
            'message' => 'Kata sandi yang Anda masukkan salah. Silakan periksa kembali.',
        ];
    }

    /**
     * Register a new user account and claim guest sessions.
     */
    public function register(array $validated, Request $request): User
    {
        $username = strtolower(trim($validated['username']));

        $user = User::create([
            'username' => $username,
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);

        $sessionId = $request->header('X-Session-ID') ?: $request->session()->getId();
        Auth::login($user);

        $this->mathSessionService->transferGuestSessions($sessionId, $user->id);

        return $user;
    }

    /**
     * Update user profile information & avatar.
     */
    public function updateProfile(User $user, array $validated, Request $request): User
    {
        $username = strtolower(trim($validated['username']));
        $user->username = $username;
        $user->email = strtolower(trim($validated['email']));

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $file = $request->file('avatar');
            $filename = 'avatar_'.$user->id.'_'.time().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('avatars', $filename, 'public');
            $user->avatar = $path;
        }

        $user->save();

        return $user;
    }

    /**
     * Logout user session.
     */
    public function logout(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
