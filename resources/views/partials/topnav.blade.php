<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="{{ url('/admin') }}">
            <i class="bi bi-film me-1"></i> CineAdmin
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav"
                aria-controls="topNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="topNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->is('admin') ? 'active' : '' }}" href="{{ url('/admin') }}">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('admin/movies*') ? 'active' : '' }}" href="{{ url('/admin/movies') }}">Movies</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('admin/shows*') ? 'active' : '' }}" href="{{ url('/admin/shows') }}">Shows</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('admin/seats*') ? 'active' : '' }}" href="{{ url('/admin/seats') }}">Seats</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('admin/rewards*') ? 'active' : '' }}" href="{{ url('/admin/rewards') }}">Reward Points</a></li>
            </ul>

            <form class="d-flex me-3" role="search" action="{{ url('/admin/search') }}">
                <input class="form-control form-control-sm me-2" type="search" name="q" placeholder="Search movies, shows…" aria-label="Search">
                <button class="btn btn-sm btn-outline-light" type="submit"><i class="bi bi-search"></i></button>
            </form>

            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://i.pravatar.cc/32" class="rounded-circle me-2" width="28" height="28" alt="avatar">
                        <span>Admin</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ url('/admin/profile') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item" href="{{ url('/admin/settings') }}"><i class="bi bi-gear me-2"></i>Settings</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ url('/logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>
