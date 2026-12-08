<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ url('admin') }}" class="nav-link">Панель управления</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">
        @auth('admin')
            @php($admin = auth('admin')->user())
            <li class="nav-item kt-user">
                <span class="kt-avatar">{{ mb_strtoupper(mb_substr($admin->name, 0, 1)) }}</span>
                <span class="d-none d-md-inline">{{ $admin->name }}</span>
            </li>
            <li class="nav-item">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Выйти
                    </button>
                </form>
            </li>
        @endauth
    </ul>
</nav>
