<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DictionaryController;
use App\Http\Controllers\Api\FilmController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\UserRatingController;
use App\Http\Controllers\Api\UserReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Kinotower (задание 09.12)
|--------------------------------------------------------------------------
| Этот файл подключён в bootstrap/app.php (строка api: ...), поэтому Laravel
| сам добавляет к каждому адресу префикс /api. Ниже добавлен префикс v1,
| итого все адреса начинаются с http://127.0.0.1:8000/api/v1
|
| Каждая строка = один эндпоинт из спецификации:
|   Route::метод('адрес', [Контроллер::class, 'функция в контроллере'])
| {id}, {filmId}, {userId} — части адреса, которые передаются в функцию.
*/

Route::prefix('v1')->group(function () {

    // ===================== ОТКРЫТЫЕ ЭНДПОИНТЫ =====================
    // Доступны всем, токен не нужен.

    // Список фильмов: поиск, фильтр по жанру/стране, сортировка, пагинация
    Route::get('films', [FilmController::class, 'index']);
    // Один фильм по id (если нет — 404 "Film not found")
    Route::get('films/{id}', [FilmController::class, 'show']);
    // Одобренные отзывы к фильму
    Route::get('films/{filmId}/reviews', [FilmController::class, 'reviews']);

    // Справочники: жанры (с родительским жанром), страны, полы
    Route::get('categories', [DictionaryController::class, 'categories']);
    Route::get('countries', [DictionaryController::class, 'countries']);
    Route::get('genders', [DictionaryController::class, 'genders']);

    // Регистрация и вход — возвращают токен
    Route::post('auth/signup', [AuthController::class, 'signup']);
    Route::post('auth/signin', [AuthController::class, 'signin']);

    // ===================== ЗАКРЫТЫЕ ЭНДПОИНТЫ =====================
    // middleware('auth:sanctum') — пропускает только запросы с заголовком
    // Authorization: Bearer <токен>. Без токена сервер ответит 401.
    Route::middleware('auth:sanctum')->group(function () {

        // Выход — удаляет текущий токен
        Route::post('auth/signout', [AuthController::class, 'signout']);

        // Профиль пользователя: посмотреть / изменить / удалить свой аккаунт
        Route::get('users/{id}', [UserController::class, 'show']);
        Route::put('users', [UserController::class, 'update']);
        Route::delete('users', [UserController::class, 'destroy']);

        // Отзывы пользователя: список / добавить / удалить
        Route::get('users/{userId}/reviews', [UserReviewController::class, 'index']);
        Route::post('users/{userId}/reviews', [UserReviewController::class, 'store']);
        Route::delete('users/{userId}/reviews/{id}', [UserReviewController::class, 'destroy']);

        // Оценки пользователя (1–5): список / поставить / удалить
        Route::get('users/{userId}/ratings', [UserRatingController::class, 'index']);
        Route::post('users/{userId}/ratings', [UserRatingController::class, 'store']);
        Route::delete('users/{userId}/ratings/{id}', [UserRatingController::class, 'destroy']);
    });
});
