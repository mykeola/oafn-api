<?php

namespace Modules\Auth\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Auth\Events\UserRegistered;
use Modules\Auth\Models\User;
use Illuminate\Support\Facades\Hash;
use Modules\Auth\Services\AuthService;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Proper Constructor Injection
    public function __construct(protected AuthService $authService) {

    }

    public function register(Request $request)
    {
        // Validation should ideally happen here or in a FormRequest
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|string|email|max:255|unique:users',
            'password'              => 'required|string|min:8|confirmed',
            'role'                  => 'nullable|string',
            'farm_name'             => 'nullable|string',
            'state'                 => 'nullable|string',
            'bio'                   => 'nullable|string',
            'contact_email'         => 'nullable|email',
            'contact_phone'         => 'nullable|string',
        ]);

        // Hand off logic to Service
        $result = $this->authService->registerUser($validated);

        return response()->json([
            'status' => 'success',
            'data'   => $result
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);

        $result = $this->authService->loginUser($validated);

        return response()->json([
            'status' => 'success',
            'data'   => $result
        ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success', 'message' => 'Logged out successfully']);
    }

    // --- Google Auth Methods ---

    public function redirectGoogle()
    {
        return response()->json([
            'url' => Socialite::driver('google')->stateless()->redirect()->getTargetUrl()
        ]);
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
            $result = $this->authService->handleGoogleUser($googleUser);

            // FIX: Read directly from env()
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            $redirectUrl = rtrim($frontendUrl, '/') . '/auth/callback?token=' . $result['token'];
            
            return redirect()->away($redirectUrl);
            
        } catch (\Exception $e) {
            // FIX: Read directly from env() here too
            $frontendUrl = env('FRONTEND_URL', 'http://localhost:3000');
            return redirect()->away(rtrim($frontendUrl, '/') . '/login?error=google_auth_failed');
        }
    }
}