@extends('layouts.user')
@section('judul', 'Koleksi Manga')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h3 class="fw-bold mb-1">Koleksi Manga</h3>
        <p class="text-muted mb-0">Telusuri seluruh katalog manga yang tersedia di Manga Library.</p>
    </div>
    <span class="badge text-bg-light border px-3 py-2">
        Total: {{ $mangas->total() }} manga
    </span>
</div>

@include('user.partials.filter-bar', ['action' => route('user.catalog')])

@if ($mangas->count() > 0)
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach ($mangas as $manga)
            @include('user.partials.manga-card', ['manga' => $manga, 'favoriteIds' => $favoriteIds])
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $mangas->links() }}
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <i class="bi bi-search fs-1 text-muted mb-2"></i>
        <h5 class="fw-semibold">Tidak ada hasil yang cocok</h5>
        <p class="text-muted mb-3">Kata kunci atau filter genre yang Anda pilih belum menghasilkan data.</p>
        <div>
            <a href="{{ route('user.catalog') }}" class="btn btn-accent">Reset Pencarian</a>
        </div>
    </div>
@endif
@endsection
