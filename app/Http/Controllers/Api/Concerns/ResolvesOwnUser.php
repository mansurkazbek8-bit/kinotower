<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;

/**
 * Проверка {user-id} из URL: пользователь существует (иначе 404 "User not found")
 * и совпадает с владельцем токена (иначе 403 — чужие данные менять нельзя).
 */
trait ResolvesOwnUser
{
    protected function ownUser(Request $request, string $userId): User
    {
        $user = ctype_digit($userId) ? User::find($userId) : null;

        if (!$user) {
            throw new HttpResponseException(response()->json(['message' => 'User not found'], 404));
        }

        if ($user->id !== $request->user()->id) {
            throw new HttpResponseException(response()->json(['message' => 'Forbidden'], 403));
        }

        return $user;
    }
}
