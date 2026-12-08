@extends('admin.layouts.app')

@section('title', 'Жанры фильма')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></li>
    <li class="breadcrumb-item active">Жанры</li>
@endsection

@section('content')
    <div class="card" style="max-width: 900px">
        <div class="card-header">
            <h3 class="card-title">Жанры фильма «{{ $film->name }}»</h3>
            <div class="card-tools">
                <a href="{{ route('admin.films.categories.create', $film) }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Добавить жанр</a>
                <a href="{{ route('admin.films.show', $film) }}" class="btn btn-default btn-sm"><i class="fas fa-arrow-left"></i> К фильму</a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Жанр</th>
                    <th>Родительский жанр</th>
                    <th style="width:130px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->category->name }}
                            @if ($item->category->trashed()) <span class="badge badge-danger">жанр удалён</span> @endif
                        </td>
                        <td>{{ $item->category->parent?->name ?? '—' }}</td>
                        <td>
                            <form action="{{ route('admin.films.categories.destroy', [$film, $item]) }}" method="POST"
                                  data-confirm="Убрать жанр «{{ $item->category->name }}» у фильма?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">У фильма нет жанров</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
