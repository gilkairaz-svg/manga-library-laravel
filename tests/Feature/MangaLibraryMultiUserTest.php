<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Manga;
use App\Models\User;
use App\Models\UserFavorite;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MangaLibraryMultiUserTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Buat tabel legacy (admin & manga) pada SQLite in-memory sebelum menjalankan migrasi tambahan.
        Schema::dropIfExists('user_favorites');
        Schema::dropIfExists('users');
        Schema::dropIfExists('manga');
        Schema::dropIfExists('admin');

        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username', 50)->unique();
            $table->string('password', 255);
            $table->timestamp('dibuat_pada')->useCurrent();
        });

        Schema::create('manga', function (Blueprint $table) {
            $table->increments('id');
            $table->string('judul', 150);
            $table->string('penulis', 100);
            $table->string('genre', 80);
            $table->integer('tahun_terbit');
            $table->integer('jumlah_volume');
            $table->text('deskripsi');
            $table->string('gambar', 255)->nullable();
            $table->boolean('is_sample')->default(false);
            $table->timestamp('dibuat_pada')->useCurrent();
        });

        $this->artisan('migrate');
    }

    private function seedSampleMangas(): array
    {
        $items = [
            ['Demon Slayer', 'Koyoharu Gotouge', 'Action', 2016, 23, 'Kisah Tanjiro melawan iblis.', 'kimetsu-no-yaiba.jpg'],
            ['Death Note', 'Tsugumi Ohba', 'Mystery', 2003, 12, 'Buku catatan kematian.', 'death-note.jpg'],
            ['Noragami', 'Adachitoka', 'Fantasy', 2010, 27, 'Dewa pengantar Yato.', 'noragami.jpg'],
            ['Jujutsu Kaisen', 'Gege Akutami', 'Action', 2018, 30, 'Penyihir jujutsu melawan kutukan.', 'jujutsu-kaisen.jpg'],
            ['Naruto', 'Masashi Kishimoto', 'Adventure', 1999, 72, 'Perjalanan ninja Konoha.', 'naruto.webp'],
            ['One Piece', 'Eiichiro Oda', 'Adventure', 1997, 100, 'Petualangan bajak laut Topi Jerami.', 'kimetsu-no-yaiba.jpg'],
            ['Bleach', 'Tite Kubo', 'Action', 2001, 74, 'Shinigami pelindung dunia.', 'death-note.jpg'],
        ];

        $created = [];
        foreach ($items as [$judul, $penulis, $genre, $tahun, $vol, $desk, $gambar]) {
            $created[] = Manga::create([
                'judul' => $judul,
                'penulis' => $penulis,
                'genre' => $genre,
                'tahun_terbit' => $tahun,
                'jumlah_volume' => $vol,
                'deskripsi' => $desk,
                'gambar' => $gambar,
                'is_sample' => true,
            ]);
        }

        return $created;
    }

    public function test_user_registration_and_unique_username_validation(): void
    {
        $response = $this->post('/user/register', [
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect(route('user.login'));
        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'username' => 'budisantoso',
        ]);

        $user = User::where('username', 'budisantoso')->firstOrFail();
        $this->assertNotEquals('rahasia123', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));

        // Username duplikat tidak boleh didaftarkan kembali.
        $duplicate = $this->from('/user/register')->post('/user/register', [
            'name' => 'Budi Kedua',
            'username' => 'budisantoso',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $duplicate->assertRedirect('/user/register');
        $duplicate->assertSessionHasErrors('username');
        $this->assertSame(1, User::where('username', 'budisantoso')->count());
    }

    public function test_user_login_logout_and_guard_separation(): void
    {
        $admin = Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        $user = User::create([
            'name' => 'Siti Aminah',
            'username' => 'sitiaminah',
            'password' => Hash::make('password123'),
        ]);

        // Akun admin tidak boleh bisa login di halaman user.
        $adminOnUserLogin = $this->post('/user/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
        $adminOnUserLogin->assertSessionHasErrors('login');
        $this->assertFalse(Auth::guard('user')->check());

        // User login berhasil dan diarahkan ke halaman utama user.
        $userLogin = $this->post('/user/login', [
            'username' => 'sitiaminah',
            'password' => 'password123',
        ]);
        $userLogin->assertRedirect(route('user.home'));
        $this->assertTrue(Auth::guard('user')->check());
        $this->assertFalse(Auth::guard('web')->check());

        // User tidak dapat mengakses dashboard & CRUD admin.
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/manga')->assertRedirect(route('login'));
        $this->get('/manga/tambah')->assertRedirect(route('login'));
        $this->post('/manga/tambah', [])->assertRedirect(route('login'));
        $this->post('/manga/hapus', ['id' => 1])->assertRedirect(route('login'));

        // Akun user tidak boleh bisa login di halaman admin.
        $userOnAdminLogin = $this->post('/login', [
            'username' => 'sitiaminah',
            'password' => 'password123',
        ]);
        $userOnAdminLogin->assertOk();
        $userOnAdminLogin->assertSee('Username atau password salah.');
        $this->assertFalse(Auth::guard('web')->check());

        // User logout berhasil.
        $this->post('/user/logout')->assertRedirect(route('user.home'));
        $this->assertFalse(Auth::guard('user')->check());
    }

    public function test_admin_login_dashboard_and_crud_still_work(): void
    {
        $admin = Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);
        $mangas = $this->seedSampleMangas();

        $login = $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ]);
        $login->assertRedirect(route('dashboard'));
        $this->assertTrue(Auth::guard('web')->check());

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Jumlah koleksi manga')
            ->assertSee((string) count($mangas));

        $this->get('/manga')
            ->assertOk()
            ->assertSee('Bleach');

        // Admin hanya terautentikasi di guard 'web', bukan 'user'.
        $this->assertFalse(Auth::guard('user')->check());
        $this->get('/user/favorit')->assertRedirect(route('user.login'));
    }

    public function test_admin_can_create_edit_and_delete_manga(): void
    {
        $admin = Admin::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
        ]);
        $this->actingAs($admin, 'web');

        $tmpCover = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_sampul_' . uniqid() . '.jpg';
        copy(public_path('uploads/death-note.jpg'), $tmpCover);
        $fakeCover = new UploadedFile($tmpCover, 'sampul.jpg', 'image/jpeg', null, true);

        $create = $this->post('/manga/tambah', [
            'judul' => 'Chainsaw Man',
            'penulis' => 'Tatsuki Fujimoto',
            'genre' => 'Action',
            'tahun_terbit' => '2018',
            'jumlah_volume' => '18',
            'deskripsi' => 'Pemburu iblis Denji.',
            'gambar' => $fakeCover,
        ]);

        $create->assertRedirect(route('manga.index'));
        $manga = Manga::where('judul', 'Chainsaw Man')->firstOrFail();

        // Pastikan gambar yang diupload ada dan dibersihkan setelah test hapus.
        $this->assertFileExists(public_path('uploads/' . $manga->gambar));

        $this->post('/manga/' . $manga->id . '/edit', [
            'judul' => 'Chainsaw Man Part 2',
            'penulis' => 'Tatsuki Fujimoto',
            'genre' => 'Action',
            'tahun_terbit' => '2018',
            'jumlah_volume' => '19',
            'deskripsi' => 'Lanjutan kisah Denji.',
        ])->assertRedirect(route('manga.index'));

        $this->assertDatabaseHas('manga', [
            'id' => $manga->id,
            'judul' => 'Chainsaw Man Part 2',
            'jumlah_volume' => 19,
        ]);

        $gambarPath = public_path('uploads/' . $manga->gambar);
        $this->post('/manga/hapus', ['id' => $manga->id])
            ->assertRedirect(route('manga.index'));

        $this->assertDatabaseMissing('manga', ['id' => $manga->id]);
        $this->assertFileDoesNotExist($gambarPath);
    }

    public function test_admin_registration_and_ui_layout_separation(): void
    {
        // Registrasi admin baru tetap berjalan tanpa mengganggu tabel users.
        $this->post('/register', [
            'username' => 'admin2',
            'password' => 'admin123',
            'konfirmasi' => 'admin123',
        ])->assertOk()->assertSee('Registrasi berhasil');

        $this->assertDatabaseHas('admin', ['username' => 'admin2']);
        $this->assertDatabaseMissing('users', ['username' => 'admin2']);

        // Halaman user tidak menampilkan menu/sidebar admin.
        $this->get('/user')
            ->assertOk()
            ->assertSee('Beranda')
            ->assertSee('Koleksi Manga')
            ->assertSee('Favorit')
            ->assertDontSee('Registrasi Admin')
            ->assertDontSee('Manga Library Admin');

        // Login sebagai user menampilkan nama user dan tombol Logout di navbar user.
        $user = User::create([
            'name' => 'Rina Putri',
            'username' => 'rinaputri',
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($user, 'user')
            ->get('/user')
            ->assertOk()
            ->assertSee('Rina Putri')
            ->assertSee('Logout')
            ->assertDontSee('Registrasi Admin');
    }

    public function test_sample_cover_files_exist_in_public_uploads(): void
    {
        foreach (['death-note.jpg', 'jujutsu-kaisen.jpg', 'kimetsu-no-yaiba.jpg', 'naruto.webp', 'noragami.jpg'] as $file) {
            $this->assertFileExists(public_path('uploads/' . $file));
        }
    }

    public function test_catalog_search_genre_filter_pagination_and_detail(): void
    {
        $mangas = $this->seedSampleMangas();

        // Halaman utama user menampilkan katalog + pagination (7 data -> 6 di halaman 1).
        $home = $this->get('/user');
        $home->assertOk()
            ->assertSee('Bleach')
            ->assertSee('One Piece')
            ->assertSee('Eiichiro Oda')
            ->assertDontSee('Demon Slayer');

        // Halaman 2 menampilkan item ke-7.
        $this->get('/user?page=2')
            ->assertOk()
            ->assertSee('Demon Slayer')
            ->assertSee('Koyoharu Gotouge');

        // Pencarian berdasarkan judul atau penulis.
        $this->get('/user/koleksi?cari=Kishimoto')
            ->assertOk()
            ->assertSee('Naruto')
            ->assertDontSee('Bleach');

        // Filter berdasarkan genre.
        $this->get('/user/koleksi?genre=Mystery')
            ->assertOk()
            ->assertSee('Death Note')
            ->assertDontSee('Naruto');

        // Detail manga menampilkan informasi lengkap dan sampul.
        $deathNote = $mangas[1];
        $this->get('/user/manga/' . $deathNote->id)
            ->assertOk()
            ->assertSee('Death Note')
            ->assertSee('Tsugumi Ohba')
            ->assertSee('Mystery')
            ->assertSee('2003')
            ->assertSee('12 Volume')
            ->assertSee('Buku catatan kematian.')
            ->assertSee('uploads/' . $deathNote->gambar);
    }

    public function test_favorites_require_login_and_are_isolated_per_user(): void
    {
        $mangas = $this->seedSampleMangas();
        $mangaA = $mangas[0];
        $mangaB = $mangas[1];

        // Guest diarahkan ke halaman login user saat mengakses atau menggunakan favorit.
        $this->get('/user/favorit')->assertRedirect(route('user.login'));
        $this->post('/user/favorit/' . $mangaA->id)->assertRedirect(route('user.login'));
        $this->delete('/user/favorit/' . $mangaA->id)->assertRedirect(route('user.login'));

        $userA = User::create([
            'name' => 'User A',
            'username' => 'user_a',
            'password' => Hash::make('secret123'),
        ]);
        $userB = User::create([
            'name' => 'User B',
            'username' => 'user_b',
            'password' => Hash::make('secret123'),
        ]);

        // User A menambahkan mangaA ke favorit (termasuk percobaan duplikat).
        $this->actingAs($userA, 'user')
            ->post('/user/favorit/' . $mangaA->id)
            ->assertRedirect();
        $this->actingAs($userA, 'user')
            ->post('/user/favorit/' . $mangaA->id)
            ->assertRedirect();

        $this->assertSame(1, UserFavorite::where('user_id', $userA->id)->where('manga_id', $mangaA->id)->count());

        $this->actingAs($userA, 'user')
            ->get('/user/favorit')
            ->assertOk()
            ->assertSee($mangaA->judul)
            ->assertDontSee($mangaB->judul);

        // User B tidak melihat favorit milik User A dan tidak bisa menghapusnya.
        $this->actingAs($userB, 'user')
            ->get('/user/favorit')
            ->assertOk()
            ->assertDontSee($mangaA->judul)
            ->assertSee('Daftar favorit Anda masih kosong');

        $this->actingAs($userB, 'user')
            ->delete('/user/favorit/' . $mangaA->id)
            ->assertRedirect();

        $this->assertDatabaseHas('user_favorites', [
            'user_id' => $userA->id,
            'manga_id' => $mangaA->id,
        ]);

        // User A menghapus favorit miliknya sendiri.
        $this->actingAs($userA, 'user')
            ->delete('/user/favorit/' . $mangaA->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('user_favorites', [
            'user_id' => $userA->id,
            'manga_id' => $mangaA->id,
        ]);
    }
}
