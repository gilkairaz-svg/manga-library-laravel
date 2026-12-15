<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Support\Sampul;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

/**
 * Padanan manga/index.php, tambah.php, edit.php, dan hapus.php.
 */
class MangaController extends Controller
{
    public function index(Request $request)
    {
        $perHalaman = 5;
        $halaman = max(1, (int) $request->query('halaman', 1));
        $cari = $request->query('cari');
        $cari = is_string($cari) ? trim($cari) : '';

        $query = Manga::query();
        if ($cari !== '') {
            $query->where('judul', 'like', '%' . $cari . '%');
        }

        $totalData = (clone $query)->count();
        $totalHalaman = max(1, (int) ceil($totalData / $perHalaman));
        if ($halaman > $totalHalaman) {
            $halaman = $totalHalaman;
        }
        $offset = ($halaman - 1) * $perHalaman;

        $dataManga = $query->orderByDesc('id')->offset($offset)->limit($perHalaman)->get();

        return view('manga.index', compact('dataManga', 'halaman', 'totalHalaman', 'totalData', 'cari'));
    }

    public function tambah()
    {
        return view('manga.tambah', [
            'pesan' => '',
            'data' => ['judul' => '', 'penulis' => '', 'genre' => '', 'tahun_terbit' => '', 'jumlah_volume' => '', 'deskripsi' => ''],
        ]);
    }

    public function simpan(Request $request)
    {
        $pesan = '';
        $data = ['judul' => '', 'penulis' => '', 'genre' => '', 'tahun_terbit' => '', 'jumlah_volume' => '', 'deskripsi' => ''];
        foreach ($data as $kolom => $nilai) {
            $data[$kolom] = $this->teks($request, $kolom);
        }

        if (in_array('', $data, true)) {
            $pesan = 'Semua kolom informasi wajib diisi.';
        } elseif (! ctype_digit($data['tahun_terbit']) || ! ctype_digit($data['jumlah_volume'])) {
            $pesan = 'Tahun dan jumlah volume harus berupa angka.';
        } else {
            $upload = Sampul::upload($request->file('gambar'));
            if (! $upload['berhasil']) {
                $pesan = $upload['pesan'];
            } else {
                try {
                    Manga::create([
                        'judul' => $data['judul'],
                        'penulis' => $data['penulis'],
                        'genre' => $data['genre'],
                        'tahun_terbit' => (int) $data['tahun_terbit'],
                        'jumlah_volume' => (int) $data['jumlah_volume'],
                        'deskripsi' => $data['deskripsi'],
                        'gambar' => $upload['nama'],
                        'is_sample' => 0,
                    ]);

                    return redirect()->route('manga.index')
                        ->with('flash', ['jenis' => 'success', 'pesan' => 'Manga berhasil ditambahkan.']);
                } catch (QueryException $e) {
                    Sampul::hapus($upload['nama']);
                    $pesan = 'Data gagal disimpan ke database.';
                }
            }
        }

        return view('manga.tambah', compact('pesan', 'data'));
    }

    public function edit(int $id)
    {
        $manga = Manga::find($id);
        if (! $manga) {
            return $this->tidakDitemukan();
        }

        return view('manga.edit', ['manga' => $manga, 'pesan' => '']);
    }

    public function update(Request $request, int $id)
    {
        $manga = Manga::find($id);
        if (! $manga) {
            return $this->tidakDitemukan();
        }

        $pesan = '';
        $judul = $this->teks($request, 'judul');
        $penulis = $this->teks($request, 'penulis');
        $genre = $this->teks($request, 'genre');
        $tahun = (int) $this->teks($request, 'tahun_terbit');
        $volume = (int) $this->teks($request, 'jumlah_volume');
        $deskripsi = $this->teks($request, 'deskripsi');
        $gambarLama = $manga->gambar;
        $gambarBaru = $gambarLama;

        if ($judul === '' || $penulis === '' || $genre === '' || $deskripsi === '' || $tahun < 1 || $volume < 1) {
            $pesan = 'Periksa kembali semua kolom.';
        } else {
            $file = $request->file('gambar');
            if ($file !== null) {
                $upload = Sampul::upload($file);
                if (! $upload['berhasil']) {
                    $pesan = $upload['pesan'];
                } else {
                    $gambarBaru = $upload['nama'];
                }
            }

            if ($pesan === '') {
                try {
                    $manga->update([
                        'judul' => $judul,
                        'penulis' => $penulis,
                        'genre' => $genre,
                        'tahun_terbit' => $tahun,
                        'jumlah_volume' => $volume,
                        'deskripsi' => $deskripsi,
                        'gambar' => $gambarBaru,
                    ]);
                    if ($gambarBaru !== $gambarLama) {
                        Sampul::hapus($gambarLama);
                    }

                    return redirect()->route('manga.index')
                        ->with('flash', ['jenis' => 'success', 'pesan' => 'Data manga berhasil diperbarui.']);
                } catch (QueryException $e) {
                    if ($gambarBaru !== $gambarLama) {
                        Sampul::hapus($gambarBaru);
                    }
                    $pesan = 'Perubahan gagal disimpan.';
                }
            }
        }

        // Tampilkan kembali form dengan nilai yang baru saja diisi (perilaku asli).
        $manga->forceFill([
            'judul' => $judul, 'penulis' => $penulis, 'genre' => $genre,
            'tahun_terbit' => $tahun, 'jumlah_volume' => $volume,
            'deskripsi' => $deskripsi, 'gambar' => $gambarBaru,
        ]);

        return view('manga.edit', compact('manga', 'pesan'));
    }

    public function hapus(Request $request)
    {
        $manga = Manga::find((int) $request->input('id', 0));

        if ($manga) {
            try {
                $manga->delete();
                Sampul::hapus($manga->gambar);
                $flash = ['jenis' => 'success', 'pesan' => 'Data manga berhasil dihapus.'];
            } catch (QueryException $e) {
                $flash = ['jenis' => 'danger', 'pesan' => 'Data manga gagal dihapus.'];
            }
        } else {
            $flash = ['jenis' => 'warning', 'pesan' => 'Data manga tidak ditemukan.'];
        }

        return redirect()->route('manga.index')->with('flash', $flash);
    }

    private function tidakDitemukan()
    {
        return redirect()->route('manga.index')
            ->with('flash', ['jenis' => 'danger', 'pesan' => 'Data manga tidak ditemukan.']);
    }

    private function teks(Request $request, string $kolom): string
    {
        $nilai = $request->input($kolom);

        return is_string($nilai) ? trim($nilai) : '';
    }
}
