<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

/**
 * Открытые эндпоинты справочников: жанры, страны, полы.
 */
class DictionaryController extends Controller
{
    /** GET /api/v1/categories */
    public function categories(): JsonResponse
    {
        $categories = Category::with('parent:id,name')
            ->withCount('films')
            ->orderBy('id')
            ->get()
            ->map(fn (Category $category) => [
                'id' => $category->id,
                'name' => $category->name,
                'parentCategory' => $category->parent
                    ? ['id' => $category->parent->id, 'name' => $category->parent->name]
                    : null,
                'filmCount' => $category->films_count,
            ]);

        return response()->json(['categories' => $categories]);
    }

    /** GET /api/v1/countries */
    public function countries(): JsonResponse
    {
        $countries = Country::withCount('films')
            ->orderBy('id')
            ->get()
            ->map(fn (Country $country) => [
                'id' => $country->id,
                'name' => $country->name,
                'filmCount' => $country->films_count,
            ]);

        return response()->json(['countries' => $countries]);
    }

    /** GET /api/v1/genders */
    public function genders(): JsonResponse
    {
        $genders = Gender::orderBy('id')->get(['id', 'name']);

        return response()->json(['genders' => $genders]);
    }
}
