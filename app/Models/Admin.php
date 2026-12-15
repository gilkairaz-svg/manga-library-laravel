<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Tabel `admin` milik proyek asli (kolom: id, username, password, dibuat_pada).
 * Hash password PHP native (password_hash/PASSWORD_DEFAULT = bcrypt) kompatibel
 * langsung dengan Hash::check Laravel, sehingga akun lama tetap bisa login.
 */
class Admin extends Authenticatable
{
    protected $table = 'admin';

    public $timestamps = false; // dibuat_pada diisi default oleh MySQL

    protected $fillable = ['username', 'password'];

    protected $hidden = ['password'];

    // Tabel asli tidak punya kolom remember_token; fitur "ingat saya" tidak ada di versi asli.
    protected $rememberTokenName = '';
}
