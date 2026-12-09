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
 * Контроллер авторизации API: регистрация, вход, выход.
 *
 * Авторизация сделана через пакет Laravel Sanctum:
 * при входе пользователь получает токен (строка вида "5|abc..."),
 * дальше он отправляет его в заголовке Authorization: Bearer <токен>.
 * Токены хранятся в таблице personal_access_tokens.
 */
class AuthController extends Controller
{
    /**
     * POST /api/v1/auth/signup — регистрация.
     *
     * SignupRequest заранее проверяет поля (fio, email, password, birthday, gender_id).
     * Если данные неверные — сюда код даже не дойдёт, сервер сразу ответит 422.
     */
    public function signup(SignupRequest $request): JsonResponse
    {
        // Создаём пользователя. Пароль хешируется автоматически (cast 'hashed' в модели User).
        $user = User::create($request->validated());

        // 201 Created — новая запись создана, сразу отдаём токен
        return response()->json($this->tokenResponse($user), 201);
    }

    /**
     * POST /api/v1/auth/signin — вход по email и паролю.
     */
    public function signin(SigninRequest $request): JsonResponse
    {
        // Ищем пользователя по email
        $user = User::where('email', $request->validated('email'))->first();

        // Нет такого пользователя или пароль не совпал с хешем в БД — 401 по спецификации
        if (!$user || !Hash::check($request->validated('password'), $user->password)) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Wrong email or password',
            ], 401);
        }

        // Всё верно — выдаём новый токен
        return response()->json($this->tokenResponse($user));
    }

    /**
     * POST /api/v1/auth/signout — выход (закрытый эндпоинт, нужен токен).
     */
    public function signout(Request $request): JsonResponse
    {
        // Удаляем именно тот токен, с которым пришёл запрос — после этого он перестаёт работать
        $request->user()->currentAccessToken()->delete();

        return response()->json(['status' => 'success']);
    }

    /**
     * Общий ответ для регистрации и входа: {status, token, id, fio}.
     */
    private function tokenResponse(User $user): array
    {
        return [
            'status' => 'success',
            // createToken() — метод из трейта HasApiTokens (добавлен в модель User)
            'token' => $user->createToken('api')->plainTextToken,
            'id' => $user->id,
            'fio' => $user->fio,
        ];
    }
}
