@extends('admin.layouts.app')

@php($isEdit = $film->exists)
@section('title', $isEdit ? 'Изменение фильма' : 'Новый фильм')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Изменение' : 'Добавление' }}</li>
@endsection

@section('content')
    <div class="card card-primary" style="max-width: 900px">
        <div class="card-header">
            <h3 class="card-title">{{ $isEdit ? "Фильм #{$film->id}: {$film->name}" : 'Добавление фильма' }}</h3>
        </div>
        <form action="{{ $isEdit ? route('admin.films.update', $film) : route('admin.films.store') }}" method="POST">
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название</label>
                    <input type="text" id="name" name="name" maxlength="150" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $film->name) }}" required autofocus>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="country_id">Страна</label>
                        <select id="country_id" name="country_id" class="form-control @error('country_id') is-invalid @enderror" required>
                            <option value="">— выберите страну —</option>
                            @foreach ($countries as $country)
                                <option value="{{ $country->id }}" @selected(old('country_id', $film->country_id) == $country->id)>{{ $country->name }}</option>
                            @endforeach
                        </select>
                        @error('country_id')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-2">
                        <label for="year_of_issue">Год выпуска</label>
                        <input type="number" id="year_of_issue" name="year_of_issue" min="1901" max="{{ date('Y') + 5 }}"
                               class="form-control @error('year_of_issue') is-invalid @enderror"
                               value="{{ old('year_of_issue', $film->year_of_issue) }}" required>
                        @error('year_of_issue')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-2">
                        <label for="duration">Длит., мин</label>
                        <input type="number" id="duration" name="duration" min="1" max="1000"
                               class="form-control @error('duration') is-invalid @enderror"
                               value="{{ old('duration', $film->duration) }}" required>
                        @error('duration')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group col-md-2">
                        <label for="age">Возраст</label>
                        <select id="age" name="age" class="form-control @error('age') is-invalid @enderror" required>
                            @foreach ($ages as $age)
                                <option value="{{ $age }}" @selected((string) old('age', $film->age) === (string) $age)>{{ $age }}+</option>
                            @endforeach
                        </select>
                        @error('age')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="link_img">Ссылка на постер</label>
                    <input type="url" id="link_img" name="link_img" maxlength="255" class="form-control @error('link_img') is-invalid @enderror"
                           value="{{ old('link_img', $film->link_img) }}" placeholder="https://...">
                    @error('link_img')<span class="invalid-feedback">{{ $message }}</span>@enderror
                    <img id="poster-preview" src="{{ old('link_img', $film->link_img) }}" alt="Постер"
                         class="film-thumb mt-2" style="width:90px;height:135px;{{ old('link_img', $film->link_img) ? '' : 'display:none' }}">
                </div>
                <div class="form-group">
                    <label for="link_kinopoisk">Ссылка на Кинопоиск</label>
                    <input type="url" id="link_kinopoisk" name="link_kinopoisk" maxlength="255" class="form-control @error('link_kinopoisk') is-invalid @enderror"
                           value="{{ old('link_kinopoisk', $film->link_kinopoisk) }}" placeholder="https://www.kinopoisk.ru/film/...">
                    @error('link_kinopoisk')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="link_video">Ссылка на видео</label>
                    <input type="url" id="link_video" name="link_video" maxlength="255" class="form-control @error('link_video') is-invalid @enderror"
                           value="{{ old('link_video', $film->link_video) }}" placeholder="https://..." required>
                    @error('link_video')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button>
                <a href="{{ $isEdit ? route('admin.films.show', $film) : route('admin.films.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        // Предпросмотр постера по введённой ссылке
        document.getElementById('link_img').addEventListener('input', function () {
            const img = document.getElementById('poster-preview');
            img.src = this.value;
            img.style.display = this.value ? '' : 'none';
        });
    </script>
@endpush
