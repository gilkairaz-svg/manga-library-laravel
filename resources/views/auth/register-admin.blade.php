@extends('layouts.app')
@section('judul', 'Registrasi Admin')
@section('content')
@if ($pesan)<div class="alert alert-{{ $jenisPesan }}">{{ $pesan }}</div>@endif
<div class="card p-4" style="max-width:600px">
    <p>Form ini digunakan untuk menambahkan akun admin baru.</p>
    <form method="POST">
        @csrf
        <div class="mb-3"><label class="form-label">Username</label><input class="form-control" name="username" required minlength="3"></div>
        <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required minlength="6"></div>
        <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input class="form-control" type="password" name="konfirmasi" required></div>
        <button class="btn btn-primary">Daftarkan Admin</button>
    </form>
</div>
@endsection
