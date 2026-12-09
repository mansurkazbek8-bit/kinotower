<?php

namespace App\Http\Requests\Api;

/**
 * Проверка данных входа — POST /api/v1/auth/signin
 * Здесь проверяется только формат полей. Правильность пароля проверяет AuthController::signin().
 */
class SigninRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'min:4', 'max:50'],          // email обязателен
            'password' => ['required', 'string', 'min:6', 'max:65536'],   // пароль обязателен
        ];
    }
}
