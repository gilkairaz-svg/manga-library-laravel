@extends('layouts.app')
@section('judul', 'Tambah Manga')
@section('content')
@if ($pesan)<div class="alert alert-danger">{{ $pesan }}</div>@endif
<div class="card p-4" style="max-width:850px">
<form method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Judul Manga</label><input class="form-control" name="judul" value="{{ $data['judul'] }}" required></div>
<div class="col-md-6"><label class="form-label">Penulis</label><input class="form-control" name="penulis" value="{{ $data['penulis'] }}" required></div>
<div class="col-md-6"><label class="form-label">Genre</label><input class="form-control" name="genre" value="{{ $data['genre'] }}" placeholder="Contoh: Action" required></div>
<div class="col-md-3"><label class="form-label">Tahun Terbit</label><input class="form-control" type="number" name="tahun_terbit" value="{{ $data['tahun_terbit'] }}" required></div>
<div class="col-md-3"><label class="form-label">Jumlah Volume</label><input class="form-control" type="number" min="1" name="jumlah_volume" value="{{ $data['jumlah_volume'] }}" required></div>
<div class="col-12"><label class="form-label">Deskripsi Singkat</label><textarea class="form-control" name="deskripsi" rows="3" required>{{ $data['deskripsi'] }}</textarea></div>
<div class="col-12"><label class="form-label">Gambar Sampul (JPG/PNG/WEBP, maks. 2 MB)</label><input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" required></div>
</div><div class="mt-4"><button class="btn btn-primary">Simpan Manga</button> <a class="btn btn-secondary" href="{{ route('manga.index') }}">Batal</a></div>
</form></div>
@endsection
