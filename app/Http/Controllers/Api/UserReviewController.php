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
 * Отзывы пользователя: добавить, список, удалить.
 */
class UserReviewController extends Controller
{
    use ResolvesOwnUser;

    /** GET /api/v1/users/{user-id}/reviews */
    public function index(Request $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $reviews = $user->reviews()->with('film:id,name')->orderBy('id')->get()
            ->map(fn (Review $review) => $this->toArray($review));

        return response()->json(['reviews' => $reviews]);
    }

    /** POST /api/v1/users/{user-id}/reviews */
    public function store(StoreReviewRequest $request, string $userId): JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $review = $user->reviews()->create([
            'film_id' => $request->validated('film_id'),
            'message' => $request->validated('message'),
            'is_approved' => 0, // новый отзыв попадает на модерацию
        ]);

        return response()->json($this->toArray($review->load('film:id,name')), 201);
    }

    /** DELETE /api/v1/users/{user-id}/reviews/{id} */
    public function destroy(Request $request, string $userId, string $id): Response|JsonResponse
    {
        $user = $this->ownUser($request, $userId);

        $review = ctype_digit($id) ? $user->reviews()->find($id) : null;

        if (!$review) {
            return response()->json(['message' => 'Review not found'], 404);
        }

        $review->delete();

        return response()->noContent();
    }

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
