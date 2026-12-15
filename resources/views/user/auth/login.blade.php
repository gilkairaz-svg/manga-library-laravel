@extends('layouts.user')
@section('judul', 'Login User')

@section('content')
<div class="py-4">
    <div class="card auth-card-user p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="fs-2 text-primary mb-2"><i class="bi bi-person-circle" style="color:#6c63ff;"></i></div>
            <h3 class="fw-bold mb-1">Login User</h3>
            <p class="text-muted small mb-0">Masuk untuk mengelola daftar manga favorit Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('user.login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold" for="username">Username</label>
                <input id="username" type="text" name="username" class="form-control"
                       value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold" for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control"
                       placeholder="Masukkan password" required>
            </div>
            <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">
                <i class="bi bi-box-arrow-in-right me-1"></i> Login
            </button>
        </form>

        <div class="text-center mt-4 small">
            Belum punya akun?
            <a href="{{ route('user.register') }}" class="fw-semibold text-decoration-none" style="color:#6c63ff;">
                Daftar sekarang
            </a>
        </div>
        <div class="text-center mt-2 small">
            <a href="{{ route('user.home') }}" class="text-muted text-decoration-none">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>
@endsection
