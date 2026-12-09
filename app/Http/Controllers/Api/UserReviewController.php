<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ResolvesOwnUser;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreReviewRequest;
use App\Models\Review;
use App\Support\ApiDate;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Контроллер отзывов пользователя (закрытые эндпоинты — нужен токен):
 *   GET    /users/{user-id}/reviews      — мои отзывы
 *   POST   /users/{user-id}/reviews      — написать отзыв
 *   DELETE /users/{user-id}/reviews/{id} — удалить свой отзыв
 */
class UserReviewController extends Controller
{
    // ownUser(): 404 "User not found" если пользователя нет, 403 если это чужой пользователь
    use ResolvesOwnUser;

    /** GET /api/v1/users/{user-id}/reviews — все отзывы пользователя (и одобренные, и на модерации) */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $reviews = $user->reviews()->with('film:id,name')->orderBy('id')->get()
            ->map(fn (Review $review) => $this->toArray($review));

        return response()->json(['reviews' => $reviews]);
    }

    /**
     * POST /api/v1/users/{user-id}/reviews — новый отзыв.
     * Поля проверяет StoreReviewRequest: film_id существует, message от 4 до 1024 символов.
     */
    public function store(StoreReviewRequest $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $review = $user->reviews()->create([
            'film_id' => $request->validated('film_id'),
            'message' => $request->validated('message'),
            // новый отзыв не виден другим, пока администратор не одобрит его в админке
            'is_approved' => 0,
        ]);

        // 201 Created
        return response()->json($this->toArray($review->load('film:id,name')), 201);
    }

    /** DELETE /api/v1/users/{user-id}/reviews/{id} — удалить свой отзыв */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        // Ищем отзыв только среди отзывов этого пользователя — чужой удалить нельзя
        $review = ctype_digit($id) ? $user->reviews()->find($id) : null;

        if (!$review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent(); // 204
    }

    /** Формат отзыва в ответе: {id, film:{id,name}, message, is_approved, created_at} */
    private function toArray(Review $review): array
    {
        return [
            'id' => $review->id,
            'film' => [
                'id' => $review->film->id,
                'name' => $review->film->name,
            ],
            'message' => $review->message,
            'is_approved' => (int) $review->is_approved,
            'created_at' => ApiDate::format($review->created_at),
        ];
    }
}
