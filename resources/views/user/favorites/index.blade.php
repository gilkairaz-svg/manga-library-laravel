@extends('layouts.user')
@section('judul', 'Manga Favorit Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Manga Favorit Saya</h3>
        <p class="text-muted mb-0">Daftar manga yang telah Anda simpan ke koleksi favorit pribadi.</p>
    </div>
    <span class="badge text-bg-danger px-3 py-2">
        <i class="bi bi-heart-fill me-1"></i> {{ $favorites->total() }} Favorit
    </span>
</div>

@if ($favorites->count() > 0)
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
        @foreach ($favorites as $manga)
            @include('user.partials.manga-card', ['manga' => $manga, 'favoriteIds' => $favoriteIds])
        @endforeach
    </div>

    <div class="mt-4 d-flex justify-content-center">
        {{ $favorites->links() }}
    </div>
@else
    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
        <i class="bi bi-heart fs-1 text-muted mb-2"></i>
        <h5 class="fw-semibold">Daftar favorit Anda masih kosong</h5>
        <p class="text-muted mb-3">Jelajahi koleksi manga dan tekan tombol Favorit untuk menyimpannya di sini.</p>
        <div>
            <a href="{{ route('user.catalog') }}" class="btn btn-accent">
                <i class="bi bi-collection me-1"></i> Jelajahi Koleksi Manga
            </a>
        </div>
    </div>
@endif
@endsection
