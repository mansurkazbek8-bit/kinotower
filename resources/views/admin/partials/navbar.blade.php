<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('admin') }}" class="nav-link">Главная</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        @auth('admin')
            <li class="nav-item d-flex align-items-center mr-3 text-muted">
                <i class="fas fa-user-shield mr-2"></i> {{ auth('admin')->user()->name }}
            </li>
            <li class="nav-item">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm mt-1">
                        <i class="fas fa-sign-out-alt"></i> Выйти
                    </button>
                </form>
            </li>
        @endauth
    </ul>
</nav>
