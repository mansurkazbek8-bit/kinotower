@extends('admin.layouts.app')

@section('title', $film ? "Отзывы: {$film->name}" : 'Отзывы')
@section('breadcrumbs')
    @if ($film)
        <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></li>
    @endif
    <li class="breadcrumb-item active">Отзывы</li>
@endsection

@php($baseUrl = $film ? route('admin.films.reviews', $film) : route('admin.reviews.index'))

@section('content')
    <div class="card card-primary card-outline card-outline-tabs">
        <div class="card-header p-0 border-bottom-0">
            <ul class="nav nav-tabs">
                @foreach ([null => 'Все', 'pending' => 'На модерации', 'approved' => 'Одобренные'] as $key => $label)
                    <li class="nav-item">
                        <a class="nav-link {{ $status == $key ? 'active' : '' }}" href="{{ $key ? $baseUrl . '?status=' . $key : $baseUrl }}">{{ $label }}</a>
                    </li>
                @endforeach
                @if ($film)
                    <li class="nav-item ml-auto">
                        <a class="nav-link" href="{{ route('admin.reviews.index') }}"><i class="fas fa-list"></i> Отзывы всех фильмов</a>
                    </li>
                @endif
            </ul>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    @unless ($film)<th>Фильм</th>@endunless
                    <th>Пользователь</th>
                    <th>Отзыв</th>
                    <th style="width:130px">Дата</th>
                    <th style="width:120px">Статус</th>
                    <th style="width:200px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        @unless ($film)
                            <td><a href="{{ route('admin.films.reviews', $review->film_id) }}">{{ $review->film->name }}</a></td>
                        @endunless
                        <td>{{ $review->user->fio }}</td>
                        <td>{{ $review->message }}</td>
                        <td>{{ $review->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            @if ($review->is_approved)
                                <span class="badge badge-success">одобрен</span>
                            @else
                                <span class="badge badge-warning">на модерации</span>
                            @endif
                        </td>
                        <td class="actions">
                            @unless ($review->is_approved)
                                <form action="{{ route('admin.reviews.approved', $review) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-success btn-sm"><i class="fas fa-check"></i> Одобрить</button>
                                </form>
                            @endunless
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST" data-confirm="Удалить отзыв #{{ $review->id }}?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted">Отзывов нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($reviews->hasPages())
            <div class="card-footer clearfix">{{ $reviews->links() }}</div>
        @endif
    </div>
@endsection
