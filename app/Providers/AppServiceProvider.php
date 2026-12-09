<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Регистрация сервисов приложения.
     */
    public function register(): void
    {
        //
    }

    /**
     * Настройка сервисов при запуске приложения.
     */
    public function boot(): void
    {
        // Пагинация в стиле Bootstrap 4 (шаблон AdminLTE)
        Paginator::useBootstrapFour();
    }
}
