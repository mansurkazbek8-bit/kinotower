<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryFilm;
use App\Models\Film;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Жанры выбранного фильма (таблица category_films).
 * Вложенный ресурс: /admin/films/{film}/categories
 */
class CategoryFilmController extends Controller
{
    /** Список жанров фильма */
    public function index(Film $film): View
    {
        $items = CategoryFilm::with('category.parent')
            ->where('film_id', $film->id)
            ->orderBy('id')
            ->get();

        return view('admin.film_categories.index', compact('film', 'items'));
    }

    /** Форма добавления жанра к фильму */
    public function create(Film $film): View
    {
        $categories = Category::whereNotIn('id', $film->categories()->pluck('categories.id'))
            ->orderBy('name')
            ->get();

        return view('admin.film_categories.form', compact('film', 'categories'));
    }

    /** Добавление жанра к фильму */
    public function store(Request $request, Film $film): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::unique('category_films')->where('film_id', $film->id),
            ],
        ], [
            'category_id.unique' => 'Этот жанр уже добавлен к фильму.',
        ]);

        CategoryFilm::create([
            'film_id' => $film->id,
            'category_id' => $data['category_id'],
        ]);

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', 'Жанр добавлен к фильму.');
    }

    /** Удаление жанра у фильма */
    public function destroy(Film $film, CategoryFilm $category): RedirectResponse
    {
        abort_unless($category->film_id === $film->id, 404);

        $name = $category->category?->name;
        $category->delete();

        return redirect()->route('admin.films.categories.index', $film)
            ->with('success', "Жанр «{$name}» удалён у фильма.");
    }
}
