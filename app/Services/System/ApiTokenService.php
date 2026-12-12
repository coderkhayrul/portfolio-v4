<?php

declare(strict_types=1);

namespace App\Services\System;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiTokenService
{
    /**
     * Authenticate credentials and issue a Sanctum personal access token.
     *
     * @param  array{email: string, password: string, device_name?: string}  $credentials
     * @return array{token: string, token_type: string, user: array{id: int, name: string, email: string}}
     *
     * @throws ValidationException
     */
    public function issueToken(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('auth.failed')],
            ]);
        }

        $deviceName = $credentials['device_name'] ?? 'api-client';
        $token = $user->createToken($deviceName)->plainTextToken;

        return [
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
        ];
    }

    /**
     * Revoke the current Sanctum personal access token if present.
     */
    public function revokeCurrentToken(User $user): void
    {
        $token = $user->currentAccessToken();

        if ($token !== null && method_exists($token, 'delete')) {
            $token->delete();
        }
    }
}
