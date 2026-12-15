<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\UserFavorite;
use Illuminate\Support\Facades\Auth;

/**
 * Mengelola daftar manga favorit milik user yang sedang login (guard 'user').
 */
class FavoriteController extends Controller
{
    public function index()
    {
        $user = Auth::guard('user')->user();

        $favorites = $user->favoriteMangas()
            ->orderByPivot('created_at', 'desc')
            ->paginate(6);

        $favoriteIds = $user->favorites()->pluck('manga_id')->map(fn ($id) => (int) $id)->all();

        return view('user.favorites.index', compact('favorites', 'favoriteIds'));
    }

    public function store(int $id)
    {
        $manga = Manga::findOrFail($id);
        $user = Auth::guard('user')->user();

        UserFavorite::firstOrCreate([
            'user_id' => $user->id,
            'manga_id' => $manga->id,
        ]);

        return back()->with('flash', [
            'jenis' => 'success',
            'pesan' => '"' . $manga->judul . '" berhasil ditambahkan ke daftar favorit.',
        ]);
    }

    public function destroy(int $id)
    {
        $manga = Manga::findOrFail($id);
        $user = Auth::guard('user')->user();

        UserFavorite::where('user_id', $user->id)
            ->where('manga_id', $manga->id)
            ->delete();

        return back()->with('flash', [
            'jenis' => 'success',
            'pesan' => '"' . $manga->judul . '" dihapus dari daftar favorit.',
        ]);
    }
}
