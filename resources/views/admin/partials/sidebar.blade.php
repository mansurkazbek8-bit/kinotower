<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url('admin') }}" class="brand-link">
        <i class="fas fa-film brand-image ml-3 mt-1" style="opacity:.9"></i>
        <span class="brand-text font-weight-light">Kinotower</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-item">
                    <a href="{{ url('admin') }}" class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Главная</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
