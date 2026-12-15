<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Beranda') - Manga Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/user.css') }}" rel="stylesheet">
</head>
<body class="user-body">

<nav class="navbar navbar-expand-lg navbar-dark user-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('user.home') }}">
            <i class="bi bi-book-half brand-accent"></i>
            <span>Manga <span class="brand-accent">Library</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#userNavbar" aria-controls="userNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="userNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1 ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.home') ? 'active' : '' }}" href="{{ route('user.home') }}">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.catalog', 'user.manga.show') ? 'active' : '' }}" href="{{ route('user.catalog') }}">
                        <i class="bi bi-collection me-1"></i> Koleksi Manga
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.favorites.*') ? 'active' : '' }}" href="{{ route('user.favorites.index') }}">
                        <i class="bi bi-heart me-1"></i> Favorit
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2 flex-wrap">
                @auth('user')
                    <span class="text-light small me-1">
                        <i class="bi bi-person-circle me-1"></i>
                        <strong>{{ Auth::guard('user')->user()->name }}</strong>
                        <span class="text-secondary">({{ Auth::guard('user')->user()->username }})</span>
                    </span>
                    <form method="POST" action="{{ route('user.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                @else
                    <a class="btn btn-outline-light btn-sm" href="{{ route('user.login') }}">Login</a>
                    <a class="btn btn-accent btn-sm" href="{{ route('user.register') }}">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('flash'))
        <div class="alert alert-{{ session('flash')['jenis'] }} alert-dismissible fade show shadow-sm" role="alert">
            {{ session('flash')['pesan'] }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="user-footer py-3 mt-5">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <span>&copy; {{ date('Y') }} Manga Library. Portal Katalog Pembaca.</span>
        <span class="text-secondary">Jelajahi koleksi manga &amp; simpan favorit Anda.</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
