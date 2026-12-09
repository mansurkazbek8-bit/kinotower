<?php

namespace App\Http\Requests\Api;

/**
 * Проверка данных регистрации — POST /api/v1/auth/signup
 * Правила взяты из спецификации API.
 */
class SignupRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'fio' => ['required', 'string', 'min:2', 'max:150'],                        // ФИО: обязательно, 2–150 символов
            'email' => ['required', 'email', 'min:4', 'max:50', 'unique:users,email'],  // email: формат email, не занят другим
            'password' => ['required', 'string', 'min:6', 'max:65536'],                 // пароль: минимум 6 символов
            'birthday' => ['required', 'date'],                                          // дата рождения: корректная дата
            'gender_id' => ['required', 'integer', 'exists:genders,id'],                // пол: id из таблицы genders
        ];
    }
}
