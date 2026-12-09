<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Базовый класс проверки данных (валидации) для API.
 *
 * FormRequest — класс Laravel, который проверяет данные запроса ДО того,
 * как они попадут в контроллер. Правила проверки пишутся в rules() в наследниках:
 * SignupRequest, SigninRequest, UpdateUserRequest, StoreReviewRequest, StoreRatingRequest.
 */
abstract class ApiRequest extends FormRequest
{
    /** Разрешаем запрос всем — доступ по токену проверяет middleware auth:sanctum в routes/api.php */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Если проверка не прошла — отвечаем JSON-ом со статусом 422 и списком ошибок по полям:
     * {"status":"invalid","message":"Validation error","errors":{"email":["..."]}}
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'status' => 'invalid',
            'message' => 'Validation error',
            'errors' => $validator->errors(),
        ], 422));
    }
}
