@extends('admin.layouts.app')

@section('title', 'Фильмы')
@section('breadcrumbs')
    <li class="breadcrumb-item active">Фильмы</li>
@endsection

@section('content')
    {{-- Фильтр --}}
    <div class="card card-outline card-info">
        <div class="card-header"><h3 class="card-title"><i class="fas fa-filter"></i> Фильтр</h3></div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.films.index') }}" class="form-row align-items-end">
                <div class="col-md-4 form-group mb-md-0">
                    <label for="search">Название</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ $filters['search'] ?? '' }}" placeholder="Поиск по названию">
                </div>
                <div class="col-md-3 form-group mb-md-0">
                    <label for="country_id">Страна</label>
                    <select id="country_id" name="country_id" class="form-control">
                        <option value="">Все страны</option>
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}" @selected(($filters['country_id'] ?? null) == $country->id)>{{ $country->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 form-group mb-md-0">
                    <label for="category_id">Жанр</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">Все жанры</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? null) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-info"><i class="fas fa-search"></i> Найти</button>
                    <a href="{{ route('admin.films.index') }}" class="btn btn-default" title="Сбросить"><i class="fas fa-times"></i></a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Найдено фильмов: {{ $films->total() }}</h3>
            <div class="card-tools">
                <a href="{{ route('admin.films.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Добавить фильм</a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    <th>Название</th>
                    <th>Страна</th>
                    <th>Год</th>
                    <th>Длит.</th>
                    <th>Возраст</th>
                    <th>Жанры</th>
                    <th>Рейтинг</th>
                    <th style="width:230px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($films as $film)
                    <tr>
                        <td>{{ $film->id }}</td>
                        <td>
                            <div class="kt-film-cell">
                                @if ($film->link_img)
                                    <img src="{{ $film->link_img }}" alt="" class="film-thumb" loading="lazy">
                                @else
                                    <span class="film-thumb film-thumb-empty"><i class="fas fa-film"></i></span>
                                @endif
                                <a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a>
                            </div>
                        </td>
                        <td>{{ $film->country->name }}</td>
                        <td>{{ $film->year_of_issue }}</td>
                        <td class="text-nowrap">{{ $film->duration }} мин</td>
                        <td><span class="badge badge-secondary">{{ $film->age }}+</span></td>
                        <td>
                            @foreach ($film->categories as $category)
                                <span class="badge badge-light border">{{ $category->name }}</span>
                            @endforeach
                        </td>
                        <td>
                            @if ($film->ratings_avg_ball)
                                <i class="fas fa-star text-warning"></i> {{ number_format($film->ratings_avg_ball, 1) }}
                                <small class="text-muted">({{ $film->ratings_count }})</small>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="actions">
                            <a href="{{ route('admin.films.show', $film) }}" class="btn btn-info btn-sm" title="Просмотр"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('admin.films.edit', $film) }}" class="btn btn-primary btn-sm" title="Изменить"><i class="fas fa-pen"></i></a>
                            <form action="{{ route('admin.films.destroy', $film) }}" method="POST" data-confirm="Удалить фильм «{{ $film->name }}»?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Удалить"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Фильмы не найдены</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($films->hasPages())
            <div class="card-footer clearfix">{{ $films->links() }}</div>
        @endif
    </div>
@endsection
