<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin - Manga Library</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
</head>
<body class="login-page">
<div class="card login-card shadow-lg p-4">
    <h3 class="text-center mb-1">Manga Library</h3>
    <p class="text-center text-muted mb-4">Login khusus admin</p>
    @if ($pesan)<div class="alert alert-danger">{{ $pesan }}</div>@endif
    <form method="POST">
        @csrf
        <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required></div>
        <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
        <button class="btn btn-primary w-100">Login</button>
    </form>
    <div class="text-center mt-3 small">Belum punya akun? <a href="{{ route('register') }}">Registrasi admin</a></div>
    <div class="alert alert-light small mt-3 mb-0">Akun awal: <b>admin</b> / <b>admin123</b></div>
</div>
</body></html>
