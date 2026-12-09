<?php

namespace App\Http\Requests\Api;

use Illuminate\Validation\Rule;

/**
 * Проверка нового отзыва — POST /api/v1/users/{user-id}/reviews
 */
class StoreReviewRequest extends ApiRequest
{
    public function rules(): array
    {
        return [
            // фильм должен существовать и не быть удалённым
            'film_id' => ['required', 'integer', Rule::exists('films', 'id')->whereNull('deleted_at')],
            // текст отзыва: от 4 до 1024 символов
            'message' => ['required', 'string', 'min:4', 'max:1024'],
        ];
    }
}
