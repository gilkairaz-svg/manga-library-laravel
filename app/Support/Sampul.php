<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Throwable;

/**
 * Padanan upload_sampul() dan hapus_sampul() dari config/functions.php (proyek asli).
 * Aturan validasi, batas 2 MB, tipe yang diizinkan, dan pesan error dipertahankan.
 * Berkas disimpan di public/uploads sehingga URL /uploads/<nama> tetap sama.
 */
class Sampul
{
    public static function upload(?UploadedFile $file): array
    {
        if ($file === null) {
            return self::gagal('Pilih gambar sampul terlebih dahulu.');
        }

        if ($file->getError() !== UPLOAD_ERR_OK) {
            return self::gagal('Upload gambar gagal.');
        }

        $batasUkuran = 2 * 1024 * 1024; // Maksimal 2 MB.
        if ($file->getSize() > $batasUkuran) {
            return self::gagal('Ukuran gambar maksimal 2 MB.');
        }

        // Periksa MIME berdasarkan isi file. "@" wajib: Laravel mengubah warning PHP
        // menjadi exception, sedangkan getimagesize() memberi warning pada file non-gambar.
        $info = @getimagesize($file->getPathname());
        if ($info === false) {
            return self::gagal('File harus berupa gambar.');
        }

        $tipeDiizinkan = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];
        $mime = $info['mime'];

        if (! isset($tipeDiizinkan[$mime])) {
            return self::gagal('Format yang diizinkan hanya JPG, PNG, dan WEBP.');
        }

        $namaBaru = uniqid('sampul_', true) . '.' . $tipeDiizinkan[$mime];

        try {
            $file->move(public_path('uploads'), $namaBaru);
        } catch (Throwable $e) {
            return self::gagal('Gambar tidak dapat disimpan.');
        }

        return ['berhasil' => true, 'nama' => $namaBaru, 'pesan' => 'Upload berhasil.'];
    }

    // Menghapus file gambar lama jika file memang ada.
    public static function hapus(?string $namaFile): void
    {
        if ($namaFile !== '' && $namaFile !== null) {
            $lokasi = public_path('uploads/' . basename($namaFile));
            if (is_file($lokasi)) {
                unlink($lokasi);
            }
        }
    }

    private static function gagal(string $pesan): array
    {
        return ['berhasil' => false, 'nama' => '', 'pesan' => $pesan];
    }
}
