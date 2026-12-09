<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

/**
 * Проверка новой оценки — POST /api/v1/users/{user-id}/ratings
 */
class StoreRatingRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            // фильм должен существовать и не быть удалённым
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            // оценка: целое число от 1 до 5 (по спецификации)
            'ball' => ['required', 'integer', 'min:1', 'max:5'],
        ];
    }
}
