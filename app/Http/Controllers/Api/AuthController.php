<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SigninRequest;
use App\Http\Requests\Api\SignupRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Регистрация, вход и выход пользователей (токены Laravel Sanctum).
 */
class AuthController extends Controller
{
    /** POST /api/v1/auth/signup */
    public function signup(SignupRequest $request): JsonResponse
    {
        $user = User::create($request->validated());

        return response()->json($this->tokenResponse($user), 201);
    }

    /** POST /api/v1/auth/signin */
    public function signin(SigninRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (!$user || !Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        return response()->json($this->tokenResponse($user));
    }

    /** POST /api/v1/auth/signout — удаляет токен текущего сеанса */
    public function signout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }

    private function tokenResponse(User $user): array
    {
        return [
            'status' => 'success',
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ];
    }
}
