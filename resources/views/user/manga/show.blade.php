@extends('layouts.user')
@section('judul', $manga->judul)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('user.home') }}" class="text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item"><a href="{{ route('user.catalog') }}" class="text-decoration-none">Koleksi Manga</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $manga->judul }}</li>
    </ol>
</nav>

<div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-5">
    <div class="row g-4 align-items-start">
        <div class="col-md-4 col-lg-3">
            <div class="detail-cover-box">
                @if ($manga->gambar)
                    <img src="{{ asset('uploads/' . $manga->gambar) }}" alt="Sampul {{ $manga->judul }}">
                @else
                    <div class="manga-cover-placeholder">
                        <i class="bi bi-image fs-1 mb-1"></i>
                        <span class="small">Tidak ada sampul</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-md-8 col-lg-9">
            <span class="badge rounded-pill text-bg-dark mb-2 px-3 py-2">{{ $manga->genre }}</span>
            <h2 class="fw-bold mb-3">{{ $manga->judul }}</h2>

            <div class="row g-3 mb-4">
                <div class="col-sm-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted">Penulis</div>
                        <div class="fw-semibold">{{ $manga->penulis }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted">Genre</div>
                        <div class="fw-semibold">{{ $manga->genre }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted">Tahun Terbit</div>
                        <div class="fw-semibold">{{ $manga->tahun_terbit }}</div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted">Jumlah Volume</div>
                        <div class="fw-semibold">{{ $manga->jumlah_volume }} Volume</div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <h6 class="fw-bold text-uppercase text-muted small mb-2">Deskripsi Manga</h6>
                <p class="mb-0 lh-lg">{!! nl2br(e($manga->deskripsi)) !!}</p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if ($isFavorited)
                    <form method="POST" action="{{ route('user.favorites.destroy', $manga->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-heart-fill me-1"></i> Hapus dari Favorit
                        </button>
                    </form>
                @else
                    <form method="POST" action="{{ route('user.favorites.store', $manga->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-accent">
                            <i class="bi bi-heart me-1"></i> Tambah ke Favorit
                        </button>
                    </form>
                @endif

                <a href="{{ route('user.catalog') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Koleksi
                </a>
            </div>
        </div>
    </div>
</div>

@if ($relatedMangas->isNotEmpty())
    <section>
        <h4 class="fw-bold mb-3">Manga Serupa ({{ $manga->genre }})</h4>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            @foreach ($relatedMangas as $related)
                @include('user.partials.manga-card', ['manga' => $related, 'favoriteIds' => $favoriteIds])
            @endforeach
        </div>
    </section>
@endif
@endsection
