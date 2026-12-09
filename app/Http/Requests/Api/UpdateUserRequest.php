<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

/**
 * Проверка данных при изменении профиля — PUT /api/v1/users
 */
class UpdateUserRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            'fio' => ['required', 'string', 'min:2', 'max:150'],
            'email' => [
                'required', 'email', 'min:4', 'max:50',
                // email должен быть уникальным, но свой текущий email оставить можно (ignore)
                Rule::unique('users', 'email')->ignore($this->user()->id),
            ],
            'birthday' => ['required', 'date'],
            'gender_id' => ['required', 'integer', 'exists:genders,id'],
        ];
    }
}
