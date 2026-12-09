<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Адрес «домашней» страницы — сюда обычно перенаправляют после входа.
     *
     * @var string
     */
    public const HOME = '/home';

    /**
     * Подключение маршрутов админ-панели: файл routes/admin.php с префиксом /admin
     * и группой посредников admin (сессии, CSRF).
     */
    public function boot(): void
    {
        $this->routes(function () {
            Route::middleware('admin')
                ->prefix('admin')
                ->group(base_path('routes/admin.php'));
        });
    }
}
