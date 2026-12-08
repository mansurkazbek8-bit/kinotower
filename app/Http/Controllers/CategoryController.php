<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD жанров (категорий) фильмов.
 */
class CategoryController extends Controller
{
    /** Список жанров */
    public function index(): View
    {
        $categories = Category::with('parent')
            ->withCount(['films', 'children'])
            ->orderByRaw('COALESCE(parent_id, id), parent_id IS NOT NULL, name')
            ->paginate(20);

        return view('admin.categories.index', compact('categories'));
    }

    /** Форма добавления жанра */
    public function create(): View
    {
        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => $this->parentOptions(),
        ]);
    }

    /** Сохранение нового жанра */
    public function store(Request $request): RedirectResponse
    {
        $category = Category::create($this->validated($request));

        return redirect()->route('admin.categories.index')
            ->with('success', "Жанр «{$category->name}» добавлен.");
    }

    /** Форма изменения жанра */
    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'category' => $category,
            'parents' => $this->parentOptions($category),
        ]);
    }

    /** Сохранение изменений жанра */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return redirect()->route('admin.categories.index')
            ->with('success', "Жанр «{$category->name}» изменён.");
    }

    /** Удаление жанра (мягкое удаление) */
    public function destroy(Category $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->with('error', "Нельзя удалить жанр «{$category->name}»: у него есть поджанры.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Жанр «{$category->name}» удалён.");
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->whereNull('deleted_at'),
                Rule::notIn($category ? [$category->id] : []),
            ],
        ]);
    }

    /**
     * Жанры, которые можно выбрать родителем: только корневые
     * (двухуровневая структура), кроме самого редактируемого жанра.
     */
    private function parentOptions(?Category $category = null)
    {
        return Category::whereNull('parent_id')
            ->when($category, fn ($q) => $q->whereKeyNot($category->id))
            ->orderBy('name')
            ->get();
    }
}
