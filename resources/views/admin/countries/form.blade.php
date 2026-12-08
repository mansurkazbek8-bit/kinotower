@extends('admin.layouts.app')

@php($isEdit = $country->exists)
@section('title', $isEdit ? 'Изменение страны' : 'Новая страна')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.countries.index') }}">Страны</a></li>
    <li class="breadcrumb-item active">{{ $isEdit ? 'Изменение' : 'Добавление' }}</li>
@endsection

@section('content')
    <div class="card card-primary" style="max-width: 600px">
        <div class="card-header">
            <h3 class="card-title">{{ $isEdit ? "Страна #{$country->id}" : 'Добавление страны' }}</h3>
        </div>
        <form action="{{ $isEdit ? route('admin.countries.update', $country) : route('admin.countries.store') }}" method="POST">
            @csrf
            @if ($isEdit) @method('PUT') @endif
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Название страны</label>
                    <input type="text" id="name" name="name" maxlength="50"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $country->name) }}" required autofocus>
                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Сохранить</button>
                <a href="{{ route('admin.countries.index') }}" class="btn btn-default">Отмена</a>
            </div>
        </form>
    </div>
@endsection
