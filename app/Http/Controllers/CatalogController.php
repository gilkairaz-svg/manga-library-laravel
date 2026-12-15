<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Katalog publik untuk pengguna menjelajahi koleksi manga dari tabel `manga`.
 */
class CatalogController extends Controller
{
    public function home(Request $request)
    {
        $catalog = $this->buildCatalogData($request);
        $totalManga = Manga::count();
        $totalGenre = $catalog['genres']->count();

        return view('user.home', array_merge($catalog, compact('totalManga', 'totalGenre')));
    }

    public function index(Request $request)
    {
        $catalog = $this->buildCatalogData($request);

        return view('user.catalog.index', $catalog);
    }

    public function show(int $id)
    {
        $manga = Manga::findOrFail($id);
        $favoriteIds = $this->currentUserFavoriteIds();
        $isFavorited = in_array($manga->id, $favoriteIds, true);

        $relatedMangas = Manga::query()
            ->where('genre', $manga->genre)
            ->where('id', '!=', $manga->id)
            ->orderByDesc('id')
            ->limit(4)
            ->get();

        return view('user.manga.show', compact('manga', 'isFavorited', 'relatedMangas', 'favoriteIds'));
    }

    private function buildCatalogData(Request $request): array
    {
        $cari = $request->query('cari');
        $cari = is_string($cari) ? trim($cari) : '';

        $genre = $request->query('genre');
        $genre = is_string($genre) ? trim($genre) : '';

        $query = Manga::query();

        if ($cari !== '') {
            $query->where(function ($subQuery) use ($cari) {
                $subQuery->where('judul', 'like', '%' . $cari . '%')
                    ->orWhere('penulis', 'like', '%' . $cari . '%');
            });
        }

        if ($genre !== '') {
            $query->where('genre', $genre);
        }

        $mangas = $query->orderByDesc('id')->paginate(6)->withQueryString();
        $genres = Manga::query()->select('genre')->distinct()->orderBy('genre')->pluck('genre');
        $favoriteIds = $this->currentUserFavoriteIds();

        return compact('mangas', 'genres', 'cari', 'genre', 'favoriteIds');
    }

    private function currentUserFavoriteIds(): array
    {
        $user = Auth::guard('user')->user();
        if (! $user) {
            return [];
        }

        return $user->favorites()->pluck('manga_id')->map(fn ($id) => (int) $id)->all();
    }
}
