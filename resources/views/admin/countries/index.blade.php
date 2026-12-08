@extends('admin.layouts.app')

@section('title', 'Страны')
@section('breadcrumbs')
    <li class="breadcrumb-item active">Страны</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Список стран</h3>
            <div class="card-tools">
                <a href="{{ route('admin.countries.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Добавить страну
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Название</th>
                    <th style="width:120px">Фильмов</th>
                    <th style="width:200px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($countries as $country)
                    <tr>
                        <td>{{ $country->id }}</td>
                        <td>{{ $country->name }}</td>
                        <td><span class="badge badge-info">{{ $country->films_count }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.countries.edit', $country) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-pen"></i> Изменить
                            </a>
                            <form action="{{ route('admin.countries.destroy', $country) }}" method="POST"
                                  data-confirm="Удалить страну «{{ $country->name }}»?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Стран пока нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($countries->hasPages())
            <div class="card-footer clearfix">{{ $countries->links() }}</div>
        @endif
    </div>
@endsection
