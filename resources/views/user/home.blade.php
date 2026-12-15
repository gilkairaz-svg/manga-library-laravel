@extends('layouts.user')
@section('judul', 'Beranda')

@section('content')
<section class="hero-banner p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="badge bg-light text-dark mb-2 px-3 py-2 rounded-pill">
                <i class="bi bi-stars text-primary me-1"></i> Portal Koleksi Manga
            </span>
            <h1 class="fw-bold mb-2">Jelajahi Koleksi Manga Favorit Anda</h1>
            <p class="mb-4 text-white-50">
                Temukan berbagai judul manga pilihan, cari berdasarkan judul atau penulis, filter sesuai genre, dan simpan ke daftar favorit pribadi Anda.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <span class="hero-stat-pill">
                    <i class="bi bi-book me-1"></i> {{ $totalManga }} Judul Manga
                </span>
                <span class="hero-stat-pill">
                    <i class="bi bi-tags me-1"></i> {{ $totalGenre }} Genre Tersedia
                </span>
            </div>
        </div>
        <div class="col-lg-4 text-lg-end">
            <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="{{ route('user.catalog') }}" class="btn btn-light fw-semibold">
                    <i class="bi bi-grid me-1"></i> Lihat Semua Koleksi
                </a>
                @auth('user')
                    <a href="{{ route('user.favorites.index') }}" class="btn btn-outline-light">
                        <i class="bi bi-heart-fill me-1"></i> Favorit Saya
                    </a>
                @else
                    <a href="{{ route('user.register') }}" class="btn btn-outline-light">
                        <i class="bi bi-person-plus me-1"></i> Daftar Akun
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <h4 class="fw-bold mb-0">Daftar Koleksi Manga</h4>
    <span class="text-muted small">
        Menampilkan {{ $mangas->count() }} dari {{ $mangas->total() }} manga
    </span>
</div>

@include('user.partials.filter-bar', ['action' => route('user.home')])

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
        <i class="bi bi-journal-x fs-1 text-muted mb-2"></i>
        <h5 class="fw-semibold">Manga tidak ditemukan</h5>
        <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih genre lain.</p>
        <div>
            <a href="{{ route('user.home') }}" class="btn btn-accent">Tampilkan Semua Manga</a>
        </div>
    </div>
@endif
@endsection
