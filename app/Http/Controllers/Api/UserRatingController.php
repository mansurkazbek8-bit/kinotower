<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreRatingRequest;
use App\Models\Rating;
use App\Support\ApiDate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Контроллер оценок пользователя (закрытые эндпоинты — нужен токен):
 *   GET    /users/{user-id}/ratings      — мои оценки
 *   POST   /users/{user-id}/ratings      — поставить оценку фильму (1–5)
 *   DELETE /users/{user-id}/ratings/{id} — удалить свою оценку
 */
class UserRatingController extends Controller
{
    // ownUser(): 404 "User not found" если пользователя нет, 403 если это чужой пользователь
    use ResolvesOwnUser;

    /** GET /api/v1/users/{user-id}/ratings */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $ratings = $user->ratings()->with('film:id,name')->orderBy('id')->get()
            ->map(fn (Rating $rating) => $this->toArray($rating));

        return response()->json(['ratings' => $ratings]);
    }

    /**
     * POST /api/v1/users/{user-id}/ratings
     * Поля проверяет StoreRatingRequest: film_id существует, ball от 1 до 5.
     */
    public function store(StoreRatingRequest $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);
        $filmId = $request->validated('film_id');

        // По спецификации один пользователь может оценить фильм только один раз.
        // Повторная оценка — 401 {"status":"invalid","message":"Score exist"}
        if ($user->ratings()->where('film_id', $filmId)->exists()) {
            return response()->json([
                'status' => 'invalid',
                'message' => 'Score exist',
            ], 401);
        }

        $rating = $user->ratings()->create([
            'film_id' => $filmId,
            'ball' => $request->validated('ball'),
        ]);

        // 201 Created
        return response()->json($this->toArray($rating->load('film:id,name')), 201);
    }

    /** DELETE /api/v1/users/{user-id}/ratings/{id} */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        // Ищем только среди своих оценок
        $rating = ctype_digit($id) ? $user->ratings()->find($id) : null;

        if (!$rating) {
            return response()->json(['message' => 'Rating not found'], 404);
        }

        $rating->delete();

        return response()->noContent(); // 204
    }

    /** Формат оценки в ответе: {id, film:{id,name}, score, created_at}. В БД поле называется ball. */
    private function toArray(Rating $rating): array
    {
        return [
            'id' => $rating->id,
            'film' => [
                'id' => $rating->film->id,
                'name' => $rating->film->name,
            ],
            'score' => $rating->ball,
            'created_at' => ApiDate::format($rating->created_at),
        ];
    }
}
