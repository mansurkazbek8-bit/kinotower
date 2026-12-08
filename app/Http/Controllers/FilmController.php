<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD фильмов.
 */
class FilmController extends Controller
{
    /** Возрастные ограничения для выпадающего списка */
    public const AGES = [0, 6, 12, 16, 18];

    /** Список фильмов с фильтрацией по стране и жанру и пагинацией */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'country_id' => ['nullable', 'integer'],
            'category_id' => ['nullable', 'integer'],
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $films = Film::with(['country', 'categories'])
            ->withCount(['reviews', 'ratings'])
            ->withAvg('ratings', 'ball')
            ->when($filters['country_id'] ?? null, fn ($q, $id) => $q->where('country_id', $id))
            ->when($filters['category_id'] ?? null, fn ($q, $id) => $q->whereHas(
                'categories',
                fn ($c) => $c->where('categories.id', $id)->orWhere('categories.parent_id', $id)
            ))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where('name', 'like', "%{$s}%"))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.films.index', [
            'films' => $films,
            'countries' => Country::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    /** Форма добавления фильма */
    public function create(): View
    {
        return view('admin.films.form', [
            'film' => new Film(),
            'countries' => Country::orderBy('name')->get(),
            'ages' => self::AGES,
        ]);
    }

    /** Сохранение нового фильма */
    public function store(Request $request): RedirectResponse
    {
        $film = Film::create($this->validated($request));

        return redirect()->route('admin.films.show', $film)
            ->with('success', "Фильм «{$film->name}» добавлен.");
    }

    /** Детальная информация о фильме */
    public function show(Film $film): View
    {
        $film->load(['country', 'categories.parent'])
            ->loadCount(['reviews', 'ratings'])
            ->loadAvg('ratings', 'ball');

        $latestReviews = $film->reviews()->with('user')->latest()->limit(5)->get();

        return view('admin.films.show', compact('film', 'latestReviews'));
    }

    /** Форма изменения фильма */
    public function edit(Film $film): View
    {
        return view('admin.films.form', [
            'film' => $film,
            'countries' => Country::orderBy('name')->get(),
            'ages' => self::AGES,
        ]);
    }

    /** Сохранение изменений фильма */
    public function update(Request $request, Film $film): RedirectResponse
    {
        $film->update($this->validated($request));

        return redirect()->route('admin.films.show', $film)
            ->with('success', "Фильм «{$film->name}» изменён.");
    }

    /** Удаление фильма (мягкое удаление) */
    public function destroy(Film $film): RedirectResponse
    {
        $film->delete();

        return redirect()->route('admin.films.index')
            ->with('success', "Фильм «{$film->name}» удалён.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'country_id' => ['required', 'integer', 'exists:countries,id'],
            'duration' => ['required', 'integer', 'min:1', 'max:1000'],
            'year_of_issue' => ['required', 'integer', 'min:1901', 'max:' . (date('Y') + 5)],
            'age' => ['required', 'integer', 'in:' . implode(',', self::AGES)],
            'link_img' => ['nullable', 'url', 'max:255'],
            'link_kinopoisk' => ['nullable', 'url', 'max:255'],
            'link_video' => ['required', 'url', 'max:255'],
        ]);
    }
}
