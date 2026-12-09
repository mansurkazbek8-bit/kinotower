<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

/**
 * Трейт (общий кусок кода) для контроллеров UserController, UserReviewController, UserRatingController.
 *
 * В адресах вида /users/{user-id}/... нужно проверить {user-id}:
 *   1) такой пользователь есть в БД   — иначе 404 {"message":"User not found"}
 *   2) это тот же, чей токен в запросе — иначе 403 {"message":"Forbidden"}
 *      (нельзя смотреть или менять чужие отзывы, оценки и профиль)
 */
trait ResolvesOwnUser
{
    protected function ownUser(Request $request, string $userId): User
    {
        $user = ctype_digit($userId) ? User::find($userId) : null;

        if (!$user) {
            // HttpResponseException сразу прерывает выполнение и отдаёт этот ответ
            throw new HttpResponseException(response()->json(['message' => 'User not found'], 404));
        }

        // $request->user() — владелец токена
        if ($user->id !== $request->user()->id) {
            throw new HttpResponseException(response()->json(['message' => 'Forbidden'], 403));
        }

        return $user;
    }
}
