@extends('admin.layouts.app')

@section('title', 'Пользователи')
@section('breadcrumbs')
    <li class="breadcrumb-item active">Пользователи</li>
@endsection

@section('content')
    <div class="card card-primary card-outline card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs">
                @foreach (['active' => 'Активные', 'trashed' => 'Удалённые', 'all' => 'Все'] as $key => $label)
                    <li class="nav-item">
                        <a class="nav-link {{ $status === $key ? 'active' : '' }}"
                           href="{{ route('admin.users.index', ['status' => $key]) }}">
                            {{ $label }} <span class="badge badge-{{ $key === 'trashed' ? 'danger' : 'secondary' }}">{{ $counts[$key] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="card-body pb-0">
            <form method="GET" class="form-inline mb-3">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control mr-2" placeholder="ФИО или email" style="min-width:280px">
                <button class="btn btn-info"><i class="fas fa-search"></i> Найти</button>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    <th>ФИО</th>
                    <th>Email</th>
                    <th>Пол</th>
                    <th>Дата рождения</th>
                    <th>Отзывов / оценок</th>
                    <th>Зарегистрирован</th>
                    <th>Статус</th>
                    <th style="width:150px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($users as $user)
                    <tr class="{{ $user->trashed() ? 'text-muted' : '' }}">
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->fio }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->gender->name }}</td>
                        <td>{{ $user->birthday?->format('d.m.Y') ?? '—' }}</td>
                        <td>{{ $user->reviews_count }} / {{ $user->ratings_count }}</td>
                        <td>{{ $user->created_at?->format('d.m.Y') }}</td>
                        <td>
                            @if ($user->trashed())
                                <span class="badge badge-danger">удалён {{ $user->deleted_at->format('d.m.Y') }}</span>
                            @else
                                <span class="badge badge-success">активен</span>
                            @endif
                        </td>
                        <td>
                            @if ($user->trashed())
                                <form action="{{ route('admin.users.restore', $user->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-success btn-sm"><i class="fas fa-trash-restore"></i> Восстановить</button>
                                </form>
                            @else
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" data-confirm="Удалить пользователя «{{ $user->fio }}»?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-user-times"></i> Удалить</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="text-center text-muted">Пользователи не найдены</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer clearfix">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
