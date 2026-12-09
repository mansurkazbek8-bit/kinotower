<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

/**
 * Контроллер справочников API (открытые эндпоинты):
 *   GET /categories — жанры
 *   GET /countries  — страны
 *   GET /genders    — полы
 * Нужны клиенту (сайту/приложению), чтобы строить фильтры и форму регистрации.
 */
class DictionaryController extends Controller
{
    /**
     * GET /api/v1/categories
     * Ответ: {categories: [{id, name, parentCategory, filmCount}]}
     */
    public function categories(): JsonResponse
    {
        $categories = Category::with('parent:id,name')   // родительский жанр (например Боевик для Боевик-триллер)
            ->withCount('films')                           // films_count — сколько фильмов в жанре
            ->orderBy('id')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                // если родителя нет — null, как в спецификации
                'parentCategory' => $category->parent
                    ? ['id' => $category->parent->id, 'name' => $category->parent->name]
                    : null,
                'filmCount' => $category->films_count,
            ]);

        return response()->json(['categories' => $categories]);
    }

    /**
     * GET /api/v1/countries
     * Ответ: {countries: [{id, name, filmCount}]}
     */
    public function countries(): JsonResponse
    {
        $countries = Country::withCount('films')   // сколько фильмов из этой страны
            ->orderBy('id')
            ->get()
            ->map(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
                'filmCount' => $country->films_count,
            ]);

        return response()->json(['countries' => $countries]);
    }

    /**
     * GET /api/v1/genders
     * Ответ: {genders: [{id, name}]}
     */
    public function genders(): JsonResponse
    {
        $genders = Gender::orderBy('id')->get(['id', 'name']);

        return response()->json(['genders' => $genders]);
    }
}
