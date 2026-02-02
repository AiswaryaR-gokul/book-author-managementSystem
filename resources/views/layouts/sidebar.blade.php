<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ url('/') }}" class="brand-link">
        <span class="brand-text font-weight-light ml-3">Admin Panel</span>
    </a>

    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                <li class="nav-item">
                    <a href="{{ route('authors.index') }}"
                       class="nav-link {{ request()->is('authors*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user"></i>
                        <p>Authors</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('books.index') }}"
                       class="nav-link {{ request()->is('books*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-book"></i>
                        <p>Books</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
