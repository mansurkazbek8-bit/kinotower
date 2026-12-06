@extends('admin.layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="row">
        @foreach ($stats as $stat)
            <div class="col-lg-3 col-6">
                <div class="small-box {{ $stat['color'] }}">
                    <div class="inner">
                        <h3>{{ $stat['count'] }}</h3>
                        <p>{{ $stat['label'] }}</p>
                    </div>
                    <div class="icon"><i class="fas {{ $stat['icon'] }}"></i></div>
                    @if (!empty($stat['url']))
                        <a href="{{ $stat['url'] }}" class="small-box-footer">Подробнее <i class="fas fa-arrow-circle-right"></i></a>
                    @else
                        <span class="small-box-footer">&nbsp;</span>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

    <div class="card">
        <div class="card-header"><h3 class="card-title">Добро пожаловать в админ-панель Kinotower</h3></div>
        <div class="card-body">
            Здесь администратор управляет справочниками (страны, жанры), фильмами,
            пользователями, отзывами и оценками онлайн-кинотеатра.
        </div>
    </div>
@endsection
