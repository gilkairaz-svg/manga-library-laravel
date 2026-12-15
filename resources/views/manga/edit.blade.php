@extends('layouts.app')
@section('judul', 'Edit Manga')
@section('content')
@if ($pesan)<div class="alert alert-danger">{{ $pesan }}</div>@endif
<div class="card p-4" style="max-width:850px">
<form method="POST" enctype="multipart/form-data">
@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Judul Manga</label><input class="form-control" name="judul" value="{{ $manga->judul }}" required></div>
<div class="col-md-6"><label class="form-label">Penulis</label><input class="form-control" name="penulis" value="{{ $manga->penulis }}" required></div>
<div class="col-md-6"><label class="form-label">Genre</label><input class="form-control" name="genre" value="{{ $manga->genre }}" required></div>
<div class="col-md-3"><label class="form-label">Tahun Terbit</label><input class="form-control" type="number" name="tahun_terbit" value="{{ $manga->tahun_terbit }}" required></div>
<div class="col-md-3"><label class="form-label">Jumlah Volume</label><input class="form-control" type="number" min="1" name="jumlah_volume" value="{{ $manga->jumlah_volume }}" required></div>
<div class="col-12"><label class="form-label">Deskripsi Singkat</label><textarea class="form-control" name="deskripsi" rows="3" required>{{ $manga->deskripsi }}</textarea></div>
<div class="col-12"><label class="form-label">Sampul saat ini</label><br>@if ($manga->gambar)<img class="cover-preview mb-2" src="{{ asset('uploads/' . $manga->gambar) }}">@endif<input class="form-control" type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"><small class="text-muted">Kosongkan jika tidak ingin mengganti sampul.</small></div>
</div><div class="mt-4"><button class="btn btn-primary">Simpan Perubahan</button> <a class="btn btn-secondary" href="{{ route('manga.index') }}">Batal</a></div>
</form></div>
@endsection
