@extends('layouts.app')
@section('judul', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6"><div class="card stat-card p-3"><div class="text-muted">Jumlah koleksi manga</div><div class="display-6 fw-bold">{{ $jumlahManga }}</div></div></div>
    <div class="col-md-6"><div class="card stat-card p-3"><div class="text-muted">Jumlah akun admin</div><div class="display-6 fw-bold">{{ $jumlahAdmin }}</div></div></div>
</div>
<div class="card p-3">
    <h5>Jumlah manga berdasarkan genre</h5>
    @if ($genreList->count() > 0)
    <div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Genre</th><th>Jumlah</th></tr></thead><tbody>
    @foreach ($genreList as $genre)
        <tr><td>{{ $genre->genre }}</td><td>{{ $genre->total }}</td></tr>
    @endforeach
    </tbody></table></div>
    @else<p class="text-muted mb-0">Belum ada data manga.</p>@endif
</div>
@endsection
