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
 * Контроллер фильмов API (открытые эндпоинты, токен не нужен):
 *   GET /films              — список с поиском, фильтрами, сортировкой и страницами
 *   GET /films/{id}         — один фильм
 *   GET /films/{id}/reviews — одобренные отзывы к фильму
 */
class FilmController extends Controller
{
    /**
     * Какое значение sortBy из запроса по какому столбцу сортировать.
     * ratings_avg_ball — средняя оценка, её считает withAvg() в filmQuery().
     */
    private const SORT_FIELDS = [
        'name' => 'name',
        'year' => 'year_of_issue',
        'rating' => 'ratings_avg_ball',
    ];

    /**
     * GET /api/v1/films?page=1&size=10&sortBy=name&sortDir=asc&category=0&country=0&search=
     */
    public function index(Request $request): JsonResponse
    {
        // 1. Проверяем параметры запроса. Ошибка (например sortBy=abc) — ответ 422.
        $params = $request->validate([
            'page' => ['nullable', 'integer', 'min:1'],                // номер страницы
            'size' => ['nullable', 'integer', 'min:1'],                // фильмов на странице
            'sortBy' => ['nullable', 'in:name,year,rating'],           // поле сортировки
            'sortDir' => ['nullable', 'in:asc,desc'],                  // по возрастанию / убыванию
            'category' => ['nullable', 'integer', 'min:0'],            // id жанра, 0 = все
            'country' => ['nullable', 'integer', 'min:0'],             // id страны, 0 = все
            'search' => ['nullable', 'string', 'max:255'],             // поиск по названию
        ]);

        // 2. Значения по умолчанию — как в спецификации
        $page = (int) ($params['page'] ?? 1);
        $size = (int) ($params['size'] ?? 10);
        $sortBy = $params['sortBy'] ?? 'name';
        $sortDir = $params['sortDir'] ?? 'asc';
        $categoryId = (int) ($params['category'] ?? 0);
        $countryId = (int) ($params['country'] ?? 0);
        $search = $params['search'] ?? null;

        // 3. Строим запрос к БД. when() добавляет условие, только если параметр передан.
        $query = $this->filmQuery()
            // поиск: название содержит строку
            ->when($search, fn (Builder $q) => $q->where('name', 'like', '%' . $search . '%'))
            // фильтр по стране
            ->when($countryId > 0, fn (Builder $q) => $q->where('country_id', $countryId))
            // фильтр по жанру (вместе с его поджанрами)
            ->when($categoryId > 0, function (Builder $q) use ($categoryId) {
                $ids = Category::where('id', $categoryId)->orWhere('parent_id', $categoryId)->pluck('id');
                $q->whereHas('categories', fn (Builder $c) => $c->whereIn('categories.id', $ids));
            });

        // 4. Сколько всего фильмов подходит под фильтры (поле total)
        $total = (clone $query)->count();

        // 5. Сортировка и нужная страница: skip пропускает предыдущие страницы, take берёт size штук
        $films = $query
            ->orderBy(self::SORT_FIELDS[$sortBy], $sortDir)
            ->orderBy('films.id')
            ->skip(($page - 1) * $size)
            ->take($size)
            ->get();

        // 6. Ответ по спецификации. size — сколько фильмов реально на этой странице.
        return response()->json([
            'page' => $page,
            'size' => $films->count(),
            'total' => $total,
            'films' => FilmResource::collection($films)->resolve(), // каждый фильм в формате FilmResource
        ]);
    }

    /**
     * GET /api/v1/films/{id} — один фильм.
     */
    public function show(string $id): JsonResponse
    {
        // ctype_digit — id должен быть числом, иначе сразу «не найден»
        $film = ctype_digit($id) ? $this->filmQuery()->find($id) : null;

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        return response()->json((new FilmResource($film))->resolve());
    }

    /**
     * GET /api/v1/films/{film-id}/reviews — отзывы к фильму.
     * Показываем только одобренные администратором (is_approved = 1).
     */
    public function reviews(string $filmId): JsonResponse
    {
        $film = ctype_digit($filmId) ? Film::find($filmId) : null;

        if (!$film) {
            return response()->json(['message' => 'Film not found'], 404);
        }

        $reviews = $film->reviews()
            ->where('is_approved', 1)          // только одобренные
            ->with('user:id,fio')              // сразу подгружаем автора (id и ФИО)
            ->orderBy('id')
            ->get()
            // приводим каждый отзыв к формату из спецификации
            ->map(fn ($review) => [
                'id' => $review->id,
                'user' => [
                    'id' => $review->user->id,
                    'fio' => $review->user->fio,
                ],
                'message' => $review->message,
                'created_at' => ApiDate::format($review->created_at), // 2026-12-09T19:30:00.000Z
            ]);

        return response()->json(['reviews' => $reviews]);
    }

    /**
     * Общий запрос фильма: сразу подгружаем страну и жанры, считаем средний балл
     * (ratings_avg_ball) и количество одобренных отзывов (reviews_count).
     * Используется и в списке, и для одного фильма.
     */
    private function filmQuery(): Builder
    {
        return Film::query()
            ->with(['country', 'categories' => fn ($q) => $q->orderBy('categories.id')])
            ->withAvg('ratings', 'ball')
            ->withCount(['reviews' => fn (Builder $q) => $q->where('is_approved', 1)]);
    }
}
