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
            ['label' => 'Фильмы', 'count' => Film::count(), 'icon' => 'fa-film', 'color' => 'bg-info', 'url' => $link('admin.films.index')],
            ['label' => 'Жанры', 'count' => Category::count(), 'icon' => 'fa-tags', 'color' => 'bg-success', 'url' => $link('admin.categories.index')],
            ['label' => 'Страны', 'count' => Country::count(), 'icon' => 'fa-globe', 'color' => 'bg-primary', 'url' => $link('admin.countries.index')],
            ['label' => 'Пользователи', 'count' => User::count(), 'icon' => 'fa-users', 'color' => 'bg-warning', 'url' => $link('admin.users.index')],
            ['label' => 'Отзывы на модерации', 'count' => Review::where('is_approved', 0)->count(), 'icon' => 'fa-comments', 'color' => 'bg-danger', 'url' => $link('admin.reviews.index')],
            ['label' => 'Оценки', 'count' => Rating::count(), 'icon' => 'fa-star', 'color' => 'bg-secondary', 'url' => $link('admin.ratings.index')],
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
