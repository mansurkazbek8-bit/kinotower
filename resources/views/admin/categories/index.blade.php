@extends('admin.layouts.app')

@section('title', 'Жанры')
@section('breadcrumbs')
    <li class="breadcrumb-item active">Жанры</li>
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Список жанров</h3>
            <div class="card-tools">
                <a href="{{ route('admin.categories.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Добавить жанр
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width:70px">ID</th>
                    <th>Название</th>
                    <th>Родительский жанр</th>
                    <th style="width:110px">Поджанров</th>
                    <th style="width:110px">Фильмов</th>
                    <th style="width:200px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>
                            @if ($category->parent_id)
                                <span class="text-muted ml-3">&#8627;</span>
                            @endif
                            {{ $category->name }}
                        </td>
                        <td>{{ $category->parent?->name ?? '—' }}</td>
                        <td>{{ $category->children_count }}</td>
                        <td><span class="badge badge-info">{{ $category->films_count }}</span></td>
                        <td class="actions">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-pen"></i> Изменить
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  data-confirm="Удалить жанр «{{ $category->name }}»?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Жанров пока нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($categories->hasPages())
            <div class="card-footer clearfix">{{ $categories->links() }}</div>
        @endif
    </div>
@endsection
