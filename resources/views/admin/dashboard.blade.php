@extends('admin.layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="card kt-welcome">
        <div class="card-body">
            <h3>Добро пожаловать, {{ auth('admin')->user()->name }}!</h3>
            <p>Здесь администратор управляет справочниками (страны, жанры), фильмами,
                пользователями, отзывами и оценками онлайн-кинотеатра Kinotower.</p>
            <i class="fas fa-film kt-welcome-deco"></i>
        </div>
    </div>

    <div class="row">
        @foreach ($stats as $stat)
            <div class="col-xl-4 col-md-6">
                <a href="{{ $stat['url'] ?? '#' }}" class="kt-stat">
                    <span class="kt-stat-icon {{ $stat['color'] }}"><i class="fas {{ $stat['icon'] }}"></i></span>
                    <span>
                        <span class="kt-stat-value d-block">{{ $stat['count'] }}</span>
                        <span class="kt-stat-label">{{ $stat['label'] }}</span>
                    </span>
                </a>
            </div>
        @endforeach
    </div>

    @if ($latestFilms->isNotEmpty())
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-video"></i> Новинки каталога</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.films.index') }}" class="btn btn-default btn-sm">Все фильмы <i class="fas fa-arrow-right ml-1"></i></a>
                </div>
            </div>
            <div class="card-body">
                <div class="kt-posters">
                    @foreach ($latestFilms as $film)
                        <a href="{{ route('admin.films.show', $film) }}">
                            @if ($film->link_img)
                                <img src="{{ $film->link_img }}" alt="{{ $film->name }}" loading="lazy">
                            @endif
                            <div class="text-truncate">{{ $film->name }}</div>
                            <div class="kt-rate">
                                <i class="fas fa-star text-warning"></i>
                                {{ $film->ratings_avg_ball ? number_format($film->ratings_avg_ball, 1) : '—' }}
                                · {{ $film->year_of_issue }}
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection
