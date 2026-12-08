<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход | Kinotower</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
<div class="kt-login">
    <div class="kt-login-side">
        <div class="kt-login-brand">
            <span class="kt-logo"><i class="fas fa-play"></i></span> Kinotower
        </div>
        <div>
            <h2>Управляйте онлайн-кинотеатром в одном месте</h2>
            <p>Фильмы, жанры, страны, пользователи, отзывы и оценки — всё в админ-панели Kinotower.</p>
            <div class="kt-login-strip">
                @foreach ([1, 7, 9, 21, 19] as $n)
                    <img src="{{ asset(sprintf('posters/film-%02d.jpg', $n)) }}" alt="">
                @endforeach
            </div>
        </div>
        <small style="opacity:.7">&copy; {{ date('Y') }} Kinotower</small>
    </div>

    <div class="kt-login-form">
        <div class="kt-login-card">
            <h1 class="mb-1">Вход в админ-панель</h1>
            <p class="text-muted mb-4">Введите email и пароль администратора</p>

            @if ($errors->any())
                <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <div class="kt-field">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@kinotower.kz" required autofocus>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">Пароль</label>
                    <div class="kt-field">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                    </div>
                </div>
                <div class="custom-control custom-checkbox mb-4">
                    <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                    <label class="custom-control-label" for="remember">Запомнить меня</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Войти <i class="fas fa-arrow-right ml-1"></i></button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
