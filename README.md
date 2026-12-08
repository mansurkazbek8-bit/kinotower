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
