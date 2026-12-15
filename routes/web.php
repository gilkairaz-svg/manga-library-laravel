<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// index.php: arahkan ke dashboard bila sudah login, selain itu ke login.
Route::get('/', fn () => Auth::check()
    ? redirect()->route('dashboard')
    : redirect()->route('login'))->name('home');

// Hanya untuk tamu (belum login), seperti pengecekan di login.php.
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Registrasi dapat dibuka tamu maupun admin yang sudah login (seperti register.php).
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Tetap GET agar tautan "Logout" di sidebar tidak perlu diubah.
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Setara harus_login().
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('manga')->group(function () {
        Route::get('/', [MangaController::class, 'index'])->name('manga.index');
        Route::get('/tambah', [MangaController::class, 'tambah'])->name('manga.tambah');
        Route::post('/tambah', [MangaController::class, 'simpan']);
        Route::post('/hapus', [MangaController::class, 'hapus'])->name('manga.hapus');
        Route::get('/{id}/edit', [MangaController::class, 'edit'])->whereNumber('id')->name('manga.edit');
        Route::post('/{id}/edit', [MangaController::class, 'update'])->whereNumber('id');
    });
});

// Rute khusus USER (pengguna/pembaca) dengan prefix dan nama terpisah dari admin.
Route::prefix('user')->name('user.')->group(function () {
    Route::get('/', [CatalogController::class, 'home'])->name('home');
    Route::get('/koleksi', [CatalogController::class, 'index'])->name('catalog');
    Route::get('/manga/{id}', [CatalogController::class, 'show'])->whereNumber('id')->name('manga.show');

    Route::middleware('guest:user')->group(function () {
        Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [UserAuthController::class, 'login']);
        Route::get('/register', [UserAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [UserAuthController::class, 'register']);
    });

    Route::middleware('auth:user')->group(function () {
        Route::post('/logout', [UserAuthController::class, 'logout'])->name('logout');
        Route::get('/favorit', [FavoriteController::class, 'index'])->name('favorites.index');
        Route::post('/favorit/{id}', [FavoriteController::class, 'store'])->whereNumber('id')->name('favorites.store');
        Route::delete('/favorit/{id}', [FavoriteController::class, 'destroy'])->whereNumber('id')->name('favorites.destroy');
    });
});

// Kompatibilitas: bookmark/tautan lama berakhiran .php diarahkan ke rute baru.
Route::get('/index.php', fn () => redirect()->route('home'));
Route::get('/login.php', fn () => redirect()->route('login'));
Route::get('/register.php', fn () => redirect()->route('register'));
Route::get('/logout.php', fn () => redirect()->route('logout'));
Route::get('/dashboard.php', fn () => redirect()->route('dashboard'));
Route::get('/manga/index.php', fn (Request $r) => redirect()->route('manga.index', $r->query()));
Route::get('/manga/tambah.php', fn () => redirect()->route('manga.tambah'));
Route::get('/manga/edit.php', fn (Request $r) => redirect()->route('manga.edit', ['id' => max(0, (int) $r->query('id'))]));
