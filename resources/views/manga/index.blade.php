@extends('layouts.app')
@section('judul', 'Koleksi Manga')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form class="d-flex gap-2" method="GET">
        <input class="form-control" name="cari" placeholder="Cari judul manga..." value="{{ $cari }}">
        <button class="btn btn-outline-primary">Cari</button>
        @if ($cari !== '')<a class="btn btn-outline-secondary" href="{{ route('manga.index') }}">Reset</a>@endif
    </form>
    <a class="btn btn-primary" href="{{ route('manga.tambah') }}">+ Tambah Manga</a>
</div>
<div class="card p-3">
<div class="table-responsive">
<table class="table table-hover align-middle">
<thead><tr><th>Sampul</th><th>Judul</th><th>Penulis</th><th>Genre</th><th>Tahun</th><th>Volume</th><th>Aksi</th></tr></thead>
<tbody>
@forelse ($dataManga as $manga)
<tr>
<td>@if ($manga->gambar)<img class="cover-thumb" src="{{ asset('uploads/' . $manga->gambar) }}" alt="Sampul">@else<span class="text-muted">Tidak ada</span>@endif</td>
<td>{{ $manga->judul }}@if ($manga->is_sample)<div><span class="badge text-bg-warning">Data contoh</span></div>@endif</td>
<td>{{ $manga->penulis }}</td><td>{{ $manga->genre }}</td><td>{{ $manga->tahun_terbit }}</td><td>{{ $manga->jumlah_volume }}</td>
<td class="text-nowrap">
<a class="btn btn-sm btn-warning" href="{{ route('manga.edit', ['id' => $manga->id]) }}">Edit</a>
<form class="d-inline" method="POST" action="{{ route('manga.hapus') }}">
@csrf
<input type="hidden" name="id" value="{{ (int) $manga->id }}">
<button class="btn btn-sm btn-danger tombol-hapus">Hapus</button></form>
</td></tr>
@empty
<tr><td colspan="7" class="text-center text-muted">Data manga tidak ditemukan.</td></tr>
@endforelse
</tbody></table></div>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
<small class="text-muted">Halaman {{ $halaman }} dari {{ $totalHalaman }} · Total {{ $totalData }} data · Maksimal 5 data per halaman</small>
<nav><ul class="pagination mb-0">
<li class="page-item {{ $halaman <= 1 ? 'disabled' : '' }}"><a class="page-link" href="?halaman={{ $halaman - 1 }}&cari={{ urlencode($cari) }}">Sebelumnya</a></li>
@for ($i = 1; $i <= $totalHalaman; $i++)
<li class="page-item {{ $i == $halaman ? 'active' : '' }}"><a class="page-link" href="?halaman={{ $i }}&cari={{ urlencode($cari) }}">{{ $i }}</a></li>
@endfor
<li class="page-item {{ $halaman >= $totalHalaman ? 'disabled' : '' }}"><a class="page-link" href="?halaman={{ $halaman + 1 }}&cari={{ urlencode($cari) }}">Berikutnya</a></li>
</ul></nav></div>
</div>
@endsection
