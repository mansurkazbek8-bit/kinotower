@extends('admin.layouts.app')

@section('title', $film ? "Оценки: {$film->name}" : 'Оценки')
@section('breadcrumbs')
    @if ($film)
        <li class="breadcrumb-item"><a href="{{ route('admin.films.index') }}">Фильмы</a></li>
        <li class="breadcrumb-item"><a href="{{ route('admin.films.show', $film) }}">{{ $film->name }}</a></li>
    @endif
    <li class="breadcrumb-item active">Оценки</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-3 col-6">
            <div class="info-box">
                <span class="info-box-icon bg-info"><i class="fas fa-list-ol"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Всего оценок</span>
                    <span class="info-box-number">{{ $summary->total }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="info-box">
                <span class="info-box-icon bg-warning"><i class="fas fa-star"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Средний балл</span>
                    <span class="info-box-number">{{ $summary->average ? number_format($summary->average, 1) : '—' }} / 10</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3 class="card-title">{{ $film ? "Оценки фильма «{$film->name}»" : 'Оценки всех фильмов' }}</h3>
            @if ($film)
                <div class="card-tools">
                    <a href="{{ route('admin.ratings.index') }}" class="btn btn-default btn-sm"><i class="fas fa-list"></i> Оценки всех фильмов</a>
                </div>
            @endif
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width:60px">ID</th>
                    @unless ($film)<th>Фильм</th>@endunless
                    <th>Пользователь</th>
                    <th style="width:120px">Балл</th>
                    <th style="width:150px">Дата</th>
                    <th style="width:100px">Действия</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($ratings as $rating)
                    <tr>
                        <td>{{ $rating->id }}</td>
                        @unless ($film)
                            <td><a href="{{ route('admin.films.ratings', $rating->film_id) }}">{{ $rating->film->name }}</a></td>
                        @endunless
                        <td>{{ $rating->user->fio }}</td>
                        <td><i class="fas fa-star text-warning"></i> {{ $rating->ball }}</td>
                        <td>{{ $rating->created_at?->format('d.m.Y H:i') }}</td>
                        <td>
                            <form action="{{ route('admin.ratings.destroy', $rating) }}" method="POST" data-confirm="Удалить оценку #{{ $rating->id }}?">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted">Оценок нет</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($ratings->hasPages())
            <div class="card-footer clearfix">{{ $ratings->links() }}</div>
        @endif
    </div>
@endsection
