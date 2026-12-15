@php
    $isFavorited = in_array((int) $manga->id, $favoriteIds ?? [], true);
@endphp
<div class="col">
    <div class="card h-100 manga-card">
        <div class="manga-cover-wrapper">
            <a href="{{ route('user.manga.show', $manga->id) }}" class="d-block w-100 h-100">
                @if ($manga->gambar)
                    <img class="manga-cover-img" src="{{ asset('uploads/' . $manga->gambar) }}" alt="Sampul {{ $manga->judul }}">
                @else
                    <div class="manga-cover-placeholder">
                        <i class="bi bi-image fs-1 mb-1"></i>
                        <span class="small">Tidak ada sampul</span>
                    </div>
                @endif
            </a>
            <span class="manga-genre-badge">{{ $manga->genre }}</span>
        </div>

        <div class="card-body d-flex flex-column">
            <h5 class="card-title fw-bold mb-1 manga-title-clamp">
                <a href="{{ route('user.manga.show', $manga->id) }}" class="text-decoration-none text-dark">
                    {{ $manga->judul }}
                </a>
            </h5>
            <p class="text-muted small mb-2">
                <i class="bi bi-person me-1"></i> {{ $manga->penulis }}
            </p>
            <div class="d-flex flex-wrap gap-2 mt-auto pt-2 small text-secondary">
                <span><i class="bi bi-calendar3 me-1"></i>{{ $manga->tahun_terbit }}</span>
                <span>&middot;</span>
                <span><i class="bi bi-journals me-1"></i>{{ $manga->jumlah_volume }} Vol.</span>
            </div>
        </div>

        <div class="card-footer bg-white border-top-0 pt-0 pb-3 px-3 d-flex gap-2">
            <a href="{{ route('user.manga.show', $manga->id) }}" class="btn btn-outline-accent btn-sm flex-grow-1">
                <i class="bi bi-eye me-1"></i> Detail
            </a>
            @if ($isFavorited)
                <form method="POST" action="{{ route('user.favorites.destroy', $manga->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus dari Favorit">
                        <i class="bi bi-heart-fill"></i>
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('user.favorites.store', $manga->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm" title="Tambah ke Favorit">
                        <i class="bi bi-heart"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
