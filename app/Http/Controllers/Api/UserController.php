<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpdateUserRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Закрытые эндпоинты профиля пользователя.
 */
class UserController extends Controller
{
    use ResolvesOwnUser;

    /** GET /api/v1/users/{id} */
    public function show(Request $request, string $id): JsonResponse
    {
        $user = $this->ownUser($request, $id)
            ->load('gender')
            ->loadCount(['reviews', 'ratings']);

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

    /** PUT /api/v1/users — обновление своих данных */
    public function update(UpdateUserRequest $request): JsonResponse
    {
        $request->user()->update($request->validated());

        return response()->json(['status' => 'success']);
    }

    /** DELETE /api/v1/users — удаление своего аккаунта (мягкое) */
    public function destroy(Request $request): Response
    {
        $user = $request->user();
        $user->tokens()->delete();
        $user->delete();

        return response()->noContent();
    }
}
