<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model akun pengguna (pembaca/pengunjung) pada tabel `users`.
 * Terpisah dari model `Admin` yang menggunakan tabel `admin`.
 */
class User extends Authenticatable
{
    protected $table = 'users';

    protected $fillable = ['name', 'username', 'password'];

    protected $hidden = ['password'];

    // Tabel `users` tidak memakai kolom remember_token.
    protected $rememberTokenName = '';

    public function favorites(): HasMany
    {
        return $this->hasMany(UserFavorite::class, 'user_id');
    }

    public function favoriteMangas(): BelongsToMany
    {
        return $this->belongsToMany(Manga::class, 'user_favorites', 'user_id', 'manga_id')
            ->withTimestamps();
    }

    public function hasFavorited(int $mangaId): bool
    {
        return $this->favorites()->where('manga_id', $mangaId)->exists();
    }
}
