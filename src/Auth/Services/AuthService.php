<?php

namespace Modules\Auth\Services;

use Modules\Auth\Models\User;
use Modules\Auth\Events\UserRegistered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function registerUser(array $data): array
    {
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => $data['role'] ?? 'guest', // Guests can view farmer contacts, but can't sell.
        ]);

        event(new UserRegistered($user, $data, 'email'));

        return [
            'user'  => $user,
            'token' => $user->createToken('oafn-auth-token')->plainTextToken,
        ];
    }

    public function loginUser(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been suspended. Please contact support.'],
            ]);
        }

        return [
            'user'  => $user,
            'token' => $user->createToken('oafn-auth-token')->plainTextToken,
        ];
    }

    public function handleGoogleUser($googleUser): array
    {
        $user = User::where('email', $googleUser->getEmail())->first();

        if (! $user) {
            $user = User::create([
                'name'      => $googleUser->getName(),
                'email'     => $googleUser->getEmail(),
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
                'password'  => null,
                'role'      => 'guest',
            ]);

            event(new UserRegistered($user, [], 'google'));
        } elseif (! $user->google_id) {
            // Link Google ID if they previously signed up with email
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        if (!$user->is_active) {
            throw ValidationException::withMessages([
                'email' => ['Your account has been suspended. Please contact support.'],
            ]);
        }

        return [
            'user'  => $user,
            'token' => $user->createToken('oafn-auth-token')->plainTextToken,
        ];
    }
}