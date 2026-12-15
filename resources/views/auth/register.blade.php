<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registrasi Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="{{ asset('assets/css/style.css') }}" rel="stylesheet"></head>
<body class="login-page"><div class="card login-card shadow-lg p-4">
<h3 class="text-center">Registrasi Admin</h3><p class="text-center text-muted">Buat akun admin baru</p>
@if ($pesan)<div class="alert alert-{{ $jenisPesan }}">{{ $pesan }}</div>@endif
<form method="POST">
@csrf
<div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required minlength="3"></div>
<div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required minlength="6"></div>
<div class="mb-3"><label class="form-label">Konfirmasi Password</label><input class="form-control" type="password" name="konfirmasi" required></div>
<button class="btn btn-primary w-100">Daftar</button></form>
<div class="text-center mt-3"><a href="{{ route('login') }}">Kembali ke login</a></div></div></body></html>
