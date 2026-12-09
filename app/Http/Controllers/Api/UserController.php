<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Контроллер профиля пользователя (закрытые эндпоинты — нужен токен):
 *   GET    /users/{id} — посмотреть профиль
 *   PUT    /users      — изменить свои данные
 *   DELETE /users      — удалить свой аккаунт
 *
 * $request->user() — пользователь, которому принадлежит токен из запроса.
 */
class UserController extends Controller
{
    // ownUser(): проверка, что {id} из адреса существует и это сам владелец токена
    use ResolvesOwnUser;

    /**
     * GET /api/v1/users/{id}
     * Ответ: {id, fio, email, birthday, gender:{id,name}, reviewCount, ratingCount}
     */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $this->ownUser($request, $id)       // 404 если нет, 403 если чужой
            ->load('gender')                         // подгружаем пол
            ->loadCount(['reviews', 'ratings']);     // считаем отзывы и оценки

        return response()->json([
            'id' => $user->id,
            'fio' => $user->fio,
            'email' => $user->email,
            'birthday' => $user->birthday?->format('Y-m-d'),
            'gender' => [
                'id' => $user->gender->id,
                'name' => $user->gender->name,
            ],
            'reviewCount' => $user->reviews_count,
            'ratingCount' => $user->ratings_count,
        ]);
    }

    /**
     * PUT /api/v1/users — обновление своих данных (fio, email, birthday, gender_id).
     * Проверка полей — в UpdateUserRequest (email уникален, кроме своего же).
     */
    public function update(UpdateUserRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(['status' => 'success']);
    }

    /**
     * DELETE /api/v1/users — удаление своего аккаунта.
     * Удаление «мягкое» (SoftDeletes): запись остаётся в БД с deleted_at,
     * администратор может восстановить её в админке.
     */
    public function destroy(Request $request): Response
    {
        $user = $request->user();
        $user->tokens()->delete(); // все токены пользователя перестают работать
        $user->delete();

        // 204 No Content — успешно, тело ответа пустое
        return response()->noContent();
    }
}
