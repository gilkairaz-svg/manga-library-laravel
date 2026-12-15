<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Manga Library Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark topbar px-3">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">Manga Library Admin</a>
    <div class="text-white small">Admin: {{ Auth::user()->username }}</div>
</nav>
<div class="d-flex">
    <aside class="sidebar p-3">
        <div class="small text-uppercase text-secondary mb-2">Menu utama</div>
        <a href="{{ route('dashboard') }}">▦ Dashboard</a>
        <a href="{{ route('manga.index') }}">▤ Koleksi Manga</a>
        <a href="{{ route('register') }}">＋ Registrasi Admin</a>
        <hr class="border-secondary">
        <a href="{{ route('logout') }}">↪ Logout</a>
    </aside>
    <main class="content flex-grow-1 p-4">
        <h3 class="mb-4">@yield('judul')</h3>
        @if (session('flash'))
            <div class="alert alert-{{ session('flash')['jenis'] }} alert-dismissible fade show">
                {{ session('flash')['pesan'] }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
