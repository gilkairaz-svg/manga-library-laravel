<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model relasi favorit antara `users` dan `manga` pada tabel `user_favorites`.
 */
class UserFavorite extends Model
{
    protected $table = 'user_favorites';

    protected $fillable = ['user_id', 'manga_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function manga(): BelongsTo
    {
        return $this->belongsTo(Manga::class, 'manga_id');
    }
}
