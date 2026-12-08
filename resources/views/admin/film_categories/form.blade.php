@extends('admin.layouts.app')

@section('title', 'Добавление жанра к фильму')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></li>
    <li class="breadcrumb-item"><a href="{{ route('admin.films.categories.index', $film) }}">Жанры</a></li>
    <li class="breadcrumb-item active">Добавление</li>
@endsection

@section('content')
    <div class="card card-primary" style="max-width: 600px">
        <div class="card-header"><h3 class="card-title">Фильм «{{ $film->name }}»</h3></div>
        <form action="{{ route('admin.films.categories.store', $film) }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="category_id">Жанр</label>
                    <select id="category_id" name="category_id" class="form-control @error('category_id') is-invalid @enderror" required>
                        <option value="">— выберите жанр —</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    @if ($categories->isEmpty())
                        <small class="text-muted">Все жанры уже добавлены к фильму.</small>
                    @endif
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Добавить</button>
                <a href="{{ route('admin.films.categories.index', $film) }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
