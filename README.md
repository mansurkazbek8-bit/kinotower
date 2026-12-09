# Kinotower — админ-панель онлайн-кинотеатра (Laravel)

Учебный проект по дисциплине «Основы backend», группа ИС-24-22б.

## Выполненные задания

**Laravel Kinotower Админка: DB&Models&Layout&Auth (05.12.26)** — метка `practice-05.12`

1. Установка Laravel, подключение к MySQL (`DB_HOST=MySQL-8.4`).
2. Миграции таблиц `genders`, `countries`, `categories`, `users`, `films`, `category_films`, `reviews`, `ratings`.
3. Фабрики и сиды для `genders`, `categories`, `countries`.
4. Модели, отношения, `SoftDeletes`, `$fillable`.
5. Шаблон AdminLTE 3: layout админки, страница входа.
6. Аутентификация администраторов: таблица `admins`, модель `Admin`, гард `admin`, `RouteServiceProvider`, `routes/admin.php`, `AuthController`.

**Laravel Kinotower Админка (07-08.12.26)** — метка `practice-08.12`

1. CRUD стран — `CountryController`.
2. CRUD жанров — `CategoryController`.
3. CRUD фильмов с фильтрацией по стране/жанру и пагинацией — `FilmController`.
4. Жанры фильма — `CategoryFilmController` (вложенный ресурс `films.categories`).
5. Пользователи: список, удаление, просмотр и восстановление удалённых — `UserController`.
6. Отзывы: все / выбранного фильма, одобрение, удаление — `ReviewFilmController`.
7. Оценки: все / выбранного фильма, удаление — `RatingFilmController`.

**Laravel Kinotower REST API (09.12.26)** — метка `practice-09.12`

1. REST API по спецификации: открытые (фильмы, жанры, страны, полы, регистрация/вход) и закрытые эндпоинты (профиль, отзывы, оценки).
2. Авторизация по Bearer-токену — Laravel Sanctum.
3. Отдельные контроллеры API в `app/Http/Controllers/Api`.
4. Feature-тесты на каждый эндпоинт (`tests/Feature/Api`) и коллекция Bruno (`bruno/`).

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
# создать БД kinotower_admin (utf8mb4) и указать подключение в .env
php artisan migrate --seed
php artisan serve
```

Админка: http://127.0.0.1:8000/admin

Администратор по умолчанию: `admin@kinotower.kz` / `admin123`

## Маршруты админки

| Метод | URL | Действие |
|---|---|---|
| GET/POST | /admin/login | вход |
| POST | /admin/logout | выход |
| GET | /admin | главная (сводка) |
| resource (без show) | /admin/countries | страны |
| resource (без show) | /admin/categories | жанры |
| resource | /admin/films | фильмы |
| index, create, store, destroy | /admin/films/{film}/categories | жанры фильма |
| GET, DELETE, PATCH restore | /admin/users | пользователи |
| GET, PATCH approved, DELETE | /admin/reviews, /admin/films/{film}/reviews | отзывы |
| GET, DELETE | /admin/ratings, /admin/films/{film}/ratings | оценки |

## REST API (задание 09.12)

Базовый URL: `http://127.0.0.1:8000/api/v1`. Все ответы — JSON, даты в формате `2026-12-09T19:30:00.000Z`.
Закрытые эндпоинты требуют заголовок `Authorization: Bearer <token>` (токены Laravel Sanctum).

| Метод | URL | Доступ | Контроллер |
|---|---|---|---|
| GET | /films?page&size&sortBy&sortDir&category&country&search | открытый | Api\FilmController@index |
| GET | /films/{id} | открытый | Api\FilmController@show |
| GET | /films/{film-id}/reviews | открытый | Api\FilmController@reviews |
| GET | /categories, /countries, /genders | открытый | Api\DictionaryController |
| POST | /auth/signup, /auth/signin | открытый | Api\AuthController |
| POST | /auth/signout | токен | Api\AuthController@signout |
| GET | /users/{id} | токен | Api\UserController@show |
| PUT, DELETE | /users | токен | Api\UserController@update, destroy |
| GET, POST | /users/{user-id}/reviews | токен | Api\UserReviewController |
| DELETE | /users/{user-id}/reviews/{id} | токен | Api\UserReviewController@destroy |
| GET, POST | /users/{user-id}/ratings | токен | Api\UserRatingController |
| DELETE | /users/{user-id}/ratings/{id} | токен | Api\UserRatingController@destroy |

Коды ошибок: 401 — нет токена / неверный логин / повторная оценка (`Score exist`),
403 — чужой пользователь, 404 — `Film/User/Review/Rating not found`, 422 — ошибки валидации.

Структура:

- `routes/api.php` — маршруты API;
- `app/Http/Controllers/Api/` — отдельные контроллеры API;
- `app/Http/Requests/Api/` — валидация входных данных;
- `app/Http/Resources/FilmResource.php` — формат фильма в ответе.

### Тесты

```bash
php artisan test
```

Feature-тесты для каждого эндпоинта лежат в `tests/Feature/Api` (БД sqlite в памяти).

### Bruno

Папка `bruno/` — коллекция для [Bruno](https://www.usebruno.com/). Откройте её через «Open Collection»,
выберите окружение **Local** и запустите коллекцию целиком (Run). Токен и id пользователя
сохраняются в окружение автоматически после регистрации или входа.
