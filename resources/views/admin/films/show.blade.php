@extends('admin.layouts.app')

@section('title', $film->name)
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item active">{{ $film->name }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card card-primary card-outline">
                <div class="card-body text-center">
                    @if ($film->link_img)
                        <img src="{{ $film->link_img }}" alt="{{ $film->name }}" class="film-poster mb-3">
                    @else
                        <div class="bg-light rounded py-5 mb-3"><i class="fas fa-film fa-4x text-muted"></i></div>
                    @endif
                    <h4>{{ $film->name }}</h4>
                    <p class="text-muted mb-1">{{ $film->country->name }}, {{ $film->year_of_issue }}</p>
                    <h5>
                        <i class="fas fa-star text-warning"></i>
                        {{ $film->ratings_avg_ball ? number_format($film->ratings_avg_ball, 1) : '—' }}
                        <small class="text-muted">/ 10</small>
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Информация о фильме</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-primary btn-sm"><i class="fas fa-pen"></i> Изменить</a>
                        <form action="{{ route('admin.films.destroy', $film) }}" method="POST" class="d-inline" data-confirm="Удалить фильм «{{ $film->name }}»?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Удалить</button>
                        </form>
                    </div>
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tr><th style="width:220px">ID</th><td>{{ $film->id }}</td></tr>
                        <tr><th>Страна</th><td>{{ $film->country->name }}</td></tr>
                        <tr><th>Год выпуска</th><td>{{ $film->year_of_issue }}</td></tr>
                        <tr><th>Длительность</th><td>{{ $film->duration }} мин</td></tr>
                        <tr><th>Возрастное ограничение</th><td>{{ $film->age }}+</td></tr>
                        <tr>
                            <th>Жанры</th>
                            <td>
                                @forelse ($film->categories as $category)
                                    <span class="badge badge-info">{{ $category->name }}</span>
                                @empty
                                    <span class="text-muted">не указаны</span>
                                @endforelse
                            </td>
                        </tr>
                        <tr><th>Кинопоиск</th><td>@if ($film->link_kinopoisk)<a href="{{ $film->link_kinopoisk }}" target="_blank">открыть</a>@else — @endif</td></tr>
                        <tr><th>Видео (трейлер)</th><td><a href="{{ $film->link_video }}" target="_blank">открыть</a></td></tr>
                        <tr><th>Отзывов / оценок</th><td>{{ $film->reviews_count }} / {{ $film->ratings_count }}</td></tr>
                        <tr><th>Добавлен / изменён</th><td>{{ $film->created_at?->format('d.m.Y H:i') }} / {{ $film->updated_at?->format('d.m.Y H:i') }}</td></tr>
                    </table>
                </div>
                <div class="card-footer" id="film-links">
                    @if (Route::has('admin.films.categories.index'))
                        <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-tags"></i> Жанры фильма</a>
                    @endif
                    @if (Route::has('admin.films.reviews'))
                        <a href="{{ route('admin.films.reviews', $film) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-comments"></i> Отзывы</a>
                    @endif
                    @if (Route::has('admin.films.ratings'))
                        <a href="{{ route('admin.films.ratings', $film) }}" class="btn btn-outline-info btn-sm"><i class="fas fa-star"></i> Оценки</a>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Последние отзывы</h3></div>
                <div class="card-body">
                    @forelse ($latestReviews as $review)
                        <div class="post">
                            <strong>{{ $review->user->fio }}</strong>
                            <small class="text-muted">{{ $review->created_at?->format('d.m.Y H:i') }}</small>
                            @if ($review->is_approved)
                                <span class="badge badge-success">одобрен</span>
                            @else
                                <span class="badge badge-warning">на модерации</span>
                            @endif
                            <p class="mb-2">{{ $review->message }}</p>
                        </div>
                    @empty
                        <span class="text-muted">Отзывов пока нет</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
