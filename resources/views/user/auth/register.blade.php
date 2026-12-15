@extends('layouts.user')
@section('judul', 'Registrasi User')

@section('content')
<div class="py-4">
    <div class="card auth-card-user p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="fs-2 mb-2"><i class="bi bi-person-plus" style="color:#6c63ff;"></i></div>
            <h3 class="fw-bold mb-1">Registrasi User</h3>
            <p class="text-muted small mb-0">Buat akun baru untuk menyimpan manga favorit Anda</p>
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

        <form method="POST" action="{{ route('user.register') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold" for="name">Nama Lengkap</label>
                <input id="name" type="text" name="name" class="form-control"
                       value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required minlength="2" maxlength="100">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="username">Username</label>
                <input id="username" type="text" name="username" class="form-control"
                       value="{{ old('username') }}" placeholder="Minimal 3 karakter, tanpa spasi" required minlength="3" maxlength="50">
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control"
                       placeholder="Minimal 6 karakter" required minlength="6">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold" for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control"
                       placeholder="Ulangi password" required minlength="6">
            </div>
            <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">
                <i class="bi bi-check-circle me-1"></i> Daftar
            </button>
        </form>

        <div class="text-center mt-4 small">
            Sudah punya akun?
            <a href="{{ route('user.login') }}" class="fw-semibold text-decoration-none" style="color:#6c63ff;">
                Login di sini
            </a>
        </div>
    </div>
</div>
@endsection
