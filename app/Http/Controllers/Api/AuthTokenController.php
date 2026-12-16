<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\AuthTokenRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;

class AuthTokenController extends Controller
{
    public function __invoke(AuthTokenRequest $request): JsonResponse
    {
        $user = User::where('email', $request->string('email'))->first();

        if (! $user instanceof User || ! Hash::check($request->string('password'), $user->password)) {
            return response()->json([
                'message' => 'Email atau kata sandi salah.',
                'code' => 'INVALID_CREDENTIALS',
            ], 422);
        }

        $token = $user->createToken($request->string('device_name')->toString())->plainTextToken;

        return response()->json([
            'data' => [
                'token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ],
        ], 201);
    }
}
