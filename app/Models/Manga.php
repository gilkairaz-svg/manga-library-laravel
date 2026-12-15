<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tabel `manga` milik proyek asli. Struktur tabel tidak diubah.
 */
class Manga extends Model
{
    protected $table = 'manga';

    public $timestamps = false; // dibuat_pada diisi default oleh MySQL

    protected $fillable = [
        'judul', 'penulis', 'genre', 'tahun_terbit',
        'jumlah_volume', 'deskripsi', 'gambar', 'is_sample',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'jumlah_volume' => 'integer',
        'is_sample' => 'boolean',
    ];

    public function favorites(): HasMany
    {
        return $this->hasMany(UserFavorite::class, 'manga_id');
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_favorites', 'manga_id', 'user_id')
            ->withTimestamps();
    }
}
