<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryFilmController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilmController;
use App\Http\Controllers\RatingFilmController;
use App\Http\Controllers\ReviewFilmController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
| Маршруты админ-панели. Подключаются в App\Providers\RouteServiceProvider
| с префиксом /admin и группой посредников "admin".
*/

// Вход / выход
Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'index'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:admin')
    ->name('admin.logout');

// Страницы, доступные только авторизованному администратору
Route::middleware('auth:admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    // Задание 1. CRUD стран (просмотр отдельной страны не нужен)
    Route::resource('countries', CountryController::class)->except(['show']);

    // Задание 2. CRUD жанров
    Route::resource('categories', CategoryController::class)->except(['show']);

    // Задание 3. CRUD фильмов
    Route::resource('films', FilmController::class);

    // Задание 4. Жанры фильма (вложенный ресурс films/{film}/categories)
    Route::resource('films.categories', CategoryFilmController::class)
        ->only(['index', 'create', 'store', 'destroy']);

    // Задание 5. Пользователи: список, удаление, восстановление удалённых
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('users/{id}/restore', [UserController::class, 'restore'])->whereNumber('id')->name('users.restore');

    // Задание 6. Отзывы: все / выбранного фильма, одобрение, удаление
    Route::get('reviews', [ReviewFilmController::class, 'index'])->name('reviews.index');
    Route::get('films/{film}/reviews', [ReviewFilmController::class, 'index'])->name('films.reviews');
    Route::patch('reviews/{review}/approved', [ReviewFilmController::class, 'approved'])->name('reviews.approved');
    Route::delete('reviews/{review}', [ReviewFilmController::class, 'destroy'])->name('reviews.destroy');

    // Задание 7. Оценки: все / выбранного фильма, удаление
    Route::get('ratings', [RatingFilmController::class, 'index'])->name('ratings.index');
    Route::get('films/{film}/ratings', [RatingFilmController::class, 'index'])->name('films.ratings');
    Route::delete('ratings/{rating}', [RatingFilmController::class, 'destroy'])->name('ratings.destroy');
});
