@php
    // Пункты меню: [маршрут, иконка, подпись, шаблон активного URL]
    $menu = [
        ['admin.home', 'fa-tachometer-alt', 'Главная', 'admin'],
        ['admin.films.index', 'fa-film', 'Фильмы', 'admin/films*'],
        ['admin.categories.index', 'fa-tags', 'Жанры', 'admin/categories*'],
        ['admin.countries.index', 'fa-globe', 'Страны', 'admin/countries*'],
        ['admin.users.index', 'fa-users', 'Пользователи', 'admin/users*'],
        ['admin.reviews.index', 'fa-comments', 'Отзывы', 'admin/reviews*'],
        ['admin.ratings.index', 'fa-star', 'Оценки', 'admin/ratings*'],
    ];
@endphp
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.home') }}" class="brand-link">
        <i class="fas fa-film brand-image ml-3 mt-1" style="opacity:.9"></i>
        <span class="brand-text font-weight-light">Kinotower</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                @foreach ($menu as [$route, $icon, $label, $pattern])
                    @if (Route::has($route))
                        <li class="nav-item">
                            <a href="{{ route($route) }}" class="nav-link {{ request()->is($pattern) ? 'active' : '' }}">
                                <i class="nav-icon fas {{ $icon }}"></i>
                                <p>{{ $label }}</p>
                            </a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
