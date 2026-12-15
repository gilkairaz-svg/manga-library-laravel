<div class="card border-0 shadow-sm rounded-4 p-3 mb-3">
    <form method="GET" action="{{ $action }}" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="cari" class="form-control border-start-0"
                       placeholder="Cari judul atau penulis manga..." value="{{ $cari }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="genre" class="form-select">
                <option value="">Semua Genre</option>
                @foreach ($genres as $itemGenre)
                    <option value="{{ $itemGenre }}" {{ $genre === $itemGenre ? 'selected' : '' }}>
                        {{ $itemGenre }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-accent flex-grow-1">
                <i class="bi bi-funnel me-1"></i> Filter
            </button>
            @if ($cari !== '' || $genre !== '')
                <a href="{{ $action }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>
</div>

@if ($genres->isNotEmpty())
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ $action . ($cari !== '' ? '?cari=' . urlencode($cari) : '') }}"
           class="genre-chip {{ $genre === '' ? 'active' : '' }}">Semua</a>
        @foreach ($genres as $itemGenre)
            @php
                $queryParams = array_filter(['cari' => $cari, 'genre' => $itemGenre], fn ($v) => $v !== '');
            @endphp
            <a href="{{ $action . '?' . http_build_query($queryParams) }}"
               class="genre-chip {{ $genre === $itemGenre ? 'active' : '' }}">
                {{ $itemGenre }}
            </a>
        @endforeach
    </div>
@endif
