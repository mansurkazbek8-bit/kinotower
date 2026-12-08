@php
    // Пункты меню по группам: [маршрут, иконка, подпись, шаблон активного URL]
    $menu = [
        'Обзор' => [
            ['admin.home', 'fa-th-large', 'Главная', 'admin'],
        ],
        'Каталог' => [
            ['admin.films.index', 'fa-film', 'Фильмы', 'admin/films*'],
            ['admin.categories.index', 'fa-tags', 'Жанры', 'admin/categories*'],
            ['admin.countries.index', 'fa-globe-europe', 'Страны', 'admin/countries*'],
        ],
        'Сообщество' => [
            ['admin.users.index', 'fa-user-friends', 'Пользователи', 'admin/users*'],
            ['admin.reviews.index', 'fa-comment-dots', 'Отзывы', 'admin/reviews*'],
            ['admin.ratings.index', 'fa-star', 'Оценки', 'admin/ratings*'],
        ],
    ];
@endphp
<aside class="main-sidebar sidebar-light-primary kt-sidebar">
    <a href="{{ route('admin.home') }}" class="brand-link">
        <span class="kt-logo"><i class="fas fa-play"></i></span>
        <span class="brand-text">Kino<span>tower</span></span>
    </a>

    <div class="sidebar">
        <nav>
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                @foreach ($menu as $group => $items)
                    <li class="kt-menu-title">{{ $group }}</li>
                    @foreach ($items as [$route, $icon, $label, $pattern])
                        @if (Route::has($route))
                            <li class="nav-item">
                                <a href="{{ route($route) }}" class="nav-link {{ request()->is($pattern) ? 'active' : '' }}">
                                    <i class="nav-icon fas {{ $icon }}"></i>
                                    <p>{{ $label }}</p>
                                </a>
                            </li>
                        @endif
                    @endforeach
                @endforeach
            </ul>
        </nav>
    </div>
</aside>
