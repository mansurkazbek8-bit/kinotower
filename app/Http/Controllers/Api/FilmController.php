<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FilmResource;
use App\Models\Category;
use App\Models\Film;
use App\Support\ApiDate;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Открытые эндпоинты фильмов: список, один фильм, одобренные отзывы фильма.
 */
class FilmController extends Controller
{
    /** Поле сортировки из запроса => столбец в запросе к БД */
    private const SORT_FIELDS = [
        'name' => 'name',
        'year' => 'year_of_issue',
        'rating' => 'ratings_avg_ball',
    ];

    /**
     * GET /api/v1/films
     * Поиск, фильтрация (жанр, страна), сортировка и пагинация.
     */
    public function index(Request $request): JsonResponse
    {
        $params = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],
            'size' => ['nullable', 'integer', 'min:1'],
            'sortBy' => ['nullable', 'in:name,year,rating'],
            'sortDir' => ['nullable', 'in:asc,desc'],
            'category' => ['nullable', 'integer', 'min:0'],
            'country' => ['nullable', 'integer', 'min:0'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $page = (int) ($params['page'] ?? 1);
        $size = (int) ($params['size'] ?? 10);
        $sortBy = $params['sortBy'] ?? 'name';
        $sortDir = $params['sortDir'] ?? 'asc';
        $categoryId = (int) ($params['category'] ?? 0);
        $countryId = (int) ($params['country'] ?? 0);
        $search = $params['search'] ?? null;

        $query = $this->filmQuery()
            ->when($search, fn (Builder $q) => $q->where('name', 'like', '%' . $search . '%'))
            ->when($countryId > 0, fn (Builder $q) => $q->where('country_id', $countryId))
            ->when($categoryId > 0, function (Builder $q) use ($categoryId) {
                // Фильмы выбранного жанра и его поджанров
                $ids = Category::where('id', $categoryId)->orWhere('parent_id', $categoryId)->pluck('id');
                $q->whereHas('categories', fn (Builder $c) => $c->whereIn('categories.id', $ids));
            });

        $total = (clone $query)->count();

        $films = $query
            ->orderBy(self::SORT_FIELDS[$sortBy], $sortDir)
            ->orderBy('films.id')
            ->skip(($page - 1) * $size)
            ->take($size)
            ->get();

        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $total,
            'films' => FilmResource::collection($films)->resolve(),
        ]);
    }

    /**
     * GET /api/v1/films/{id}
     */
    public function show(string $id): JsonResponse
    {
        $film = ctype_digit($id) ? $this->filmQuery()->find($id) : null;

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json((new FilmResource($film))->resolve());
    }

    /**
     * GET /api/v1/films/{film-id}/reviews
     * Только одобренные отзывы.
     */
    public function reviews(string $filmId): JsonResponse
    {
        $film = ctype_digit($filmId) ? Film::find($filmId) : null;

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', 1)
            ->with('user:id,fio')
            ->orderBy('id')
            ->get()
            ->map(fn ($review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id,
                    'fio' => $review->user->fio,
                ],
                'message' => $review->message,
                'created_at' => ApiDate::format($review->created_at),
            ]);

        return response()->json(['reviews' => $reviews]);
    }

    /** Общий запрос фильма со страной, жанрами, средним рейтингом и числом отзывов */
    private function filmQuery(): Builder
    {
        return Film::query()
            ->with(['country', 'categories' => fn ($q) => $q->orderBy('categories.id')])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn (Builder $q) => $q->where('is_approved', 1)]);
    }
}
