<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Главная страница админки со сводкой */
    public function index(): View
    {
        $link = fn (string $name) => Route::has($name) ? route($name) : null;

        $stats = [
            ['label' => 'Фильмы', 'count' => Film::count(), 'icon' => 'fa-film', 'color' => 'kt-c-violet', 'url' => $link('admin.films.index')],
            ['label' => 'Жанры', 'count' => Category::count(), 'icon' => 'fa-tags', 'color' => 'kt-c-green', 'url' => $link('admin.categories.index')],
            ['label' => 'Страны', 'count' => Country::count(), 'icon' => 'fa-globe-europe', 'color' => 'kt-c-blue', 'url' => $link('admin.countries.index')],
            ['label' => 'Пользователи', 'count' => User::count(), 'icon' => 'fa-user-friends', 'color' => 'kt-c-orange', 'url' => $link('admin.users.index')],
            ['label' => 'Отзывы на модерации', 'count' => Review::where('is_approved', 0)->count(), 'icon' => 'fa-comment-dots', 'color' => 'kt-c-pink', 'url' => $link('admin.reviews.index')],
            ['label' => 'Оценки', 'count' => Rating::count(), 'icon' => 'fa-star', 'color' => 'kt-c-teal', 'url' => $link('admin.ratings.index')],
        ];

        // Последние добавленные фильмы с постерами
        $latestFilms = Film::withAvg('ratings', 'ball')->latest('id')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'latestFilms'));
    }
}
